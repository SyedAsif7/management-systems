<?php

namespace Tests\Feature;

use App\Models\AiLead;
use App\Models\Announcement;
use App\Models\ExamRecord;
use App\Models\HifzLog;
use App\Models\LiveClassTestAttempt;
use App\Models\StudentRecord;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LearnerAndAnnouncementSecurityTest extends TestCase
{
    protected $admin;
    protected $student;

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
            $table->boolean('is_active')->default(true);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('badge_text')->nullable();
            $table->string('image_url')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('cta_link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ai_leads', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('course_name')->nullable();
            $table->string('source')->nullable();
            $table->string('status')->default('new');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('converted_user_id')->nullable();
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('fee_type')->default('one_time');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('class_type_id')->nullable();
            $table->string('slug')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('payment_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedInteger('payment_id')->nullable();
            $table->string('ref_no')->nullable();
            $table->decimal('amt_paid', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('amount');
            $table->string('type')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('digital_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('product_type')->default('document');
            $table->integer('file_size')->nullable();
            $table->timestamps();
        });

        Schema::create('digital_product_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('digital_product_id');
            $table->integer('coins_spent')->default(0);
            $table->timestamp('purchased_at')->nullable();
            $table->timestamps();
        });

        Schema::create('student_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
        });

        Schema::create('exam_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->string('year')->nullable();
            $table->timestamps();
        });

        Schema::create('live_class_test_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('test_key');
            $table->integer('score')->default(0);
            $table->integer('total_questions')->default(5);
            $table->timestamps();
        });

        Schema::create('hifz_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->date('date')->nullable();
            $table->string('sabaq_surah_ayah')->nullable();
            $table->string('sabqi_status')->nullable();
            $table->string('manzil_juz')->nullable();
            $table->string('attendance_status')->nullable();
            $table->text('ustadh_remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->string('year')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        $this->admin = User::forceCreate([
            'name' => 'Admin User',
            'email' => 'admin@altaqwa.test',
            'code' => 'ADM0001',
            'user_type' => 'admin',
            'password' => bcrypt('secret'),
        ]);

        $this->student = User::forceCreate([
            'name' => 'Student User',
            'email' => 'student@altaqwa.test',
            'code' => 'STU0001',
            'user_type' => 'student',
            'password' => bcrypt('secret'),
        ]);
    }

    public function test_student_is_blocked_from_admin_announcements_management()
    {
        $res = $this->actingAs($this->student)->get('/announcements');
        $res->assertRedirect();

        $post = $this->actingAs($this->student)->post('/announcements', [
            'title' => 'Unauthorized Banner',
        ]);
        $post->assertRedirect();
        $this->assertEquals(0, Announcement::count());
    }

    public function test_admin_can_create_learner_and_convert_lead_with_unique_code_and_real_digital_products()
    {
        $createRes = $this->actingAs($this->admin)->post('/admin/learners', [
            'name' => 'New QA Learner',
            'email' => 'newqalearner@altaqwa.test',
            'phone' => '9876543210',
            'password' => 'secret123',
        ]);
        $createRes->assertRedirect();

        $created = User::where('email', 'newqalearner@altaqwa.test')->first();
        $this->assertNotNull($created);
        $this->assertNotEmpty($created->code);

        $lead = AiLead::create([
            'name' => 'Lead QA Student',
            'email' => 'leadqa@altaqwa.test',
            'phone' => '9988776655',
            'status' => 'new',
        ]);

        $convertRes = $this->actingAs($this->admin)->post(route('admin.customers.ai_leads.convert', $lead->id));
        $convertRes->assertRedirect();

        $converted = User::where('email', 'leadqa@altaqwa.test')->first();
        $this->assertNotNull($converted);
        $this->assertNotEmpty($converted->code);

        $profile = $this->actingAs($this->admin)->get('/admin/learners/' . $converted->id);
        $profile->assertStatus(200);
        $profile->assertSee('Purchased Digital Study Materials (0)');
        $profile->assertDontSee('sample_handbook.pdf');
    }

    public function test_storefront_student_can_open_grades_and_transcript_and_teacher_sees_students_in_hifz()
    {
        LiveClassTestAttempt::create([
            'user_id' => $this->student->id,
            'test_key' => 'tafseer-e-quran',
            'score' => 4,
            'total_questions' => 5,
        ]);

        $marksRes = $this->actingAs($this->student)->get('/marks/select_year/' . \App\Helpers\Qs::hash($this->student->id));
        $marksRes->assertStatus(200);
        $marksRes->assertSee('Grades &amp; Academic Transcript', false);
        $marksRes->assertSee('4 / 5');
        $marksRes->assertSee('80%');

        $hifzRes = $this->actingAs($this->admin)->get('/hifz');
        $hifzRes->assertStatus(200);
        $hifzRes->assertSee('Student User');
    }
}
