<?php

namespace Tests\Feature;

use App\Models\ClassType;
use App\Models\MyClass;
use App\Models\Section;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CourseOverviewAndQuotesTest extends TestCase
{
    protected $category;
    protected $sistersCourse;
    protected $generalCourse;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->category = ClassType::forceCreate([
            'name' => 'Islamic Studies',
            'code' => 'IS',
        ]);

        $this->sistersCourse = MyClass::forceCreate([
            'name' => 'Alima Course (Advanced Diploma in Islamic Studies)',
            'slug' => 'alima-course-advanced-diploma-in-islamic-studies',
            'class_type_id' => $this->category->id,
            'subtitle' => 'Comprehensive Islamic scholarship for sisters.',
            'duration_label' => '4 Years',
            'fee_type' => 'monthly_subscription',
            'mrp_price' => 1199,
            'selling_price' => 599,
            'class_days' => 'Saturday to Thursday',
            'gender_eligibility' => 'sisters_only',
            'overview' => 'A comprehensive, traditional Islamic scholarship journey for sisters delivered entirely online by qualified Alimaat.',
            'is_published' => true,
        ]);

        $this->generalCourse = MyClass::forceCreate([
            'name' => 'Tafseer-ul-Quran Weekend Program',
            'slug' => 'tafseer-ul-quran-weekend-program',
            'class_type_id' => $this->category->id,
            'subtitle' => 'Verse-by-verse Quranic explanation.',
            'duration_label' => '2 Years',
            'fee_type' => 'monthly_subscription',
            'mrp_price' => 199,
            'selling_price' => 99,
            'class_days' => 'Saturday & Sunday',
            'gender_eligibility' => 'brothers_and_sisters',
            'overview' => 'Structured Tafseer study for brothers and sisters.',
            'is_published' => true,
        ]);

        Section::forceCreate([
            'name' => 'Morning Cohort',
            'my_class_id' => $this->sistersCourse->id,
        ]);
    }

    public function test_storefront_homepage_and_certificate_remove_quotation_marks()
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertDontSee('<p class="teacher-bio-text">"${t.biography}"</p>', false);
        $home->assertSee('<p class="teacher-bio-text">${t.biography}</p>', false);
        $home->assertSee('>Login</a>', false);
        $home->assertSee('>Sign Up</a>', false);
        $home->assertDontSee('>Apply Now</a>', false);
        $home->assertDontSee('>Sign In&nbsp;↗</a>', false);

        $courses = $this->get('/courses');
        $courses->assertStatus(200);
        $courses->assertSee('>Login</a>', false);
        $courses->assertSee('>Sign Up</a>', false);
        $courses->assertDontSee('>login</a>', false);
        $courses->assertDontSee('nav-btn-signup', false);

        $login = $this->get('/login');
        $login->assertStatus(200);
        $login->assertSee('>Login</a>', false);
        $login->assertSee('>Sign Up</a>', false);
        $login->assertDontSee('>Apply Now</a>', false);
        $login->assertDontSee('Sign In&nbsp;↗', false);

        $cert = $this->get('/verify-certificate');
        $cert->assertStatus(200);
        $cert->assertDontSee('&ldquo;', false);
        $cert->assertDontSee('&rdquo;', false);
    }

    public function test_course_detail_shows_sisters_image_only_for_sisters_course_and_renders_course_overview_and_certificate()
    {
        $sistersPage = $this->get('/courses/' . $this->sistersCourse->slug);
        $sistersPage->assertStatus(200);
        $sistersPage->assertSee('Course Details');
        $sistersPage->assertSee('Course Overview');
        $sistersPage->assertSee('Sisters Only');
        $sistersPage->assertSee('Official Sanad Certificate');
        $sistersPage->assertSee('upon Successful Completion');
        $sistersPage->assertSee('sisters-course-study.jpg');

        $generalPage = $this->get('/courses/' . $this->generalCourse->slug);
        $generalPage->assertStatus(200);
        $generalPage->assertSee('Course Details');
        $generalPage->assertSee('Course Overview');
        $generalPage->assertSee('Brothers &amp; Sisters', false);
        $generalPage->assertSee('Official Sanad Certificate');
        $generalPage->assertDontSee('sisters-course-study.jpg');
    }

    public function test_checkout_page_renders_structured_two_column_summary_without_empty_parentheses()
    {
        $student = \App\User::forceCreate([
            'name' => 'Checkout Student',
            'email' => 'checkout@altaqwa.test',
            'user_type' => 'student',
            'coins_balance' => 116,
            'phone' => '9876543210',
            'password' => bcrypt('secret123'),
        ]);

        $res = $this->actingAs($student)->get('/enrollments/checkout/' . $this->sistersCourse->slug);
        $res->assertStatus(200);
        $res->assertSee('Confirm Your Enrollment');
        $res->assertSee('Order Summary');
        $res->assertSee('Redeem Taqwa Coins');
        $res->assertSee('Total Payable');
        $res->assertSee('co-grid');
        $res->assertDontSee('Coupon Discount (<span id="couponCodeDisplay"></span>):', false);
    }

    protected function createSchema()
    {
        Schema::create('class_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->unsignedInteger('class_type_id')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->string('duration_label')->nullable();
            $table->string('fee_type')->default('one_time');
            $table->decimal('mrp_price', 10, 2)->default(0);
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->string('class_days')->nullable();
            $table->string('gender_eligibility')->default('brothers_and_sisters');
            $table->integer('refund_threshold_percentage')->nullable();
            $table->text('overview')->nullable();
            $table->text('syllabus')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->string('class_timing')->nullable();
            $table->timestamps();
        });

        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('credentials')->nullable();
            $table->string('experience')->nullable();
            $table->string('cohort')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('user_type')->default('student');
            $table->integer('coins_balance')->default(50);
            $table->string('phone')->nullable();
            $table->string('password')->nullable();
            $table->timestamps();
        });

        Schema::create('course_faculty', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('course_id');
            $table->unsignedInteger('faculty_id');
            $table->string('role_title')->nullable();
            $table->integer('order')->default(0);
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
