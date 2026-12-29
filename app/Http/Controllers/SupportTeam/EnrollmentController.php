<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\Section;
use App\Repositories\PaymentRepo;
use App\Services\CoinService;
use App\Services\RazorpayService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    protected $payRepo;
    protected $razorpay;

    public function __construct(PaymentRepo $payRepo, RazorpayService $razorpay)
    {
        $this->payRepo = $payRepo;
        $this->razorpay = $razorpay;
    }

    public function index()
    {
        $user = Auth::user();
        if ($user->user_type === 'student') {
            $enrollments = $this->payRepo->getStudentEnrollments($user->id);
            return view('pages.support_team.enrollments.my_courses', compact('enrollments'));
        }

        $enrollments = Enrollment::with(['student', 'course', 'batch'])->orderBy('id', 'desc')->paginate(30);
        return view('pages.support_team.enrollments.index', compact('enrollments'));
    }

    /**
     * Razorpay Checkout / Instant Free Enrollment
     */
    public function checkout(Request $request, $slug)
    {
        $course = MyClass::where('slug', $slug)->with('sections')->firstOrFail();
        $batch = $course->sections->first();
        $user = Auth::user();

        // Prevent duplicate enrollment on already-enrolled courses
        $existingEnrollment = $this->payRepo->getActiveEnrollment($user->id, $course->id);
        if ($existingEnrollment) {
            return redirect()->route('enrollments.my_courses')
                ->with('flash_info', 'You are already enrolled in ' . $course->name . '.');
        }

        // If free course, enroll immediately without payment gateway
        if ($course->fee_type === 'free' || (float) $course->selling_price == 0.0) {
            DB::transaction(function () use ($user, $course, $batch) {
                if (!$this->payRepo->getActiveEnrollment($user->id, $course->id)) {
                    $this->payRepo->processRazorpayEnrollment(
                        $user->id,
                        $course->id,
                        $batch ? $batch->id : null,
                        'FREE-' . strtoupper(uniqid()),
                        0.00,
                        'free'
                    );
                }
            });

            session()->flash('notify_type', 'course_enrolled');
            session()->flash('notify_title', 'Mabroor! Course Enrolled');
            session()->flash('notify_msg', 'SubhanAllah! You have successfully enrolled in <b>' . e($course->name) . '</b>. Your classroom and Sanad portal are ready.');

            return redirect()->route('enrollments.my_courses')->with('flash_success', 'SubhanAllah! You have successfully enrolled in ' . $course->name);
        }

        $coinsBalance = CoinService::getBalance($user);
        $billingPlans = $this->razorpay->computeAllBillingPlans($course);
        $planCoinDiscounts = [];
        foreach ($billingPlans as $cycleKey => $planData) {
            $planCoinDiscounts[$cycleKey] = CoinService::calculateDiscount($coinsBalance, (float) $planData['plan_price']);
        }
        $coinDiscount = $planCoinDiscounts[RazorpayService::BILLING_MONTHLY];
        $razorpayKey = $this->razorpay->getKey();
        $razorpayConfigured = $this->razorpay->isConfigured();

        return view('pages.support_team.enrollments.checkout', compact(
            'course',
            'batch',
            'coinsBalance',
            'coinDiscount',
            'billingPlans',
            'planCoinDiscounts',
            'razorpayKey',
            'razorpayConfigured'
        ));
    }

    /**
     * Create a server-side Razorpay order using authoritative DB pricing, coins, and coupons.
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|integer|exists:my_classes,id',
            'use_coins' => 'nullable|boolean',
            'coupon_code' => 'nullable|string|max:50',
            'billing_cycle' => 'nullable|in:monthly,half_yearly,yearly',
        ]);

        $user = Auth::user();
        $course = MyClass::findOrFail($validated['course_id']);

        if (!$course->is_published) {
            return response()->json([
                'status' => 'error',
                'message' => 'This course is currently unavailable for enrollment.',
            ], 422);
        }

        if ($this->payRepo->getActiveEnrollment($user->id, $course->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are already enrolled in this course.',
                'redirect_url' => route('enrollments.my_courses'),
            ], 409);
        }

        try {
            $pricing = $this->razorpay->calculateCheckoutPricing(
                $user,
                $course,
                $request->boolean('use_coins'),
                $validated['coupon_code'] ?? null,
                $validated['billing_cycle'] ?? RazorpayService::BILLING_MONTHLY
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        // Valid free or 100%-discounted checkout skips Razorpay order creation
        if ($pricing['payable_paise'] <= 0) {
            return response()->json([
                'status' => 'free_checkout',
                'amount' => 0,
                'currency' => $pricing['currency'],
                'pricing' => [
                    'billing_cycle' => $pricing['billing_cycle'],
                    'billing_months' => $pricing['billing_months'],
                    'monthly_fee' => $pricing['monthly_fee'],
                    'original_plan_price' => $pricing['original_plan_price'],
                    'base_price' => $pricing['base_price'],
                    'plan_savings' => $pricing['plan_savings'],
                    'coupon_discount' => $pricing['coupon_discount'],
                    'coin_discount' => $pricing['coin_discount'],
                    'coins_used' => $pricing['coins_used'],
                    'payable' => 0.0,
                ],
            ]);
        }

        if (!$this->razorpay->isConfigured()) {
            Log::warning('Razorpay order requested while gateway credentials are unconfigured.', [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Online Razorpay payments are not yet configured. Please contact Admissions on WhatsApp (+91 90769 99639).',
            ], 503);
        }

        try {
            $order = $this->razorpay->createOrder($user, $course, $pricing);

            return response()->json([
                'status' => 'created',
                'key' => $this->razorpay->getKey(),
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
                'pricing' => [
                    'billing_cycle' => $pricing['billing_cycle'],
                    'billing_months' => $pricing['billing_months'],
                    'monthly_fee' => $pricing['monthly_fee'],
                    'original_plan_price' => $pricing['original_plan_price'],
                    'base_price' => $pricing['base_price'],
                    'plan_savings' => $pricing['plan_savings'],
                    'coupon_discount' => $pricing['coupon_discount'],
                    'coin_discount' => $pricing['coin_discount'],
                    'coins_used' => $pricing['coins_used'],
                    'payable' => $pricing['payable'],
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay createOrder failed', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to initialize payment gateway right now. Please try again shortly.',
            ], 502);
        }
    }

    /**
     * Verify Razorpay signature + order/payment details server-side and fulfill enrollment atomically.
     */
    public function captureRazorpay(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|integer|exists:my_classes,id',
            'use_coins' => 'nullable|boolean',
            'coupon_code' => 'nullable|string|max:50',
            'billing_cycle' => 'nullable|in:monthly,half_yearly,yearly',
            'razorpay_order_id' => 'nullable|string|max:100',
            'razorpay_payment_id' => 'nullable|string|max:100',
            'razorpay_signature' => 'nullable|string|max:256',
        ]);

        $course = MyClass::findOrFail($validated['course_id']);
        $batch = Section::where('my_class_id', $course->id)->first();
        $user = Auth::user();

        if (!$course->is_published) {
            return response()->json([
                'status' => 'error',
                'message' => 'This course is currently unavailable for enrollment.',
            ], 422);
        }

        // Duplicate enrollment & payment replay check
        if ($this->payRepo->getActiveEnrollment($user->id, $course->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are already enrolled in this course.',
                'redirect_url' => route('enrollments.my_courses'),
            ], 409);
        }

        $submittedPaymentId = trim((string) ($validated['razorpay_payment_id'] ?? ''));
        if ($submittedPaymentId !== '' && Enrollment::where('order_id', $submittedPaymentId)->exists()) {
            Log::warning('Duplicate Razorpay payment callback replay blocked', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'payment_id' => $submittedPaymentId,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'This payment reference has already been processed.',
            ], 409);
        }

        try {
            $pricing = $this->razorpay->calculateCheckoutPricing(
                $user,
                $course,
                $request->boolean('use_coins'),
                $validated['coupon_code'] ?? null,
                $validated['billing_cycle'] ?? RazorpayService::BILLING_MONTHLY
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        // Path A: Free or 100%-coupon checkout (only when server-computed payable == 0)
        if ($pricing['payable_paise'] <= 0) {
            $freeRef = 'FREE-' . ($pricing['coupon_code'] ? $pricing['coupon_code'] . '-' : '') . strtoupper(Str::random(8));

            return $this->finalizeEnrollmentTransaction($user, $course, $batch, $pricing, $freeRef, 'course_enrolled');
        }

        // Path B: Paid checkout requires full Razorpay order, payment, and signature verification
        $orderId = trim((string) ($validated['razorpay_order_id'] ?? ''));
        $paymentId = $submittedPaymentId;
        $signature = trim((string) ($validated['razorpay_signature'] ?? ''));

        if ($orderId === '' || $paymentId === '' || $signature === '') {
            Log::warning('Incomplete Razorpay payment verification payload rejected', [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Missing Razorpay payment verification credentials.',
            ], 422);
        }

        if (!$this->razorpay->isConfigured()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment gateway is not configured on this server.',
            ], 503);
        }

        if (!$this->razorpay->verifySignature($orderId, $paymentId, $signature)) {
            Log::warning('Razorpay signature verification failed', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'order_id' => $orderId,
                'payment_id' => $paymentId,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Payment signature verification failed. Please contact support if an amount was debited.',
            ], 422);
        }

        try {
            $order = $this->razorpay->fetchOrder($orderId);
            $payment = $this->razorpay->fetchPayment($paymentId);
        } catch (\Throwable $e) {
            Log::error('Razorpay API lookup failed during verification', [
                'user_id' => $user->id,
                'order_id' => $orderId,
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Could not verify payment status with Razorpay. Please contact support.',
            ], 502);
        }

        $verified = $this->verifyAuthoritativeOrderAndPayment(
            $user,
            $course,
            $order,
            $payment,
            $orderId,
            $paymentId,
            $validated['billing_cycle'] ?? null
        );
        if (isset($verified['error'])) {
            return response()->json([
                'status' => 'error',
                'message' => $verified['error']['message'],
            ], $verified['error']['code']);
        }

        return $this->finalizeEnrollmentTransaction($user, $course, $batch, $verified['pricing'], $paymentId, 'payment_done');
    }

    /**
     * Razorpay Server-to-Server Webhook (payment.captured / order.paid)
     * Authenticated strictly via X-Razorpay-Signature HMAC-SHA256.
     */
    public function handleRazorpayWebhook(Request $request)
    {
        $webhookSecret = $this->razorpay->getWebhookSecret();
        if (!$webhookSecret) {
            return response()->json([
                'status' => 'error',
                'message' => 'Razorpay webhook secret is not configured.',
            ], 503);
        }

        $rawBody = (string) $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        if (!$this->razorpay->verifyWebhookSignature($rawBody, $signature)) {
            Log::warning('Rejected Razorpay webhook with invalid or missing signature.');
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid webhook signature.',
            ], 401);
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid JSON payload.'], 400);
        }

        $event = strtolower((string) ($payload['event'] ?? ''));
        if (!in_array($event, ['payment.captured', 'order.paid'], true)) {
            return response()->json(['status' => 'ignored', 'event' => $event], 200);
        }

        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $orderEntity = $payload['payload']['order']['entity'] ?? [];
        $paymentId = trim((string) ($paymentEntity['id'] ?? ''));
        $orderId = trim((string) ($paymentEntity['order_id'] ?? ($orderEntity['id'] ?? '')));

        if ($paymentId === '' || $orderId === '') {
            return response()->json(['status' => 'ignored', 'reason' => 'missing_ids'], 200);
        }

        if (Enrollment::where('order_id', $paymentId)->exists()) {
            return response()->json(['status' => 'already_processed'], 200);
        }

        try {
            $order = $this->razorpay->fetchOrder($orderId);
            $payment = $this->razorpay->fetchPayment($paymentId);
        } catch (\Throwable $e) {
            Log::error('Razorpay webhook API verification failed', [
                'order_id' => $orderId,
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Upstream verification failed.'], 502);
        }

        $notes = $order['notes'] ?? [];
        $user = User::find((int) ($notes['user_id'] ?? 0));
        $course = MyClass::find((int) ($notes['course_id'] ?? 0));
        if (!$user || !$course) {
            return response()->json(['status' => 'ignored', 'reason' => 'user_or_course_not_found'], 200);
        }

        if ($this->payRepo->getActiveEnrollment($user->id, $course->id)) {
            return response()->json(['status' => 'already_enrolled'], 200);
        }

        $verified = $this->verifyAuthoritativeOrderAndPayment($user, $course, $order, $payment, $orderId, $paymentId);
        if (isset($verified['error'])) {
            return response()->json(['status' => 'error', 'message' => $verified['error']['message']], $verified['error']['code']);
        }

        $batch = Section::where('my_class_id', $course->id)->first();
        return $this->finalizeEnrollmentTransaction($user, $course, $batch, $verified['pricing'], $paymentId, 'payment_done', false);
    }

    /**
     * Validate fetched Razorpay order + payment records strictly against server-side pricing and ownership.
     */
    protected function verifyAuthoritativeOrderAndPayment(
        User $user,
        MyClass $course,
        array $order,
        array $payment,
        string $orderId,
        string $paymentId,
        ?string $fallbackBillingCycle = null
    ): array {
        $notes = $order['notes'] ?? [];
        if (($notes['user_id'] ?? '') !== (string) $user->id || ($notes['course_id'] ?? '') !== (string) $course->id) {
            Log::warning('Razorpay order ownership or course mismatch rejected', [
                'auth_user_id' => $user->id,
                'course_id' => $course->id,
                'order_notes' => $notes,
                'order_id' => $orderId,
            ]);

            return ['error' => ['code' => 422, 'message' => 'Order ownership or course mismatch.']];
        }

        try {
            $authoritativePricing = $this->razorpay->calculateCheckoutPricing(
                $user,
                $course,
                ($notes['use_coins'] ?? '0') === '1',
                !empty($notes['coupon_code']) ? $notes['coupon_code'] : null,
                !empty($notes['billing_cycle']) ? $notes['billing_cycle'] : ($fallbackBillingCycle ?? RazorpayService::BILLING_MONTHLY)
            );
        } catch (\InvalidArgumentException $e) {
            return ['error' => ['code' => 422, 'message' => $e->getMessage()]];
        }

        if (($payment['order_id'] ?? '') !== $orderId) {
            Log::warning('Razorpay payment order_id mismatch', [
                'expected_order_id' => $orderId,
                'payment_order_id' => $payment['order_id'] ?? null,
                'payment_id' => $paymentId,
            ]);

            return ['error' => ['code' => 422, 'message' => 'Payment does not match the created order.']];
        }

        $expectedCurrency = $authoritativePricing['currency'];
        $orderCurrency = strtoupper((string) ($order['currency'] ?? ''));
        $paymentCurrency = strtoupper((string) ($payment['currency'] ?? ''));

        if ($orderCurrency !== $expectedCurrency || $paymentCurrency !== $expectedCurrency) {
            Log::warning('Razorpay currency mismatch rejected', [
                'expected' => $expectedCurrency,
                'order_currency' => $orderCurrency,
                'payment_currency' => $paymentCurrency,
                'payment_id' => $paymentId,
            ]);

            return ['error' => ['code' => 422, 'message' => 'Payment currency mismatch.']];
        }

        $expectedPaise = $authoritativePricing['payable_paise'];
        if ((int) ($order['amount'] ?? -1) !== $expectedPaise || (int) ($payment['amount'] ?? -1) !== $expectedPaise) {
            Log::warning('Razorpay amount mismatch rejected', [
                'expected_paise' => $expectedPaise,
                'order_amount' => $order['amount'] ?? null,
                'payment_amount' => $payment['amount'] ?? null,
                'payment_id' => $paymentId,
            ]);

            return ['error' => ['code' => 422, 'message' => 'Payment amount mismatch detected.']];
        }

        $paymentStatus = strtolower((string) ($payment['status'] ?? ''));
        if ($paymentStatus === 'failed') {
            $reason = $payment['error_description'] ?? 'Transaction declined.';
            return ['error' => ['code' => 422, 'message' => 'Payment failed: ' . $reason]];
        }

        if ($paymentStatus !== 'captured') {
            Log::info('Non-captured Razorpay payment rejected pending capture', [
                'payment_id' => $paymentId,
                'status' => $paymentStatus,
            ]);

            return ['error' => ['code' => 422, 'message' => "Payment status is '{$paymentStatus}' and not captured yet. Enrollment activates only after capture."]];
        }

        return ['pricing' => $authoritativePricing];
    }

    /**
     * Atomically verify final locks, redeem coins, increment coupon usage, and create enrollment.
     */
    protected function finalizeEnrollmentTransaction(
        User $user,
        MyClass $course,
        ?Section $batch,
        array $pricing,
        string $referenceId,
        string $notifyType,
        bool $flashSession = true
    ) {
        try {
            DB::transaction(function () use ($user, $course, $batch, $pricing, $referenceId) {
                $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

                if ($this->payRepo->getActiveEnrollment($lockedUser->id, $course->id)) {
                    throw new \DomainException('ALREADY_ENROLLED');
                }

                if (Enrollment::where('order_id', $referenceId)->exists()) {
                    throw new \DomainException('DUPLICATE_REFERENCE');
                }

                if ($pricing['coins_used'] > 0) {
                    if (CoinService::getBalance($lockedUser) < $pricing['coins_used']) {
                        throw new \InvalidArgumentException('Insufficient Taqwa Coins balance for redemption.');
                    }

                    $redeemed = CoinService::redeemCoins(
                        $lockedUser,
                        (int) $pricing['coins_used'],
                        'course_discount',
                        'Redeemed ' . (int) $pricing['coins_used'] . ' Taqwa Coins for discount on ' . $course->name
                    );

                    if (!$redeemed) {
                        throw new \InvalidArgumentException('Unable to redeem Taqwa Coins.');
                    }
                }

                if (!empty($pricing['coupon'])) {
                    $lockedCoupon = Coupon::where('id', $pricing['coupon']->id)->lockForUpdate()->first();
                    if (!$lockedCoupon || !$lockedCoupon->isValidForAmount($pricing['base_price'])) {
                        throw new \InvalidArgumentException('Coupon is no longer valid or has reached its usage limit.');
                    }
                    $lockedCoupon->increment('used_count');
                }

                $billingCycle = $pricing['billing_cycle'] ?? RazorpayService::BILLING_MONTHLY;
                $billingMonths = $course->fee_type === 'free' ? null : (int) ($pricing['billing_months'] ?? 1);
                $enrollmentFeeType = $course->fee_type ?: 'one_time';
                if (!in_array($course->fee_type, ['free', 'refundable_deposit'], true) && $billingCycle !== RazorpayService::BILLING_MONTHLY) {
                    $enrollmentFeeType = $billingCycle;
                }

                $this->payRepo->processRazorpayEnrollment(
                    $lockedUser->id,
                    $course->id,
                    $batch ? $batch->id : null,
                    $referenceId,
                    $pricing['payable'],
                    $enrollmentFeeType,
                    $billingMonths
                );
            });
        } catch (\DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage() === 'ALREADY_ENROLLED'
                    ? 'You are already enrolled in this course.'
                    : 'This payment reference has already been processed.',
                'redirect_url' => route('enrollments.my_courses'),
            ], 409);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        if ($flashSession && $requestHasSession = ($this->requestHasSessionSafe())) {
            if ($notifyType === 'course_enrolled') {
                session()->flash('notify_type', 'course_enrolled');
                session()->flash('notify_title', 'Mabroor! Course Enrolled');
                session()->flash('notify_msg', 'SubhanAllah! You have successfully enrolled in <b>' . e($course->name) . '</b>. Your classroom and Sanad portal are ready.');
            } else {
                session()->flash('notify_type', 'payment_done');
                session()->flash('notify_title', 'Alhamdulillah! Payment Received');
                session()->flash('notify_msg', 'Your payment of ₹' . number_format($pricing['payable'], 2) . ' for <b>' . e($course->name) . '</b> was received successfully. Order Ref: #' . e($referenceId));
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Enrollment confirmed!',
            'redirect_url' => route('enrollments.my_courses'),
        ]);
    }

    protected function requestHasSessionSafe(): bool
    {
        try {
            return request()->hasSession();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Accountant Refund Queue for refundable deposit courses
     */
    public function refundQueue()
    {
        $pendingRefunds = $this->payRepo->getRefundEligibleEnrollments();
        return view('pages.support_team.enrollments.refund_queue', compact('pendingRefunds'));
    }

    public function processRefund(Request $request, $id)
    {
        $this->payRepo->markRefundProcessed($id);
        return back()->with('flash_success', 'Refund marked as processed successfully!');
    }

    /**
     * Save teacher/admin manual subject-wise Result Card marks, Report Card progress, & completion status.
     */
    public function saveMarksheet(Request $request, $enrollment_id)
    {
        $enrollment = Enrollment::with(['student', 'course'])->findOrFail($enrollment_id);

        $validated = $request->validate([
            'status' => 'nullable|in:active,completed,scholarship,expired',
            'subjects' => 'nullable|array|max:30',
            'subjects.*' => 'nullable|string|max:180',
            'max_marks' => 'nullable|array|max:30',
            'max_marks.*' => 'nullable|numeric|min:1|max:1000',
            'obtained_marks' => 'nullable|array|max:30',
            'obtained_marks.*' => 'nullable|numeric|min:0|max:1000',
            'attendance_pct' => 'nullable|numeric|min:0|max:100',
            'classes_attended' => 'nullable|string|max:60',
            'assignments_grade' => 'nullable|string|max:60',
            'punctuality_rating' => 'nullable|string|max:60',
            'conduct_rating' => 'nullable|string|max:60',
            'participation_rating' => 'nullable|string|max:60',
            'teacher_remarks' => 'nullable|string|max:600',
            'dean_remarks' => 'nullable|string|max:600',
        ]);

        $subjects = $validated['subjects'] ?? [];
        $maxArr = $validated['max_marks'] ?? [];
        $obtArr = $validated['obtained_marks'] ?? [];
        $entries = [];

        foreach ($subjects as $idx => $rawName) {
            $name = trim((string) $rawName);
            if ($name === '') {
                continue;
            }
            $max = isset($maxArr[$idx]) && is_numeric($maxArr[$idx]) ? (float) $maxArr[$idx] : 100.0;
            $max = max(1.0, $max);
            $obt = isset($obtArr[$idx]) && is_numeric($obtArr[$idx]) ? (float) $obtArr[$idx] : 0.0;
            $obt = max(0.0, min($max, $obt));

            $pct = round(($obt / $max) * 100, 1);
            $grade = $pct >= 90 ? 'A+'
                : ($pct >= 80 ? 'A'
                : ($pct >= 70 ? 'B+'
                : ($pct >= 60 ? 'B'
                : ($pct >= 50 ? 'C'
                : ($pct >= 40 ? 'Pass' : 'Fail')))));

            $entries[] = [
                'subject' => $name,
                'max_marks' => $max,
                'obtained_marks' => $obt,
                'percentage' => $pct,
                'grade' => $grade,
            ];
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'marksheet_marks')) {
            $enrollment->marksheet_marks = $entries;
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'report_card_data')) {
            $existingRc = is_array($enrollment->report_card_data) ? $enrollment->report_card_data : [];
            $rcPayload = [
                'attendance_pct' => isset($validated['attendance_pct']) && $validated['attendance_pct'] !== null
                    ? round((float) $validated['attendance_pct'], 1)
                    : ($existingRc['attendance_pct'] ?? 92.0),
                'classes_attended' => trim((string) ($validated['classes_attended'] ?? ($existingRc['classes_attended'] ?? 'Regular Halqa Attendance'))),
                'assignments_grade' => trim((string) ($validated['assignments_grade'] ?? ($existingRc['assignments_grade'] ?? 'Excellent'))),
                'punctuality_rating' => trim((string) ($validated['punctuality_rating'] ?? ($existingRc['punctuality_rating'] ?? 'Excellent'))),
                'conduct_rating' => trim((string) ($validated['conduct_rating'] ?? ($existingRc['conduct_rating'] ?? 'Exemplary Adab & Akhlaq'))),
                'participation_rating' => trim((string) ($validated['participation_rating'] ?? ($existingRc['participation_rating'] ?? 'Active & Engaged'))),
                'teacher_remarks' => trim((string) ($validated['teacher_remarks'] ?? ($existingRc['teacher_remarks'] ?? ''))),
                'dean_remarks' => trim((string) ($validated['dean_remarks'] ?? ($existingRc['dean_remarks'] ?? ''))),
            ];
            $enrollment->report_card_data = $rcPayload;
        }

        if (!empty($validated['status'])) {
            $enrollment->status = $validated['status'];
            if ($validated['status'] === 'completed' && \Illuminate\Support\Facades\Schema::hasColumn('enrollments', 'completed_at') && empty($enrollment->completed_at)) {
                $enrollment->completed_at = now();
            }
        }

        $enrollment->save();

        $studentName = $enrollment->student ? $enrollment->student->name : 'Student';
        return back()->with('flash_success', "Saved Result Card, Report Card & status for {$studentName} (" . count($entries) . " subjects).");
    }
}
