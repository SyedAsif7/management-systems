<?php

namespace Tests\Feature;

use App\Models\CoinTransaction;
use App\Models\Coupon;
use App\Models\Enrollment;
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

class RazorpayCheckoutSecurityTest extends TestCase
{
    private const TEST_KEY = 'rzp_test_altaqwa_unit';
    private const TEST_SECRET = 'sec_test_altaqwa_super_secret_123';

    protected $student;
    protected $otherStudent;
    protected $course;
    protected $batch;

    protected function setUp(): void
    {
        parent::setUp();

        // Strictly isolate tests onto in-memory SQLite so production TiDB is never touched.
        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('mysql');
        DB::purge('sqlite');

        Config::set('services.razorpay.key', self::TEST_KEY);
        Config::set('services.razorpay.secret', self::TEST_SECRET);
        Config::set('services.razorpay.currency', 'INR');

        $this->createTestSchema();

        $this->student = $this->createStudent('student1@altaqwa.test', 1000);
        $this->otherStudent = $this->createStudent('student2@altaqwa.test', 500);

        $this->course = MyClass::create([
            'name' => 'Tafseer-ul-Quran',
            'slug' => 'tafseer-ul-quran-weekend-program',
            'subtitle' => 'Deep Quranic Exegesis',
            'fee_type' => 'one_time',
            'mrp_price' => 2999.00,
            'selling_price' => 1000.00,
            'is_published' => true,
        ]);

        $this->batch = Section::create([
            'name' => 'Weekend Cohort',
            'my_class_id' => $this->course->id,
            'active' => 1,
        ]);
    }

