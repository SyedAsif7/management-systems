<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RomanUrduLocaleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createMinimalSchema();
    }

    public function test_default_locale_is_english_and_shows_en_roman_switcher()
    {
        $res = $this->get('/login');
        $res->assertStatus(200);
        $res->assertSee('data-set-locale="en"', false);
        $res->assertSee('data-set-locale="roman"', false);
        $res->assertSee('window.ALTAQWA_LOCALE = "en"', false);
        $res->assertSee('Sign Up');
        $res->assertSee('Verify Sanad');
        $res->assertDontSee('Shobay');
    }

    public function test_switching_to_roman_urdu_persists_across_pages_and_can_switch_back_to_english()
    {
        // Switch via AJAX JSON endpoint (used by live switcher button)
        $ajaxSwitch = $this->getJson('/locale/roman');
        $ajaxSwitch->assertStatus(200)->assertJson([
            'ok' => true,
            'locale' => 'roman',
        ]);
        $ajaxSwitch->assertPlainCookie('altaqwa_locale', 'roman');

        // Subsequent page loads automatically render Roman Urdu + set JS locale
        $loginRoman = $this->get('/login');
        $loginRoman->assertStatus(200);
        $loginRoman->assertSee('window.ALTAQWA_LOCALE = "roman"', false);
        $loginRoman->assertSee('roman-urdu.js', false);
        $loginRoman->assertSee('Register');
        $loginRoman->assertSee('Sanad Check');

        // Also works via standard redirect GET /locale/roman and /departments
        $this->get('/departments')
            ->assertStatus(200)
            ->assertSee('Shobay')
            ->assertSee('window.ALTAQWA_LOCALE = "roman"', false);

        // Switch back to English default
        $backRes = $this->from('/login')->get('/locale/en');
        $backRes->assertRedirect('/login');
        $backRes->assertPlainCookie('altaqwa_locale', 'en');

        $loginEn = $this->get('/login');
        $loginEn->assertStatus(200);
        $loginEn->assertSee('window.ALTAQWA_LOCALE = "en"', false);
        $loginEn->assertSee('Sign Up');
        $loginEn->assertDontSee('Sanad Check');
    }

    public function test_unsupported_locale_returns_404()
    {
        $this->get('/locale/fr')->assertStatus(404);
    }

    protected function createMinimalSchema(): void
    {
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

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('department')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }
}
