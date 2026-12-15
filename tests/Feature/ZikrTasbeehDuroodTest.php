<?php

namespace Tests\Feature;

use App\Models\ZikrLog;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ZikrTasbeehDuroodTest extends TestCase
{
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->student = User::forceCreate([
            'name' => 'Talib Student',
            'email' => 'talib@altaqwa.test',
            'username' => 'talibzikr',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'coins_balance' => 0,
        ]);
    }

    public function test_tasbeeh_and_durood_participation_view_renders_zero_defaults_and_ui_elements()
    {
        $res = $this->actingAs($this->student)->get('/zikr-durood');

        $res->assertStatus(200);
        $res->assertSee('Tasbeeh');
        $res->assertSee('Durood Participation');
        $res->assertSee('SubhanAllah');
        $res->assertSee('Alhamdulillah');
        $res->assertSee('Allahu Akbar');
        $res->assertSee('Astaghfirullah');
        $res->assertSee('Durood Shareef');
        $res->assertSee('صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ', false);
        $res->assertDontSee('اللَّهُمَّ صَلِّ عَلَىٰ مُحَمَّدٍ', false);
        $res->assertSee('COUNT');
        $res->assertSee('No limit');
        $res->assertSee('Reset');
        $res->assertSee('Total today and before:');
        $res->assertSee('Durood Shareef recited today');
        $res->assertSee('How many Durood Shareef did you recite today?');
        $res->assertSee('THIS MONTH');
        $res->assertSee('ALL TIME');
    }

    public function test_submitting_tasbeeh_and_durood_counts_updates_today_month_all_time_and_tasbeeh_total()
    {
        $r1 = $this->actingAs($this->student)->postJson('/zikr-durood/submit', [
            'zikr_type' => 'subhanallah',
            'count' => 33,
        ]);

        $r1->assertStatus(200)
            ->assertJson([
                'success' => true,
                'added' => 33,
                'tasbeeh_all_time' => 33,
                'durood_today' => 0,
                'durood_month' => 0,
                'durood_all_time' => 0,
            ]);

        $r2 = $this->actingAs($this->student)->postJson('/zikr-durood/submit', [
            'zikr_type' => 'durood_sharif',
            'count' => 5000,
        ]);

        $r2->assertStatus(200)
            ->assertJson([
                'success' => true,
                'added' => 5000,
                'tasbeeh_all_time' => 5033,
                'durood_today' => 5000,
                'durood_month' => 5000,
                'durood_all_time' => 5000,
            ]);

        $this->assertEquals(2, ZikrLog::where('user_id', $this->student->id)->count());
    }

    public function test_durood_counters_format_to_k_at_thousand_and_l_at_lakh()
    {
        ZikrLog::create([
            'user_id' => $this->student->id,
            'zikr_type' => 'durood_sharif',
            'count' => 99460,
        ]);

        $resK = $this->actingAs($this->student)->get('/zikr-durood?tab=durood');
        $resK->assertStatus(200);
        $resK->assertSee('>99.4K<', false);

        ZikrLog::create([
            'user_id' => $this->student->id,
            'zikr_type' => 'durood_sharif',
            'count' => 540,
        ]);

        $resL = $this->actingAs($this->student)->get('/zikr-durood?tab=durood');
        $resL->assertStatus(200);
        $resL->assertSee('>1L<', false);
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
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('zikr_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('zikr_type');
            $table->integer('count')->default(1);
            $table->string('ip_address')->nullable();
            $table->string('session_id')->nullable();
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('amount');
            $table->string('source');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }
}
