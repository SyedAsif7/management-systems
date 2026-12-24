<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\MyClass;
use App\User;
use Illuminate\Support\Facades\Http;

class RazorpayService
{
    protected const BASE_URL = 'https://api.razorpay.com/v1';

    public const BILLING_MONTHLY = 'monthly';
    public const BILLING_HALF_YEARLY = 'half_yearly';
    public const BILLING_YEARLY = 'yearly';

    /**
     * Normalize and validate the checkout billing cycle key.
     *
     * @throws \InvalidArgumentException
     */
    public function normalizeBillingCycle(?string $billingCycle = null): string
    {
        $cycle = strtolower(trim((string) ($billingCycle ?: self::BILLING_MONTHLY)));

        if (!in_array($cycle, [self::BILLING_MONTHLY, self::BILLING_HALF_YEARLY, self::BILLING_YEARLY], true)) {
            throw new \InvalidArgumentException('Unsupported billing plan selected.');
        }

        return $cycle;
    }

    /**
     * Authoritatively compute plan duration and pricing for a billing cycle.
     * Annual billing provides 2 months free (~16.67% discount, e.g. ₹600/mo -> ₹7,200 struck through to ₹6,000/yr)
     * unless overridden on the course model.
     */
    public function computeBillingPlan(MyClass $course, ?string $billingCycle = self::BILLING_MONTHLY): array
    {
        $cycle = $this->normalizeBillingCycle($billingCycle);
        $monthlyFee = max(0.0, round((float) $course->selling_price, 2));
        $isRecurringSubscription = ($course->fee_type === 'monthly_subscription');

        if (!$isRecurringSubscription) {
            $label = $course->fee_type === 'free' || $monthlyFee <= 0
                ? 'Free Program'
                : ($course->fee_type === 'refundable_deposit'
                    ? 'Refundable Course Deposit (One-Time)'
                    : 'One-Time Course Fee');

            return [
                'cycle' => self::BILLING_MONTHLY,
                'months' => 1,
                'label' => $label,
                'short_label' => 'Full Course',
                'monthly_fee' => $monthlyFee,
                'original_price' => $monthlyFee,
                'plan_price' => $monthlyFee,
                'savings' => 0.0,
                'savings_pct' => 0,
                'discount_label' => null,
            ];
        }

        if ($cycle === self::BILLING_HALF_YEARLY) {
            $months = 6;
            $label = '6-Month Plan (Half-Yearly)';
            $shortLabel = '6 Months';
            $originalPrice = round($monthlyFee * 6, 2);
            $override = isset($course->half_yearly_price) ? (float) $course->half_yearly_price : 0.0;
            $planPrice = $monthlyFee <= 0 ? 0.0 : ($override > 0 ? round($override, 2) : $originalPrice);
            $discountLabel = $planPrice < $originalPrice ? 'Semi-Annual Savings' : null;
        } elseif ($cycle === self::BILLING_YEARLY) {
            $months = 12;
            $label = 'Annual Plan (12 Months)';
            $shortLabel = '12 Months';
            $originalPrice = round($monthlyFee * 12, 2);
            $override = isset($course->yearly_price) ? (float) $course->yearly_price : 0.0;
            // 2 months free = 10x monthly fee (equivalent to round(monthly_fee * 12 * (6000 / 7200)))
            $planPrice = $monthlyFee <= 0 ? 0.0 : ($override > 0 ? round($override, 2) : round($monthlyFee * 10, 2));
            $discountLabel = $monthlyFee > 0 ? '2 Months Free' : null;
        } else {
            $months = 1;
            $label = 'Monthly Plan (1 Month)';
            $shortLabel = '1 Month';
            $originalPrice = $monthlyFee;
            $planPrice = $monthlyFee;
            $discountLabel = null;
        }

        $savings = max(0.0, round($originalPrice - $planPrice, 2));
        $savingsPct = $originalPrice > 0 ? (int) round(($savings / $originalPrice) * 100) : 0;

        return [
            'cycle' => $cycle,
            'months' => $months,
            'label' => $label,
            'short_label' => $shortLabel,
            'monthly_fee' => $monthlyFee,
            'original_price' => $originalPrice,
            'plan_price' => $planPrice,
            'savings' => $savings,
            'savings_pct' => $savingsPct,
            'discount_label' => $discountLabel,
        ];
    }

