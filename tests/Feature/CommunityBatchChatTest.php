<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\CommunityMessage;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\Section;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CommunityBatchChatTest extends TestCase
{
    protected $admin;
    protected $teacher;
    protected $studentOne;
    protected $studentTwo;
    protected $course;
    protected $batchOne;
    protected $batchTwo;
    protected $openCommunity;
    protected $batchOneChannel;
    protected $batchTwoChannel;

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
            'username' => 'chatadmin',
            'user_type' => 'super_admin',
            'password' => Hash::make('secret'),
            'is_active' => true,
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Ustadh Ahmed',
            'email' => 'ahmed@altaqwa.test',
            'username' => 'chatahmed',
            'user_type' => 'teacher',
            'password' => Hash::make('secret'),
            'is_active' => true,
        ]);

        $this->studentOne = User::forceCreate([
            'name' => 'Student One',
            'email' => 's1@altaqwa.test',
            'username' => 'student1',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'is_active' => true,
        ]);

        $this->studentTwo = User::forceCreate([
            'name' => 'Student Two',
            'email' => 's2@altaqwa.test',
            'username' => 'student2',
            'user_type' => 'student',
            'password' => Hash::make('secret'),
            'is_active' => true,
        ]);

        $this->course = MyClass::create([
            'name' => 'Seerat-un-Nabi Program',
            'slug' => 'seerat-un-nabi',
            'fee_type' => 'one_time',
            'selling_price' => 0,
            'is_published' => true,
        ]);

        $this->batchOne = Section::create([
            'name' => 'Morning Batch A',
            'my_class_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'class_timing' => 'Sat 10:00 AM',
            'active' => 1,
        ]);

        $this->batchTwo = Section::create([
            'name' => 'Evening Batch B',
            'my_class_id' => $this->course->id,
            'class_timing' => 'Sun 08:00 PM',
            'active' => 1,
        ]);

        Enrollment::create([
            'student_id' => $this->studentOne->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->batchOne->id,
            'status' => 'active',
        ]);

        Enrollment::create([
            'student_id' => $this->studentTwo->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->batchTwo->id,
            'status' => 'active',
        ]);

        $this->openCommunity = Community::create([
            'name' => 'Global Institute Circle',
            'slug' => 'global-institute-circle',
            'type' => 'group',
            'my_class_id' => null,
            'description' => 'Open community for all students',
            'is_announcement_only' => false,
            'created_by' => $this->admin->id,
        ]);

        $this->batchOneChannel = Community::create([
            'name' => 'Seerat-un-Nabi Program — Morning Batch A',
            'slug' => 'batch-' . $this->batchOne->id,
            'type' => 'cohort',
            'my_class_id' => $this->course->id,
            'is_announcement_only' => false,
            'created_by' => $this->teacher->id,
        ]);

        $this->batchTwoChannel = Community::create([
            'name' => 'Seerat-un-Nabi Program — Evening Batch B',
            'slug' => 'batch-' . $this->batchTwo->id,
            'type' => 'cohort',
            'my_class_id' => $this->course->id,
            'is_announcement_only' => false,
            'created_by' => $this->admin->id,
        ]);
    }

    protected function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('code')->nullable();
            $table->string('username')->nullable();
            $table->string('user_type')->default('student');
            $table->integer('coins_balance')->default(0);
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('class_type_id')->nullable();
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
            $table->string('class_timing')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('student_records', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('my_class_id')->nullable();
            $table->unsignedInteger('section_id')->nullable();
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('section_id');
            $table->string('title')->nullable();
            $table->timestamps();
        });

        Schema::create('communities', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 30)->default('group');
            $table->unsignedInteger('my_class_id')->nullable();
            $table->text('description')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_announcement_only')->default(false);
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('community_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('community_id');
            $table->unsignedInteger('sender_id');
            $table->text('message')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_type', 30)->nullable();
            $table->boolean('is_announcement')->default(false);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->string('description')->nullable();
        });

        DB::table('settings')->insert([
            ['type' => 'system_name', 'description' => 'AL-TAQWA Institute'],
            ['type' => 'current_session', 'description' => '2026-2027'],
        ]);
    }

    public function test_student_sees_own_batch_and_open_community_but_not_other_batches()
    {
        $res = $this->actingAs($this->studentOne)->get(route('chat.index'));
        $res->assertOk();
        $res->assertSee('Morning Batch A');
        $res->assertSee('Global Institute Circle');
        $res->assertDontSee('Evening Batch B');

        // Direct GET and POST into Batch Two must return 403 for Student One
        $this->actingAs($this->studentOne)
            ->get(route('chat.messages', $this->batchTwoChannel->id))
            ->assertStatus(403);

        $this->actingAs($this->studentOne)
            ->postJson(route('chat.send', $this->batchTwoChannel->id), ['message' => 'Intrusion'])
            ->assertStatus(403);
    }

    public function test_student_auto_creates_missing_batch_channel_and_is_read_only_for_all_chats()
    {
        $batchThree = Section::create([
            'name' => 'Auto Batch C',
            'my_class_id' => $this->course->id,
            'active' => 1,
        ]);

        Enrollment::create([
            'student_id' => $this->studentOne->id,
            'my_class_id' => $this->course->id,
            'section_id' => $batchThree->id,
            'status' => 'active',
        ]);

        // Seed messages from Admin & Teacher for student to read
        CommunityMessage::create([
            'community_id' => $this->batchOneChannel->id,
            'sender_id' => $this->teacher->id,
            'message' => 'Ustadh welcome note',
        ]);

        $res = $this->actingAs($this->studentOne)->get(route('chat.index', ['community_id' => $this->batchOneChannel->id]));
        $res->assertOk();
        $res->assertSee('Auto Batch C');
        $res->assertSee('Ustadh welcome note');
        $res->assertSee('chatReadOnlyBanner');
        $res->assertDontSee('id="chatMessageForm"', false);

        $autoChannel = Community::where('slug', 'batch-' . $batchThree->id)->first();
        $this->assertNotNull($autoChannel);

        // Students cannot send messages in their own batch OR open community
        $this->actingAs($this->studentOne)
            ->postJson(route('chat.send', $autoChannel->id), ['message' => 'Student attempt'])
            ->assertStatus(403);

        $this->actingAs($this->studentOne)
            ->postJson(route('chat.send', $this->openCommunity->id), ['message' => 'Student community attempt'])
            ->assertStatus(403);

        $this->assertDatabaseMissing('community_messages', ['sender_id' => $this->studentOne->id]);
    }

    public function test_teacher_and_admin_can_send_messages_and_see_composer()
    {
        $teacherPage = $this->actingAs($this->teacher)->get(route('chat.index', ['community_id' => $this->batchOneChannel->id]));
        $teacherPage->assertOk();
        $teacherPage->assertSee('id="chatMessageForm"', false);

        $adminPage = $this->actingAs($this->admin)->get(route('chat.index', ['community_id' => $this->openCommunity->id]));
        $adminPage->assertOk();
        $adminPage->assertSee('id="chatMessageForm"', false);

        // Teacher can moderate and post in assigned batch
        $this->actingAs($this->teacher)
            ->post(route('chat.toggle_announcement', $this->batchOneChannel->id))
            ->assertRedirect();

        $this->assertTrue((bool) $this->batchOneChannel->fresh()->is_announcement_only);

        $this->actingAs($this->teacher)
            ->postJson(route('chat.send', $this->batchOneChannel->id), [
                'message' => 'Class starts in 15 mins.',
                'is_announcement' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('message.is_announcement', true)
            ->assertJsonPath('message.sender_role', 'Ustadh');

        // Admin can post in any channel
        $this->actingAs($this->admin)
            ->postJson(route('chat.send', $this->openCommunity->id), [
                'message' => 'Admin community update.',
            ])
            ->assertOk()
            ->assertJsonPath('message.sender_role', 'Admin');

        // Student cannot toggle announcement mode
        $this->actingAs($this->studentOne)
            ->post(route('chat.toggle_announcement', $this->batchOneChannel->id))
            ->assertStatus(403);
    }

    public function test_student_cannot_create_admin_channel()
    {
        $this->actingAs($this->studentOne)
            ->post(route('chat.store_channel'), [
                'name' => 'Rogue Channel',
                'type' => 'group',
            ])
            ->assertStatus(403);

        $this->assertDatabaseMissing('communities', ['name' => 'Rogue Channel']);
    }
}
