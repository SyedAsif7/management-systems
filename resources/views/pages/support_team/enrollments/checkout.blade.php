@extends('layouts.storefront')

@section('title', 'Secure Checkout — ' . $course->name)

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg p-4" style="border-radius: 16px; border: 1.5px solid var(--border);">
                <div class="text-center pb-3 border-bottom mb-4">
                    <span class="badge badge-warning text-dark font-weight-bold px-3 py-1 mb-2">SECURE PAYMENT</span>
                    <h3 class="font-weight-bold" style="color: var(--primary);">Confirm Your Enrollment</h3>
                    <p class="text-muted small mb-0">AL-TAQWA Institute &middot; Razorpay Encrypted Gateway</p>
                </div>

                <!-- Order Details Card -->
                <div class="bg-light p-3 rounded mb-4" style="border: 1px solid var(--border);">
                    <h5 class="font-weight-bold text-dark mb-1">{{ $course->name }}</h5>
                    <p class="small text-muted mb-2">{{ $course->subtitle }}</p>
                    <div class="d-flex justify-content-between text-muted small">
                        <span>Cohort / Batch:</span>
                        <strong class="text-dark">{{ $batch ? $batch->name : 'Upcoming Cohort' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mt-1">
                        <span>Program Duration:</span>
                        <strong class="text-dark">{{ $course->duration_label ?: 'Standard' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mt-1">
                        <span>Fee Structure:</span>
                        <strong class="text-dark text-capitalize">{{ str_replace('_', ' ', $course->fee_type) }}</strong>
                    </div>
                </div>

                @if($course->fee_type === 'refundable_deposit')
                    <div class="alert alert-info py-2 px-3 small mb-4" style="background: #EAF4F0; border-color: var(--primary-light); color: var(--primary-dark);">
                        <i class="fas fa-undo-alt mr-1"></i> <strong>100% Refundable:</strong> Score &ge;{{ $course->refund_threshold_percentage }}% on the final workshop assessment to receive a full refund.
                    </div>
                @endif

                <!-- Taqwa Coin Redemption -->
                @if(isset($coinsBalance) && $coinsBalance > 0 && isset($coinDiscount) && $coinDiscount['discount_amount'] > 0)
                <div class="card p-3 mb-4" style="background: linear-gradient(135deg, #FAF9F5 0%, #F3EFE6 100%); border: 1.5px solid var(--gold); border-radius: 12px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <span style="margin-right: 10px; display: inline-flex; align-items: center;">@include('partials.coin_icon', ['size' => 24])</span>
                            <div>
                                <strong class="d-block text-dark" style="font-size: 0.92rem;">Redeem Taqwa Coins</strong>
                                <small class="text-muted">You have <strong>{{ $coinsBalance }} Coins</strong>. (10 Coins = ₹1, up to 20% off)</small>
                            </div>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="redeemCoinsSwitch" checked>
                            <label class="custom-control-label font-weight-bold text-success" for="redeemCoinsSwitch" style="cursor: pointer;">
                                -₹{{ number_format($coinDiscount['discount_amount'], 2) }}
                            </label>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Promotional Coupon Box -->
                <div class="card p-3 mb-4" style="background: #FFFFFF; border: 1.5px dashed var(--gold); border-radius: 12px;">
                    <label class="font-weight-bold text-dark small mb-2 d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-ticket-alt mr-1 text-warning"></i> Have a Promotional Coupon?</span>
                        <span id="couponStatusBadge" class="d-none badge badge-success">APPLIED</span>
                    </label>
                    <div class="input-group">
                        <input type="text" id="couponCodeInput" class="form-control text-uppercase font-family-monospace" placeholder="e.g. TAQWA50" style="letter-spacing: 1px;">
                        <div class="input-group-append">
                            <button class="btn btn-outline-success font-weight-bold" type="button" id="btnApplyCoupon" onclick="applyCouponCode()">
                                Apply
                            </button>
                        </div>
                    </div>
                    <div id="couponMessage" class="small mt-1 d-none font-weight-semibold"></div>
                </div>

                <!-- Payment Breakdown -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Course Tuition:</span>
                        <span>₹{{ number_format($course->selling_price, 2) }}</span>
                    </div>

                    @if(isset($coinDiscount) && $coinDiscount['discount_amount'] > 0)
                    <div class="d-flex justify-content-between mb-2" id="coinDiscountRow">
                        <span class="text-success font-weight-bold">
                            @include('partials.coin_icon', ['size' => 15]) Taqwa Coin Discount ({{ $coinDiscount['coins_used'] }} Coins):
                        </span>
                        <span class="text-success font-weight-bold" id="coinDiscountAmountDisplay">-₹{{ number_format($coinDiscount['discount_amount'], 2) }}</span>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2 d-none" id="couponDiscountRow">
                        <span class="text-success font-weight-bold">
                            <i class="fas fa-ticket-alt mr-1"></i> Coupon Discount (<span id="couponCodeDisplay"></span>):
                        </span>
                        <span class="text-success font-weight-bold" id="couponDiscountDisplay">-₹0.00</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">GST & Taxes:</span>
                        <span class="text-success font-weight-bold">Included</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold mb-0">Total Payable:</h5>
                        <h4 class="font-weight-bold mb-0" id="totalPayableDisplay" style="color: var(--primary);">
                            ₹{{ number_format(isset($coinDiscount) && $coinDiscount['discount_amount'] > 0 ? $coinDiscount['final_price'] : $course->selling_price, 2) }}
                        </h4>
                    </div>
                </div>

                @if(empty($razorpayConfigured) && (float) $course->selling_price > 0)
                <div class="alert alert-warning small mb-3" id="razorpayConfigAlert">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Online card/UPI payments are currently unavailable because payment gateway credentials are not configured. Paid checkouts are disabled until configured (100% free coupons still work).
                </div>
                @endif

                <div id="checkoutErrorAlert" class="alert alert-danger small d-none mb-3" role="alert"></div>

                <!-- Razorpay Checkout Trigger -->
                <button id="rzp-button" class="btn btn-gold btn-lg btn-block font-weight-bold shadow mb-3" {{ (empty($razorpayConfigured) && (float) (isset($coinDiscount) && $coinDiscount['discount_amount'] > 0 ? $coinDiscount['final_price'] : $course->selling_price) > 0) ? 'disabled' : '' }}>
                    <i class="fas fa-lock mr-2"></i> <span id="payButtonText">Pay ₹{{ number_format(isset($coinDiscount) && $coinDiscount['discount_amount'] > 0 ? $coinDiscount['final_price'] : $course->selling_price, 2) }} via Razorpay</span>
                </button>

                <div class="text-center">
                    <small class="text-muted">
                        <i class="fab fa-google-pay mr-2 fa-lg"></i>
                        <i class="fab fa-amazon-pay mr-2 fa-lg"></i>
                        <i class="fas fa-credit-card mr-2 fa-lg"></i>
                        UPI / NetBanking / Cards Encrypted
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- Razorpay Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const basePrice = {{ (float) $course->selling_price }};
    const coinDiscountAmount = {{ isset($coinDiscount) ? (float) $coinDiscount['discount_amount'] : 0 }};
    const razorpayConfigured = {{ !empty($razorpayConfigured) ? 'true' : 'false' }};
    const courseId = {{ (int) $course->id }};

    let isCoinRedeemed = {{ (isset($coinDiscount) && $coinDiscount['discount_amount'] > 0) ? 'true' : 'false' }};
    let couponDiscount = 0;
    let appliedCouponCode = '';
    let currentPayable = 0;
    let isProcessingCheckout = false;

    function calculatePricing() {
        const effectiveCoupon = Math.min(basePrice, Math.max(0, couponDiscount));
        const afterCoupon = Math.max(0, basePrice - effectiveCoupon);
        const effectiveCoin = isCoinRedeemed ? Math.min(coinDiscountAmount, afterCoupon) : 0;
        const payable = Math.max(0, afterCoupon - effectiveCoin);

        return {
            effectiveCoin: effectiveCoin,
            payable: payable
        };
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
        coinSwitch.addEventListener('change', function() {
            isCoinRedeemed = this.checked;
            const discountRow = document.getElementById('coinDiscountRow');
            if (discountRow) discountRow.style.display = isCoinRedeemed ? 'flex' : 'none';
            updateTotalUI();
        });
    }

    function applyCouponCode() {
        const codeInput = document.getElementById('couponCodeInput');
        const code = codeInput.value.trim().toUpperCase();
        const msgEl = document.getElementById('couponMessage');
        const badgeEl = document.getElementById('couponStatusBadge');

        if (!code) {
            msgEl.textContent = 'Please enter a coupon code.';
            msgEl.className = 'small mt-1 text-danger font-weight-semibold d-block';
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
                course_slug: "{{ $course->slug }}"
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
                coupon_code: appliedCouponCode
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
                    coupon_code: appliedCouponCode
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
                image: "{{ asset('assets/images/altaqwa-logo.png') }}",
                handler: function(response) {
                    submitEnrollmentVerification({
                        course_id: courseId,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature,
                        use_coins: isCoinRedeemed,
                        coupon_code: appliedCouponCode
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