    /**
     * Compute all three supported billing plans for checkout display.
     */
    public function computeAllBillingPlans(MyClass $course): array
    {
        return [
            self::BILLING_MONTHLY => $this->computeBillingPlan($course, self::BILLING_MONTHLY),
            self::BILLING_HALF_YEARLY => $this->computeBillingPlan($course, self::BILLING_HALF_YEARLY),
            self::BILLING_YEARLY => $this->computeBillingPlan($course, self::BILLING_YEARLY),
        ];
    }

    /**
     * Determine whether both Razorpay public key and webhook/API secret are configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->getKey()) && !empty($this->getSecret());
    }

    public function getKey(): ?string
    {
        $key = config('services.razorpay.key');
        return is_string($key) && trim($key) !== '' ? trim($key) : null;
    }

    public function getSecret(): ?string
    {
        $secret = config('services.razorpay.secret');
        return is_string($secret) && trim($secret) !== '' ? trim($secret) : null;
    }

    public function getWebhookSecret(): ?string
    {
        $secret = config('services.razorpay.webhook_secret');
        return is_string($secret) && trim($secret) !== '' ? trim($secret) : null;
    }

    /**
     * Verify Razorpay server-to-server Webhook X-Razorpay-Signature HMAC-SHA256.
     */
    public function verifyWebhookSignature(string $rawPayload, string $signature): bool
    {
        $secret = $this->getWebhookSecret();
        if (!$secret || $rawPayload === '' || trim($signature) === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);
        return hash_equals($expected, trim($signature));
    }

    public function getCurrency(): string
    {
        $currency = config('services.razorpay.currency', 'INR');
        return strtoupper(trim((string) $currency)) ?: 'INR';
    }

    /**
     * Authoritatively compute course checkout pricing from database records.
     * Client-submitted prices, discounts, or coin values are never trusted.
     *
     * @throws \InvalidArgumentException when a supplied coupon is invalid or inapplicable
     */
    public function calculateCheckoutPricing(
        User $user,
        MyClass $course,
        bool $useCoins = false,
        ?string $couponCode = null,
        ?string $billingCycle = self::BILLING_MONTHLY
    ): array {
        $plan = $this->computeBillingPlan($course, $billingCycle);
        $basePrice = $plan['plan_price'];
        $coupon = null;
        $normalizedCouponCode = null;
        $couponDiscount = 0.0;

        if ($couponCode !== null && trim($couponCode) !== '') {
            $normalizedCouponCode = strtoupper(trim($couponCode));
            $coupon = Coupon::where('code', $normalizedCouponCode)->first();

            if (!$coupon) {
                throw new \InvalidArgumentException('Invalid coupon code.');
            }

            if (!$coupon->isValidForAmount($basePrice)) {
                if ($coupon->min_order_amount && $basePrice < $coupon->min_order_amount) {
                    throw new \InvalidArgumentException("Coupon requires a minimum order of ₹{$coupon->min_order_amount}.");
                }
                if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
                    throw new \InvalidArgumentException('Coupon usage limit has been reached.');
                }
                throw new \InvalidArgumentException('Coupon is expired or inactive.');
            }

            $couponDiscount = $coupon->calculateDiscount($basePrice);
        }

        $afterCoupon = max(0.0, round($basePrice - $couponDiscount, 2));
        $coinDiscount = 0.0;
        $coinsUsed = 0;

        if ($useCoins && $afterCoupon > 0 && $user->user_type === 'student') {
            $availableCoins = CoinService::getBalance($user);
            if ($availableCoins > 0) {
                $rawCoin = CoinService::calculateDiscount($availableCoins, $basePrice);
                $cappedDiscount = min((float) $rawCoin['discount_amount'], $afterCoupon);
                // Keep payable at Razorpay's minimum ₹1.00 if coin discount doesn't cover 100%
                $tentativePayable = round($afterCoupon - $cappedDiscount, 2);
                if ($afterCoupon >= 1.0 && $tentativePayable > 0 && $tentativePayable < 1.0) {
                    $cappedDiscount = max(0.0, round($afterCoupon - 1.0, 2));
                }
                $coinsUsed = min($availableCoins, (int) round($cappedDiscount * 10));
                $coinDiscount = min(round($coinsUsed / 10, 2), $afterCoupon);
            }
        }

