<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\Announcement;
use App\Models\CoinTransaction;
use App\Models\Enrollment;
use App\Models\LiveSession;
use App\Models\MyClass;
use App\Models\Section;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApiLockAndRazorpayWebhookTest extends TestCase
{
    private const TEST_KEY = 'rzp_test_altaqwa_unit';
    private const TEST_SECRET = 'sec_test_altaqwa_super_secret_123';
    private const TEST_WEBHOOK_SECRET = 'whsec_test_altaqwa_lock_999';
    private const TEST_API_KEY = 'altq_internal_api_secret_2026';

    protected $studentEnrolled;
    protected $studentStranger;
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

        Config::set('services.razorpay.key', self::TEST_KEY);
        Config::set('services.razorpay.secret', self::TEST_SECRET);
        Config::set('services.razorpay.webhook_secret', self::TEST_WEBHOOK_SECRET);
        Config::set('services.razorpay.currency', 'INR');
        Config::set('services.api.access_key', self::TEST_API_KEY);

        $this->createSchema();
        Qs::clearTableCache();

        $this->studentEnrolled = User::forceCreate([
            'name' => 'Enrolled Talib',
            'email' => 'enrolled_api@altaqwa.test',
            'code' => 'API_STU_1',
            'username' => 'api_stu_1',
            'user_type' => 'student',
            'coins_balance' => 500,
            'password' => Hash::make('secret123'),
        ]);

        $this->studentStranger = User::forceCreate([
            'name' => 'Stranger Talib',
            'email' => 'stranger_api@altaqwa.test',
            'code' => 'API_STU_2',
            'username' => 'api_stu_2',
            'user_type' => 'student',
            'coins_balance' => 500,
            'password' => Hash::make('secret123'),
        ]);

        $this->course = MyClass::create([
            'name' => 'Quranic Arabic Intensive',
            'slug' => 'quranic-arabic-intensive',
            'fee_type' => 'one_time',
            'mrp_price' => 1999,
            'selling_price' => 1000,
            'is_published' => true,
        ]);

        $this->section = Section::create([
            'name' => 'Evening Cohort',
            'my_class_id' => $this->course->id,
            'live_room_id' => 'altaqwa-arabic-live',
            'active' => 1,
        ]);

        $this->session = LiveSession::create([
            'section_id' => $this->section->id,
            'title' => 'Nahw Lesson 1',
            'session_date' => now()->toDateString(),
            'start_time' => '8:00 PM',
            'duration_minutes' => 60,
            'live_room_id' => 'altaqwa-arabic-live',
            'meeting_url' => 'https://meet.jit.si/altaqwa-arabic-live',
            'status' => 'live',
        ]);

        Enrollment::create([
            'student_id' => $this->studentEnrolled->id,
            'my_class_id' => $this->course->id,
            'section_id' => $this->section->id,
            'order_id' => 'SEED_ORD_1',
            'amount_paid' => 1000,
            'fee_type' => 'one_time',
            'status' => 'active',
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
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('my_classes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('fee_type')->default('one_time');
            $table->decimal('mrp_price', 10, 2)->default(0);
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->decimal('half_yearly_price', 10, 2)->nullable();
            $table->decimal('yearly_price', 10, 2)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('teacher_id')->nullable();
            $table->string('live_room_id')->nullable();
            $table->string('class_timing')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('section_id')->nullable();
            $table->string('title');
            $table->date('session_date');
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->integer('duration_minutes')->default(60);
            $table->string('live_room_id')->nullable();
            $table->string('meeting_url')->nullable();
            $table->string('recording_url')->nullable();
            $table->string('notes_pdf_url')->nullable();
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('order_id')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('fee_type')->default('one_time');
            $table->date('valid_until')->nullable();
            $table->boolean('eligible_for_refund')->default(false);
            $table->string('refund_status')->default('none');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('type');
            $table->integer('amount');
            $table->integer('balance_after')->default(0);
            $table->string('source')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function test_all_v1_api_endpoints_and_smart_join_are_locked_against_public_and_unauthorized_access()
    {
        // Unauthenticated requests to all v1 APIs must return 401
        $this->getJson('/api/v1/announcements')->assertStatus(401);
        $this->getJson('/api/v1/batches/altaqwa-arabic-live/live')->assertStatus(401);
        $this->getJson('/api/v1/student/halqas')->assertStatus(401);
        $this->getJson('/api/v1/zikr/stats')->assertStatus(401);
        $this->getJson('/api/user')->assertStatus(401);

        // Wrong API key must fail closed with 401
        $this->withHeaders(['X-API-Key' => 'wrong_secret_key'])
            ->getJson('/api/v1/batches/altaqwa-arabic-live/live')
            ->assertStatus(401);

        // Unauthenticated guest visiting /join/{room} must redirect to login
        $this->get('/join/altaqwa-arabic-live')->assertRedirect(route('login'));

        // Enrolled vs unenrolled student access checks
        $this->actingAs($this->studentStranger)
            ->getJson('/api/v1/batches/altaqwa-arabic-live/live')
            ->assertStatus(403);

        $this->actingAs($this->studentEnrolled)
            ->getJson('/api/v1/batches/altaqwa-arabic-live/live')
            ->assertStatus(200)
            ->assertJsonPath('session.effective_room_id', 'altaqwa-arabic-live');

        // Valid configured API_ACCESS_KEY works cleanly
        $this->withHeaders(['Authorization' => 'Bearer ' . self::TEST_API_KEY])
            ->getJson('/api/v1/announcements')
            ->assertStatus(200);

        // Only Razorpay is enabled in payment service config
        $this->assertNull(config('services.stripe'));
    }

    public function test_razorpay_webhook_rejects_unverified_signatures_and_enrolls_valid_captured_payment()
    {
        $payload = json_encode([
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => 'pay_Webhook99',
                        'order_id' => 'order_Webhook99',
                        'amount' => 95000,
                        'currency' => 'INR',
                        'status' => 'captured',
                    ],
                ],
            ],
        ]);

        // Missing signature fails 401
        $this->call('POST', '/api/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(401);

        // Forged signature fails 401
        $this->call('POST', '/api/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => 'forged_sig',
        ], $payload)->assertStatus(401);

        // Unconfigured webhook secret fails closed with 503
        Config::set('services.razorpay.webhook_secret', null);
        $this->call('POST', '/api/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(503);
        Config::set('services.razorpay.webhook_secret', self::TEST_WEBHOOK_SECRET);

        Http::fake([
            'https://api.razorpay.com/v1/orders/order_Webhook99' => Http::response([
                'id' => 'order_Webhook99',
                'amount' => 95000,
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->studentStranger->id,
                    'course_id' => (string) $this->course->id,
                    'billing_cycle' => 'monthly',
                    'use_coins' => '1',
                    'coupon_code' => '',
                ],
            ], 200),
            'https://api.razorpay.com/v1/payments/pay_Webhook99' => Http::response([
                'id' => 'pay_Webhook99',
                'order_id' => 'order_Webhook99',
                'amount' => 95000,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $validSig = hash_hmac('sha256', $payload, self::TEST_WEBHOOK_SECRET);

        $res = $this->call('POST', '/api/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $validSig,
        ], $payload);

        $res->assertStatus(200)->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->studentStranger->id,
            'my_class_id' => $this->course->id,
            'order_id' => 'pay_Webhook99',
            'amount_paid' => 950.00,
            'status' => 'active',
        ]);
        $this->assertEquals(0, (int) $this->studentStranger->fresh()->coins_balance);

        // Replay of same webhook returns 200 idempotently without duplicate enrollment
        $replay = $this->call('POST', '/api/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $validSig,
        ], $payload);
        $replay->assertStatus(200)->assertJson(['status' => 'already_processed']);
        $this->assertEquals(1, Enrollment::where('order_id', 'pay_Webhook99')->count());
    }

    public function test_razorpay_webhook_get_status_and_vercel_path_preservation()
    {
        $this->get('/api/webhooks/razorpay')
            ->assertStatus(200)
            ->assertJson([
                'status' => 'active',
                'endpoint' => 'razorpay_webhook',
                'method' => 'POST',
            ]);

        $origServer = $_SERVER;
        try {
            $_SERVER['SCRIPT_NAME'] = '/index.php';
            $_SERVER['PHP_SELF'] = '/index.php';
            $_SERVER['SCRIPT_FILENAME'] = base_path('public/index.php');
            $_SERVER['REQUEST_URI'] = '/api/webhooks/razorpay';
            $_SERVER['REQUEST_METHOD'] = 'POST';

            $req = \Illuminate\Http\Request::capture();
            $this->assertSame('', $req->getBaseUrl());
            $this->assertSame('/api/webhooks/razorpay', $req->getPathInfo());
        } finally {
            $_SERVER = $origServer;
        }
    }
}
