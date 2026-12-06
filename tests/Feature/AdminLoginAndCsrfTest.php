<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminLoginAndCsrfTest extends TestCase
{
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->admin = User::forceCreate([
            'name' => 'AL-Taqwa Admin',
            'email' => 'admin@admin.com',
            'username' => 'admin',
            'user_type' => 'admin',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ]);
    }

    public function test_login_page_prevents_caching_and_recovers_gracefully_from_stale_csrf()
    {
        $page = $this->get('/login');
        $page->assertStatus(200);
        $this->assertStringContainsString('no-store', (string) $page->headers->get('Cache-Control'));

        // Simulate real browser POST with stale CSRF token
        $this->app->instance('env', 'production');
        $stale = $this->withMiddleware(VerifyCsrfToken::class)->post('/login', [
            '_token' => 'stale_expired_token_value',
            'identity' => 'admin',
            'password' => 'admin123',
        ]);

        $stale->assertRedirect(route('login'));
        $stale->assertSessionHas('flash_danger', 'Your session expired. Please sign in again.');
    }

    public function test_admin_can_login_with_username_or_email_and_open_dashboard()
    {
        $res1 = $this->post('/login', [
            'identity' => 'admin',
            'password' => 'admin123',
        ]);
        $res1->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);

        $this->post('/logout');
        $this->assertGuest();

        $res2 = $this->post('/login', [
            'identity' => 'admin@admin.com',
            'password' => 'admin123',
        ]);
        $res2->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    protected function createSchema()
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
            $table->integer('coins_balance')->default(0);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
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
