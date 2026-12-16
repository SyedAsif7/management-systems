<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\LiveSession;
use App\Models\MyClass;
use App\Models\Section;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccountProfileTest extends TestCase
{
    protected $student;
    protected $otherUser;
    protected $uploadedFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        $this->createSchema();

        $this->student = User::forceCreate([
            'name' => 'Test Learner',
            'email' => 'learner@altaqwa.test',
            'code' => 'STU_PROF_1',
            'username' => 'testlearner',
            'user_type' => 'student',
            'phone' => '+91 9876543210',
            'address' => 'Parbhani, Maharashtra',
            'password' => Hash::make('oldpass123'),
            'is_active' => true,
        ]);

        $this->otherUser = User::forceCreate([
            'name' => 'Another User',
            'email' => 'taken@altaqwa.test',
            'code' => 'STU_PROF_2',
            'username' => 'takenuser',
            'user_type' => 'student',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploadedFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        parent::tearDown();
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
            $table->string('address')->nullable();
            $table->unsignedInteger('nal_id')->nullable();
            $table->unsignedInteger('state_id')->nullable();
            $table->unsignedInteger('bg_id')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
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
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('section_id');
            $table->string('title');
            $table->date('session_date')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->string('recording_url')->nullable();
            $table->string('notes_pdf_url')->nullable();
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
        });
        DB::table('settings')->insert([
            ['type' => 'system_name', 'description' => 'AL-TAQWA Institute'],
            ['type' => 'current_session', 'description' => '2026-2027'],
        ]);
    }

    public function test_student_can_view_complete_profile_page_with_courses_materials_and_payments()
    {
        $course = MyClass::create([
            'name' => 'Tafseer-ul-Quran Intensive',
            'slug' => 'tafseer-ul-quran-intensive',
            'fee_type' => 'one_time',
            'selling_price' => 499,
            'is_published' => true,
        ]);

        $batch = Section::create([
            'name' => 'Evening Batch',
            'my_class_id' => $course->id,
            'active' => 1,
        ]);

        Enrollment::create([
            'student_id' => $this->student->id,
            'my_class_id' => $course->id,
            'section_id' => $batch->id,
            'order_id' => 'pay_TestOrder123',
            'amount_paid' => 499.00,
            'fee_type' => 'one_time',
            'status' => 'active',
        ]);

        LiveSession::create([
            'section_id' => $batch->id,
            'title' => 'Surah Fatiha Notes Session',
            'session_date' => now()->toDateString(),
            'notes_pdf_url' => 'https://example.com/notes/fatiha.pdf',
        ]);

        $res = $this->actingAs($this->student)->get(route('my_account'));

        $res->assertStatus(200);
        $res->assertSee('Profile &amp; Details', false);
        $res->assertSee('Courses Bought');
        $res->assertSee('Store &amp; Materials', false);
        $res->assertSee('Payment History');
        $res->assertSee('Tafseer-ul-Quran Intensive');
        $res->assertSee('pay_TestOrder123');
        $res->assertSee('Surah Fatiha Notes Session');
        $res->assertSee('No Store Materials Purchased Yet');
    }

    public function test_student_can_update_all_profile_details_and_upload_photo()
    {
        $file = UploadedFile::fake()->image('avatar.png', 200, 200);

        $res = $this->actingAs($this->student)->put(route('my_account.update'), [
            'name' => 'Updated Learner Name',
            'username' => 'testlearner',
            'email' => 'learner@altaqwa.test',
            'phone' => '+91 9000011111',
            'phone2' => '+91 9000022222',
            'gender' => 'Male',
            'dob' => '1999-05-15',
            'address' => '123 Crescent Road, Hyderabad',
            'photo' => $file,
        ]);

        $res->assertRedirect();
        $res->assertSessionHas('flash_success');

        $fresh = $this->student->fresh();
        $rawPhoto = $fresh->getRawOriginal('photo');
        $this->assertNotEmpty($rawPhoto);
        $this->assertStringStartsWith('uploads/profiles/', $rawPhoto);
        $this->assertFileExists(public_path($rawPhoto));
        $this->uploadedFiles[] = public_path($rawPhoto);

        // Accessor must preserve uploaded local photo rather than returning default user.png
        $this->assertStringContainsString('uploads/profiles/', $fresh->photo);
        $this->assertEquals('Updated Learner Name', $fresh->name);
        $this->assertEquals('+91 9000011111', $fresh->phone);
        $this->assertEquals('+91 9000022222', $fresh->phone2);
        $this->assertEquals('Male', $fresh->gender);
        $this->assertEquals('1999-05-15', $fresh->dob);
        $this->assertEquals('123 Crescent Road, Hyderabad', $fresh->address);
    }

    public function test_duplicate_email_from_another_user_is_rejected()
    {
        $res = $this->actingAs($this->student)->put(route('my_account.update'), [
            'name' => 'Updated Learner Name',
            'email' => 'taken@altaqwa.test',
        ]);

        $res->assertSessionHasErrors('email');
        $this->assertEquals('learner@altaqwa.test', $this->student->fresh()->email);
    }

    public function test_password_update_requires_valid_current_password()
    {
        $failRes = $this->actingAs($this->student)->put(route('my_account.change_pass'), [
            'current_password' => 'wrongpass',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);
        $failRes->assertSessionHas('flash_danger');

        $okRes = $this->actingAs($this->student)->put(route('my_account.change_pass'), [
            'current_password' => 'oldpass123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);
        $okRes->assertSessionHas('flash_success');
        $this->assertTrue(Hash::check('newpass123', $this->student->fresh()->password));
    }

    public function test_invalid_email_and_phone_are_rejected_on_profile_update()
    {
        $res = $this->actingAs($this->student)->put(route('my_account.update'), [
            'name' => 'Updated Learner Name',
            'email' => 'testing@gmail.yt.he',
            'phone' => '34567823tghtfv',
            'phone2' => '3456782343217898788787',
        ]);

        $res->assertSessionHasErrors(['email', 'phone', 'phone2']);
        $fresh = $this->student->fresh();
        $this->assertEquals('learner@altaqwa.test', $fresh->email);
    }

    public function test_profile_photo_falls_back_to_data_uri_on_vercel_readonly_filesystem()
    {
        $file = UploadedFile::fake()->image('vercel-avatar.png', 260, 260);
        putenv('VERCEL=1');

        try {
            $res = $this->actingAs($this->student)->put(route('my_account.update'), [
                'name' => 'Updated Learner Name',
                'email' => 'learner@altaqwa.test',
                'phone' => '+91 9000011111',
                'photo' => $file,
            ]);

            $res->assertRedirect();
            $res->assertSessionHas('flash_success');

            $fresh = $this->student->fresh();
            $rawPhoto = $fresh->getRawOriginal('photo');
            $this->assertStringStartsWith('data:image/jpeg;base64,', $rawPhoto);
            $this->assertEquals($rawPhoto, $fresh->photo);
        } finally {
            putenv('VERCEL');
        }
    }
}
