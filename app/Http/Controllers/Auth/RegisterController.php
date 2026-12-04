<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:25',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $baseUsername = strtolower(preg_replace('/[^a-z0-9]/', '', explode('@', $data['email'])[0]));
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter++;
        }

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'username' => $username,
            'phone' => $data['phone'] ?? null,
            'user_type' => 'student',
            'code' => strtoupper(substr(md5(uniqid()), 0, 7)),
            'password' => Hash::make($data['password']),
            'coins_balance' => 50,
            'email_verified_at' => now(),
        ]);

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('coin_transactions')) {
                \App\Models\CoinTransaction::create([
                    'user_id' => $user->id,
                    'amount' => 50,
                    'type' => 'earned',
                    'action' => 'welcome_bonus',
                    'description' => 'Welcome Bonus: Account registered at AL-TAQWA Institute',
                ]);
            }
        } catch (\Throwable $e) {}

        return $user;
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(\Illuminate\Http\Request $request, $user)
    {
        $displayName = $user->name ?: 'Learner';
        session()->flash('notify_type', 'signup_success');
        session()->flash('notify_title', "Marhaban & Welcome, {$displayName}!");
        $coinSvg = trim(view('partials.coin_icon', ['size' => 14])->render());
        session()->flash('notify_msg', "Your AL-TAQWA student account is active! We have credited {$coinSvg} <b>50 Taqwa Coins</b> to your wallet as a welcome gift.");

        if ($request->filled('return_to')) {
            return redirect($request->return_to);
        }
        return redirect($this->redirectPath());
    }
}
