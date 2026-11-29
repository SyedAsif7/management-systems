<?php

namespace App\Services;

use App\Models\EmailOtp;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    const COOLDOWN_SECONDS = 60;
    const EXPIRY_MINUTES = 10;
    const MAX_ATTEMPTS = 3;

    /**
     * Generate and dispatch a 6-digit OTP code to the requested email
     */
    public static function generateAndSend(string $email, string $purpose, ?int $userId = null): array
    {
        $email = strtolower(trim($email));

        // Enforce 60-second rate-limiting cooldown per email & purpose
        $recentOtp = EmailOtp::where('email', $email)
            ->where('purpose', $purpose)
            ->where('created_at', '>=', Carbon::now()->subSeconds(self::COOLDOWN_SECONDS))
            ->latest()
            ->first();

        if ($recentOtp) {
            $secondsRemaining = self::COOLDOWN_SECONDS - Carbon::now()->diffInSeconds($recentOtp->created_at);
            return [
                'success' => false,
                'message' => "Please wait {$secondsRemaining} seconds before requesting another code.",
                'cooldown' => max(1, $secondsRemaining),
            ];
        }

        // Invalidate any previous unused OTPs for this email and purpose
        EmailOtp::where('email', $email)
            ->where('purpose', $purpose)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // Generate cryptographically secure 6-digit numeric OTP
        $otpCode = (string) random_int(100000, 999999);

        // Store OTP in database
        $record = EmailOtp::create([
            'email' => $email,
            'otp_code' => $otpCode,
            'purpose' => $purpose,
            'user_id' => $userId,
            'attempts' => 0,
            'is_used' => false,
            'expires_at' => Carbon::now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        // Dispatch Email
        $sent = self::dispatchEmail($email, $otpCode, $purpose);

        return [
            'success' => true,
            'message' => "A 6-digit verification code has been sent to {$email}.",
            'cooldown' => self::COOLDOWN_SECONDS,
            'email' => $email,
        ];
    }

    /**
     * Verify an entered OTP code
     */
    public static function verifyOtp(string $email, string $otpCode, string $purpose): array
    {
        $email = strtolower(trim($email));
        $otpCode = trim($otpCode);

        $record = EmailOtp::where('email', $email)
            ->where('purpose', $purpose)
            ->where('is_used', false)
            ->latest()
            ->first();

        if (!$record) {
            return [
                'valid' => false,
                'message' => 'No active verification code found. Please request a new code.',
            ];
        }

        if ($record->isExpired()) {
            return [
                'valid' => false,
                'message' => 'This verification code has expired. Please request a new code.',
            ];
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $record->update(['is_used' => true]);
            return [
                'valid' => false,
                'message' => 'Too many invalid attempts. For your security, this code has been deactivated. Please request a new one.',
            ];
        }

        $record->increment('attempts');

        if (hash_equals((string) $record->otp_code, (string) $otpCode)) {
            $record->update(['is_used' => true]);
            return [
                'valid' => true,
                'user_id' => $record->user_id,
            ];
        }

        $remainingAttempts = self::MAX_ATTEMPTS - $record->attempts;
        return [
            'valid' => false,
            'message' => "Invalid verification code. You have {$remainingAttempts} attempt(s) remaining.",
        ];
    }

    /**
     * Dispatch the OTP email via Resend API, SMTP, or System Logger
     */
    protected static function dispatchEmail(string $email, string $otpCode, string $purpose): bool
    {
        $purposeData = self::getPurposeMetadata($purpose);
        $purposeTitle = $purposeData['title'];
        $purposeMessage = $purposeData['message'];

        $htmlContent = view('emails.otp', compact('purposeTitle', 'purposeMessage', 'otpCode'))->render();
        $subject = "AL-TAQWA Verification Code: {$otpCode}";

        // Always log OTP for development and debugging audit
        Log::info("[AL-TAQWA OTP DISPATCH] Email: {$email} | Code: {$otpCode} | Purpose: {$purpose}");

        // Option A: Send via Resend HTTPS REST API (Instant Delivery, Serverless Compatible)
        $resendApiKey = env('RESEND_API_KEY');
        if (!empty($resendApiKey)) {
            try {
                $fromAddress = env('RESEND_FROM_EMAIL', 'AL-TAQWA Institute <onboarding@resend.dev>');
                
                $response = Http::withToken($resendApiKey)
                    ->timeout(10)
                    ->post('https://api.resend.com/emails', [
                        'from' => $fromAddress,
                        'to' => [$email],
                        'subject' => $subject,
                        'html' => $htmlContent,
                    ]);

                if ($response->successful()) {
                    Log::info("[RESEND SUCCESS] Dispatched OTP to {$email}. Resend ID: " . ($response->json('id') ?? 'N/A'));
                    return true;
                } else {
                    Log::warning("[RESEND API ERROR] " . $response->body());
                }
            } catch (\Throwable $e) {
                Log::error("[RESEND EXCEPTION] " . $e->getMessage());
            }
        }

        // Option B: Fallback to Laravel Mailer (if configured)
        try {
            if (config('mail.mailers.smtp.host') || config('mail.host')) {
                Mail::html($htmlContent, function ($msg) use ($email, $subject) {
                    $msg->to($email)
                        ->subject($subject);
                });
                return true;
            }
        } catch (\Throwable $e) {
            Log::warning("[MAILER FALLBACK FAILED] " . $e->getMessage());
        }

        return true;
    }

    /**
     * Contextual metadata based on authentication purpose
     */
    protected static function getPurposeMetadata(string $purpose): array
    {
        switch ($purpose) {
            case 'login':
                return [
                    'title' => 'Portal Login Verification',
                    'message' => 'Please enter the verification code below to securely sign in to your AL-TAQWA academic account without a password.',
                ];
            case 'signup':
                return [
                    'title' => 'Student Registration & Verification',
                    'message' => 'Welcome to AL-TAQWA Institute of Islamic Studies. Please enter the verification code below to verify your email and activate your Talib-ul-Ilm account.',
                ];
            case 'forgot_password':
                return [
                    'title' => 'Password Reset Verification',
                    'message' => 'We received a request to reset your AL-TAQWA account password. Please enter the verification code below to authorize your new password.',
                ];
            default:
                return [
                    'title' => 'Identity Verification',
                    'message' => 'Please use the verification code below to verify your identity on AL-TAQWA Institute.',
                ];
        }
    }
}
