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

        // Enforce 60-second rate-limiting cooldown per email & purpose for active (unused) OTPs
        $recentOtp = EmailOtp::where('email', $email)
            ->where('purpose', $purpose)
            ->where('is_used', false)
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
     * Dispatch the OTP email via Amazon SES (HTTPS API or SMTP), Resend, or System Logger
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

        // Option 1: Amazon SES HTTPS REST API (Highest Priority — Sub-300ms, Serverless Native, SigV4 Signed)
        $sesKey = env('AWS_ACCESS_KEY_ID', env('SES_KEY'));
        $sesSecret = env('AWS_SECRET_ACCESS_KEY', env('SES_SECRET'));
        if (!empty($sesKey) && !empty($sesSecret)) {
            $sesSent = self::sendViaAmazonSes($email, $subject, $htmlContent);
            if ($sesSent) {
                return true;
            }
        }

        // Option 2: Amazon SES SMTP / Laravel Mailer (if configured in .env)
        try {
            $mailHost = env('MAIL_HOST', config('mail.host'));
            if (!empty($mailHost) && !in_array($mailHost, ['mailtrap.io', 'smtp.mailtrap.io', 'localhost', '127.0.0.1'])) {
                Mail::html($htmlContent, function ($msg) use ($email, $subject) {
                    $fromAddress = env('MAIL_FROM_ADDRESS', env('AWS_SES_FROM_EMAIL', 'officialaltaqwa@gmail.com'));
                    $fromName = env('MAIL_FROM_NAME', 'AL-TAQWA Institute');
                    $msg->to($email)
                        ->from($fromAddress, $fromName)
                        ->subject($subject);
                });
                Log::info("[SMTP / SES MAILER SUCCESS] Dispatched OTP to {$email} via host: {$mailHost}");
                return true;
            }
        } catch (\Throwable $e) {
            Log::warning("[MAILER FALLBACK FAILED] " . $e->getMessage());
        }

        // Option 3: Resend HTTPS REST API (Secondary Fallback)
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

        return true;
    }

    /**
     * Send email directly via Amazon SES HTTPS REST API using AWS Signature Version 4
     */
    protected static function sendViaAmazonSes(string $email, string $subject, string $htmlContent): bool
    {
        $accessKey = env('AWS_ACCESS_KEY_ID', env('SES_KEY'));
        $secretKey = env('AWS_SECRET_ACCESS_KEY', env('SES_SECRET'));
        $region = env('AWS_DEFAULT_REGION', env('SES_REGION', 'ap-south-1'));
        $fromEmail = env('AWS_SES_FROM_EMAIL', env('MAIL_FROM_ADDRESS', 'officialaltaqwa@gmail.com'));
        $fromName = env('MAIL_FROM_NAME', 'AL-TAQWA Institute');

        if (empty($accessKey) || empty($secretKey)) {
            return false;
        }

        try {
            $from = !empty($fromName) ? "{$fromName} <{$fromEmail}>" : $fromEmail;
            $host = "email.{$region}.amazonaws.com";
            $endpoint = "https://{$host}/";

            $params = [
                'Action' => 'SendEmail',
                'Source' => $from,
                'Destination.ToAddresses.member.1' => $email,
                'Message.Subject.Data' => $subject,
                'Message.Body.Html.Data' => $htmlContent,
            ];

            $body = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
            $amzDate = gmdate('Ymd\THis\Z');
            $dateYmd = gmdate('Ymd');

            $canonicalHeaders = "content-type:application/x-www-form-urlencoded\n" .
                                "host:{$host}\n" .
                                "x-amz-date:{$amzDate}\n";
            $signedHeaders = "content-type;host;x-amz-date";
            $payloadHash = hash('sha256', $body);

            $canonicalRequest = "POST\n/\n\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";

            $scope = "{$dateYmd}/{$region}/ses/aws4_request";
            $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$scope}\n" . hash('sha256', $canonicalRequest);

            $kSecret = 'AWS4' . $secretKey;
            $kDate = hash_hmac('sha256', $dateYmd, $kSecret, true);
            $kRegion = hash_hmac('sha256', $region, $kDate, true);
            $kService = hash_hmac('sha256', 'ses', $kRegion, true);
            $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);

            $signature = hash_hmac('sha256', $stringToSign, $kSigning);
            $authorization = "AWS4-HMAC-SHA256 Credential={$accessKey}/{$scope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Host' => $host,
                'X-Amz-Date' => $amzDate,
                'Authorization' => $authorization,
            ])->timeout(10)->send('POST', $endpoint, ['body' => $body]);

            if ($response->successful()) {
                preg_match('/<MessageId>(.*?)<\/MessageId>/', $response->body(), $matches);
                $msgId = $matches[1] ?? 'SES-OK';
                Log::info("[AMAZON SES SUCCESS] Dispatched OTP to {$email}. MessageId: {$msgId}");
                return true;
            } else {
                Log::warning("[AMAZON SES API ERROR] Status {$response->status()}: " . $response->body());
                return false;
            }
        } catch (\Throwable $e) {
            Log::error("[AMAZON SES EXCEPTION] " . $e->getMessage());
            return false;
        }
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
            case 'two_factor':
                return [
                    'title' => 'Two-Factor Login Verification',
                    'message' => 'Please enter the 6-digit Two-Factor Authentication (2FA) code below to complete your Teacher / Admin sign-in on AL-TAQWA Institute.',
                ];
            default:
                return [
                    'title' => 'Identity Verification',
                    'message' => 'Please use the verification code below to verify your identity on AL-TAQWA Institute.',
                ];
        }
    }
}
