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

        $notes = $order['notes'] ?? [];
        if (($notes['user_id'] ?? '') !== (string) $user->id || ($notes['course_id'] ?? '') !== (string) $course->id) {
            Log::warning('Razorpay order ownership or course mismatch rejected', [
                'auth_user_id' => $user->id,
                'course_id' => $course->id,
                'order_notes' => $notes,
                'order_id' => $orderId,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Order ownership or course mismatch.',
            ], 422);
        }

        // Recompute expected pricing using the exact coins/coupon/billing cycle bound to the Razorpay order
        try {
            $authoritativePricing = $this->razorpay->calculateCheckoutPricing(
                $user,
                $course,
                ($notes['use_coins'] ?? '0') === '1',
                !empty($notes['coupon_code']) ? $notes['coupon_code'] : null,
                !empty($notes['billing_cycle']) ? $notes['billing_cycle'] : ($validated['billing_cycle'] ?? RazorpayService::BILLING_MONTHLY)
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }

        if (($payment['order_id'] ?? '') !== $orderId) {
            Log::warning('Razorpay payment order_id mismatch', [
                'expected_order_id' => $orderId,
                'payment_order_id' => $payment['order_id'] ?? null,
                'payment_id' => $paymentId,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Payment does not match the created order.',
            ], 422);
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

            return response()->json([
                'status' => 'error',
                'message' => 'Payment currency mismatch.',
            ], 422);
        }

        $expectedPaise = $authoritativePricing['payable_paise'];
        if ((int) ($order['amount'] ?? -1) !== $expectedPaise || (int) ($payment['amount'] ?? -1) !== $expectedPaise) {
            Log::warning('Razorpay amount mismatch rejected', [
                'expected_paise' => $expectedPaise,
                'order_amount' => $order['amount'] ?? null,
                'payment_amount' => $payment['amount'] ?? null,
                'payment_id' => $paymentId,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Payment amount mismatch detected.',
            ], 422);
        }

        $paymentStatus = strtolower((string) ($payment['status'] ?? ''));
        if ($paymentStatus === 'failed') {
            $reason = $payment['error_description'] ?? 'Transaction declined.';
            return response()->json([
                'status' => 'error',
                'message' => 'Payment failed: ' . $reason,
            ], 422);
        }

        if ($paymentStatus !== 'captured') {
            Log::info('Non-captured Razorpay payment rejected pending capture', [
                'payment_id' => $paymentId,
                'status' => $paymentStatus,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => "Payment status is '{$paymentStatus}' and not captured yet. Enrollment activates only after capture.",
            ], 422);
        }

        return $this->finalizeEnrollmentTransaction($user, $course, $batch, $authoritativePricing, $paymentId, 'payment_done');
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
        string $notifyType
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

        if ($notifyType === 'course_enrolled') {
            session()->flash('notify_type', 'course_enrolled');
            session()->flash('notify_title', 'Mabroor! Course Enrolled');
            session()->flash('notify_msg', 'SubhanAllah! You have successfully enrolled in <b>' . e($course->name) . '</b>. Your classroom and Sanad portal are ready.');
        } else {
            session()->flash('notify_type', 'payment_done');
            session()->flash('notify_title', 'Alhamdulillah! Payment Received');
            session()->flash('notify_msg', 'Your payment of ₹' . number_format($pricing['payable'], 2) . ' for <b>' . e($course->name) . '</b> was received successfully. Order Ref: #' . e($referenceId));
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Enrollment confirmed!',
            'redirect_url' => route('enrollments.my_courses'),
        ]);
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
}
