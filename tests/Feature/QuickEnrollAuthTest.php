<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QuickEnrollAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email', 100)->nullable()->unique();
            $table->string('code', 100)->unique();
            $table->string('username', 100)->nullable()->unique();
            $table->string('user_type')->default('student');
            $table->integer('coins_balance')->default(50);
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('amount');
            $table->string('type')->nullable();
            $table->string('action')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function test_quick_signup_with_course_slug_creates_user_with_code_and_redirects_to_checkout()
    {
        $response = $this->postJson('/auth/quick-enroll-auth', [
            'action' => 'signup',
            'name' => 'Syed Asif',
            'email' => 'syedasif7058@gmail.com',
            'phone' => '8788740090',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'course_slug' => 'certificate-in-basic-arabic-reading-noorani-qaida',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $user = User::where('email', 'syedasif7058@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertNotEmpty($user->code);
        $this->assertEquals(50, $user->coins_balance);
        $this->assertEquals('student', $user->user_type);
        $this->assertTrue(Auth::check());
        $this->assertStringContainsString('/enrollments/checkout/certificate-in-basic-arabic-reading-noorani-qaida', $response->json('redirect_url'));
    }

    public function test_quick_signup_duplicate_email_returns_clear_validation_error()
    {
        User::create([
            'name' => 'Existing Student',
            'email' => 'dup@altaqwa.test',
            'username' => 'dupstudent',
            'code' => 'DUP1234',
            'user_type' => 'student',
            'password' => bcrypt('secret123'),
            'coins_balance' => 50,
        ]);

        $response = $this->postJson('/auth/quick-enroll-auth', [
            'action' => 'signup',
            'name' => 'Another User',
            'email' => 'dup@altaqwa.test',
            'phone' => '9876543210',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_quick_signup_rejects_invalid_email_phone_and_mismatched_password()
    {
        $badEmail = $this->postJson('/auth/quick-enroll-auth', [
            'action' => 'signup',
            'name' => 'Test User',
            'email' => 'testing@gmail.yt.he',
            'phone' => '9876543210',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $badEmail->assertStatus(422)->assertJsonValidationErrors(['email']);

        $badPhoneLetters = $this->postJson('/auth/quick-enroll-auth', [
            'action' => 'signup',
            'name' => 'Test User',
            'email' => 'validstudent@gmail.com',
            'phone' => '34567823tghtfv',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $badPhoneLetters->assertStatus(422)->assertJsonValidationErrors(['phone']);

        $badPhoneTooLong = $this->postJson('/auth/quick-enroll-auth', [
            'action' => 'signup',
            'name' => 'Test User',
            'email' => 'validstudent@gmail.com',
            'phone' => '3456782343217898788787',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $badPhoneTooLong->assertStatus(422)->assertJsonValidationErrors(['phone']);

        $badConfirm = $this->postJson('/auth/quick-enroll-auth', [
            'action' => 'signup',
            'name' => 'Test User',
            'email' => 'validstudent@gmail.com',
            'phone' => '+91 98765 43210',
            'password' => 'secret123',
            'password_confirmation' => 'different123',
        ]);
        $badConfirm->assertStatus(422)->assertJsonValidationErrors(['password']);
    }
}
