<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Services\EmailOtpService;
use App\Services\TwoFactorService;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA verification challenge during login.
     */
    public function showChallenge(Request $request)
    {
        $user = $this->resolvePendingUser($request);
        if (!$user) {
            return redirect()->route('login')
                ->with('flash_danger', 'Your two-factor verification session expired. Please sign in again.');
        }

        if (!TwoFactorService::isEnabledForUser($user)) {
            return redirect()->route('2fa.setup');
        }

        $method = $user->two_factor_method === 'authenticator' ? 'authenticator' : 'email';

        return response()
            ->view('auth.two_factor_challenge', [
                'user' => $user,
                'method' => $method,
                'maskedEmail' => TwoFactorService::maskEmail($user->email),
                'remainingRecoveryCount' => count(TwoFactorService::getRecoveryCodes($user)),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Verify 6-digit TOTP, Email OTP, or backup recovery code and finish login.
     */
    public function verifyChallenge(Request $request)
    {
        $user = $this->resolvePendingUser($request);
        if (!$user) {
            return redirect()->route('login')
                ->with('flash_danger', 'Your two-factor verification session expired. Please sign in again.');
        }

        $request->validate([
            'code' => 'nullable|string|max:32',
            'recovery_code' => 'nullable|string|max:32',
        ]);

        $code = trim((string) $request->input('code'));
        $recoveryCode = trim((string) $request->input('recovery_code'));

        if ($code === '' && $recoveryCode === '') {
            return redirect()->back()->withErrors([
                'code' => 'Please enter your 6-digit verification code or a backup recovery code.',
            ]);
        }

        $verified = false;
        $errorMessage = 'Invalid verification code. Please check and try again.';

        if ($recoveryCode !== '') {
            $verified = TwoFactorService::consumeRecoveryCode($user, $recoveryCode);
            if (!$verified) {
                $errorMessage = 'Invalid or already used backup recovery code.';
            }
        } elseif ($user->two_factor_method === 'authenticator') {
            $secret = TwoFactorService::decryptSecret($user->two_factor_secret);
            if ($secret && TwoFactorService::verifyTotpCode($secret, $code)) {
                $verified = true;
            } elseif (TwoFactorService::consumeRecoveryCode($user, $code)) {
                $verified = true;
            } else {
                $errorMessage = 'Invalid Authenticator App code. Ensure your device time is synced and try again.';
            }
        } else {
            $emailVerify = EmailOtpService::verifyOtp($user->email, $code, 'two_factor');
            if ($emailVerify['valid']) {
                $verified = true;
            } elseif (TwoFactorService::consumeRecoveryCode($user, $code)) {
                $verified = true;
            } else {
                $errorMessage = $emailVerify['message'] ?? $errorMessage;
            }
        }

        if (!$verified) {
            return redirect()->back()
                ->withInput($request->only('trust_device'))
                ->withErrors(['code' => $errorMessage]);
        }

        return $this->completePendingLogin($request, $user);
    }

    /**
     * Resend Email 2FA verification code during challenge.
     */
    public function resendEmailOtp(Request $request)
    {
        $user = $this->resolvePendingUser($request);
        if (!$user) {
            return redirect()->route('login')
                ->with('flash_danger', 'Your two-factor verification session expired. Please sign in again.');
        }

        $result = EmailOtpService::generateAndSend($user->email, 'two_factor', $user->id);

        if (!$result['success']) {
            return redirect()->back()->with('flash_danger', $result['message']);
        }

        return redirect()->back()->with('status', 'A fresh 6-digit verification code has been sent to ' . TwoFactorService::maskEmail($user->email) . '.');
    }

    /**
     * Cancel pending 2FA challenge and return cleanly to login screen.
     */
    public function cancelChallenge(Request $request)
    {
        $this->clearPendingSession($request);
        return redirect()->route('login');
    }

    /**
     * Mandatory 2FA onboarding view when Admin policy requires 2FA and staff user has not enrolled yet.
     */
    public function showSetup(Request $request)
    {
        $user = $this->resolvePendingUser($request);
        if (!$user) {
            return redirect()->route('login')
                ->with('flash_danger', 'Your sign-in session expired. Please sign in again.');
        }

        if (TwoFactorService::isEnabledForUser($user)) {
            return redirect()->route('2fa.challenge');
        }

        $secret = $request->session()->get('2fa:setup_secret');
        if (!$secret) {
            $secret = TwoFactorService::generateSecret();
            $request->session()->put('2fa:setup_secret', $secret);
        }

        return response()
            ->view('auth.two_factor_setup', [
                'user' => $user,
                'secret' => $secret,
                'qrUrl' => TwoFactorService::getQrCodeUrl($user, $secret),
                'maskedEmail' => TwoFactorService::maskEmail($user->email),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Complete mandatory 2FA enrollment during sign-in.
     */
    public function completeSetup(Request $request)
    {
        $user = $this->resolvePendingUser($request);
        if (!$user) {
            return redirect()->route('login')
                ->with('flash_danger', 'Your sign-in session expired. Please sign in again.');
        }

        $method = $request->input('method', 'authenticator');
        $action = $request->input('action', 'confirm');

        if ($method === 'email' && $action === 'send_email') {
            $res = EmailOtpService::generateAndSend($user->email, 'two_factor', $user->id);
            if (!$res['success']) {
                return redirect()->back()->with('flash_danger', $res['message']);
            }
            return redirect()->back()->with('status', 'Verification code sent to ' . TwoFactorService::maskEmail($user->email) . '. Enter it below to finish setup.');
        }

        $code = trim((string) $request->input('code'));
        if ($code === '') {
            return redirect()->back()->withErrors(['code' => 'Please enter the 6-digit verification code to activate 2FA.']);
        }

        if ($method === 'email') {
            $check = EmailOtpService::verifyOtp($user->email, $code, 'two_factor');
            if (!$check['valid']) {
                return redirect()->back()->withErrors(['code' => $check['message']]);
            }
            $recoveryCodes = TwoFactorService::enableEmail($user);
        } else {
            $secret = (string) $request->session()->get('2fa:setup_secret');
            if ($secret === '' || !TwoFactorService::verifyTotpCode($secret, $code)) {
                return redirect()->back()->withErrors([
                    'code' => 'Invalid 6-digit Authenticator code. Please scan the QR code and enter the current 6-digit code.',
                ]);
            }
            $recoveryCodes = TwoFactorService::enableAuthenticator($user, $secret);
        }

        $request->session()->forget('2fa:setup_secret');
        $request->session()->flash('2fa_recovery_codes', $recoveryCodes);

        return $this->completePendingLogin($request, $user, true);
    }

    /**
     * Prepare a candidate TOTP secret + QR code for authenticated staff inside My Account.
     */
    public function prepareAuthenticator(Request $request)
    {
        $user = Auth::user();
        if (!TwoFactorService::isStaffEligible($user)) {
            abort(403, 'Two-Factor Authentication setup is available for Teachers and Admins only.');
        }

        $secret = TwoFactorService::generateSecret();
        $request->session()->put('2fa:account_setup_secret', $secret);

        return response()->json([
            'success' => true,
            'secret' => $secret,
            'otpauth_uri' => TwoFactorService::getOtpAuthUri($user, $secret),
            'qr_url' => TwoFactorService::getQrCodeUrl($user, $secret),
        ]);
    }

    /**
     * Confirm Authenticator App 6-digit code and enable TOTP 2FA on current staff account.
     */
    public function confirmAuthenticator(Request $request)
    {
        $user = Auth::user();
        if (!TwoFactorService::isStaffEligible($user)) {
            abort(403);
        }

        $request->validate([
            'totp_code' => 'required|string|max:16',
        ]);

        $secret = (string) $request->session()->get('2fa:account_setup_secret');
        if ($secret === '') {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['totp_code' => 'Setup session expired. Please generate a new QR code and try again.']);
        }

        if (!TwoFactorService::verifyTotpCode($secret, (string) $request->input('totp_code'))) {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['totp_code' => 'Invalid 6-digit Authenticator code. Verify your device clock is synced and try again.']);
        }

        $recoveryCodes = TwoFactorService::enableAuthenticator($user, $secret);
        $request->session()->forget('2fa:account_setup_secret');

        return redirect()->route('my_account', ['tab' => 'security'])
            ->with('2fa_recovery_codes', $recoveryCodes)
            ->with('flash_success', 'Authenticator App Two-Factor Authentication is now ACTIVE on your account. Save your backup recovery codes below.');
    }

    /**
     * Send an Email 2FA confirmation code for authenticated staff inside My Account.
     */
    public function sendEmailSetupOtp(Request $request)
    {
        $user = Auth::user();
        if (!TwoFactorService::isStaffEligible($user)) {
            abort(403);
        }

        $res = EmailOtpService::generateAndSend($user->email, 'two_factor', $user->id);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($res, $res['success'] ? 200 : 429);
        }

        if (!$res['success']) {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['email_2fa_code' => $res['message']]);
        }

        return redirect()->route('my_account', ['tab' => 'security'])
            ->with('flash_success', 'A 6-digit verification code has been sent to ' . $user->email . '. Enter it below to enable Email 2FA.');
    }

    /**
     * Verify Email OTP and activate Email-based 2FA for authenticated Teacher/Admin.
     */
    public function enableEmail2fa(Request $request)
    {
        $user = Auth::user();
        if (!TwoFactorService::isStaffEligible($user)) {
            abort(403);
        }

        $request->validate([
            'email_2fa_code' => 'required|string|max:16',
        ]);

        $check = EmailOtpService::verifyOtp($user->email, (string) $request->input('email_2fa_code'), 'two_factor');
        if (!$check['valid']) {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['email_2fa_code' => $check['message']]);
        }

        $recoveryCodes = TwoFactorService::enableEmail($user);

        return redirect()->route('my_account', ['tab' => 'security'])
            ->with('2fa_recovery_codes', $recoveryCodes)
            ->with('flash_success', 'Email Two-Factor Authentication is now ACTIVE on your account. Save your backup recovery codes below.');
    }

    /**
     * Regenerate 8 single-use backup recovery codes.
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        $user = Auth::user();
        if (!TwoFactorService::isStaffEligible($user) || !TwoFactorService::isEnabledForUser($user)) {
            abort(403);
        }

        $request->validate([
            'two_factor_password' => 'required|string',
        ]);

        if (!Hash::check($request->input('two_factor_password'), $user->password)) {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['two_factor_password' => 'Incorrect current password.']);
        }

        $codes = TwoFactorService::generateRecoveryCodes();
        TwoFactorService::saveRecoveryCodes($user, $codes);

        return redirect()->route('my_account', ['tab' => 'security'])
            ->with('2fa_recovery_codes', $codes)
            ->with('flash_success', 'New backup recovery codes generated. Previous recovery codes are now invalid.');
    }

    /**
     * Disable 2FA on own staff account (blocked if Admin enforced mandatory 2FA globally).
     */
    public function disable(Request $request)
    {
        $user = Auth::user();
        if (!TwoFactorService::isStaffEligible($user)) {
            abort(403);
        }

        $request->validate([
            'two_factor_password' => 'required|string',
        ]);

        if (!Hash::check($request->input('two_factor_password'), $user->password)) {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['two_factor_password' => 'Incorrect current password. Could not disable Two-Factor Authentication.']);
        }

        if (TwoFactorService::isStaff2faEnforced()) {
            return redirect()->route('my_account', ['tab' => 'security'])
                ->withErrors(['two_factor_password' => 'Institute policy requires 2FA for all Teachers and Admins. You can switch methods instead of disabling 2FA.']);
        }

        TwoFactorService::disableForUser($user);

        return redirect()->route('my_account', ['tab' => 'security'])
            ->with('flash_success', 'Two-Factor Authentication has been disabled for your account.');
    }

    /**
     * Admin toggle for global enforcement of Teacher & Admin 2FA.
     */
    public function updatePolicy(Request $request)
    {
        if (!Qs::userIsTeamSA()) {
            abort(403);
        }

        $enforced = $request->boolean('enforce_staff_2fa');
        TwoFactorService::setStaff2faEnforced($enforced);

        $msg = $enforced
            ? 'Mandatory Two-Factor Authentication is now ENABLED for all Teachers and Admins.'
            : 'Mandatory Two-Factor Authentication policy set to Optional (teachers/admins can still enable 2FA individually).';

        return redirect()->back()->with('flash_success', $msg);
    }

    /**
     * Super Admin / Admin reset of a staff user's lost 2FA device/secret.
     */
    public function adminResetUser2fa(Request $request, $hashedId)
    {
        if (!Qs::userIsTeamSA()) {
            abort(403);
        }

        $id = is_numeric($hashedId) ? (int) $hashedId : (int) Qs::decodeHash($hashedId);
        $target = User::findOrFail($id);

        if (!TwoFactorService::isStaffEligible($target)) {
            return redirect()->back()->with('flash_danger', '2FA reset applies to Teacher and Admin accounts only.');
        }

        TwoFactorService::disableForUser($target);

        return redirect()->back()->with('flash_success', "Two-Factor Authentication has been reset for {$target->name}. They can re-configure 2FA on their next sign-in or in My Account.");
    }

    protected function resolvePendingUser(Request $request): ?User
    {
        $userId = $request->session()->get('2fa:user_id');
        $expiresAt = (int) $request->session()->get('2fa:expires_at', 0);

        if (!$userId || $expiresAt < time()) {
            $this->clearPendingSession($request);
            return null;
        }

        $user = User::find($userId);
        if (!$user || !TwoFactorService::isStaffEligible($user)) {
            $this->clearPendingSession($request);
            return null;
        }

        return $user;
    }

    protected function completePendingLogin(Request $request, User $user, bool $goSecurityIfSetup = false)
    {
        $remember = (bool) $request->session()->get('2fa:remember', false);
        $returnTo = $request->session()->get('2fa:return_to');
        $this->clearPendingSession($request);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        try {
            $user->update(['last_login_at' => Carbon::now()]);
        } catch (\Throwable $e) {
            // Optional timestamp update
        }

        $displayName = $user->name ?: 'Faculty';
        $roleName = $user->user_type ? ucwords(str_replace('_', ' ', $user->user_type)) : 'Staff';

        $request->session()->flash('notify_type', 'login_success');
        $request->session()->flash('notify_title', "Assalamu Alaikum, {$displayName}!");
        $request->session()->flash('notify_msg', "Two-Factor Authentication verified ({$roleName}). Welcome back to AL-TAQWA Institute.");

        $targetUrl = $goSecurityIfSetup
            ? route('my_account', ['tab' => 'security'])
            : ($returnTo ?: route('dashboard'));

        $response = redirect()->intended($targetUrl);

        if ($request->boolean('trust_device')) {
            $response->withCookie(TwoFactorService::makeTrustedDeviceCookie($user));
        }

        return $response;
    }

    protected function clearPendingSession(Request $request): void
    {
        $request->session()->forget([
            '2fa:user_id',
            '2fa:remember',
            '2fa:return_to',
            '2fa:expires_at',
            '2fa:setup_secret',
        ]);
    }
}
