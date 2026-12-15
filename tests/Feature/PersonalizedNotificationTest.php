<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PersonalizedNotificationTest extends TestCase
{
    protected $admin;
    protected $teacher;
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('code')->nullable();
            $table->string('user_type')->default('student');
            $table->string('password');
            $table->integer('coins_balance')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        $this->admin = User::forceCreate([
            'name' => 'Amina Admin',
            'email' => 'admin@altaqwa.test',
            'username' => 'admin_test',
            'user_type' => 'super_admin',
            'password' => Hash::make('secret123'),
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Ustadh Tariq',
            'email' => 'tariq@altaqwa.test',
            'username' => 'tariq_test',
            'user_type' => 'teacher',
            'password' => Hash::make('secret123'),
        ]);

        $this->student = User::forceCreate([
            'name' => 'Syed Asif',
            'email' => 'syed@altaqwa.test',
            'username' => 'syed_test',
            'user_type' => 'student',
            'coins_balance' => 120,
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_unauthenticated_dashboard_visit_flashes_not_logged_in_notification()
    {
        $res = $this->get('/dashboard');

        $res->assertRedirect(route('login'));
        $res->assertSessionHas('notify_type', 'warning');
        $res->assertSessionHas('notify_title', 'Not Logged In');
    }

    public function test_failed_login_flashes_personalized_not_logged_in_error_notification()
    {
        $res = $this->from('/login')->post('/login', [
            'identity' => $this->student->email,
            'password' => 'wrong-password',
        ]);

        $res->assertRedirect('/login');
        $res->assertSessionHas('notify_type', 'error');
        $res->assertSessionHas('notify_title', 'Not Logged In — Sign-In Failed');
    }

    public function test_successful_login_flashes_personalized_greeting_notification()
    {
        $res = $this->post('/login', [
            'identity' => $this->student->email,
            'password' => 'secret123',
        ]);

        $res->assertRedirect('/dashboard');
        $res->assertSessionHas('notify_type', 'login_success');
        $res->assertSessionHas('notify_title', 'Assalamu Alaikum, Syed Asif!');
    }

    public function test_personalized_notification_partial_personalizes_success_and_error_for_all_roles()
    {
        foreach ([$this->admin, $this->teacher, $this->student] as $user) {
            $first = explode(' ', trim($user->name))[0];

            $this->be($user);
            session()->flash('flash_success', 'Schedule updated.');
            $successHtml = view('partials.personalized_notification')->render();
            $this->assertStringContainsString("Alhamdulillah, {$first}! Saved", $successHtml);
            $this->assertStringContainsString('Schedule updated.', $successHtml);
            session()->forget('flash_success');

            session()->flash('flash_danger', 'Record could not be saved.');
            $errorHtml = view('partials.personalized_notification')->render();
            $this->assertStringContainsString("Not Saved, {$first}", $errorHtml);
            $this->assertStringContainsString('Record could not be saved.', $errorHtml);
            session()->forget('flash_danger');
        }
    }

    public function test_new_student_signup_and_login_fit_under_browser_cookie_limit_and_open_dashboard()
    {
        Config::set('session.driver', 'cookie');

        // Ensure coin_transactions table exists for welcome bonus during registration
        if (!Schema::hasTable('coin_transactions')) {
            Schema::create('coin_transactions', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id');
                $table->integer('amount');
                $table->string('type')->nullable();
                $table->string('action')->nullable();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        $regRes = $this->post('/register', [
            'name' => 'New Seeker',
            'email' => 'NewSeeker@altaqwa.test',
            'phone' => '+919076999639',
            'password' => 'seeker123',
            'password_confirmation' => 'seeker123',
        ]);

        $regRes->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // Verify no session cookie exceeds the 4096-byte browser cookie limit
        foreach ($regRes->headers->getCookies() as $cookie) {
            if (strpos($cookie->getName(), 'session') !== false) {
                $this->assertLessThan(3500, strlen($cookie->__toString()), 'Registration session cookie exceeds safe browser size');
            }
        }

        // Logout then log back in with uppercase/spaced email
        $this->post('/logout');
        $this->assertGuest();

        $loginRes = $this->post('/login', [
            'identity' => '  NEWSEEKER@altaqwa.test ',
            'password' => 'seeker123',
        ]);

        $loginRes->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $loginRes->assertSessionHas('notify_type', 'login_success');

        foreach ($loginRes->headers->getCookies() as $cookie) {
            if (strpos($cookie->getName(), 'session') !== false) {
                $this->assertLessThan(3500, strlen($cookie->__toString()), 'Login session cookie exceeds safe browser size');
            }
        }
    }
}
