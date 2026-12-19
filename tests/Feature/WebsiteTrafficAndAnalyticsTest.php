<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\SiteVisit;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WebsiteTrafficAndAnalyticsTest extends TestCase
{
    protected $admin;
    protected $student;
    protected $teacher;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->admin = User::forceCreate([
            'name' => 'Admin User',
            'email' => 'admin@altaqwa.test',
            'code' => 'ADM1',
            'username' => 'admin_test',
            'user_type' => 'admin',
            'password' => Hash::make('secret123'),
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Teacher User',
            'email' => 'teacher@altaqwa.test',
            'code' => 'TCH1',
            'username' => 'teacher_test',
            'user_type' => 'teacher',
            'password' => Hash::make('secret123'),
        ]);

        $this->student = User::forceCreate([
            'name' => 'Student User',
            'email' => 'student@altaqwa.test',
            'code' => 'STU1',
            'username' => 'student_test',
            'user_type' => 'student',
            'password' => Hash::make('secret123'),
        ]);

        Qs::clearSettingsCache();
        Qs::clearTableCache();
    }

    protected function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('code')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('user_type')->default('student');
            $table->string('password');
            $table->string('photo')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone2')->nullable();
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
            $table->string('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('coins_balance')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('site_visits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('visit_date')->index();
            $table->string('path', 255)->index();
            $table->string('visitor_hash', 64)->index();
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->string('user_role', 20)->default('guest')->index();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->string('browser', 40)->nullable();
            $table->string('referer_host', 120)->default('direct')->index();
            $table->string('country_code', 8)->nullable()->index();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function test_human_visits_are_tracked_while_bots_and_admin_traffic_paths_are_excluded()
    {
        // Guest mobile Chrome visit from Google Search + Vercel country header
        $res1 = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Chrome/120.0.0.0 Safari/604.1',
            'Referer' => 'https://www.google.co.in/search?q=al+taqwa+institute',
            'x-vercel-ip-country' => 'IN',
        ])->get('/privacy-policy');
        $res1->assertStatus(200);

        // Same guest visiting another page on the same day -> 2nd view, same unique visitor_hash
        $res2 = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Chrome/120.0.0.0 Safari/604.1',
            'Referer' => 'https://www.altaqwauniversity.com/privacy-policy',
            'x-vercel-ip-country' => 'IN',
        ])->get('/terms-of-use');
        $res2->assertStatus(200);

        // Bot request should be ignored
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
        ])->get('/privacy-policy')->assertStatus(200);

        // AJAX poll should be ignored even for logged-in learners
        $this->actingAs($this->student)->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36',
            'X-Requested-With' => 'XMLHttpRequest',
        ])->get('/notifications/poll')->assertStatus(200);

        $this->assertEquals(2, SiteVisit::count());
        $this->assertEquals(1, SiteVisit::distinct('visitor_hash')->count('visitor_hash'));

        $first = SiteVisit::orderBy('id')->first();
        $this->assertEquals('/privacy-policy', $first->path);
        $this->assertEquals('guest', $first->user_role);
        $this->assertEquals('mobile', $first->device_type);
        $this->assertEquals('Chrome', $first->browser);
        $this->assertEquals('google.com', $first->referer_host);
        $this->assertEquals('IN', $first->country_code);
    }

    public function test_non_admin_users_cannot_access_traffic_dashboard_or_ga_settings()
    {
        $this->actingAs($this->student)
            ->get(route('admin.traffic.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($this->teacher)
            ->post(route('admin.traffic.ga_settings'), ['ga4_measurement_id' => 'G-TEST123456'])
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_view_traffic_dashboard_and_configure_google_analytics_4()
    {
        SiteVisit::create([
            'visit_date' => now()->toDateString(),
            'path' => '/courses',
            'visitor_hash' => 'hash_guest_1',
            'user_id' => null,
            'user_role' => 'guest',
            'device_type' => 'mobile',
            'browser' => 'Chrome',
            'referer_host' => 'whatsapp.com',
            'country_code' => 'IN',
            'created_at' => now(),
        ]);

        SiteVisit::create([
            'visit_date' => now()->toDateString(),
            'path' => '/courses',
            'visitor_hash' => 'hash_student_1',
            'user_id' => $this->student->id,
            'user_role' => 'student',
            'device_type' => 'desktop',
            'browser' => 'Edge',
            'referer_host' => 'direct',
            'country_code' => 'AE',
            'created_at' => now(),
        ]);

        // Invalid GA4 ID rejected
        $badRes = $this->actingAs($this->admin)
            ->post(route('admin.traffic.ga_settings'), ['ga4_measurement_id' => 'BAD-123']);
        $badRes->assertSessionHasErrors('ga4_measurement_id');

        // Valid lowercase GA4 ID normalized & saved
        $okRes = $this->actingAs($this->admin)
            ->post(route('admin.traffic.ga_settings'), ['ga4_measurement_id' => 'g-taqwa12345']);
        $okRes->assertRedirect(route('admin.traffic.index'));
        $okRes->assertSessionHas('flash_success');
        $this->assertEquals('G-TAQWA12345', Qs::getSetting('ga4_measurement_id'));

        // Public page now embeds GA4 gtag snippet automatically and records visit
        $publicPage = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36',
        ])->get('/privacy-policy');
        $publicPage->assertStatus(200);
        $publicPage->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TAQWA12345', false);
        $this->assertEquals(3, SiteVisit::count());

        // Admin Traffic Dashboard renders stats cleanly (and does NOT record /admin/traffic as a visit)
        $dash = $this->actingAs($this->admin)->get(route('admin.traffic.index', ['range' => '7d']));
        $dash->assertStatus(200);
        $dash->assertSee('Website Traffic &amp; Visitor Insights', false);
        $dash->assertSee('/courses');
        $dash->assertSee('whatsapp.com');
        $dash->assertSee('G-TAQWA12345');
        $this->assertEquals(3, SiteVisit::count());
    }
}