        $payable = max(0.0, round($afterCoupon - $coinDiscount, 2));

        return [
            'billing_cycle' => $plan['cycle'],
            'billing_months' => $plan['months'],
            'billing_label' => $plan['label'],
            'monthly_fee' => $plan['monthly_fee'],
            'original_plan_price' => $plan['original_price'],
            'plan_savings' => $plan['savings'],
            'base_price' => $basePrice,
            'coupon' => $coupon,
            'coupon_code' => $normalizedCouponCode,
            'coupon_discount' => $couponDiscount,
            'coins_used' => $coinsUsed,
            'coin_discount' => $coinDiscount,
            'payable' => $payable,
            'payable_paise' => (int) round($payable * 100),
            'currency' => $this->getCurrency(),
        ];
    }

    /**
     * Create a server-side Razorpay order for the exact computed payable amount.
     *
     * @throws \RuntimeException on missing configuration or Razorpay API errors
     */
    public function createOrder(User $user, MyClass $course, array $pricing): array
    {
        $key = $this->getKey();
        $secret = $this->getSecret();

        if (!$key || !$secret) {
            throw new \RuntimeException('Razorpay gateway credentials are not configured.');
        }

        if (($pricing['payable_paise'] ?? 0) <= 0) {
            throw new \InvalidArgumentException('Cannot create Razorpay order for zero payable amount.');
        }

        $receipt = sprintf('ALTQ_%d_%d_%d', $user->id, $course->id, time());

        $response = Http::withBasicAuth($key, $secret)
            ->timeout(15)
            ->acceptJson()
            ->post(self::BASE_URL . '/orders', [
                'amount' => $pricing['payable_paise'],
                'currency' => $pricing['currency'],
                'receipt' => $receipt,
                'payment_capture' => 1,
                'notes' => [
                    'user_id' => (string) $user->id,
                    'course_id' => (string) $course->id,
                    'billing_cycle' => (string) ($pricing['billing_cycle'] ?? self::BILLING_MONTHLY),
                    'billing_months' => (string) ($pricing['billing_months'] ?? 1),
                    'use_coins' => $pricing['coins_used'] > 0 ? '1' : '0',
                    'coupon_code' => (string) ($pricing['coupon_code'] ?? ''),
                    'expected_paise' => (string) $pricing['payable_paise'],
                ],
            ]);

        if (!$response->successful()) {
            $err = $response->json('error.description') ?? $response->body();
            throw new \RuntimeException('Razorpay order creation failed: ' . $err);
        }

        $order = $response->json();
        if (empty($order['id'])) {
            throw new \RuntimeException('Razorpay order response missing order ID.');
        }

        return $order;
    }

    /**
     * Verify the Razorpay Checkout HMAC-SHA256 signature using the configured secret.
     */
    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $secret = $this->getSecret();
        if (!$secret || $orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Fetch authoritative order details from Razorpay Orders API.
     */
    public function fetchOrder(string $orderId): array
    {
        $key = $this->getKey();
        $secret = $this->getSecret();

        if (!$key || !$secret) {
            throw new \RuntimeException('Razorpay gateway credentials are not configured.');
        }

        $response = Http::withBasicAuth($key, $secret)
            ->timeout(15)
            ->acceptJson()
            ->get(self::BASE_URL . '/orders/' . urlencode($orderId));

        if (!$response->successful()) {
            $err = $response->json('error.description') ?? $response->body();
            throw new \RuntimeException('Unable to retrieve Razorpay order: ' . $err);
        }

        return $response->json() ?: [];
    }

    /**
     * Fetch authoritative payment details from Razorpay Payments API.
     */
    public function fetchPayment(string $paymentId): array
    {
        $key = $this->getKey();
        $secret = $this->getSecret();

        if (!$key || !$secret) {
            throw new \RuntimeException('Razorpay gateway credentials are not configured.');
        }

        $response = Http::withBasicAuth($key, $secret)
            ->timeout(15)
            ->acceptJson()
            ->get(self::BASE_URL . '/payments/' . urlencode($paymentId));

        if (!$response->successful()) {
            $err = $response->json('error.description') ?? $response->body();
            throw new \RuntimeException('Unable to retrieve Razorpay payment: ' . $err);
        }

        return $response->json() ?: [];
    }
}
