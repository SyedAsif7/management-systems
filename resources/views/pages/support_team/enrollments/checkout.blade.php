@extends('layouts.storefront')

@section('title', 'Secure Checkout — ' . $course->name)

@section('content')
@php
    $plans = $billingPlans ?? app(\App\Services\RazorpayService::class)->computeAllBillingPlans($course);
    $planCoins = $planCoinDiscounts ?? [
        'monthly' => $coinDiscount ?? \App\Services\CoinService::calculateDiscount($coinsBalance ?? 0, (float) $plans['monthly']['plan_price']),
        'half_yearly' => \App\Services\CoinService::calculateDiscount($coinsBalance ?? 0, (float) $plans['half_yearly']['plan_price']),
        'yearly' => \App\Services\CoinService::calculateDiscount($coinsBalance ?? 0, (float) $plans['yearly']['plan_price']),
    ];
    $defaultCycle = 'monthly';
    $defaultPlan = $plans[$defaultCycle];
    $defaultCoinInfo = $planCoins[$defaultCycle];
    $coinActive = isset($coinsBalance) && $coinsBalance > 0 && ($defaultCoinInfo['discount_amount'] ?? 0) > 0;
    // Always keep Taqwa Coins switch OFF by default on checkout load
    $initialPayable = $defaultPlan['plan_price'];
@endphp

