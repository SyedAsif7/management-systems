<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\LiveClassTestAttempt;
use App\Models\LiveSession;
use App\Models\MyClass;
use App\Models\Section;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LiveClassesAndTestTest extends TestCase
{
    protected $teacher;
    protected $studentEnrolled;
    protected $studentNew;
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

        $this->teacher = User::forceCreate([
            'name' => 'Mufti Salman',
            'email' => 'salman@altaqwa.test',
            'username' => 'muftisalman',
            'user_type' => 'teacher',
            'password' => Hash::make('secret'),
        ]);

        $this->studentEnrolled = User::forceCreate([
            'name' => 'Amina Binte Khalid',
            'email' => 'amina@altaqwa.test',
            'username' => 'aminastudent',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
        ]);

        $this->studentNew = User::forceCreate([
            'name' => 'Zaid New',
            'email' => 'zaidnew@altaqwa.test',
            'username' => 'zaidnew',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
        ]);

        $this->course = MyClass::forceCreate([
            'name' => 'Tafseer-e-Quran',
            'slug' => 'tafseer-e-quran',
            'is_published' => true,
        ]);

        $this->section = Section::forceCreate([
            'name' => 'Tafseer Batch',
            'my_class_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'live_room_id' => 'altaqwa-tafseer-batch',
        ]);

        Enrollment::forceCreate([
            'student_id' => $this->studentEnrolled->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->section->id,
            'status' => 'active',
        ]);
    }

    public function test_new_student_sees_sample_demo_cards_across_live_upcoming_and_completed_tabs()
    {
        $res = $this->actingAs($this->studentNew)->get('/live_sessions');

        $res->assertStatus(200);
        $res->assertSee('Live Classes');
        $res->assertSee('Tajweed Practice');
        $res->assertSee('Ustaad Abdullah · Tajweed Batch');
        $res->assertSee('Class is in progress');
        $res->assertSee('Join Class');
        $res->assertSee('Islamic Basics Class');
        $res->assertSee('Join button activates when the class goes live');
        $res->assertSee('Remind me');
        $res->assertSee('TEACHER NOTES');
        $res->assertSee('Surah Al-Baqarah — Class Summary');
        $res->assertSee('Ayat al-Kursi — Key Points');
        $res->assertSee('Qalqalah Rules');
        $res->assertSee('Class Test');
        $res->assertSee('5 questions · 10 min');
        $res->assertSee('Start Test');
        $res->assertSee('Sample classes (demo) · Teacher notes and class tests appear here when enabled by the teacher');
        $res->assertDontSee('Class chal rahi hai');
        $res->assertDontSee('Class shuru hone par yahan Join aayega');
        $res->assertDontSee('class ke baad notes aur test yahin dikhte hain');
    }

    public function test_enrolled_student_sees_real_sessions_grouped_by_tab_status()
    {
        LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Live Tajweed Workshop',
            'teacher_name' => 'Ustaad Abdullah',
            'session_date' => Carbon::today(),
            'start_time' => '8:00 PM',
            'duration_minutes' => 60,
            'status' => 'live',
        ]);

        LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Upcoming Surah Baqarah Class',
            'session_date' => Carbon::tomorrow(),
            'start_time' => '6:00 PM',
            'duration_minutes' => 45,
            'status' => 'scheduled',
        ]);

        $completed = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Tafseer Session Completed',
            'session_date' => Carbon::yesterday(),
            'start_time' => '7:30 PM',
            'duration_minutes' => 60,
            'status' => 'completed',
            'notes_pdf_url' => 'https://example.com/tafseer-notes.pdf',
            'notes_enabled' => true,
            'test_enabled' => true,
        ]);

        $completedPlain = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Session Without Notes Or Test',
            'session_date' => Carbon::yesterday(),
            'start_time' => '5:00 PM',
            'duration_minutes' => 60,
            'status' => 'completed',
        ]);

        $res = $this->actingAs($this->studentEnrolled)->get('/live_sessions?tab=completed');

        $res->assertStatus(200);
        $res->assertSee('Live Tajweed Workshop');
        $res->assertSee('Upcoming Surah Baqarah Class');
        $res->assertSee('Tafseer Session Completed');
        $res->assertSee('Session Without Notes Or Test');
        $res->assertSee(route('live_sessions.test', 'session-' . $completed->id), false);
        $res->assertDontSee(route('live_sessions.test', 'session-' . $completedPlain->id), false);

        // Verify upcoming class cannot be joined by student until status becomes 'live'
        $upcomingSession = LiveSession::where('title', 'Upcoming Surah Baqarah Class')->firstOrFail();
        $blockedJoin = $this->actingAs($this->studentEnrolled)->get('/live_sessions/join/' . $upcomingSession->id);
        $blockedJoin->assertRedirect();

        // Verify unenabled test cannot be opened by student directly
        $blockedTest = $this->actingAs($this->studentEnrolled)->get('/live_sessions/test/session-' . $completedPlain->id);
        $blockedTest->assertRedirect();
    }

    public function test_class_test_screen_renders_and_grades_submission_accurately()
    {
        $page = $this->actingAs($this->studentNew)->get('/live_sessions/test/tafseer-e-quran');

        $page->assertStatus(200);
        $page->assertSee('Class Test');
        $page->assertSee('Tafseer-e-Quran · Tafseer Batch');
        $page->assertSee('Question 1 of 5');
        $page->assertSee('10:00');
        $page->assertSee('Surah Al-Baqarah is which surah of the Qur’an?');
        $page->assertSee('Leave the test now? Your answers will not be saved.');
        $page->assertSee('Go Back');
        $page->assertSee('Leave Test');

        $submit = $this->actingAs($this->studentNew)->postJson('/live_sessions/test/tafseer-e-quran/submit', [
            'answers' => [0 => 1, 1 => 1, 2 => 2, 3 => 1, 4 => 1],
        ]);

        $submit->assertStatus(200)
            ->assertJson([
                'success' => true,
                'score' => 5,
                'total' => 5,
                'percentage' => 100,
            ]);

        $this->assertEquals(1, LiveClassTestAttempt::where('user_id', $this->studentNew->id)->count());
    }

    public function test_teacher_can_toggle_session_status_and_attach_notes_while_student_is_blocked()
    {
        $session = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Fiqh Live Halqa',
            'session_date' => Carbon::tomorrow(),
            'start_time' => '5:00 PM',
            'status' => 'scheduled',
        ]);

        $studentPatch = $this->actingAs($this->studentEnrolled)->patch('/live_sessions/' . $session->id . '/status', [
            'status' => 'live',
        ]);
        $studentPatch->assertRedirect();
        $this->assertEquals('scheduled', $session->fresh()->status);

        $teacherPatch = $this->actingAs($this->teacher)->patch('/live_sessions/' . $session->id . '/status', [
            'status' => 'live',
        ]);
        $teacherPatch->assertRedirect(route('live_sessions.index', ['tab' => 'live']));
        $this->assertEquals('live', $session->fresh()->status);

        $teacherNotes = $this->actingAs($this->teacher)->put('/live_sessions/recording/' . $session->id, [
            'note_title' => 'Fiqh Notes Summary',
            'note_content' => 'Important Fiqh rules from class.',
        ]);
        $teacherNotes->assertRedirect(route('live_sessions.index', ['tab' => 'completed']));
        $fresh = $session->fresh();
        $this->assertEquals('completed', $fresh->status);
        $this->assertTrue((bool) $fresh->notes_enabled);
        $this->assertFalse((bool) $fresh->test_enabled);
        $this->assertNotEmpty($fresh->teacher_notes);
        $this->assertEquals('Fiqh Notes Summary', $fresh->teacher_notes[0]['title']);

        // When teacher hides Notes and enables Class Test, student view reflects toggles
        $this->actingAs($this->teacher)->patch('/live_sessions/' . $session->id . '/toggles', [
            'notes_enabled' => 0,
            'test_enabled' => 1,
        ])->assertRedirect(route('live_sessions.index', ['tab' => 'completed']));

        $studentAfterToggle = $this->actingAs($this->studentEnrolled)->get('/live_sessions?tab=completed');
        $studentAfterToggle->assertStatus(200);
        $studentAfterToggle->assertDontSee('Fiqh Notes Summary');
        $studentAfterToggle->assertSee(route('live_sessions.test', 'session-' . $session->id), false);
    }

    public function test_teacher_can_create_completed_session_with_youtube_recording_url()
    {
        $youtubeUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

        $createRes = $this->actingAs($this->teacher)->post('/live_sessions', [
            'section_id' => $this->section->id,
            'title' => 'Tafseer Recorded Lecture 1',
            'session_date' => Carbon::today()->toDateString(),
            'start_time' => '7:00 PM',
            'duration_minutes' => 45,
            'status' => 'completed',
            'recording_url' => $youtubeUrl,
        ]);

        $createRes->assertRedirect(route('live_sessions.index', ['tab' => 'completed']));

        $session = LiveSession::where('title', 'Tafseer Recorded Lecture 1')->firstOrFail();
        $this->assertEquals($youtubeUrl, $session->recording_url);

        $studentView = $this->actingAs($this->studentEnrolled)->get('/live_sessions?tab=completed');
        $studentView->assertStatus(200);
        $studentView->assertSee('Tafseer Recorded Lecture 1');
        $studentView->assertSee('Class Recording Replay');
        $studentView->assertSee($youtubeUrl, false);
    }

    public function test_recordings_expire_and_delete_from_db_and_r2_after_15_days()
    {
        $r2Mock = \Mockery::mock(\App\Services\R2StorageService::class)->makePartial();
        $r2Mock->shouldReceive('isConfigured')->andReturn(true);
        $r2Mock->shouldReceive('extractKeyFromStoredPath')
            ->with('r2:recordings/expired-class.mp4')
            ->andReturn('recordings/expired-class.mp4');
        $r2Mock->shouldReceive('deleteObject')
            ->once()
            ->with('recordings/expired-class.mp4')
            ->andReturn(true);
        $this->app->instance(\App\Services\R2StorageService::class, $r2Mock);

        $expired = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Old Expired Halqa',
            'session_date' => Carbon::now()->subDays(16),
            'start_time' => '7:00 PM',
            'status' => 'completed',
            'recording_url' => 'r2:recordings/expired-class.mp4',
            'recording_uploaded_at' => Carbon::now()->subDays(16),
            'notes_pdf_url' => 'https://example.com/keep-these-notes.pdf',
            'notes_enabled' => true,
        ]);

        $fresh = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Recent Active Halqa',
            'session_date' => Carbon::now()->subDays(5),
            'start_time' => '7:00 PM',
            'status' => 'completed',
            'recording_url' => 'https://youtu.be/activeReplay01',
            'recording_uploaded_at' => Carbon::now()->subDays(5),
            'notes_enabled' => true,
        ]);

        $res = $this->actingAs($this->studentEnrolled)->get('/live_sessions?tab=completed');
        $res->assertStatus(200);
        $res->assertDontSee('r2:recordings/expired-class.mp4', false);
        $res->assertSee('https://example.com/keep-these-notes.pdf', false);
        $res->assertSee('https://youtu.be/activeReplay01', false);
        $res->assertSee('10d left');

        $expiredFresh = $expired->fresh();
        $this->assertNull($expiredFresh->recording_url);
        $this->assertNull($expiredFresh->recording_uploaded_at);
        $this->assertEquals('https://youtu.be/activeReplay01', $fresh->fresh()->recording_url);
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

        Schema::create('live_class_test_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('live_session_id')->nullable();
            $table->string('test_key');
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('total_questions')->default(0);
            $table->json('answers')->nullable();
            $table->timestamp('completed_at')->nullable();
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
