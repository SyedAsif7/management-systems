<?php

namespace App\Services;

use App\Helpers\Qs;
use App\Models\Setting;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TwoFactorService
{
    const STAFF_ROLES = ['admin', 'super_admin', 'teacher'];
    const TRUSTED_COOKIE_PREFIX = 'altaqwa_2fa_trust_';
    const TRUSTED_DAYS = 30;
    const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Only Teachers and Admins support 2FA protection.
     */
    public static function isStaffEligible(?User $user): bool
    {
        return $user !== null && in_array($user->user_type, self::STAFF_ROLES, true);
    }

    /**
     * Ensure 2FA columns exist on users table even if migration has not yet run manually.
     */
    public static function ensureSchemaReady(): bool
    {
        try {
            if (!Schema::hasTable('users')) {
                return false;
            }

            if (Schema::hasColumn('users', 'two_factor_enabled')) {
                return true;
            }

            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                    $table->boolean('two_factor_enabled')->default(false);
                }
                if (!Schema::hasColumn('users', 'two_factor_method')) {
                    $table->string('two_factor_method', 32)->nullable();
                }
                if (!Schema::hasColumn('users', 'two_factor_secret')) {
                    $table->text('two_factor_secret')->nullable();
                }
                if (!Schema::hasColumn('users', 'two_factor_recovery_codes')) {
                    $table->text('two_factor_recovery_codes')->nullable();
                }
                if (!Schema::hasColumn('users', 'two_factor_confirmed_at')) {
                    $table->timestamp('two_factor_confirmed_at')->nullable();
                }
            });

            return Schema::hasColumn('users', 'two_factor_enabled');
        } catch (\Throwable $e) {
            return Schema::hasColumn('users', 'two_factor_enabled');
        }
    }

    public static function isEnabledForUser(?User $user): bool
    {
        if (!self::isStaffEligible($user)) {
            return false;
        }

        try {
            if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                return false;
            }

            return (bool) $user->two_factor_enabled;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function isStaff2faEnforced(): bool
    {
        try {
            if (!Schema::hasTable('settings')) {
                return false;
            }

            return Setting::where('type', 'enforce_staff_2fa')->value('description') === '1';
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function setStaff2faEnforced(bool $enforced): void
    {
        if (Schema::hasTable('settings')) {
            Setting::updateOrCreate(
                ['type' => 'enforce_staff_2fa'],
                ['description' => $enforced ? '1' : '0']
            );
            Qs::clearSettingsCache();
        }
    }

    public static function requiresChallenge(?User $user, ?Request $request = null): bool
    {
        if (!self::isStaffEligible($user)) {
            return false;
        }

        if ($request && self::hasTrustedDeviceCookie($user, $request)) {
            return false;
        }

        return self::isEnabledForUser($user) || self::isStaff2faEnforced();
    }

    /**
     * Generate a random Base32 TOTP secret (default 16 chars = 80 bits).
     */
    public static function generateSecret(int $length = 16): string
    {
        $alphabet = self::BASE32_ALPHABET;
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $alphabet[random_int(0, 31)];
        }
        return $secret;
    }

    public static function getOtpAuthUri(User $user, string $secret): string
    {
        $issuer = 'AL-TAQWA Institute';
        $account = $user->email ?: ($user->username ?: ('staff-' . $user->id));
        $label = rawurlencode($issuer . ':' . $account);

        return 'otpauth://totp/' . $label
            . '?secret=' . rawurlencode($secret)
            . '&issuer=' . rawurlencode($issuer)
            . '&algorithm=SHA1&digits=6&period=30';
    }

    public static function getQrCodeUrl(User $user, string $secret): string
    {
        $uri = self::getOtpAuthUri($user, $secret);
        return 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&ecc=M&data=' . urlencode($uri);
    }

    /**
     * Compute 6-digit RFC 6238 TOTP code for a given Base32 secret & timestamp.
     */
    public static function getTotpCode(string $secret, ?int $timestamp = null): string
    {
        $binaryKey = self::base32Decode($secret);
        if ($binaryKey === '') {
            return '';
        }

        $timeSlice = (int) floor(($timestamp ?? time()) / 30);
        $timeBytes = pack('N*', 0) . pack('N*', $timeSlice);
        $hmac = hash_hmac('sha1', $timeBytes, $binaryKey, true);

        $offset = ord(substr($hmac, -1)) & 0x0F;
        $part = substr($hmac, $offset, 4);
        $value = unpack('N', $part)[1] & 0x7FFFFFFF;

        return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
    }

    public static function verifyTotpCode(string $secret, string $code, int $window = 1): bool
    {
        $cleanCode = preg_replace('/\D/', '', trim($code));
        if (strlen($cleanCode) !== 6) {
            return false;
        }

        $now = time();
        for ($i = -$window; $i <= $window; $i++) {
            $expected = self::getTotpCode($secret, $now + ($i * 30));
            if ($expected !== '' && hash_equals($expected, $cleanCode)) {
                return true;
            }
        }

        return false;
    }

    public static function encryptSecret(string $secret): string
    {
        return Crypt::encryptString(strtoupper(trim($secret)));
    }

    public static function decryptSecret(?string $encrypted): ?string
    {
        if (empty($encrypted)) {
            return null;
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function generateRecoveryCodes(int $count = 8): array
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $max = strlen($chars) - 1;
        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $left = '';
            $right = '';
            for ($j = 0; $j < 4; $j++) {
                $left .= $chars[random_int(0, $max)];
                $right .= $chars[random_int(0, $max)];
            }
            $codes[] = $left . '-' . $right;
        }

        return $codes;
    }

    public static function saveRecoveryCodes(User $user, array $codes): void
    {
        self::ensureSchemaReady();
        $user->two_factor_recovery_codes = Crypt::encryptString(json_encode(array_values($codes)));
        $user->save();
    }

    public static function getRecoveryCodes(User $user): array
    {
        if (empty($user->two_factor_recovery_codes)) {
            return [];
        }

        try {
            $decoded = json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true);
            return is_array($decoded) ? $decoded : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function consumeRecoveryCode(User $user, string $inputCode): bool
    {
        $normalizedInput = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', trim($inputCode)));
        if (strlen($normalizedInput) < 6) {
            return false;
        }

        $codes = self::getRecoveryCodes($user);
        foreach ($codes as $idx => $storedCode) {
            $normalizedStored = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $storedCode));
            if (hash_equals($normalizedStored, $normalizedInput)) {
                unset($codes[$idx]);
                self::saveRecoveryCodes($user, array_values($codes));
                return true;
            }
        }

        return false;
    }

    /**
     * Activate Authenticator App (TOTP) 2FA and return newly generated backup recovery codes.
     */
    public static function enableAuthenticator(User $user, string $secret): array
    {
        self::ensureSchemaReady();
        $recoveryCodes = self::generateRecoveryCodes();

        $user->forceFill([
            'two_factor_enabled' => true,
            'two_factor_method' => 'authenticator',
            'two_factor_secret' => self::encryptSecret($secret),
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => Carbon::now(),
        ])->save();

        return $recoveryCodes;
    }

    /**
     * Activate Email OTP 2FA and return newly generated backup recovery codes.
     */
    public static function enableEmail(User $user): array
    {
        self::ensureSchemaReady();
        $recoveryCodes = self::generateRecoveryCodes();

        $user->forceFill([
            'two_factor_enabled' => true,
            'two_factor_method' => 'email',
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => Carbon::now(),
        ])->save();

        return $recoveryCodes;
    }

    public static function disableForUser(User $user): void
    {
        if (!Schema::hasColumn('users', 'two_factor_enabled')) {
            return;
        }

        $user->forceFill([
            'two_factor_enabled' => false,
            'two_factor_method' => null,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
    }

    public static function makeTrustedDeviceCookie(User $user)
    {
        $expiresTs = time() + (self::TRUSTED_DAYS * 86400);
        $payload = $user->id . '|' . $expiresTs;
        $sig = hash_hmac('sha256', $payload, self::signingKey());
        $value = base64_encode($payload . '|' . $sig);

        return Cookie::make(
            self::TRUSTED_COOKIE_PREFIX . $user->id,
            $value,
            self::TRUSTED_DAYS * 24 * 60,
            '/',
            null,
            request()->isSecure(),
            true,
            false,
            'Lax'
        );
    }

    public static function hasTrustedDeviceCookie(User $user, Request $request): bool
    {
        $raw = $request->cookie(self::TRUSTED_COOKIE_PREFIX . $user->id);
        if (!$raw || !is_string($raw)) {
            return false;
        }

        $decoded = base64_decode($raw, true);
        if ($decoded === false) {
            return false;
        }

        $parts = explode('|', $decoded);
        if (count($parts) !== 3) {
            return false;
        }

        [$cookieUserId, $expiresTs, $sig] = $parts;
        if ((int) $cookieUserId !== (int) $user->id || (int) $expiresTs < time()) {
            return false;
        }

        $expectedSig = hash_hmac('sha256', $cookieUserId . '|' . $expiresTs, self::signingKey());
        return hash_equals($expectedSig, $sig);
    }

    public static function maskEmail(?string $email): string
    {
        if (!$email || !Str::contains($email, '@')) {
            return 'your registered email';
        }

        [$local, $domain] = explode('@', $email, 2);
        $len = strlen($local);
        if ($len <= 2) {
            $masked = substr($local, 0, 1) . '*';
        } else {
            $masked = substr($local, 0, 2) . str_repeat('*', max(2, $len - 3)) . substr($local, -1);
        }

        return $masked . '@' . $domain;
    }

    protected static function signingKey(): string
    {
        return (string) (config('app.key') ?: 'altaqwa-2fa-signing-fallback-key');
    }

    protected static function base32Decode(string $secret): string
    {
        $secret = strtoupper(preg_replace('/[^A-Z2-7]/', '', $secret));
        if ($secret === '') {
            return '';
        }

        $bits = '';
        $len = strlen($secret);
        for ($i = 0; $i < $len; $i++) {
            $val = strpos(self::BASE32_ALPHABET, $secret[$i]);
            if ($val === false) {
                continue;
            }
            $bits .= str_pad(decbin($val), 5, '0', STR_PAD_LEFT);
        }

        $binary = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $binary .= chr(bindec($byte));
            }
        }

        return $binary;
    }
}
