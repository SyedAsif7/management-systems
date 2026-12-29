<?php

namespace Tests\Feature;

use App\Models\ClassType;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\MyClass;
use App\Models\Section;
use App\Models\Subject;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CertificateMarksheetTest extends TestCase
{
    protected $admin;
    protected $teacher;
    protected $student;
    protected $classType;
    protected $shortCourse;
    protected $diplomaCourse;
    protected $batch;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->admin = User::forceCreate([
            'name' => 'Dean Admin',
            'email' => 'admin@altaqwa.test',
            'code' => 'ADM_MS_1',
            'username' => 'deanadmin',
            'user_type' => 'admin',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $this->teacher = User::forceCreate([
            'name' => 'Ustadh Zayd',
            'email' => 'teacher@altaqwa.test',
            'code' => 'TCH_MS_1',
            'username' => 'ustadhzayd',
            'user_type' => 'teacher',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $tinyPng = 'data:image/png;base64,' . base64_encode(base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        ));

        $this->student = User::forceCreate([
            'name' => 'Ahmad Raza',
            'email' => 'ahmad@altaqwa.test',
            'code' => 'STU_MS_1',
            'username' => 'ahmadraza',
            'user_type' => 'student',
            'parent_name' => 'Haji Abdul Karim',
            'address' => '42 Noor Colony, Aurangabad',
            'photo' => $tinyPng,
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $this->classType = ClassType::forceCreate([
            'name' => 'Faculty of Fiqh & Shariah',
            'code' => 'ALIM',
        ]);

        $this->shortCourse = MyClass::create([
            'name' => 'Weekend Tajweed Workshop',
            'slug' => 'weekend-tajweed-workshop',
            'class_type_id' => $this->classType->id,
            'duration_label' => '1 Month',
            'fee_type' => 'one_time',
            'selling_price' => 0,
            'is_published' => true,
            'has_marksheet' => false,
        ]);

        $this->diplomaCourse = MyClass::create([
            'name' => 'Alimiyyah 1-Year Foundation',
            'slug' => 'alimiyyah-1-year-foundation',
            'class_type_id' => $this->classType->id,
            'duration_label' => '12 Months',
            'fee_type' => 'one_time',
            'selling_price' => 2500,
            'is_published' => true,
            'has_marksheet' => true,
        ]);

        $this->batch = Section::create([
            'name' => 'Fajr Cohort 2026',
            'my_class_id' => $this->diplomaCourse->id,
            'teacher_id' => $this->teacher->id,
            'active' => 1,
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
            $table->string('phone2')->nullable();
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('address')->nullable();
            $table->unsignedInteger('nal_id')->nullable();
            $table->unsignedInteger('state_id')->nullable();
            $table->unsignedInteger('bg_id')->nullable();
            $table->text('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('password');
            $table->rememberToken();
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
            $table->integer('class_type_id')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('duration_label')->nullable();
            $table->string('fee_type')->default('one_time');
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->decimal('monthly_fee', 10, 2)->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('has_marksheet')->default(false);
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
            $table->unsignedInteger('section_id')->nullable();
            $table->string('order_id')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('fee_type')->default('one_time');
            $table->string('status')->default('active');
            $table->date('valid_until')->nullable();
            $table->boolean('eligible_for_refund')->default(false);
            $table->string('refund_status')->default('none');
            $table->text('marksheet_marks')->nullable();
            $table->text('report_card_data')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug')->nullable();
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('teacher_id')->nullable();
            $table->timestamps();
        });

        Schema::create('grades', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->unsignedInteger('class_type_id')->nullable();
            $table->integer('mark_from')->default(0);
            $table->integer('mark_to')->default(100);
            $table->string('remark')->nullable();
            $table->timestamps();
        });

        Schema::create('marks', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id');
            $table->unsignedInteger('subject_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->unsignedInteger('exam_id')->default(1);
            $table->unsignedInteger('grade_id')->nullable();
            $table->integer('t1')->nullable();
            $table->integer('t2')->nullable();
            $table->integer('t3')->nullable();
            $table->integer('t4')->nullable();
            $table->integer('tca')->nullable();
            $table->integer('exm')->nullable();
            $table->integer('cum')->nullable();
            $table->string('year')->default('2026-2027');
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

    public function test_admin_can_toggle_optional_marksheet_per_course()
    {
        $this->actingAs($this->admin)
            ->post(route('classes.store'), [
                'name' => 'Four Year Alimiyyah Track',
                'class_type_id' => $this->classType->id,
                'duration_label' => '4 Years',
                'has_marksheet' => '1',
                'fee_type' => 'one_time',
                'selling_price' => 5000,
            ])
            ->assertJson(['ok' => true]);

        $created = MyClass::where('name', 'Four Year Alimiyyah Track')->first();
        $this->assertNotNull($created);
        $this->assertTrue($created->has_marksheet);
        $this->assertTrue($created->isAcademicCardsEnabled());

        // Short course (< 6 months) must reject enabling Result & Report Cards
        $this->actingAs($this->admin)
            ->put(route('classes.update', $this->shortCourse->id), [
                'name' => 'Weekend Tajweed Workshop',
                'duration_label' => '1 Month',
                'has_marksheet' => '1',
            ])
            ->assertJson(['ok' => true]);

        $this->assertFalse($this->shortCourse->fresh()->has_marksheet);

        // Once extended to >= 6 months, enabling works
        $this->actingAs($this->admin)
            ->put(route('classes.update', $this->shortCourse->id), [
                'name' => 'Weekend Tajweed Program',
                'duration_label' => '6 Months',
                'has_marksheet' => '1',
            ])
            ->assertJson(['ok' => true]);

        $this->assertTrue($this->shortCourse->fresh()->has_marksheet);
        $this->assertTrue($this->shortCourse->fresh()->isAcademicCardsEnabled());
    }

    public function test_student_can_update_parent_name_and_address_in_my_account()
    {
        $response = $this->actingAs($this->student)
            ->put(route('my_account.update'), [
                'name' => 'Ahmad Raza Khan',
                'email' => 'ahmad@altaqwa.test',
                'phone' => '+91 9876543210',
                'parent_name' => 'Maulana Abdul Karim',
                'address' => '19 Madina Street, Lucknow',
            ]);

        $response->assertRedirect();
        $fresh = $this->student->fresh();
        $this->assertSame('Maulana Abdul Karim', $fresh->parent_name);
        $this->assertSame('19 Madina Street, Lucknow', $fresh->address);
    }

    public function test_teacher_can_enter_manual_subject_marks_and_student_is_blocked()
    {
        $enrollment = Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $this->diplomaCourse->id,
            'section_id' => $this->batch->id,
            'order_id' => 'ALT-MS-901',
            'amount_paid' => 2500,
            'status' => 'active',
        ]);

        // Student cannot edit marksheets
        $this->actingAs($this->student)
            ->post(route('enrollments.save_marksheet', $enrollment->id), [
                'subjects' => ['Hacked Subject'],
                'max_marks' => [100],
                'obtained_marks' => [100],
            ])
            ->assertStatus(302);

        $this->assertNull($enrollment->fresh()->marksheet_marks);

        // Teacher saves manual subject marks, Report Card progress & completion status
        $this->actingAs($this->teacher)
            ->post(route('enrollments.save_marksheet', $enrollment->id), [
                'status' => 'completed',
                'subjects' => ['Fiqh & Usul', 'Hadith Sciences', 'Arabic Nahw'],
                'max_marks' => [100, 100, 50],
                'obtained_marks' => [92, 85, 45],
                'attendance_pct' => 95,
                'classes_attended' => '46 / 48 Sessions',
                'assignments_grade' => 'Excellent',
                'punctuality_rating' => 'Excellent',
                'conduct_rating' => 'Exemplary Adab & Akhlaq',
                'participation_rating' => 'Active & Engaged',
                'teacher_remarks' => 'Consistent memorization and excellent Tajweed.',
            ])
            ->assertRedirect()
            ->assertSessionHas('flash_success');

        $fresh = $enrollment->fresh();
        $this->assertSame('completed', $fresh->status);
        $this->assertNotNull($fresh->completed_at);
        $this->assertCount(3, $fresh->marksheet_marks);
        $this->assertSame('Fiqh & Usul', $fresh->marksheet_marks[0]['subject']);
        $this->assertEquals(92, $fresh->marksheet_marks[0]['obtained_marks']);
        $this->assertSame('A+', $fresh->marksheet_marks[2]['grade']);
        $this->assertEquals(95.0, $fresh->report_card_data['attendance_pct']);
        $this->assertSame('46 / 48 Sessions', $fresh->report_card_data['classes_attended']);
        $this->assertSame('Consistent memorization and excellent Tajweed.', $fresh->report_card_data['teacher_remarks']);
    }

    public function test_certificate_pdf_omits_marksheet_when_disabled_and_attaches_page_2_when_enabled()
    {
        $fiveMonthCourse = MyClass::create([
            'name' => '5-Month Short Urdu Certificate',
            'slug' => '5-month-short-urdu-certificate',
            'duration_label' => '5 Months',
            'fee_type' => 'one_time',
            'selling_price' => 499,
            'is_published' => true,
            'has_marksheet' => true, // Must STILL issue Certificate Only since < 6 months!
        ]);

        Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $this->shortCourse->id,
            'order_id' => 'ALT-SHORT-101',
            'status' => 'completed',
        ]);

        Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $fiveMonthCourse->id,
            'order_id' => 'ALT-5MO-102',
            'status' => 'completed',
        ]);

        // Short courses (< 6 months) => strictly 1-page Certificate Only, no Result or Report Card
        foreach (['ALT-SHORT-101', 'ALT-5MO-102'] as $shortCode) {
            $this->get(route('storefront.verify_certificate', ['code' => $shortCode]))
                ->assertStatus(200)
                ->assertSee('Download Official PDF')
                ->assertDontSee('certificateMarksheetCard')
                ->assertDontSee('certificateReportCard');

            $shortPdfResp = $this->get(route('storefront.download_certificate', $shortCode));
            $shortPdfResp->assertStatus(200);
            $shortPdfResp->assertHeader('Content-Type', 'application/pdf');
            $shortBytes = $shortPdfResp->getContent();
            $this->assertStringStartsWith('%PDF-', $shortBytes);
            $this->assertSame(1, preg_match_all('/\/Type\s*\/Page\b/', $shortBytes));
        }

        // Long course (>= 6 months) with academic cards => 3-page PDF (Sanad + Result Card + Report Card)
        $diplomaEnrollment = Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $this->diplomaCourse->id,
            'section_id' => $this->batch->id,
            'order_id' => 'ALT-DIPLOMA-202',
            'status' => 'completed',
            'completed_at' => now(),
            'marksheet_marks' => [
                ['subject' => 'Tafseer-ul-Quran', 'max_marks' => 100, 'obtained_marks' => 91, 'percentage' => 91.0, 'grade' => 'A+'],
                ['subject' => 'Sahih Bukhari', 'max_marks' => 100, 'obtained_marks' => 84, 'percentage' => 84.0, 'grade' => 'A'],
            ],
            'report_card_data' => [
                'attendance_pct' => 94,
                'classes_attended' => '45 / 48 Classes',
                'assignments_grade' => 'Excellent',
                'punctuality_rating' => 'Excellent',
                'conduct_rating' => 'Exemplary Adab & Akhlaq',
                'participation_rating' => 'Active & Engaged',
                'teacher_remarks' => 'Outstanding recitation and steady discipline.',
            ],
        ]);

        $this->get(route('storefront.verify_certificate', ['code' => 'ALT-DIPLOMA-202']))
            ->assertStatus(200)
            ->assertSee('Download Sanad, Result &amp; Report Card PDF', false)
            ->assertSee('certificateMarksheetCard')
            ->assertSee('certificateReportCard')
            ->assertSee('Haji Abdul Karim')
            ->assertSee('42 Noor Colony, Aurangabad')
            ->assertSee('Tafseer-ul-Quran')
            ->assertSee('Sahih Bukhari')
            ->assertSee('94.0%')
            ->assertSee('Outstanding recitation and steady discipline.');

        $diplomaPdfResp = $this->get(route('storefront.download_certificate', 'ALT-DIPLOMA-202'));
        $diplomaPdfResp->assertStatus(200);
        $diplomaPdfResp->assertHeader('Content-Type', 'application/pdf');
        $diplomaBytes = $diplomaPdfResp->getContent();
        $this->assertStringStartsWith('%PDF-', $diplomaBytes);
        $this->assertSame(3, preg_match_all('/\/Type\s*\/Page\b/', $diplomaBytes));
    }

    public function test_marksheet_falls_back_to_marks_table_when_manual_marksheet_is_empty()
    {
        $subject = Subject::create([
            'name' => 'Aqeedah Tahawiyyah',
            'slug' => 'aqeedah-tahawiyyah',
            'my_class_id' => $this->diplomaCourse->id,
        ]);

        $grade = Grade::create([
            'name' => 'A+',
            'class_type_id' => $this->classType->id,
            'mark_from' => 90,
            'mark_to' => 100,
        ]);

        Mark::create([
            'student_id' => $this->student->id,
            'subject_id' => $subject->id,
            'my_class_id' => $this->diplomaCourse->id,
            'section_id' => $this->batch->id,
            'exam_id' => 1,
            'grade_id' => $grade->id,
            'exm' => 94,
            'year' => '2026-2027',
        ]);

        Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $this->diplomaCourse->id,
            'section_id' => $this->batch->id,
            'order_id' => 'ALT-DBMARK-303',
            'status' => 'completed',
        ]);

        $this->get(route('storefront.verify_certificate', ['code' => 'ALT-DBMARK-303']))
            ->assertStatus(200)
            ->assertSee('Aqeedah Tahawiyyah')
            ->assertSee('94');

        $pdfResp = $this->get(route('storefront.download_certificate', 'ALT-DBMARK-303'));
        $pdfResp->assertStatus(200);
        $this->assertSame(3, preg_match_all('/\/Type\s*\/Page\b/', $pdfResp->getContent()));
    }
}
