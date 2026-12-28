<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\Enrollment;
use App\Models\LiveSession;
use App\Models\MyClass;
use App\Models\Section;
use App\Models\Setting;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class YouTubeUploadTest extends TestCase
{
    protected $admin;
    protected $teacher;
    protected $student;
    protected $course;
    protected $section;
    protected $session;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        Config::set('services.youtube.client_id', 'yt-client-id-123.apps.googleusercontent.com');
        Config::set('services.youtube.client_secret', 'yt-top-secret-xyz');
        Config::set('services.youtube.redirect_uri', 'https://altaqwauniversity.com/admin/youtube/callback');
        Config::set('services.youtube.refresh_token', '1//yt-refresh-token-secret');

        $this->createSchema();
        Qs::clearTableCache();
        Qs::clearSettingsCache();

        $this->admin = User::forceCreate([
            'name' => 'Admin YT',
            'email' => 'admin_yt@altaqwa.test',
            'code' => 'ADM_YT_1',
            'username' => 'admin_yt',
            'user_type' => 'admin',
            'password' => Hash::make('secret123'),
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Teacher YT',
            'email' => 'teacher_yt@altaqwa.test',
            'code' => 'TCH_YT_1',
            'username' => 'teacher_yt',
            'user_type' => 'teacher',
            'password' => Hash::make('secret123'),
        ]);

        $this->student = User::forceCreate([
            'name' => 'Student YT',
            'email' => 'student_yt@altaqwa.test',
            'code' => 'STU_YT_1',
            'username' => 'student_yt',
            'user_type' => 'student',
            'password' => Hash::make('secret123'),
        ]);

        $this->course = MyClass::create([
            'name' => 'Tafseer Weekend Batch',
            'slug' => 'tafseer-weekend-batch',
            'fee_type' => 'one_time',
            'selling_price' => 499,
            'is_published' => true,
        ]);

        $this->section = Section::create([
            'name' => 'Batch Alpha',
            'my_class_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'live_room_id' => 'altaqwa-yt-room',
            'active' => 1,
        ]);

        $this->session = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Tafseer Lesson 1',
            'session_date' => now()->toDateString(),
            'start_time' => '7:00 PM',
            'duration_minutes' => 60,
            'live_room_id' => 'altaqwa-yt-room',
            'status' => 'live',
        ]);

        Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->section->id,
            'order_id' => 'ORD-YT-1',
            'amount_paid' => 499,
            'status' => 'active',
        ]);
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
            $table->integer('coins_balance')->default(0);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug')->nullable()->unique();
            $table->string('fee_type')->default('one_time');
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('teacher_id')->nullable();
            $table->string('live_room_id')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->string('order_id')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('section_id');
            $table->string('title');
            $table->date('session_date')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->string('teacher_name')->nullable();
            $table->string('live_room_id')->nullable();
            $table->string('meeting_url')->nullable();
            $table->string('recording_url')->nullable();
            $table->timestamp('recording_uploaded_at')->nullable();
            $table->string('notes_pdf_url')->nullable();
            $table->text('teacher_notes')->nullable();
            $table->boolean('notes_enabled')->default(false);
            $table->string('test_title')->nullable();
            $table->integer('test_duration_minutes')->nullable();
            $table->text('test_questions')->nullable();
            $table->boolean('test_enabled')->default(false);
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });

        Schema::create('student_records', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('my_class_id')->nullable();
            $table->unsignedInteger('section_id')->nullable();
            $table->string('adm_no')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function test_student_cannot_access_youtube_admin_or_upload_endpoints()
    {
        $this->actingAs($this->student)->get('/admin/youtube/connect')->assertStatus(302);
        $this->actingAs($this->student)->get('/admin/youtube/callback?code=abc')->assertStatus(302);
        $this->actingAs($this->student)->postJson('/recordings/youtube/init', [
            'title' => 'Unauthorized Upload',
            'file_size' => 1024,
            'mime_type' => 'video/mp4',
        ])->assertStatus(302);
        $this->actingAs($this->student)->postJson('/recordings/youtube/complete', [
            'video_id' => 'dQw4w9WgXcQ',
            'session_id' => $this->session->id,
        ])->assertStatus(302);
    }

    public function test_admin_oauth_connect_and_callback_saves_refresh_token_securely()
    {
        // Teacher must not access Admin OAuth connect
        $this->actingAs($this->teacher)->get('/admin/youtube/connect')->assertStatus(302);

        $connectRes = $this->actingAs($this->admin)->get('/admin/youtube/connect');
        $connectRes->assertStatus(302);
        $location = (string) $connectRes->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);
        $this->assertStringContainsString('youtube.upload', $location);
        $this->assertStringContainsString('access_type=offline', $location);
        $this->assertStringContainsString('prompt=consent', $location);

        parse_str(parse_url($location, PHP_URL_QUERY), $params);
        $state = $params['state'] ?? '';
        $this->assertNotEmpty($state);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'ya29.fake_access_token',
                'refresh_token' => '1//new_persisted_refresh_token',
                'expires_in' => 3599,
                'token_type' => 'Bearer',
            ], 200),
        ]);

        $callbackRes = $this->actingAs($this->admin)->get('/admin/youtube/callback?code=auth_code_99&state=' . urlencode($state));
        $callbackRes->assertStatus(200)
            ->assertSee('AL-TAQWA YouTube Channel Authorized')
            ->assertSee('1//new_persisted_refresh_token')
            ->assertDontSee('yt-top-secret-xyz');

        $this->assertSame(
            '1//new_persisted_refresh_token',
            Setting::where('type', 'youtube_refresh_token')->value('description')
        );
    }

    public function test_teacher_can_init_and_complete_resumable_youtube_upload_with_unlisted_embed()
    {
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'ya29.fresh_access_token',
                'expires_in' => 3600,
            ], 200),
            'https://www.googleapis.com/upload/youtube/v3/videos*' => Http::response('', 200, [
                'Location' => 'https://www.googleapis.com/upload/youtube/v3/videos?upload_id=ADKH123XYZ',
            ]),
        ]);

        // Secrets must never appear on rendered Live Classes HTML
        $staffPage = $this->actingAs($this->teacher)->get('/live_sessions');
        $staffPage->assertStatus(200)
            ->assertSee('Upload to YouTube (Unlisted)')
            ->assertDontSee('yt-top-secret-xyz')
            ->assertDontSee('1//yt-refresh-token-secret');

        // 1. Init resumable upload
        $initRes = $this->actingAs($this->teacher)->postJson('/recordings/youtube/init', [
            'title' => 'Tafseer Surah Al-Baqarah Class 1',
            'description' => 'Weekend live session recording',
            'session_id' => $this->session->id,
            'file_size' => 15728640,
            'mime_type' => 'video/mp4',
        ]);

        $initRes->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'upload_url' => 'https://www.googleapis.com/upload/youtube/v3/videos?upload_id=ADKH123XYZ',
            ]);
        $this->assertStringNotContainsString('ya29.fresh_access_token', $initRes->getContent());
        $this->assertStringNotContainsString('yt-top-secret-xyz', $initRes->getContent());

        Http::assertSent(function ($req) {
            if (strpos($req->url(), 'https://www.googleapis.com/upload/youtube/v3/videos') === false) {
                return false;
            }
            $data = $req->data();
            return $req->hasHeader('X-Upload-Content-Length', '15728640')
                && $req->hasHeader('X-Upload-Content-Type', 'video/mp4')
                && ($data['snippet']['categoryId'] ?? null) === '27'
                && ($data['status']['privacyStatus'] ?? null) === 'unlisted'
                && ($data['status']['selfDeclaredMadeForKids'] ?? true) === false;
        });

        // 2. Complete upload saves watch URL and enables embedded replay
        $completeRes = $this->actingAs($this->teacher)->postJson('/recordings/youtube/complete', [
            'session_id' => $this->session->id,
            'video_id' => 'AbCdEf12345',
        ]);

        $completeRes->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'video_id' => 'AbCdEf12345',
                'recording_url' => 'https://www.youtube.com/watch?v=AbCdEf12345',
                'session_id' => $this->session->id,
            ]);

        $fresh = $this->session->fresh();
        $this->assertSame('https://www.youtube.com/watch?v=AbCdEf12345', $fresh->recording_url);
        $this->assertSame('completed', $fresh->status);
        $this->assertTrue((bool) $fresh->notes_enabled);
        $this->assertNotNull($fresh->recording_uploaded_at);

        // 3. Enrolled student sees embedded Unlisted YouTube recording
        $studentView = $this->actingAs($this->student)->get('/live_sessions?tab=completed');
        $studentView->assertStatus(200)
            ->assertSee('Watch Replay')
            ->assertSee('https://www.youtube-nocookie.com/embed/AbCdEf12345?rel=0', false);

        // 4. Selecting a Course & Cohort (section_id without session_id) creates a new completed session
        $newComplete = $this->actingAs($this->teacher)->postJson('/recordings/youtube/complete', [
            'section_id' => $this->section->id,
            'video_id' => 'ZyXwVu98765',
            'title' => 'Tafseer Extra Replay',
        ]);
        $newComplete->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'video_id' => 'ZyXwVu98765',
                'recording_url' => 'https://www.youtube.com/watch?v=ZyXwVu98765',
            ]);
        $this->assertDatabaseHas('live_sessions', [
            'section_id' => $this->section->id,
            'title' => 'Tafseer Extra Replay',
            'recording_url' => 'https://www.youtube.com/watch?v=ZyXwVu98765',
            'status' => 'completed',
        ]);
    }
}
