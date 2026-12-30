<?php

namespace Tests\Feature;

use App\Models\CoinTransaction;
use App\Models\Enrollment;
use App\Models\LiveSession;
use App\Models\MyClass;
use App\Models\Section;
use App\Services\CoinService;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LiveClassCoinsRuleTest extends TestCase
{
    protected $admin;
    protected $teacher;
    protected $student;
    protected $course;
    protected $section;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->admin = User::forceCreate([
            'name' => 'Institute Admin',
            'email' => 'admin@altaqwa.test',
            'username' => 'admincoins',
            'user_type' => 'super_admin',
            'password' => Hash::make('secret'),
            'coins_balance' => 0,
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Ustadh Tariq',
            'email' => 'tariq@altaqwa.test',
            'username' => 'ustadhtariq',
            'user_type' => 'teacher',
            'password' => Hash::make('secret'),
            'coins_balance' => 0,
        ]);

        $this->student = User::forceCreate([
            'name' => 'Bilal Ahmad',
            'email' => 'bilal@altaqwa.test',
            'username' => 'bilalstudent',
            'user_type' => 'student',
            'password' => Hash::make('secret123'),
            'coins_balance' => 0,
            'is_active' => true,
        ]);

        $this->course = MyClass::forceCreate([
            'name' => 'Quranic Tajweed',
            'slug' => 'quranic-tajweed',
            'is_published' => true,
        ]);

        $this->section = Section::forceCreate([
            'name' => 'Tajweed Cohort A',
            'my_class_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'live_room_id' => 'altaqwa-tajweed-a',
        ]);

        Enrollment::forceCreate([
            'student_id' => $this->student->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->section->id,
            'status' => 'active',
        ]);
    }

    public function test_task_rules_defaults_award_2_for_live_class_0_for_login_and_keep_milestones()
    {
        $rules = CoinService::getTaskRules();

        $this->assertSame(0, $rules['task_coin_daily_streak']);
        $this->assertSame(2, $rules['task_coin_student_halqa']);
        $this->assertSame(50, $rules['task_coin_hifz_milestone']);
        $this->assertSame(10, $rules['task_coin_zikr_century']);
        $this->assertSame(100, $rules['task_coin_exam_excellence']);
        $this->assertSame(50, $rules['task_coin_volunteer_task']);

        // Submitting admin task settings keeps login reward disabled at 0
        $res = $this->actingAs($this->admin)->post(route('coins.admin_settings'), [
            'task_coin_daily_streak' => 99,
            'task_coin_student_halqa' => 2,
            'task_coin_hifz_milestone' => 50,
            'task_coin_zikr_century' => 10,
            'task_coin_exam_excellence' => 100,
            'task_coin_volunteer_task' => 50,
        ]);
        $res->assertRedirect();

        $updated = CoinService::getTaskRules();
        $this->assertSame(0, $updated['task_coin_daily_streak']);
        $this->assertSame(2, $updated['task_coin_student_halqa']);
    }

    public function test_student_earns_2_coins_once_per_live_class_join_and_smart_join()
    {
        $liveOne = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Tajweed Session 1',
            'session_date' => Carbon::today(),
            'start_time' => '7:00 PM',
            'duration_minutes' => 60,
            'live_room_id' => 'altaqwa-tajweed-a',
            'status' => 'live',
        ]);

        // Speculative browser prefetch does not consume the one-time coin award early
        $prefetch = $this->actingAs($this->student)
            ->withHeaders(['Sec-Purpose' => 'prefetch'])
            ->get('/live_sessions/join/' . $liveOne->id);
        $prefetch->assertStatus(200);
        $prefetch->assertDontSee('+2 Taqwa Coins Earned');
        $this->assertSame(0, (int) $this->student->fresh()->coins_balance);

        // First real join awards +2 coins (clear persisted test header first)
        $firstJoin = $this->actingAs($this->student)
            ->withHeaders(['Sec-Purpose' => ''])
            ->get('/live_sessions/join/' . $liveOne->id);
        $firstJoin->assertStatus(200);
        $firstJoin->assertSee('+2 Taqwa Coins Earned');
        $this->assertSame(2, (int) $this->student->fresh()->coins_balance);

        // Repeat join on same live session (or via smartJoin) does NOT award again
        $repeatJoin = $this->actingAs($this->student)->get('/live_sessions/join/' . $liveOne->id);
        $repeatJoin->assertStatus(200);
        $repeatJoin->assertDontSee('+2 Taqwa Coins Earned');

        $repeatSmart = $this->actingAs($this->student)->get(route('live_sessions.smart_join', 'altaqwa-tajweed-a'));
        $repeatSmart->assertStatus(200);
        $this->assertSame(2, (int) $this->student->fresh()->coins_balance);
        $this->assertSame(1, CoinTransaction::where('user_id', $this->student->id)->count());

        // Teacher joining does not earn student attendance coins
        $this->actingAs($this->teacher)->get('/live_sessions/join/' . $liveOne->id)->assertStatus(200);
        $this->assertSame(0, (int) $this->teacher->fresh()->coins_balance);

        // Joining a second distinct live class via smartJoin awards +2 more coins
        $sectionTwo = Section::forceCreate([
            'name' => 'Tajweed Cohort B',
            'my_class_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'live_room_id' => 'altaqwa-tajweed-b',
        ]);

        LiveSession::create([
            'section_id' => $sectionTwo->id,
            'title' => 'Tajweed Session 2',
            'session_date' => Carbon::today(),
            'start_time' => '8:00 PM',
            'duration_minutes' => 60,
            'live_room_id' => 'altaqwa-tajweed-b',
            'status' => 'live',
        ]);

        $secondJoin = $this->actingAs($this->student)->get(route('live_sessions.smart_join', 'altaqwa-tajweed-b'));
        $secondJoin->assertStatus(200);
        $secondJoin->assertSee('+2 Taqwa Coins Earned');
        $this->assertSame(4, (int) $this->student->fresh()->coins_balance);
        $this->assertSame(2, CoinTransaction::where('user_id', $this->student->id)->count());
    }

    public function test_login_awards_zero_coins()
    {
        $this->student->forceFill(['coins_balance' => 10])->save();

        $res = $this->post('/login', [
            'identity' => 'bilal@altaqwa.test',
            'password' => 'secret123',
        ]);

        $res->assertRedirect();
        $this->assertAuthenticatedAs($this->student);
        $this->assertSame(10, (int) $this->student->fresh()->coins_balance);
        $this->assertSame(0, CoinTransaction::where('user_id', $this->student->id)->count());
    }

    public function test_leaderboard_shows_live_class_2_coins_and_hides_daily_login_streak()
    {
        $res = $this->get('/leaderboard');

        $res->assertStatus(200);
        $res->assertSee('Live Class Attendance');
        $res->assertSee('+2 Coins / Live Class');
        $res->assertSee('+50 Coins / Milestone');
        $res->assertSee('+10 Coins / 100 Counts');
        $res->assertDontSee('Daily Login Streak');
        $res->assertDontSee('+5 Coins / Day');
        $res->assertDontSee('+15 Coins / Live Halqa');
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
            $table->integer('coins_balance')->default(0);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('amount');
            $table->string('type');
            $table->string('source');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->string('live_room_id')->nullable();
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('section_id');
            $table->string('title');
            $table->date('session_date');
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->unsignedInteger('duration_minutes')->nullable()->default(60);
            $table->string('teacher_name')->nullable();
            $table->string('live_room_id')->nullable();
            $table->string('meeting_url')->nullable();
            $table->string('recording_url')->nullable();
            $table->timestamp('recording_uploaded_at')->nullable();
            $table->string('notes_pdf_url')->nullable();
            $table->json('teacher_notes')->nullable();
            $table->boolean('notes_enabled')->default(false);
            $table->string('test_title')->nullable();
            $table->unsignedInteger('test_duration_minutes')->nullable()->default(10);
            $table->json('test_questions')->nullable();
            $table->boolean('test_enabled')->default(false);
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });

        Schema::create('student_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('my_class_id')->nullable();
            $table->unsignedInteger('section_id')->nullable();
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
