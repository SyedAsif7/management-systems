<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void$field
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show login form with no-store cache headers so CSRF token never goes stale
     */
    public function showLoginForm()
    {
        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /*
     *  Login with Username or Email
     * */
    public function username()
    {
        $identity = request()->identity;
        $field = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        request()->merge([$field => $identity]);
        return $field;
    }

    /**
     * Handle a login request to the application with robust exception handling.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(\Illuminate\Http\Request $request)
    {
        try {
            $identity = $request->input('identity') ?: $request->input('username') ?: $request->input('login');
            $field = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            $request->merge([$field => $identity, 'identity' => $identity]);

            $this->validateLogin($request);

            if (method_exists($this, 'hasTooManyLoginAttempts') &&
                $this->hasTooManyLoginAttempts($request)) {
                $this->fireLockoutEvent($request);

                return $this->sendLockoutResponse($request);
            }

            if ($this->attemptLogin($request)) {
                return $this->sendLoginResponse($request);
            }

            $this->incrementLoginAttempts($request);

            return $this->sendFailedLoginResponse($request);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Login error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput($request->only('identity', $this->username(), 'remember'))
                ->withErrors([$this->username() => 'Authentication notice: ' . $e->getMessage()]);
        }
    }

    /**
     * The user has been authenticated.
     */
    protected function authenticated(\Illuminate\Http\Request $request, $user)
    {
        try {
            $user->update(['last_login_at' => \Carbon\Carbon::now()]);
        } catch (\Throwable $e) {}

        $displayName = $user->name ?: 'Learner';
        $roleName = $user->user_type ? ucwords(str_replace('_', ' ', $user->user_type)) : 'Student';
        $coinSvg = trim(view('partials.coin_icon', ['size' => 14])->render());
        $coinsText = isset($user->coins_balance) && $user->coins_balance > 0 ? " · {$coinSvg} {$user->coins_balance} Taqwa Coins" : '';

        session()->flash('notify_type', 'login_success');
        session()->flash('notify_title', "Assalamu Alaikum, {$displayName}!");
        session()->flash('notify_msg', "Welcome back to AL-TAQWA Institute ({$roleName}{$coinsText}). May your session be blessed and productive.");

        if ($request->filled('return_to')) {
            return redirect($request->return_to);
        }
        return redirect()->intended($this->redirectPath());
    }

    /**
     * Personalize failed login ("not logged in") toast alongside standard field validation.
     */
    protected function sendFailedLoginResponse(\Illuminate\Http\Request $request)
    {
        session()->flash('notify_type', 'error');
        session()->flash('notify_title', 'Not Logged In — Sign-In Failed');
        session()->flash('notify_msg', 'Incorrect username, email, or password. Please verify your credentials and try again.');

        throw \Illuminate\Validation\ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }

    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(\Illuminate\Http\Request $request)
    {
        session()->flash('notify_type', 'logout_success');
        session()->flash('notify_title', 'Signed Out Safely');
        session()->flash('notify_msg', 'Jazakallahu Khair! You have safely signed out of AL-TAQWA Institute. We look forward to your return.');

        return redirect('/login');
    }
}