    protected function createTestSchema(): void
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
            $table->integer('class_type_id')->nullable();
            $table->string('slug')->nullable()->unique();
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
            $table->increments('id');
            $table->string('name');
            $table->unsignedInteger('my_class_id');
            $table->integer('teacher_id')->nullable();
            $table->tinyInteger('active')->default(0);
            $table->string('live_room_id')->nullable();
            $table->string('meeting_link')->nullable();
            $table->date('batch_start_date')->nullable();
            $table->string('class_timing')->nullable();
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id');
            $table->unsignedInteger('my_class_id');
            $table->unsignedInteger('section_id')->nullable();
            $table->unsignedInteger('payment_id')->nullable();
            $table->string('order_id')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('fee_type')->default('one_time');
            $table->string('status')->default('active');
            $table->date('valid_until')->nullable();
            $table->boolean('eligible_for_refund')->default(false);
            $table->string('refund_status')->default('none');
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 50)->unique();
            $table->decimal('discount', 10, 2);
            $table->string('type', 30)->default('percentage');
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->decimal('max_discount_amount', 10, 2)->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->integer('amount');
            $table->string('type');
            $table->string('source');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    protected function createStudent(string $email, int $coins): User
    {
        return User::forceCreate([
            'name' => 'Test Student',
            'email' => $email,
            'code' => 'STU_' . uniqid(),
            'username' => 'stu_' . uniqid(),
            'user_type' => 'student',
            'coins_balance' => $coins,
            'password' => Hash::make('secret123'),
        ]);
    }

    protected function signPayload(string $orderId, string $paymentId): string
    {
        return hash_hmac('sha256', $orderId . '|' . $paymentId, self::TEST_SECRET);
    }

    public function test_create_order_uses_authoritative_db_pricing_and_ignores_client_amount()
    {
        $coupon = Coupon::create([
            'code' => 'TAQWA50',
            'discount' => 50,
            'type' => 'percentage',
            'min_order_amount' => 100,
            'status' => 'active',
        ]);

        // Course ₹1000 - 50% coupon (₹500) - max 20% coins on ₹1000 (capped at ₹200 / 2000 coins -> user has 1000 coins = ₹100) = ₹400 = 40000 paise
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_TestServer01',
                'amount' => 40000,
                'currency' => 'INR',
                'status' => 'created',
            ], 200),
        ]);

        $response = $this->actingAs($this->student)->postJson(route('enrollments.create_order'), [
            'course_id' => $this->course->id,
            'use_coins' => true,
            'coupon_code' => $coupon->code,
            'amount' => 1, // Attempted client tamper (should be ignored)
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'created',
                'key' => self::TEST_KEY,
                'order_id' => 'order_TestServer01',
                'amount' => 40000,
                'currency' => 'INR',
                'pricing' => [
                    'base_price' => 1000,
                    'coupon_discount' => 500,
                    'coin_discount' => 100,
                    'coins_used' => 1000,
                    'payable' => 400,
                ],
            ]);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.razorpay.com/v1/orders'
                && $request['amount'] === 40000
                && $request['currency'] === 'INR'
                && $request['notes']['user_id'] === (string) $this->student->id
                && $request['notes']['course_id'] === (string) $this->course->id;
        });
    }

    public function test_valid_signature_and_captured_payment_create_enrollment_redeem_coins_and_increment_coupon()
    {
        $coupon = Coupon::create([
            'code' => 'TAQWA50',
            'discount' => 50,
            'type' => 'percentage',
            'min_order_amount' => 100,
            'status' => 'active',
        ]);

        $orderId = 'order_ValidCapture01';
        $paymentId = 'pay_ValidCapture01';
        $signature = $this->signPayload($orderId, $paymentId);

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId}" => Http::response([
                'id' => $orderId,
                'amount' => 40000,
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '1',
                    'coupon_code' => 'TAQWA50',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$paymentId}" => Http::response([
                'id' => $paymentId,
                'order_id' => $orderId,
                'amount' => 40000,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $response = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
            'use_coins' => true,
            'coupon_code' => 'TAQWA50',
            'amount' => 0, // Attempted tamper in callback is ignored
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->student->id,
            'my_class_id' => $this->course->id,
            'order_id' => $paymentId,
            'amount_paid' => 400.00,
            'status' => 'active',
        ]);

        $this->assertEquals(0, $this->student->fresh()->coins_balance);
        $this->assertEquals(1, $coupon->fresh()->used_count);
        $this->assertEquals(1, CoinTransaction::where('user_id', $this->student->id)->where('type', 'redeem')->count());
    }

    public function test_invalid_signature_is_rejected_and_does_not_enroll()
    {
        Http::fake();

        $response = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => 'order_Fake01',
            'razorpay_payment_id' => 'pay_Fake01',
            'razorpay_signature' => 'tampered_signature_abcdef',
        ]);

        $response->assertStatus(422)
            ->assertJson(['status' => 'error']);

        $this->assertEquals(0, Enrollment::count());
        $this->assertEquals(1000, $this->student->fresh()->coins_balance);
        Http::assertNothingSent();
    }

    public function test_incorrect_amount_in_razorpay_order_or_payment_is_rejected()
    {
        $orderId = 'order_WrongAmount01';
        $paymentId = 'pay_WrongAmount01';
        $signature = $this->signPayload($orderId, $paymentId);

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId}" => Http::response([
                'id' => $orderId,
                'amount' => 100, // ₹1 instead of ₹1000
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$paymentId}" => Http::response([
                'id' => $paymentId,
                'order_id' => $orderId,
                'amount' => 100,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $response = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Payment amount mismatch detected.']);

        $this->assertEquals(0, Enrollment::count());
    }

    public function test_incorrect_currency_is_rejected()
    {
        $orderId = 'order_WrongCurrency01';
        $paymentId = 'pay_WrongCurrency01';
        $signature = $this->signPayload($orderId, $paymentId);

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId}" => Http::response([
                'id' => $orderId,
                'amount' => 100000,
                'currency' => 'USD',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$paymentId}" => Http::response([
                'id' => $paymentId,
                'order_id' => $orderId,
                'amount' => 100000,
                'currency' => 'USD',
                'status' => 'captured',
            ], 200),
        ]);

        $response = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Payment currency mismatch.']);

        $this->assertEquals(0, Enrollment::count());
    }

    public function test_order_ownership_mismatch_and_payment_order_mismatch_are_rejected()
    {
        $orderId = 'order_OtherUser01';
        $paymentId = 'pay_OtherUser01';
        $signature = $this->signPayload($orderId, $paymentId);

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId}" => Http::response([
                'id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->otherStudent->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$paymentId}" => Http::response([
                'id' => $paymentId,
                'order_id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $response = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Order ownership or course mismatch.']);

        // Also verify altered order_id between order and payment fails
        $orderId2 = 'order_Expected02';
        $paymentId2 = 'pay_SwappedOrder02';
        $sig2 = $this->signPayload($orderId2, $paymentId2);

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId2}" => Http::response([
                'id' => $orderId2,
                'amount' => 100000,
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$paymentId2}" => Http::response([
                'id' => $paymentId2,
                'order_id' => 'order_Different99',
                'amount' => 100000,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $response2 = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId2,
            'razorpay_payment_id' => $paymentId2,
            'razorpay_signature' => $sig2,
        ]);

        $response2->assertStatus(422)
            ->assertJsonFragment(['message' => 'Payment does not match the created order.']);

        $this->assertEquals(0, Enrollment::count());
    }

    public function test_failed_and_pending_payments_do_not_enroll()
    {
        $orderId = 'order_StatusCheck01';
        $failedPaymentId = 'pay_Failed01';
        $pendingPaymentId = 'pay_Pending01';

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId}" => Http::response([
                'id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$failedPaymentId}" => Http::response([
                'id' => $failedPaymentId,
                'order_id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'status' => 'failed',
                'error_description' => 'Insufficient funds',
            ], 200),
            "https://api.razorpay.com/v1/payments/{$pendingPaymentId}" => Http::response([
                'id' => $pendingPaymentId,
                'order_id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'status' => 'authorized',
            ], 200),
        ]);

        $failedRes = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $failedPaymentId,
            'razorpay_signature' => $this->signPayload($orderId, $failedPaymentId),
        ]);
        $failedRes->assertStatus(422)
            ->assertJsonFragment(['message' => 'Payment failed: Insufficient funds']);

        $pendingRes = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $pendingPaymentId,
            'razorpay_signature' => $this->signPayload($orderId, $pendingPaymentId),
        ]);
        $pendingRes->assertStatus(422)
            ->assertJson(['status' => 'error']);

        $this->assertEquals(0, Enrollment::count());
    }

    public function test_duplicate_callback_and_payment_replay_are_blocked()
    {
        $orderId = 'order_Replay01';
        $paymentId = 'pay_Replay01';
        $signature = $this->signPayload($orderId, $paymentId);

        Http::fake([
            "https://api.razorpay.com/v1/orders/{$orderId}" => Http::response([
                'id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $this->course->id,
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            "https://api.razorpay.com/v1/payments/{$paymentId}" => Http::response([
                'id' => $paymentId,
                'order_id' => $orderId,
                'amount' => 100000,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $first = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);
        $first->assertStatus(200);

        // Same student replay
        $duplicate = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);
        $duplicate->assertStatus(409);

        // Second student replaying the same payment_id
        $secondCourse = MyClass::create([
            'name' => 'Fiqh Basics',
            'slug' => 'fiqh-basics',
            'fee_type' => 'one_time',
            'selling_price' => 1000.00,
            'is_published' => true,
        ]);

        $crossUserReplay = $this->actingAs($this->otherStudent)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $secondCourse->id,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);
        $crossUserReplay->assertStatus(409);

        $this->assertEquals(1, Enrollment::count());
    }

    public function test_coupon_and_amount_manipulation_attempts_are_blocked()
    {
        Coupon::create([
            'code' => 'MIN2000',
            'discount' => 100,
            'type' => 'percentage',
            'min_order_amount' => 2000,
            'status' => 'active',
        ]);

        Coupon::create([
            'code' => 'EXPIRED50',
            'discount' => 50,
            'type' => 'percentage',
            'valid_to' => now()->subDay(),
            'status' => 'active',
        ]);

        // Below min_order_amount rejected on createOrder
        $resMin = $this->actingAs($this->student)->postJson(route('enrollments.create_order'), [
            'course_id' => $this->course->id,
            'coupon_code' => 'MIN2000',
        ]);
        $resMin->assertStatus(422);

        // Expired coupon rejected on createOrder
        $resExp = $this->actingAs($this->student)->postJson(route('enrollments.create_order'), [
            'course_id' => $this->course->id,
            'coupon_code' => 'EXPIRED50',
        ]);
        $resExp->assertStatus(422);

        // Attacker tries sending fake FREE payment_id & amount=0 without valid 100% coupon
        $resFreeSpoof = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'razorpay_payment_id' => 'FREE-SPOOF99',
            'amount' => 0,
        ]);
        $resFreeSpoof->assertStatus(422);

        // Public coupon endpoint ignores manipulated client amount when course_slug is supplied
        Coupon::create([
            'code' => 'TENOFF',
            'discount' => 10,
            'type' => 'percentage',
            'min_order_amount' => 0,
            'status' => 'active',
        ]);
        $applyRes = $this->postJson(route('public.coupons.apply'), [
            'code' => 'TENOFF',
            'course_slug' => $this->course->slug,
            'amount' => 999999,
        ]);
        $applyRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'discount_amount' => 100, // 10% of DB ₹1000, not ₹999999
                'new_total' => 900,
            ]);

        $this->assertEquals(0, Enrollment::count());
    }

    public function test_free_course_and_hundred_percent_coupon_preserve_free_enrollment()
    {
        Http::fake();

        $freeCourse = MyClass::create([
            'name' => 'Free Seerah Seminar',
            'slug' => 'free-seerah-seminar',
            'fee_type' => 'free',
            'selling_price' => 0,
            'is_published' => true,
        ]);

        $freeGetRes = $this->actingAs($this->student)
            ->get(route('enrollments.checkout', $freeCourse->slug));
        $freeGetRes->assertRedirect(route('enrollments.my_courses'));

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->student->id,
            'my_class_id' => $freeCourse->id,
            'amount_paid' => 0.00,
            'fee_type' => 'free',
        ]);

        // Now test 100% coupon on paid course with another student
        Coupon::create([
            'code' => 'SCHOLAR100',
            'discount' => 100,
            'type' => 'percentage',
            'min_order_amount' => 0,
            'status' => 'active',
        ]);

        $orderRes = $this->actingAs($this->otherStudent)->postJson(route('enrollments.create_order'), [
            'course_id' => $this->course->id,
            'use_coins' => true, // Coins must NOT be consumed when coupon already zeroes total
            'coupon_code' => 'SCHOLAR100',
        ]);
        $orderRes->assertStatus(200)
            ->assertJson([
                'status' => 'free_checkout',
                'amount' => 0,
                'pricing' => [
                    'coins_used' => 0,
                    'payable' => 0,
                ],
            ]);

        $captureRes = $this->actingAs($this->otherStudent)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $this->course->id,
            'use_coins' => true,
            'coupon_code' => 'SCHOLAR100',
        ]);
        $captureRes->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->otherStudent->id,
            'my_class_id' => $this->course->id,
            'amount_paid' => 0.00,
        ]);

        // Coins remain untouched when 100% coupon made payable ₹0
        $this->assertEquals(500, $this->otherStudent->fresh()->coins_balance);
        Http::assertNothingSent();
    }

    public function test_billing_cycle_pricing_calculates_monthly_half_yearly_and_annual_discount_server_side()
    {
        $subCourse = MyClass::create([
            'name' => 'Alima Monthly Scholarship',
            'slug' => 'alima-monthly-scholarship',
            'fee_type' => 'monthly_subscription',
            'mrp_price' => 1200.00,
            'selling_price' => 600.00,
            'is_published' => true,
        ]);

        Section::create([
            'name' => 'Sisters Batch',
            'my_class_id' => $subCourse->id,
        ]);

        // Verify ₹600/mo -> ₹600 monthly, ₹3,600 half-yearly, and ₹7,200 -> ₹6,000 yearly (2 months free)
        $razorpay = app(\App\Services\RazorpayService::class);
        $monthlyPlan = $razorpay->computeBillingPlan($subCourse, 'monthly');
        $halfYearlyPlan = $razorpay->computeBillingPlan($subCourse, 'half_yearly');
        $yearlyPlan = $razorpay->computeBillingPlan($subCourse, 'yearly');

        $this->assertEquals(600.00, $monthlyPlan['plan_price']);
        $this->assertEquals(3600.00, $halfYearlyPlan['plan_price']);
        $this->assertEquals(7200.00, $yearlyPlan['original_price']);
        $this->assertEquals(6000.00, $yearlyPlan['plan_price']);
        $this->assertEquals(1200.00, $yearlyPlan['savings']);

        // Create yearly Razorpay order and verify tampered client amount is ignored (expects ₹6,000 = 600000 paise)
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_yearly_6000',
                'amount' => 600000,
                'currency' => 'INR',
                'status' => 'created',
            ], 200),
            'https://api.razorpay.com/v1/orders/order_yearly_6000' => Http::response([
                'id' => 'order_yearly_6000',
                'amount' => 600000,
                'currency' => 'INR',
                'status' => 'paid',
                'notes' => [
                    'user_id' => (string) $this->student->id,
                    'course_id' => (string) $subCourse->id,
                    'billing_cycle' => 'yearly',
                    'billing_months' => '12',
                    'use_coins' => '0',
                    'coupon_code' => '',
                ],
            ], 200),
            'https://api.razorpay.com/v1/payments/pay_yearly_6000' => Http::response([
                'id' => 'pay_yearly_6000',
                'order_id' => 'order_yearly_6000',
                'amount' => 600000,
                'currency' => 'INR',
                'status' => 'captured',
            ], 200),
        ]);

        $orderRes = $this->actingAs($this->student)->postJson(route('enrollments.create_order'), [
            'course_id' => $subCourse->id,
            'billing_cycle' => 'yearly',
            'use_coins' => false,
            'amount' => 100, // client tamper must be ignored
        ]);

        $orderRes->assertStatus(200)
            ->assertJson([
                'status' => 'created',
                'order_id' => 'order_yearly_6000',
                'amount' => 600000,
                'pricing' => [
                    'billing_cycle' => 'yearly',
                    'billing_months' => 12,
                    'original_plan_price' => 7200.00,
                    'base_price' => 6000.00,
                    'plan_savings' => 1200.00,
                    'payable' => 6000.00,
                ],
            ]);

        // Coupon endpoint also calculates against selected billing_cycle
        Coupon::create([
            'code' => 'YEAR10',
            'discount' => 10,
            'type' => 'percentage',
            'min_order_amount' => 5000,
            'status' => 'active',
        ]);

        $couponMonthlyFail = $this->postJson(route('public.coupons.apply'), [
            'code' => 'YEAR10',
            'course_slug' => $subCourse->slug,
            'billing_cycle' => 'monthly',
        ]);
        $couponMonthlyFail->assertStatus(422);

        $couponYearlyPass = $this->postJson(route('public.coupons.apply'), [
            'code' => 'YEAR10',
            'course_slug' => $subCourse->slug,
            'billing_cycle' => 'yearly',
        ]);
        $couponYearlyPass->assertStatus(200)
            ->assertJson([
                'success' => true,
                'discount_amount' => 600.0,
                'new_total' => 5400.0,
            ]);

        // Capture yearly payment and verify enrollment stores ₹6,000 & yearly tenure
        $signature = hash_hmac('sha256', 'order_yearly_6000|pay_yearly_6000', self::TEST_SECRET);
        $captureRes = $this->actingAs($this->student)->postJson(route('enrollments.capture_razorpay'), [
            'course_id' => $subCourse->id,
            'billing_cycle' => 'yearly',
            'razorpay_order_id' => 'order_yearly_6000',
            'razorpay_payment_id' => 'pay_yearly_6000',
            'razorpay_signature' => $signature,
        ]);

        $captureRes->assertStatus(200)->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->student->id,
            'my_class_id' => $subCourse->id,
            'order_id' => 'pay_yearly_6000',
            'amount_paid' => 6000.00,
            'fee_type' => 'yearly',
        ]);
    }

    public function test_one_time_course_shows_one_time_label_and_never_multiplies_checkout_plan()
    {
        $oneTimeCourse = MyClass::create([
            'name' => 'Certificate in Islamic Public Speaking & Content Creation',
            'slug' => 'certificate-in-islamic-public-speaking-content-creation',
            'fee_type' => 'one_time',
            'mrp_price' => 1999.00,
            'selling_price' => 999.00,
            'is_published' => true,
        ]);

        Section::create([
            'name' => 'Speaking Cohort',
            'my_class_id' => $oneTimeCourse->id,
        ]);

        // Storefront card & course detail show One-Time, never / month
        $cardHtml = view('partials.course_card', [
            'course' => $oneTimeCourse,
            'userEnrolledCourseIds' => [],
        ])->render();
        $this->assertStringContainsString('999', $cardHtml);
        $this->assertStringContainsString('One-Time', $cardHtml);
        $this->assertStringNotContainsString('/ month', $cardHtml);

        $oneTimeCourse->setRelation('faculties', collect());
        $oneTimeCourse->setRelation('sections', collect());
        $oneTimeCourse->setRelation('category', null);

        $detailHtml = view('pages.storefront.course_detail', [
            'course' => $oneTimeCourse,
            'relatedCourses' => collect(),
            'isEnrolled' => false,
            'liveSessions' => collect(),
        ])->render();
        $this->assertStringContainsString('Course Fee', $detailHtml);
        $this->assertStringContainsString('One-Time', $detailHtml);
        $this->assertStringNotContainsString('/ month', $detailHtml);

        // Checkout hides multi-month billing tenure selector for one_time courses
        $checkoutRes = $this->actingAs($this->student)->get(route('enrollments.checkout', $oneTimeCourse->slug));
        $checkoutRes->assertStatus(200);
        $checkoutRes->assertSee('One-Time Course Fee');
        $checkoutRes->assertDontSee('billingPlanSelectorCard');

        // Server-side plan calculation keeps flat ₹999 even if billing_cycle=yearly is tampered
        $razorpay = app(\App\Services\RazorpayService::class);
        $yearlyAttempt = $razorpay->computeBillingPlan($oneTimeCourse, 'yearly');
        $this->assertEquals(999.00, $yearlyAttempt['plan_price']);
        $this->assertEquals(1, $yearlyAttempt['months']);
        $this->assertEquals('One-Time Course Fee', $yearlyAttempt['label']);
    }

    public function test_coin_redemption_toggle_defaults_off_and_preserves_razorpay_minimum_one_rupee()
    {
        // Even with 1000 coins available, checkout starts with Redeem Taqwa Coins OFF
        $res = $this->actingAs($this->student)->get(route('enrollments.checkout', $this->course->slug));
        $res->assertStatus(200);
        $html = $res->getContent();
        $this->assertStringContainsString('id="redeemCoinsSwitch" autocomplete="off">', $html);
        $this->assertStringNotContainsString('id="redeemCoinsSwitch" checked', $html);
        $this->assertStringContainsString('let isCoinRedeemed = false;', $html);
        $this->assertStringContainsString('Pay ₹1,000.00 via Razorpay', $html);

        // If coin discount would drop a ₹1 course to ₹0.80 (< ₹1 Razorpay minimum), keep ₹1.00
        $oneRupeeCourse = MyClass::create([
            'name' => 'One Rupee Test Course',
            'slug' => 'one-rupee-test-course',
            'fee_type' => 'one_time',
            'selling_price' => 1.00,
            'is_published' => true,
        ]);

        $razorpay = app(\App\Services\RazorpayService::class);
        $pricing = $razorpay->calculateCheckoutPricing($this->student, $oneRupeeCourse, true, '', 'monthly');
        $this->assertEquals(1.00, $pricing['payable']);
        $this->assertSame(100, $pricing['payable_paise']);
        $this->assertSame(0, $pricing['coins_used']);
    }
}
