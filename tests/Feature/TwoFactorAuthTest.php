<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\EmailOtp;
use App\Services\TwoFactorService;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TwoFactorAuthTest extends TestCase
{
    protected $admin;
    protected $teacher;
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        Config::set('mail.host', 'localhost');
        DB::purge('mysql');
        DB::purge('sqlite');

        Mail::fake();
        $this->createSchema();

        $this->admin = User::forceCreate([
            'name' => 'AL-Taqwa Admin',
            'email' => 'admin@altaqwa.test',
            'username' => 'admin2fa',
            'user_type' => 'super_admin',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Ustadh Ahmed',
            'email' => 'ahmed@altaqwa.test',
            'username' => 'ahmed2fa',
            'user_type' => 'teacher',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $this->student = User::forceCreate([
            'name' => 'Student Omar',
            'email' => 'omar@altaqwa.test',
            'username' => 'omarstudent',
            'user_type' => 'student',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);
    }

    public function test_teacher_can_enable_authenticator_2fa_and_verify_login_with_totp_recovery_and_trusted_device()
    {
        // Step 1: Prepare TOTP secret while signed in
        $prep = $this->actingAs($this->teacher)->postJson(route('my_account.2fa.auth_prepare'));
        $prep->assertStatus(200)->assertJson(['success' => true]);
        $secret = $prep->json('secret');
        $this->assertNotEmpty($secret);

        // Step 2: Confirm with live TOTP code
        $validCode = TwoFactorService::getTotpCode($secret);
        $confirm = $this->actingAs($this->teacher)->post(route('my_account.2fa.auth_confirm'), [
            'totp_code' => $validCode,
        ]);
        $confirm->assertRedirect(route('my_account', ['tab' => 'security']));
        $confirm->assertSessionHas('2fa_recovery_codes');

        $this->teacher->refresh();
        $this->assertTrue((bool) $this->teacher->two_factor_enabled);
        $this->assertSame('authenticator', $this->teacher->two_factor_method);

        $recoveryCodes = TwoFactorService::getRecoveryCodes($this->teacher);
        $this->assertCount(8, $recoveryCodes);

        // Logout teacher
        $this->post('/logout');
        $this->assertGuest();

        // Step 3: Password login intercepts and sends to 2FA challenge instead of dashboard
        $loginRes = $this->post('/login', [
            'identity' => 'ahmed2fa',
            'password' => 'secret123',
        ]);
        $loginRes->assertRedirect(route('2fa.challenge'));
        $this->assertGuest();

        // Step 4: Invalid 2FA code fails
        $badVerify = $this->post(route('2fa.verify'), ['code' => '000000']);
        $badVerify->assertRedirect();
        $badVerify->assertSessionHasErrors('code');
        $this->assertGuest();

        // Step 5: Valid TOTP code with trust_device=1 succeeds & sets trusted cookie
        $goodVerify = $this->post(route('2fa.verify'), [
            'code' => TwoFactorService::getTotpCode($secret),
            'trust_device' => '1',
        ]);
        $goodVerify->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->teacher);

        $trustedCookie = collect($goodVerify->headers->getCookies())
            ->first(function ($c) {
                return $c->getName() === TwoFactorService::TRUSTED_COOKIE_PREFIX . $this->teacher->id;
            });
        $this->assertNotNull($trustedCookie);

        // Step 6: Re-login WITH trusted-device cookie bypasses 2FA challenge
        $this->post('/logout');
        $trustedLogin = $this->withUnencryptedCookie($trustedCookie->getName(), $trustedCookie->getValue())
            ->post('/login', [
                'identity' => 'ahmed2fa',
                'password' => 'secret123',
            ]);
        $trustedLogin->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->teacher);

        // Step 7: Re-login WITHOUT trusted cookie can use a single-use backup recovery code
        $this->post('/logout');
        $this->withUnencryptedCookie($trustedCookie->getName(), '')
            ->post('/login', [
                'identity' => 'ahmed2fa',
                'password' => 'secret123',
            ])->assertRedirect(route('2fa.challenge'));

        $firstRecovery = $recoveryCodes[0];
        $recVerify = $this->post(route('2fa.verify'), ['recovery_code' => $firstRecovery]);
        $recVerify->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->teacher);
        $this->assertCount(7, TwoFactorService::getRecoveryCodes($this->teacher->fresh()));
        $this->assertFalse(TwoFactorService::consumeRecoveryCode($this->teacher->fresh(), $firstRecovery));
    }

    public function test_admin_can_enable_email_2fa_and_verify_login_via_email_otp()
    {
        $send = $this->actingAs($this->admin)->postJson(route('my_account.2fa.email_send'));
        $send->assertStatus(200)->assertJson(['success' => true]);

        $otp = EmailOtp::where('email', $this->admin->email)
            ->where('purpose', 'two_factor')
            ->latest('id')
            ->firstOrFail();

        $enable = $this->actingAs($this->admin)->post(route('my_account.2fa.email_enable'), [
            'email_2fa_code' => $otp->otp_code,
        ]);
        $enable->assertRedirect(route('my_account', ['tab' => 'security']));

        $this->admin->refresh();
        $this->assertTrue((bool) $this->admin->two_factor_enabled);
        $this->assertSame('email', $this->admin->two_factor_method);

        $this->post('/logout');
        $this->assertGuest();

        $loginRes = $this->post('/login', [
            'identity' => 'admin2fa',
            'password' => 'secret123',
        ]);
        $loginRes->assertRedirect(route('2fa.challenge'));
        $this->assertGuest();

        $challengeOtp = EmailOtp::where('email', $this->admin->email)
            ->where('purpose', 'two_factor')
            ->where('is_used', false)
            ->latest('id')
            ->firstOrFail();

        $verify = $this->post(route('2fa.verify'), [
            'code' => $challengeOtp->otp_code,
        ]);
        $verify->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_students_are_excluded_from_2fa_and_passwordless_otp_cannot_bypass_authenticator_2fa()
    {
        // Students cannot access 2FA setup endpoints
        $this->actingAs($this->student)
            ->postJson(route('my_account.2fa.auth_prepare'))
            ->assertStatus(403);

        // Even if Admin globally enforces staff 2FA, students still log in directly
        TwoFactorService::setStaff2faEnforced(true);
        $studentLogin = $this->post('/login', [
            'identity' => 'omarstudent',
            'password' => 'secret123',
        ]);
        $studentLogin->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->student);
        $this->post('/logout');

        // Enable authenticator 2FA on teacher and verify passwordless OTP login still demands TOTP
        $secret = TwoFactorService::generateSecret();
        TwoFactorService::enableAuthenticator($this->teacher, $secret);

        $this->postJson(route('otp.send'), [
            'email' => $this->teacher->email,
            'purpose' => 'login',
        ])->assertStatus(200);

        $loginOtp = EmailOtp::where('email', $this->teacher->email)
            ->where('purpose', 'login')
            ->latest('id')
            ->firstOrFail();

        $otpVerify = $this->postJson(route('otp.verify_login'), [
            'email' => $this->teacher->email,
            'otp' => $loginOtp->otp_code,
        ]);
        $otpVerify->assertStatus(200)->assertJson([
            'success' => true,
            'requires_2fa' => true,
            'redirect_url' => route('2fa.challenge'),
        ]);
        $this->assertGuest();
    }

    public function test_enforced_staff_2fa_requires_onboarding_blocks_self_disable_and_allows_admin_reset()
    {
        // Admin turns on mandatory staff 2FA policy, then logs out so teacher can sign in cleanly
        $this->actingAs($this->admin)
            ->post(route('admin.2fa.policy'), ['enforce_staff_2fa' => '1'])
            ->assertRedirect();
        $this->assertTrue(TwoFactorService::isStaff2faEnforced());
        $this->post('/logout');
        $this->assertGuest();

        // Teacher without 2FA logging in gets routed to /two-factor-setup instead of /dashboard
        $login = $this->post('/login', [
            'identity' => 'ahmed2fa',
            'password' => 'secret123',
        ]);
        $login->assertRedirect(route('2fa.setup'));
        $this->assertGuest();

        $setupPage = $this->get(route('2fa.setup'));
        $setupPage->assertStatus(200);
        $setupPage->assertSee('Protect Your Faculty Account');

        $secret = session('2fa:setup_secret');
        $this->assertNotEmpty($secret);

        $complete = $this->post(route('2fa.setup.store'), [
            'method' => 'authenticator',
            'code' => TwoFactorService::getTotpCode($secret),
        ]);
        $complete->assertRedirect(route('my_account', ['tab' => 'security']));
        $this->assertAuthenticatedAs($this->teacher);
        $this->assertTrue((bool) $this->teacher->fresh()->two_factor_enabled);

        // Self-disable is blocked while policy is enforced
        $disableAttempt = $this->actingAs($this->teacher)->post(route('my_account.2fa.disable'), [
            'two_factor_password' => 'secret123',
        ]);
        $disableAttempt->assertSessionHasErrors('two_factor_password');
        $this->assertTrue((bool) $this->teacher->fresh()->two_factor_enabled);

        // Admin can reset lost 2FA for teacher
        $reset = $this->actingAs($this->admin)->post(route('users.2fa_reset', Qs::hash($this->teacher->id)));
        $reset->assertRedirect();
        $this->assertFalse((bool) $this->teacher->fresh()->two_factor_enabled);
    }

    protected function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('user_type')->default('student');
            $table->string('password');
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('two_factor_enabled')->default(false);
            $table->string('two_factor_method', 32)->nullable();
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->integer('coins_balance')->default(0);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('email_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('otp_code', 6);
            $table->string('purpose', 32);
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->tinyInteger('attempts')->default(0);
            $table->boolean('is_used')->default(false)->index();
            $table->timestamp('expires_at')->index();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['type' => 'system_name', 'description' => 'AL-TAQWA Institute'],
            ['type' => 'current_session', 'description' => '2026-2027'],
        ]);
    }
}
