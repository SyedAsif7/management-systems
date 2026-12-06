<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\PushNotification;
use App\Models\PushNotificationRecipient;
use App\Models\Section;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PersonalizedPushNotificationTest extends TestCase
{
    protected $admin;
    protected $studentOne;
    protected $studentTwo;
    protected $course;
    protected $batchOne;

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
            'username' => 'pushadmin',
            'user_type' => 'super_admin',
            'password' => Hash::make('secret'),
            'coins_balance' => 0,
        ]);

        $this->studentOne = User::forceCreate([
            'name' => 'Amina Binte Khalid',
            'email' => 'amina@altaqwa.test',
            'username' => 'aminapush',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'coins_balance' => 120,
        ]);

        $this->studentTwo = User::forceCreate([
            'name' => 'Zaid Al-Mansoor',
            'email' => 'zaid@altaqwa.test',
            'username' => 'zaidpush',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'coins_balance' => 30,
        ]);

        $this->course = MyClass::forceCreate([
            'name' => 'Tajweed Diploma',
            'slug' => 'tajweed-diploma',
            'is_published' => true,
        ]);

        $this->batchOne = Section::forceCreate([
            'name' => 'Morning Batch',
            'my_class_id' => $this->course->id,
        ]);

        Enrollment::forceCreate([
            'student_id' => $this->studentOne->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->batchOne->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_can_open_push_notifications_center_while_student_is_redirected()
    {
        $this->actingAs($this->studentOne)
            ->get('/admin/push-notifications')
            ->assertRedirect();

        $res = $this->actingAs($this->admin)->get('/admin/push-notifications');
        $res->assertStatus(200);
        $res->assertSee('Send Personalized Push Notification');
        $res->assertSee('Amina Binte Khalid');
        $res->assertSee('Zaid Al-Mansoor');
    }

    public function test_admin_sends_personalized_push_to_selected_student_and_polling_delivers_once()
    {
        $post = $this->actingAs($this->admin)->post('/admin/push-notifications', [
            'target_type' => 'students',
            'student_ids' => [$this->studentOne->id],
            'title' => 'Assalamu Alaikum {first_name}!',
            'message' => 'Dear {name}, you currently have {coins} Taqwa Coins.',
            'priority' => 'important',
            'action_url' => '/store',
            'action_label' => 'Visit Store',
        ]);

        $post->assertRedirect(route('admin.push_notifications.index'));

        $this->assertEquals(1, PushNotification::count());
        $this->assertEquals(1, PushNotificationRecipient::count());

        $rec = PushNotificationRecipient::first();
        $this->assertEquals($this->studentOne->id, $rec->user_id);
        $this->assertEquals('Assalamu Alaikum Amina!', $rec->personalized_title);
        $this->assertEquals('Dear Amina Binte Khalid, you currently have 120 Taqwa Coins.', $rec->personalized_message);

        // Unselected Student Two receives nothing
        $this->actingAs($this->studentTwo)
            ->getJson('/notifications/poll')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'unread_count' => 0,
                'unpushed' => [],
            ]);

        // Selected Student One receives unpushed notification on first poll
        $firstPoll = $this->actingAs($this->studentOne)->getJson('/notifications/poll');
        $firstPoll->assertStatus(200)
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('unpushed.0.title', 'Assalamu Alaikum Amina!')
            ->assertJsonPath('unpushed.0.message', 'Dear Amina Binte Khalid, you currently have 120 Taqwa Coins.');

        // Second poll no longer returns it as unpushed, while unread_count stays 1 until read
        $secondPoll = $this->actingAs($this->studentOne)->getJson('/notifications/poll');
        $secondPoll->assertStatus(200)
            ->assertJson([
                'unread_count' => 1,
                'unpushed' => [],
            ]);

        // Student views inbox and marks read
        $inbox = $this->actingAs($this->studentOne)->get('/notifications');
        $inbox->assertStatus(200);
        $inbox->assertSee('Assalamu Alaikum Amina!');
        $inbox->assertSee('Dear Amina Binte Khalid, you currently have 120 Taqwa Coins.');

        $this->actingAs($this->studentOne)
            ->postJson('/notifications/' . $rec->id . '/read')
            ->assertStatus(200)
            ->assertJson(['success' => true, 'unread_count' => 0]);
    }

    public function test_admin_can_target_batch_and_delete_campaign()
    {
        $this->actingAs($this->admin)->post('/admin/push-notifications', [
            'target_type' => 'batch',
            'section_id' => $this->batchOne->id,
            'title' => 'Batch Update for {first_name}',
            'message' => 'Class starts soon.',
            'priority' => 'urgent',
        ])->assertRedirect(route('admin.push_notifications.index'));

        $campaign = PushNotification::first();
        $this->assertNotNull($campaign);
        $this->assertEquals(1, $campaign->recipients_count);
        $this->assertEquals($this->studentOne->id, PushNotificationRecipient::first()->user_id);

        $this->actingAs($this->admin)
            ->delete('/admin/push-notifications/' . $campaign->id)
            ->assertRedirect(route('admin.push_notifications.index'));

        $this->assertEquals(0, PushNotification::count());
        $this->assertEquals(0, PushNotificationRecipient::count());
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

        Schema::create('student_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('my_class_id')->nullable();
            $table->unsignedInteger('section_id')->nullable();
            $table->timestamps();
        });

        Schema::create('push_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('title', 200);
            $table->text('message');
            $table->string('target_type', 40)->default('students');
            $table->json('target_meta')->nullable();
            $table->string('action_url', 500)->nullable();
            $table->string('action_label', 60)->nullable();
            $table->string('priority', 20)->default('normal');
            $table->unsignedInteger('recipients_count')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('push_notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('push_notification_id');
            $table->unsignedBigInteger('user_id');
            $table->string('personalized_title', 220)->nullable();
            $table->text('personalized_message')->nullable();
            $table->boolean('is_pushed')->default(false);
            $table->timestamp('pushed_at')->nullable();
            $table->timestamp('read_at')->nullable();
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
