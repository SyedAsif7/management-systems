<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\ClassType;
use App\Models\MyClass;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CoursesAndDepartmentsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();
        Qs::clearTableCache();
        Qs::clearSettingsCache();
        $this->seedSampleCourses();
    }

    protected function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('user_type')->default('student');
            $table->integer('coins_balance')->default(0);
            $table->string('password')->nullable();
            $table->timestamps();
        });

        Schema::create('class_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug')->nullable()->unique();
            $table->integer('class_type_id')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('overview')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->string('duration_label')->nullable();
            $table->string('fee_type')->default('one_time');
            $table->decimal('mrp_price', 10, 2)->nullable();
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->string('gender_eligibility')->default('brothers_and_sisters');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('teacher_id')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->string('description')->nullable();
        });

        DB::table('settings')->insert([
            ['type' => 'system_name', 'description' => 'AL-TAQWA Institute'],
            ['type' => 'ga4_measurement_id', 'description' => 'G-PF1JVF4184'],
        ]);
    }

    protected function seedSampleCourses(): void
    {
        $qt = ClassType::forceCreate(['name' => "Qur'an & Tajweed", 'code' => 'QT']);
        $is = ClassType::forceCreate(['name' => 'Islamic Studies', 'code' => 'IS']);
        $au = ClassType::forceCreate(['name' => 'Arabic & Urdu', 'code' => 'AU']);
        $ws = ClassType::forceCreate(['name' => 'Workshops & Short Courses', 'code' => 'WS']);

        MyClass::create([
            'name' => 'Tafseer-ul-Qur’an — Weekend Program',
            'slug' => 'tafseer-ul-quran-weekend-program',
            'class_type_id' => $qt->id,
            'duration_label' => '2 Years',
            'fee_type' => 'monthly_subscription',
            'selling_price' => 99,
            'is_published' => true,
        ]);

        MyClass::create([
            'name' => 'Seerat-un-Nabi ﷺ Program',
            'slug' => 'seerat-un-nabi-program',
            'class_type_id' => $is->id,
            'duration_label' => '6 Months',
            'fee_type' => 'free',
            'selling_price' => 0,
            'is_published' => true,
        ]);

        MyClass::create([
            'name' => 'Alima Course — Advanced Diploma in Islamic Studies',
            'slug' => 'alima-course-advanced-diploma-in-islamic-studies',
            'class_type_id' => $is->id,
            'duration_label' => '4 Years',
            'fee_type' => 'monthly_subscription',
            'selling_price' => 599,
            'gender_eligibility' => 'sisters_only',
            'is_published' => true,
        ]);

        MyClass::create([
            'name' => 'Free Namaz Translation Workshop',
            'slug' => 'free-namaz-translation-workshop',
            'class_type_id' => $ws->id,
            'duration_label' => '3 Days',
            'fee_type' => 'refundable_deposit',
            'selling_price' => 99,
            'is_published' => true,
        ]);

        MyClass::create([
            'name' => 'Diploma in Arabic Language',
            'slug' => 'diploma-in-arabic-language',
            'class_type_id' => $au->id,
            'duration_label' => '12 Months',
            'fee_type' => 'monthly_subscription',
            'selling_price' => 699,
            'is_published' => true,
        ]);
    }

    public function test_courses_page_renders_filter_widget_and_pre_filters_by_department_and_type()
    {
        $res = $this->get(route('storefront.courses'));
        $res->assertStatus(200)
            ->assertSee('Find Your Course')
            ->assertSee('id="q"', false)
            ->assertSee('id="deptDropdownBtn"', false)
            ->assertSee('id="typeDropdownBtn"', false)
            ->assertSee("Women's Programs")
            ->assertSee("Children's Programs")
            ->assertSee('coursefilter')
            ->assertSee('G-PF1JVF4184')
            ->assertSee('Showing 5 of 5 courses');

        // Pre-filtered by ?department=history (shows Seerat-un-Nabi as visible, hides Arabic diploma)
        $historyRes = $this->get(route('storefront.courses', ['department' => 'history']));
        $historyRes->assertStatus(200)
            ->assertSee('Showing 1 of 5 courses')
            ->assertSee('Department of Islamic History &amp; Civilization', false);

        // Pre-filtered by ?type=womens-programs (shows Alima Course = 1 match)
        $womenRes = $this->get(route('storefront.courses', ['type' => 'womens-programs']));
        $womenRes->assertStatus(200)
            ->assertSee('Showing 1 of 5 courses')
            ->assertSee("Women's Programs");

        // Pre-filtered by ?department=hadith renders Coming Soon state cleanly
        $hadithRes = $this->get(route('storefront.courses', ['department' => 'hadith']));
        $hadithRes->assertStatus(200)
            ->assertSee('Showing 0 of 5 courses')
            ->assertSee('Preview 8 Hadith Programs');
    }

    public function test_departments_page_renders_all_seven_departments_images_and_programs()
    {
        $res = $this->get(route('storefront.departments'));
        $res->assertStatus(200)
            ->assertSee('Academic Departments')
            ->assertSee('Department of Qur’anic Studies')
            ->assertSee('Department of Hadith &amp; Sunnah Studies', false)
            ->assertSee('Coming soon')
            ->assertSee('Department of Fiqh &amp; Shariah Studies', false)
            ->assertSee('Department of Aqeedah &amp; Islamic Theology', false)
            ->assertSee('Department of Islamic History &amp; Civilization', false)
            ->assertSee('Department of Arabic &amp; Islamic Languages', false)
            ->assertSee('Department of Islamic Education &amp; Community Development', false)
            ->assertSee('/assets/images/departments/quranic-studies.jpg', false)
            ->assertSee('/assets/images/departments/hadith.jpg', false)
            ->assertSee('/assets/images/departments/education.jpg', false)
            ->assertSee('View Programs (8)')
            ->assertSee('View Programs (7)')
            ->assertSee('View Programs (9)')
            ->assertSee('/courses?department=quranic-studies', false)
            ->assertSee('G-PF1JVF4184');

        // Verify all 7 static JPG files exist cleanly on disk
        foreach (['quranic-studies', 'hadith', 'fiqh', 'aqeedah', 'history', 'arabic', 'education'] as $slug) {
            $this->assertFileExists(public_path("assets/images/departments/{$slug}.jpg"));
        }

        // Direct department slug selection
        $detailRes = $this->get(route('storefront.departments', 'hadith'));
        $detailRes->assertStatus(200)
            ->assertSee('Forty Hadith (Arbaeen Nawawi)')
            ->assertSee('Study of Sahih Bukhari &amp; Sahih Muslim', false);
    }

    public function test_homepage_renders_seven_editorial_departments_and_removes_old_four_pathways()
    {
        $homeRes = $this->get(route('home'));
        $homeRes->assertStatus(200)
            ->assertDontSee('4 core academic departments')
            ->assertDontSee('Structured Learning Pathways')
            ->assertDontSee('Academic Disciplines')
            ->assertSee('01. Department of Qur’anic Studies')
            ->assertSee('02. Department of Hadith &amp; Sunnah Studies', false)
            ->assertSee('03. Department of Fiqh &amp; Shariah Studies', false)
            ->assertSee('04. Department of Aqeedah &amp; Islamic Theology', false)
            ->assertSee('05. Department of Islamic History &amp; Civilization', false)
            ->assertSee('06. Department of Arabic &amp; Islamic Languages', false)
            ->assertSee('07. Department of Islamic Education &amp; Community Development', false)
            ->assertSee('View Programs (8)')
            ->assertSee('View Programs (7)')
            ->assertSee('View Programs (9)');
    }
}
