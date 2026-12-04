<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\MyClass;
use App\User;
use Illuminate\Support\Facades\Http;

class RazorpayService
{
    protected const BASE_URL = 'https://api.razorpay.com/v1';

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
    public function calculateCheckoutPricing(User $user, MyClass $course, bool $useCoins = false, ?string $couponCode = null): array
    {
        $basePrice = max(0.0, round((float) $course->selling_price, 2));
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
                $coinsUsed = min($availableCoins, (int) round($cappedDiscount * 10));
                $coinDiscount = min(round($coinsUsed / 10, 2), $afterCoupon);
            }
        }

        $payable = max(0.0, round($afterCoupon - $coinDiscount, 2));

        return [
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
