<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CoinTransaction;
use App\Rules\ValidEmail;
use App\Rules\ValidPhone;
use App\Services\EmailOtpService;
use App\Services\TwoFactorService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OtpAuthController extends Controller
{
    /**
     * Dispatch an OTP code for login, registration, or password reset
     */
    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'max:255', new ValidEmail()],
            'purpose' => 'required|in:login,signup,forgot_password',
        ]);

        $email = strtolower(trim($validated['email']));
        $purpose = $validated['purpose'];
        $userId = null;

        if ($purpose === 'login') {
            $user = User::where('email', $email)->orWhere('username', $email)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No account found with this email address. Please register for an account.',
                ], 404);
            }
            $email = $user->email;
            $userId = $user->id;
        } elseif ($purpose === 'signup') {
            if (User::where('email', $email)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An account with this email already exists. Please log in instead.',
                ], 422);
            }
        } elseif ($purpose === 'forgot_password') {
            $user = User::where('email', $email)->orWhere('username', $email)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No registered account found with this email address.',
                ], 404);
            }
            $email = $user->email;
            $userId = $user->id;
        }

        $result = EmailOtpService::generateAndSend($email, $purpose, $userId);

        if (!$result['success']) {
            return response()->json($result, 429);
        }

        return response()->json($result);
    }

    /**
     * Verify OTP and log user into the dashboard
     */
    public function verifyLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);

        $input = strtolower(trim($request->email));
        $user = User::where('email', $input)->orWhere('username', $input)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Account not found. Please sign up first.',
            ], 404);
        }

        $verify = EmailOtpService::verifyOtp($user->email, $request->otp, 'login');

        if (!$verify['valid']) {
            return response()->json([
                'success' => false,
                'message' => $verify['message'],
            ], 422);
        }

        if (
            TwoFactorService::isStaffEligible($user)
            && TwoFactorService::isEnabledForUser($user)
            && $user->two_factor_method === 'authenticator'
            && !TwoFactorService::hasTrustedDeviceCookie($user, $request)
        ) {
            $request->session()->put([
                '2fa:user_id' => $user->id,
                '2fa:remember' => true,
                '2fa:return_to' => null,
                '2fa:expires_at' => now()->addMinutes(15)->timestamp,
            ]);

            return response()->json([
                'success' => true,
                'requires_2fa' => true,
                'message' => 'Passwordless email verified. Please complete Authenticator App 2FA verification.',
                'redirect_url' => route('2fa.challenge'),
            ]);
        }

        // Authenticate user session
        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'message' => 'Login successful! Welcome back.',
            'redirect_url' => route('dashboard'),
        ]);
    }

    /**
     * Verify OTP and complete student registration
     */
    public function verifySignup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'otp' => 'required|string|size:6',
        ]);

        $email = strtolower(trim($request->email));
        $verify = EmailOtpService::verifyOtp($email, $request->otp, 'signup');

        if (!$verify['valid']) {
            return response()->json([
                'success' => false,
                'message' => $verify['message'],
            ], 422);
        }

        // Generate unique alphanumeric username
        $baseUsername = Str::slug(explode('@', $email)[0], '');
        $username = $baseUsername ?: 'student';
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter++;
        }

        // Create student record
        $user = User::create([
            'name' => trim($request->name),
            'email' => $email,
            'username' => $username,
            'code' => strtoupper(substr(md5(uniqid('', true)), 0, 7)),
            'password' => Hash::make($request->password),
            'user_type' => 'student',
            'coins_balance' => 50,
            'email_verified_at' => now(),
        ]);

        // Award 50 Welcome Bonus Taqwa Coins
        try {
            if (class_exists(CoinTransaction::class)) {
                CoinTransaction::create([
                    'user_id' => $user->id,
                    'amount' => 50,
                    'type' => 'earn',
                    'source' => 'welcome_bonus',
                    'balance_after' => 50,
                    'description' => 'Welcome Bonus: 50 Taqwa Coins for new student registration',
                ]);
            }
        } catch (\Throwable $e) {
            // Coin transaction logging error should not halt user creation
        }

        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'message' => 'Account successfully created and verified!',
            'redirect_url' => route('dashboard'),
        ]);
    }

    /**
     * Verify OTP and update password
     */
    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
            'otp' => 'required|string|size:6',
        ]);

        $input = strtolower(trim($request->email));
        $user = User::where('email', $input)->orWhere('username', $input)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email.',
            ], 404);
        }

        $verify = EmailOtpService::verifyOtp($user->email, $request->otp, 'forgot_password');

        if (!$verify['valid']) {
            return response()->json([
                'success' => false,
                'message' => $verify['message'],
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your password has been successfully reset! You can now sign in with your new password.',
            'redirect_url' => route('login'),
        ]);
    }

    /**
     * Quick Authentication (Login / Signup) from Storefront Course Purchase Modal
     */
    public function quickEnrollAuth(Request $request)
    {
        $action = $request->input('action', 'login');
        $courseSlug = $request->input('course_slug');
        $redirectUrl = $courseSlug ? route('enrollments.checkout', $courseSlug) : route('dashboard');

        if ($action === 'login') {
            $request->validate([
                'identity' => 'required|string',
                'password' => 'required|string',
            ]);

            $identity = trim($request->identity);
            $field = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            if (Auth::attempt([$field => $identity, 'password' => $request->password], true)) {
                $user = Auth::user();
                $displayName = $user->name ?: 'Learner';
                session()->flash('notify_type', 'login_success');
                session()->flash('notify_title', "Assalamu Alaikum, {$displayName}!");
                session()->flash('notify_msg', "Signed in successfully. Proceeding with your course enrollment.");

                return response()->json([
                    'success' => true,
                    'message' => 'Login successful! Redirecting to checkout...',
                    'redirect_url' => $redirectUrl,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid email/username or password. Please try again.',
            ], 422);
        }

        if ($action === 'signup') {
            $request->validate([
                'name' => 'required|string|min:2|max:255',
                'email' => ['required', 'max:255', new ValidEmail(), 'unique:users,email'],
                'phone' => ['required', new ValidPhone()],
                'password' => 'required|string|min:6|confirmed',
            ]);

            $email = strtolower(trim($request->email));
            $baseUsername = Str::slug(explode('@', $email)[0], '') ?: 'student';
            $username = $baseUsername;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter++;
            }

            $user = User::create([
                'name' => trim($request->name),
                'username' => $username,
                'email' => $email,
                'code' => strtoupper(substr(md5(uniqid('', true)), 0, 7)),
                'phone' => $request->phone ? trim($request->phone) : null,
                'user_type' => 'student',
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
                'coins_balance' => 50,
            ]);

            try {
                if (Schema::hasTable('coin_transactions') && class_exists(CoinTransaction::class)) {
                    CoinTransaction::create([
                        'user_id' => $user->id,
                        'amount' => 50,
                        'type' => 'earned',
                        'action' => 'welcome_bonus',
                        'description' => 'Welcome Bonus: Account registered at AL-TAQWA Institute',
                    ]);
                }
            } catch (\Throwable $e) {
                // Coin transaction logging error should not block registration
            }

            Auth::login($user, true);

            $displayName = $user->name ?: 'Learner';
            session()->flash('notify_type', 'signup_success');
            session()->flash('notify_title', "Marhaban & Welcome, {$displayName}!");
            session()->flash('notify_msg', "Your student account is active! +50 Welcome Taqwa Coins have been credited to your wallet.");

            return response()->json([
                'success' => true,
                'message' => 'Account created! Welcome to AL-TAQWA (+50 Coins credited). Redirecting to checkout...',
                'redirect_url' => $redirectUrl,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid action.'], 400);
    }
}