<style>
    .co-shell {
        max-width: 980px;
        margin: 0 auto;
        padding: 28px 16px 44px;
    }
    .co-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .co-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary);
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none !important;
        padding: 6px 12px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        transition: all 0.2s ease;
    }
    .co-back:hover {
        background: var(--primary-surface);
        border-color: var(--primary-light);
        color: var(--primary-dark);
    }
    .co-secure-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ECFDF5;
        color: #065F46;
        border: 1px solid #A7F3D0;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .co-heading {
        margin-bottom: 20px;
    }
    .co-heading h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 4px;
        line-height: 1.2;
    }
    .co-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 0.9rem;
    }
    .co-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.32fr) minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    .co-card {
        background: #FFFFFF;
        border: 1.5px solid #E5E0D5;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 28px rgba(6, 61, 46, 0.06);
    }
    .co-course-card {
        border-top: 4px solid var(--primary);
        margin-bottom: 14px;
    }
    .co-course-title {
        font-family: var(--font-serif);
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 6px;
        line-height: 1.3;
    }
    .co-course-sub {
        color: var(--muted);
        font-size: 0.86rem;
        line-height: 1.5;
        margin: 0 0 14px;
    }
    .co-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid #EFECE4;
    }
    .co-meta-item {
        background: #FAF9F5;
        border: 1px solid #EBE6D8;
        border-radius: 10px;
        padding: 9px 11px;
    }
    .co-meta-label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
        margin-bottom: 2px;
    }
    .co-meta-val {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
    }
    .co-plan-card {
        margin-bottom: 14px;
    }
    .co-plan-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }
    .co-plan-title {
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--ink);
        margin: 0;
    }
    .co-plan-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .co-plan-option {
        position: relative;
        text-align: left;
        background: #FAF9F5;
        border: 1.5px solid #DED8CA;
        border-radius: 14px;
        padding: 13px 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 6px;
        width: 100%;
    }
    .co-plan-option:hover {
        border-color: var(--primary-light);
        background: #F4FAF7;
    }
    .co-plan-option.active {
        background: #F0F9F4;
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(6, 61, 46, 0.14);
    }
    .co-plan-badge {
        display: inline-block;
        align-self: flex-start;
        background: linear-gradient(135deg, #C9A35A 0%, #DFBA6B 100%);
        color: #03251C;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 2px 7px;
        border-radius: 999px;
        line-height: 1.3;
    }
    .co-plan-name {
        font-size: 0.84rem;
        font-weight: 800;
        color: var(--primary-dark);
        line-height: 1.2;
    }
    .co-plan-sub {
        font-size: 0.72rem;
        color: var(--muted);
        line-height: 1.25;
    }
    .co-plan-price-row {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 2px;
        font-variant-numeric: tabular-nums;
    }
    .co-plan-strike {
        font-size: 0.76rem;
        color: #6B7280;
        text-decoration: line-through;
    }
    .co-plan-amount {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary);
    }
    .co-perk-card {
        background: linear-gradient(135deg, #FCFBF7 0%, #F4EFE2 100%);
        border: 1.5px solid rgba(201, 163, 90, 0.55);
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .co-perk-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .co-perk-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
    }
    .co-perk-sub {
        font-size: 0.78rem;
        color: var(--muted);
        line-height: 1.35;
    }
    .co-switch-wrap {
        flex-shrink: 0;
        white-space: nowrap;
    }
    .co-switch-label {
        font-weight: 800;
        font-size: 0.88rem;
        color: #067647;
        cursor: pointer;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .co-coupon-card {
        background: #FFFFFF;
        border: 1.5px dashed rgba(201, 163, 90, 0.75);
        border-radius: 14px;
        padding: 14px 16px;
    }
    .co-coupon-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--ink);
    }
    .co-coupon-row {
        display: flex;
        gap: 8px;
        align-items: stretch;
    }
    .co-coupon-input {
        flex: 1;
        min-width: 0;
        border: 1.5px solid #D5DDD9;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 0.86rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--ink);
    }
    .co-coupon-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(6, 61, 46, 0.08);
    }
    .co-apply-btn {
        background: var(--primary-surface);
        color: var(--primary);
        border: 1.5px solid var(--primary);
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .co-apply-btn:hover {
        background: var(--primary);
        color: #FFFFFF;
    }
    .co-summary-card {
        position: sticky;
        top: 90px;
    }
    .co-summary-title {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #EFECE4;
    }
    .co-line {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 0.9rem;
        margin-bottom: 10px;
        font-variant-numeric: tabular-nums;
    }
    .co-line-label {
        color: var(--muted);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .co-line-val {
        font-weight: 600;
        color: var(--ink);
        white-space: nowrap;
    }
    .co-line-discount .co-line-label,
    .co-line-discount .co-line-val {
        color: #067647;
        font-weight: 700;
    }
    .co-coupon-tag {
        display: inline-block;
        background: #ECFDF5;
        color: #065F46;
        border: 1px solid #A7F3D0;
        border-radius: 6px;
        padding: 1px 6px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .co-total-box {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 0 16px;
        margin-top: 8px;
        border-top: 1.5px solid #E5E0D5;
    }
    .co-total-label {
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink);
    }
    .co-total-val {
        font-family: var(--font-sans);
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--primary);
        font-variant-numeric: tabular-nums;
        letter-spacing: -0.02em;
        white-space: nowrap;
    }
    .co-notice {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
        border-radius: 12px;
        padding: 10px 12px;
        font-size: 0.79rem;
        line-height: 1.45;
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .co-pay-btn {
        width: 100%;
        padding: 13px 18px;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-variant-numeric: tabular-nums;
    }
    .co-pay-btn:disabled {
        opacity: 0.58;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }
    .co-trust {
        margin-top: 10px;
        text-align: center;
        font-size: 0.75rem;
        color: var(--muted);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    @media (max-width: 900px) {
        .co-grid {
            grid-template-columns: 1fr;
        }
        .co-summary-card {
            position: static;
        }
    }
    @media (max-width: 575.98px) {
        .co-shell {
            padding: 18px 12px 32px;
        }
        .co-card {
            padding: 16px;
        }
        .co-meta-grid {
            grid-template-columns: 1fr;
            gap: 8px;
        }
        .co-perk-card {
            flex-wrap: wrap;
        }
        .co-plan-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="co-shell">
    <div class="co-topbar">
        <a href="{{ route('storefront.course_detail', $course->slug) }}" class="co-back">
            <span>&larr;</span> Back to Course
        </a>
        <span class="co-secure-pill">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            Secure Checkout
        </span>
    </div>

    <div class="co-heading">
        <h1>Confirm Your Enrollment</h1>
        <p>Review your program summary, apply Taqwa Coins or a promo code, and finish in one step.</p>
    </div>

    <div class="co-grid">
        {{-- Left Column: Course Summary & Savings --}}
        <div>
            <div class="co-card co-course-card">
                <h2 class="co-course-title">{{ $course->name }}</h2>
                @if($course->subtitle)
                    <p class="co-course-sub">{{ $course->subtitle }}</p>
                @endif

                <div class="co-meta-grid">
                    <div class="co-meta-item">
                        <span class="co-meta-label">Cohort / Batch</span>
                        <span class="co-meta-val">{{ $batch ? $batch->name : 'Upcoming Cohort' }}</span>
                    </div>
                    <div class="co-meta-item">
                        <span class="co-meta-label">Duration</span>
                        <span class="co-meta-val">{{ $course->duration_label ?: 'Standard' }}</span>
                    </div>
                    <div class="co-meta-item">
                        <span class="co-meta-label">Fee Plan</span>
                        <span class="co-meta-val text-capitalize">{{ str_replace('_', ' ', $course->fee_type) }}</span>
                    </div>
                </div>

                @if($course->fee_type === 'refundable_deposit')
                    <div class="alert alert-info py-2 px-3 small mt-3 mb-0" style="background: #EAF4F0; border-color: var(--primary-light); color: var(--primary-dark); border-radius: 10px;">
                        <strong>100% Refundable:</strong> Score &ge;{{ $course->refund_threshold_percentage }}% on the final assessment to receive a full refund.
                    </div>
                @endif
            </div>

            @if($course->fee_type === 'monthly_subscription' && (float) $course->selling_price > 0)
                <div class="co-card co-plan-card" id="billingPlanSelectorCard">
                    <div class="co-plan-head">
                        <h3 class="co-plan-title">Select Billing Tenure</h3>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #065F46; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 999px; padding: 2px 10px;">
                            Base Fee: ₹{{ number_format((float) $course->selling_price, 0) }} / mo
                        </span>
                    </div>
                    <div class="co-plan-grid" role="radiogroup" aria-label="Billing Tenure">
                        @foreach(['monthly', 'half_yearly', 'yearly'] as $cycleKey)
                            @php $p = $plans[$cycleKey]; @endphp
                            <button type="button"
                                    class="co-plan-option {{ $cycleKey === $defaultCycle ? 'active' : '' }}"
                                    data-billing-cycle="{{ $cycleKey }}"
                                    role="radio"
                                    aria-checked="{{ $cycleKey === $defaultCycle ? 'true' : 'false' }}"
                                    onclick="selectBillingCycle('{{ $cycleKey }}')">
                                <div>
                                    @if(!empty($p['discount_label']))
                                        <span class="co-plan-badge">{{ $p['discount_label'] }}</span>
                                    @endif
                                    <div class="co-plan-name" style="margin-top: {{ !empty($p['discount_label']) ? '5px' : '0' }};">
                                        @if($cycleKey === 'monthly')
                                            Monthly Plan
                                        @elseif($cycleKey === 'half_yearly')
                                            6-Month Plan
                                        @else
                                            Annual Plan
                                        @endif
                                    </div>
                                    <div class="co-plan-sub">{{ $p['short_label'] }} Access</div>
                                </div>
                                <div class="co-plan-price-row">
                                    @if($p['savings'] > 0)
                                        <span class="co-plan-strike">₹{{ number_format($p['original_price'], 0) }}</span>
                                    @endif
                                    <span class="co-plan-amount">₹{{ number_format($p['plan_price'], 0) }}</span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($coinActive)
                <div class="co-perk-card">
                    <div class="co-perk-left">
                        <span style="display: inline-flex; align-items: center; flex-shrink: 0;">@include('partials.coin_icon', ['size' => 26])</span>
                        <div>
                            <div class="co-perk-title">Redeem Taqwa Coins</div>
                            <div class="co-perk-sub">Balance: <strong>{{ $coinsBalance }} Coins</strong> (10 Coins = ₹1, up to 20% off)</div>
                        </div>
                    </div>
                    <div class="custom-control custom-switch co-switch-wrap">
                        <input type="checkbox" class="custom-control-input" id="redeemCoinsSwitch" autocomplete="off">
                        <label class="custom-control-label co-switch-label" id="redeemCoinsSwitchLabel" for="redeemCoinsSwitch">
                            -₹{{ number_format($defaultCoinInfo['discount_amount'], 2) }}
                        </label>
                    </div>
                </div>
            @endif

            <div class="co-coupon-card">
                <div class="co-coupon-head">
                    <span>Have a Promotional Coupon?</span>
                    <span id="couponStatusBadge" class="d-none badge badge-success">APPLIED</span>
                </div>
                <div class="co-coupon-row">
                    <input type="text" id="couponCodeInput" class="co-coupon-input" placeholder="E.G. TAQWA50">
                    <button class="co-apply-btn" type="button" id="btnApplyCoupon" onclick="applyCouponCode()">
                        Apply
                    </button>
                </div>
                <div id="couponMessage" class="small mt-2 d-none font-weight-semibold"></div>
            </div>
        </div>

        {{-- Right Column: Payment Breakdown & CTA --}}
        <div class="co-card co-summary-card">
            <div class="co-summary-title">Order Summary</div>

            <div class="co-line">
                <span class="co-line-label">Billing Plan</span>
                <span class="co-line-val" id="selectedBillingPlanLabel">{{ $defaultPlan['label'] }}</span>
            </div>

            <div class="co-line">
                <span class="co-line-label">Plan Tuition</span>
                <span class="co-line-val">
                    <span id="originalPlanStrike" class="{{ $defaultPlan['savings'] > 0 ? '' : 'd-none' }}" style="font-size: 0.78rem; color: #6B7280; text-decoration: line-through; margin-right: 6px;">
                        ₹{{ number_format($defaultPlan['original_price'], 2) }}
                    </span>
                    <span id="basePlanPriceDisplay">₹{{ number_format($defaultPlan['plan_price'], 2) }}</span>
                </span>
            </div>

            <div class="co-line co-line-discount {{ $defaultPlan['savings'] > 0 ? '' : 'd-none' }}" id="planSavingsRow">
                <span class="co-line-label">Annual Plan Savings (2 Months Free)</span>
                <span class="co-line-val" id="planSavingsDisplay">-₹{{ number_format($defaultPlan['savings'], 2) }}</span>
            </div>

            @if(isset($defaultCoinInfo) && $defaultCoinInfo['discount_amount'] > 0)
                <div class="co-line co-line-discount" id="coinDiscountRow" style="display: none;">
                    <span class="co-line-label">
                        @include('partials.coin_icon', ['size' => 15])
                        <span id="coinUsedLabel">Taqwa Coins ({{ $defaultCoinInfo['coins_used'] }})</span>
                    </span>
                    <span class="co-line-val" id="coinDiscountAmountDisplay">-₹{{ number_format($defaultCoinInfo['discount_amount'], 2) }}</span>
                </div>
            @endif

            <div class="co-line co-line-discount d-none" id="couponDiscountRow">
                <span class="co-line-label">
                    Coupon <span id="couponCodeDisplay" class="co-coupon-tag"></span>
                </span>
                <span class="co-line-val" id="couponDiscountDisplay">-₹0.00</span>
            </div>

            <div class="co-line">
                <span class="co-line-label">GST &amp; Taxes</span>
                <span class="co-line-val text-success">Included</span>
            </div>

            <div class="co-total-box">
                <span class="co-total-label">Total Payable</span>
                <span class="co-total-val" id="totalPayableDisplay">₹{{ number_format($initialPayable, 2) }}</span>
            </div>

            @if(empty($razorpayConfigured) && (float) $course->selling_price > 0)
                <div class="co-notice" id="razorpayConfigAlert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>Online payments are temporarily offline during gateway setup. 100% free promo coupons can still enroll immediately.</span>
                </div>
            @endif

            <div id="checkoutErrorAlert" class="alert alert-danger small d-none mb-3" role="alert"></div>

            <button id="rzp-button" class="btn btn-gold co-pay-btn" {{ (empty($razorpayConfigured) && (float) $initialPayable > 0) ? 'disabled' : '' }}>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span id="payButtonText">Pay ₹{{ number_format($initialPayable, 2) }} via Razorpay</span>
            </button>

            <div class="co-trust">
                UPI &middot; NetBanking &middot; Cards &middot; Encrypted via Razorpay
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- Razorpay Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const billingPlansData = @json($plans);
    const planCoinDiscountsData = @json($planCoins);
    const razorpayConfigured = {{ !empty($razorpayConfigured) ? 'true' : 'false' }};
    const courseId = {{ (int) $course->id }};

    let selectedBillingCycle = '{{ $defaultCycle }}';
    let basePrice = parseFloat((billingPlansData[selectedBillingCycle] || {}).plan_price || 0);
    let coinDiscountAmount = parseFloat((planCoinDiscountsData[selectedBillingCycle] || {}).discount_amount || 0);
    let isCoinRedeemed = false;
    let couponDiscount = 0;
    let appliedCouponCode = '';
    let currentPayable = 0;
    let isProcessingCheckout = false;

    function calculatePricing() {
        const effectiveCoupon = Math.min(basePrice, Math.max(0, couponDiscount));
        const afterCoupon = Math.max(0, basePrice - effectiveCoupon);
        let effectiveCoin = isCoinRedeemed ? Math.min(coinDiscountAmount, afterCoupon) : 0;
        let payable = Math.max(0, afterCoupon - effectiveCoin);
        if (afterCoupon >= 1.0 && payable > 0 && payable < 1.0) {
            effectiveCoin = Math.max(0, Math.round((afterCoupon - 1.0) * 100) / 100);
            payable = Math.max(0, Math.round((afterCoupon - effectiveCoin) * 100) / 100);
        }

        return {
            effectiveCoin: effectiveCoin,
            payable: payable
        };
    }

    function selectBillingCycle(cycle) {
        if (!billingPlansData[cycle]) return;
        selectedBillingCycle = cycle;
        const plan = billingPlansData[cycle];
        const coinInfo = planCoinDiscountsData[cycle] || { discount_amount: 0, coins_used: 0 };

        basePrice = parseFloat(plan.plan_price || 0);
        coinDiscountAmount = parseFloat(coinInfo.discount_amount || 0);

        document.querySelectorAll('.co-plan-option').forEach(btn => {
            const isSelected = btn.getAttribute('data-billing-cycle') === cycle;
            btn.classList.toggle('active', isSelected);
            btn.setAttribute('aria-checked', isSelected ? 'true' : 'false');
        });

        const planLabelEl = document.getElementById('selectedBillingPlanLabel');
        if (planLabelEl) planLabelEl.textContent = plan.label;

        const baseDisplay = document.getElementById('basePlanPriceDisplay');
        if (baseDisplay) baseDisplay.textContent = '₹' + basePrice.toFixed(2);

        const strikeEl = document.getElementById('originalPlanStrike');
        if (strikeEl) {
            if (parseFloat(plan.savings || 0) > 0) {
                strikeEl.textContent = '₹' + parseFloat(plan.original_price).toFixed(2);
                strikeEl.classList.remove('d-none');
            } else {
                strikeEl.classList.add('d-none');
            }
        }

        const savingsRow = document.getElementById('planSavingsRow');
        const savingsDisplay = document.getElementById('planSavingsDisplay');
        if (savingsRow && savingsDisplay) {
            if (parseFloat(plan.savings || 0) > 0) {
                savingsDisplay.textContent = '-₹' + parseFloat(plan.savings).toFixed(2);
                savingsRow.classList.remove('d-none');
            } else {
                savingsRow.classList.add('d-none');
            }
        }

        const switchLabel = document.getElementById('redeemCoinsSwitchLabel');
        if (switchLabel) switchLabel.textContent = '-₹' + coinDiscountAmount.toFixed(2);

        const coinUsedLabel = document.getElementById('coinUsedLabel');
        if (coinUsedLabel) coinUsedLabel.textContent = 'Taqwa Coins (' + (coinInfo.coins_used || 0) + ')';

        if (appliedCouponCode) {
            applyCouponCode(true);
            return;
        }

        updateTotalUI();
    }

    function showCheckoutError(message, type = 'danger') {
        const alertEl = document.getElementById('checkoutErrorAlert');
        if (!alertEl) return;
        alertEl.className = 'alert alert-' + type + ' small mb-3';
        alertEl.textContent = message;
    }

    function clearCheckoutError() {
        const alertEl = document.getElementById('checkoutErrorAlert');
        if (!alertEl) return;
        alertEl.className = 'alert alert-danger small d-none mb-3';
        alertEl.textContent = '';
    }

    function setPayButtonLoading(loading, label) {
        isProcessingCheckout = loading;
        const btn = document.getElementById('rzp-button');
        const payText = document.getElementById('payButtonText');
        if (!btn || !payText) return;

        if (loading) {
            btn.disabled = true;
            payText.textContent = label || 'Processing secure checkout...';
        } else {
            updateTotalUI();
        }
    }

    function updateTotalUI() {
        const pricing = calculatePricing();
        currentPayable = pricing.payable;

        const totalDisplay = document.getElementById('totalPayableDisplay');
        if (totalDisplay) {
            totalDisplay.textContent = '₹' + currentPayable.toFixed(2);
        }

        const coinDisplay = document.getElementById('coinDiscountAmountDisplay');
        if (coinDisplay) {
            coinDisplay.textContent = '-₹' + pricing.effectiveCoin.toFixed(2);
        }

        const btn = document.getElementById('rzp-button');
        const payText = document.getElementById('payButtonText');
        if (payText) {
            payText.textContent = currentPayable <= 0
                ? 'Complete Free Enrollment (₹0.00)'
                : 'Pay ₹' + currentPayable.toFixed(2) + ' via Razorpay';
        }

        if (btn && !isProcessingCheckout) {
            btn.disabled = (currentPayable > 0 && !razorpayConfigured);
        }
    }

    updateTotalUI();

    const coinSwitch = document.getElementById('redeemCoinsSwitch');
    if (coinSwitch) {
        coinSwitch.checked = false;
        isCoinRedeemed = false;
        const initDiscountRow = document.getElementById('coinDiscountRow');
        if (initDiscountRow) initDiscountRow.style.display = 'none';
        updateTotalUI();

        coinSwitch.addEventListener('change', function() {
            isCoinRedeemed = this.checked;
            const discountRow = document.getElementById('coinDiscountRow');
            if (discountRow) discountRow.style.display = isCoinRedeemed ? 'flex' : 'none';
            updateTotalUI();
        });
    }

    function applyCouponCode(silentSwitch = false) {
        const codeInput = document.getElementById('couponCodeInput');
        const code = (codeInput ? codeInput.value.trim().toUpperCase() : '') || appliedCouponCode;
        const msgEl = document.getElementById('couponMessage');
        const badgeEl = document.getElementById('couponStatusBadge');

        if (!code) {
            if (!silentSwitch) {
                msgEl.textContent = 'Please enter a coupon code.';
                msgEl.className = 'small mt-1 text-danger font-weight-semibold d-block';
            }
            return;
        }

        fetch("{{ route('public.coupons.apply') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                course_slug: "{{ $course->slug }}",
                billing_cycle: selectedBillingCycle
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                couponDiscount = parseFloat(data.discount_amount);
                appliedCouponCode = data.code;

                badgeEl.classList.remove('d-none');
                badgeEl.textContent = data.code + ' APPLIED';
                msgEl.textContent = data.message;
                msgEl.className = 'small mt-1 text-success font-weight-semibold d-block';

                document.getElementById('couponCodeDisplay').textContent = data.code;
                document.getElementById('couponDiscountDisplay').textContent = '-₹' + couponDiscount.toFixed(2);
                document.getElementById('couponDiscountRow').classList.remove('d-none');
                document.getElementById('couponDiscountRow').style.display = 'flex';

                clearCheckoutError();
                updateTotalUI();
            } else {
                couponDiscount = 0;
                appliedCouponCode = '';
                badgeEl.classList.add('d-none');
                document.getElementById('couponDiscountRow').classList.add('d-none');
                msgEl.textContent = data.message || 'Invalid coupon code.';
                msgEl.className = 'small mt-1 text-danger font-weight-semibold d-block';
                updateTotalUI();
            }
        })
        .catch(() => {
            msgEl.textContent = 'Failed to validate coupon. Please try again.';
            msgEl.className = 'small mt-1 text-danger font-weight-semibold d-block';
        });
    }

    function submitEnrollmentVerification(payload) {
        setPayButtonLoading(true, 'Verifying payment & enrolling...');

        fetch("{{ route('enrollments.capture_razorpay') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok || data.status !== 'success') {
                throw new Error(data.message || 'Payment verification failed.');
            }
            window.location.href = data.redirect_url;
        })
        .catch(err => {
            setPayButtonLoading(false);
            showCheckoutError(err.message || 'Unable to verify payment. Please contact support if amount was debited.');
        });
    }

    document.getElementById('rzp-button').onclick = function(e) {
        e.preventDefault();
        if (isProcessingCheckout) return;

        clearCheckoutError();
        setPayButtonLoading(true, 'Initializing secure order...');

        fetch("{{ route('enrollments.create_order') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                course_id: courseId,
                use_coins: isCoinRedeemed,
                coupon_code: appliedCouponCode,
                billing_cycle: selectedBillingCycle
            })
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok || data.status === 'error') {
                throw new Error(data.message || 'Could not initialize payment order.');
            }
            return data;
        })
        .then(orderData => {
            if (orderData.status === 'free_checkout') {
                submitEnrollmentVerification({
                    course_id: courseId,
                    use_coins: isCoinRedeemed,
                    coupon_code: appliedCouponCode,
                    billing_cycle: selectedBillingCycle
                });
                return;
            }

            if (typeof Razorpay === 'undefined') {
                throw new Error('Razorpay payment script could not be loaded. Please disable blockers and refresh.');
            }

            const options = {
                key: orderData.key,
                amount: orderData.amount,
                currency: orderData.currency,
                order_id: orderData.order_id,
                name: "AL-TAQWA Institute",
                description: "{{ addslashes($course->name) }}",
                image: "{{ asset('assets/images/altaqwa-logo-transparent.png') }}",
                handler: function(response) {
                    submitEnrollmentVerification({
                        course_id: courseId,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature,
                        use_coins: isCoinRedeemed,
                        coupon_code: appliedCouponCode,
                        billing_cycle: selectedBillingCycle
                    });
                },
                modal: {
                    ondismiss: function() {
                        setPayButtonLoading(false);
                        showCheckoutError('Payment cancelled. You have not been charged.', 'warning');
                    }
                },
                prefill: {
                    name: "{{ addslashes(Auth::user()->name) }}",
                    email: "{{ addslashes(Auth::user()->email) }}",
                    contact: "{{ addslashes(Auth::user()->phone ?? '') }}"
                },
                theme: {
                    color: "#063D2E"
                }
            };

            const rzp1 = new Razorpay(options);
            rzp1.on('payment.failed', function(response) {
                setPayButtonLoading(false);
                const reason = (response && response.error && response.error.description)
                    ? response.error.description
                    : 'Payment failed or was declined.';
                showCheckoutError('Payment failed: ' + reason);
            });
            rzp1.open();
        })
        .catch(err => {
            setPayButtonLoading(false);
            showCheckoutError(err.message || 'Unable to start checkout. Please try again.');
        });
    };
</script>
@endsection
