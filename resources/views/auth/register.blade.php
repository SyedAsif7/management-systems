@extends('layouts.login_master')

@section('page_title', 'AL-TAQWA Institute — Student Registration (Talib-ul-Ilm)')

@section('content')
    <div class="page-content login-cover" style="min-height: calc(100vh - 160px);">

        <!-- Main content -->
        <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">

            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">

                <div class="register-form-container" style="width: 100%; max-width: 480px;">
                    <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 163, 90, 0.5); overflow: hidden; background: #FFFFFF;">
                        
                        <!-- Header Banner -->
                        <div class="card-body p-4 pb-2">
                            <div class="text-center mb-3">
                                <img src="{{ asset('assets/images/altaqwa-logo.png') }}" onerror="this.src='{{ asset('global_assets/images/altaqwa_emblem.jpg') }}'" alt="AL-TAQWA Logo" style="width: 76px; height: 76px; border-radius: 16px; border: 2.5px solid #C9A35A; box-shadow: 0 6px 18px rgba(0,0,0,0.25); background: #000000; object-fit: cover;" class="mb-2 mt-1">
                                <h4 class="mb-0 font-weight-bold" style="color: #063D2E; letter-spacing: 0.5px; font-family: var(--font-serif, Georgia, serif);">TALIB-UL-ILM REGISTRATION</h4>
                                <span class="d-block text-muted small" style="letter-spacing: 0.3px;">Verified Student Account Creation</span>
                            </div>

                            <!-- Welcome Bonus Ribbon -->
                            <div class="p-2 mb-3 text-center" style="background: #FAF8F2; border: 1.5px solid #C9A35A; border-radius: 10px;">
                                <span style="font-size: 13px; font-weight: 700; color: #063D2E;">
                                    🪙 +50 Welcome Taqwa Coins
                                </span>
                                <div class="small text-muted" style="font-size: 11px;">Credited to your wallet instantly upon email verification</div>
                            </div>

                            <!-- Status & Error Alert Container -->
                            <div id="registerAlert" class="alert d-none" role="alert" style="border-radius: 8px; font-size: 13px;"></div>

                            <!-- Step 1: Student Details & Send Code -->
                            <form id="signupForm" onsubmit="event.preventDefault(); submitRegistration();">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted mb-1">Full Legal / Academic Name</label>
                                    <input type="text" id="regName" class="form-control" placeholder="e.g. Syed Asif" required style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                </div>

                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted mb-1">Your Email Address</label>
                                    <div class="input-group responsive-otp-input-group">
                                        <input type="email" id="regEmail" class="form-control" placeholder="student@example.com" required style="border-radius: 8px 0 0 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                        <div class="input-group-append">
                                            <button type="button" id="btnSendRegOtp" class="btn text-white font-weight-bold px-3" onclick="sendSignupOtp()" style="background: #063D2E; border-radius: 0 8px 8px 0; font-size: 12.5px;">
                                                <span id="btnSendRegText"><i class="icon-paperplane mr-1"></i> Send Code</span>
                                                <span id="btnSendRegSpinner" class="d-none"><i class="icon-spinner2 spinner"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <small id="regEmailHint" class="text-muted" style="font-size: 11px;">Click 'Send Code' to receive a 6-digit verification code</small>
                                </div>

                                <!-- OTP Verification Box (Appears after clicking Send Code) -->
                                <div id="otpInputSection" class="p-3 mb-3 d-none" style="background: #FAF8F2; border: 1.5px dashed #C9A35A; border-radius: 12px;">
                                    <label class="small font-weight-bold text-dark d-block text-center mb-1">
                                        Enter 6-Digit Verification Code
                                    </label>
                                    <div class="text-center small text-muted mb-2">
                                        Sent to <b id="regSentEmailText"></b>
                                    </div>

                                    <div class="d-flex justify-content-center mb-2" style="gap: 6px;">
                                        <input type="text" maxlength="1" class="reg-otp-digit" data-index="0" inputmode="numeric">
                                        <input type="text" maxlength="1" class="reg-otp-digit" data-index="1" inputmode="numeric">
                                        <input type="text" maxlength="1" class="reg-otp-digit" data-index="2" inputmode="numeric">
                                        <input type="text" maxlength="1" class="reg-otp-digit" data-index="3" inputmode="numeric">
                                        <input type="text" maxlength="1" class="reg-otp-digit" data-index="4" inputmode="numeric">
                                        <input type="text" maxlength="1" class="reg-otp-digit" data-index="5" inputmode="numeric">
                                    </div>

                                    <div class="text-center">
                                        <span id="regResendTimerText" class="small text-muted">
                                            Resend in <b id="regCountdownSeconds" style="color: #063D2E;">60</b>s
                                        </span>
                                        <button type="button" id="btnRegResendOtp" class="btn btn-link p-0 small font-weight-bold d-none" onclick="sendSignupOtp()" style="color: #9F7E3A; text-decoration: underline;">
                                            Resend Code
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group mb-2">
                                        <label class="small font-weight-bold text-muted mb-1">Choose Password</label>
                                        <input type="password" id="regPassword" class="form-control" placeholder="Min 6 characters" required minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="small font-weight-bold text-muted mb-1">Confirm Password</label>
                                        <input type="password" id="regPasswordConfirm" class="form-control" placeholder="Repeat password" required minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>
                                </div>

                                <div class="form-group mb-2">
                                    <button type="submit" id="btnCreateAccount" class="btn btn-block text-white shadow-sm font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 8px; padding: 11px; font-size: 14px; letter-spacing: 0.5px;">
                                        <span id="btnCreateText"><i class="icon-checkmark4 mr-1"></i> Verify Code &amp; Create Account</span>
                                        <span id="btnCreateSpinner" class="d-none"><i class="icon-spinner2 spinner mr-1"></i> Creating Account...</span>
                                    </button>
                                </div>
                            </form>

                            <!-- Footer Links -->
                            <div class="text-center mt-3 pt-2 border-top">
                                <div class="small text-muted mb-1">
                                    Already have an account? <a href="{{ route('login') }}" class="font-weight-bold" style="color: #063D2E;">Sign In Here &rarr;</a>
                                </div>
                                <a href="{{ route('home') }}" class="small text-muted font-weight-semibold">
                                    <i class="icon-arrow-left52 mr-1"></i> Back to AL-TAQWA Homepage
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<style>
    .reg-otp-digit {
        width: 44px;
        height: 48px;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        color: #063D2E;
        border: 2px solid #CBD5E0;
        border-radius: 8px;
        background: #FFFFFF;
        outline: none;
        transition: all 0.2s;
    }
    .reg-otp-digit:focus {
        border-color: #C9A35A;
        box-shadow: 0 0 0 3px rgba(201, 163, 90, 0.25);
    }
    @media (max-width: 480px) {
        .responsive-otp-input-group {
            display: flex !important;
            flex-direction: column !important;
        }
        .responsive-otp-input-group input {
            border-radius: 8px !important;
            margin-bottom: 8px !important;
            width: 100% !important;
        }
        .responsive-otp-input-group .input-group-append {
            width: 100% !important;
            margin-left: 0 !important;
        }
        .responsive-otp-input-group .input-group-append button {
            width: 100% !important;
            border-radius: 8px !important;
            padding: 9px !important;
        }
        .reg-otp-digit {
            width: 38px !important;
            height: 44px !important;
            font-size: 17px !important;
        }
    }
</style>

<script>
    let regTimer = null;
    let regSecondsLeft = 60;

    function showRegAlert(msg, isSuccess = false) {
        const al = document.getElementById('registerAlert');
        al.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-danger');
        al.innerHTML = (isSuccess ? '<i class="icon-checkmark4 mr-1"></i> ' : '<i class="icon-alert mr-1"></i> ') + msg;
        al.classList.remove('d-none');
    }

    function hideRegAlert() {
        document.getElementById('registerAlert').classList.add('d-none');
    }

    function startRegCountdown(duration) {
        regSecondsLeft = duration || 60;
        document.getElementById('regResendTimerText').classList.remove('d-none');
        document.getElementById('btnRegResendOtp').classList.add('d-none');
        document.getElementById('regCountdownSeconds').textContent = regSecondsLeft;

        clearInterval(regTimer);
        regTimer = setInterval(() => {
            regSecondsLeft--;
            document.getElementById('regCountdownSeconds').textContent = regSecondsLeft;
            if (regSecondsLeft <= 0) {
                clearInterval(regTimer);
                document.getElementById('regResendTimerText').classList.add('d-none');
                document.getElementById('btnRegResendOtp').classList.remove('d-none');
            }
        }, 1000);
    }

    function sendSignupOtp() {
        const email = document.getElementById('regEmail').value.trim();
        if (!email) {
            showRegAlert('Please enter your email address to receive the verification code.');
            document.getElementById('regEmail').focus();
            return;
        }

        hideRegAlert();
        document.getElementById('btnSendRegText').classList.add('d-none');
        document.getElementById('btnSendRegSpinner').classList.remove('d-none');
        document.getElementById('btnSendRegOtp').disabled = true;

        fetch("{{ route('otp.send') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email, purpose: 'signup' })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            document.getElementById('btnSendRegText').classList.remove('d-none');
            document.getElementById('btnSendRegSpinner').classList.add('d-none');
            document.getElementById('btnSendRegOtp').disabled = false;

            if (status === 200 && body.success) {
                document.getElementById('regSentEmailText').textContent = email;
                document.getElementById('otpInputSection').classList.remove('d-none');
                document.getElementById('regEmail').readOnly = true;
                startRegCountdown(body.cooldown || 60);
                showRegAlert(body.message, true);

                setTimeout(() => {
                    const first = document.querySelector('.reg-otp-digit[data-index="0"]');
                    if (first) first.focus();
                }, 200);
            } else {
                showRegAlert(body.message || 'Failed to dispatch verification code.');
            }
        })
        .catch(err => {
            document.getElementById('btnSendRegText').classList.remove('d-none');
            document.getElementById('btnSendRegSpinner').classList.add('d-none');
            document.getElementById('btnSendRegOtp').disabled = false;
            showRegAlert('Network error. Please try again.');
        });
    }

    function getEnteredRegOtp() {
        let code = '';
        document.querySelectorAll('.reg-otp-digit').forEach(b => code += b.value);
        return code;
    }

    // Auto-advance & paste for signup OTP boxes
    document.addEventListener('DOMContentLoaded', function() {
        const boxes = document.querySelectorAll('.reg-otp-digit');

        boxes.forEach((box, idx) => {
            box.addEventListener('input', function() {
                if (this.value.length === 1 && idx < boxes.length - 1) {
                    boxes[idx + 1].focus();
                }
            });

            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && idx > 0) {
                    boxes[idx - 1].focus();
                }
            });

            box.addEventListener('paste', function(e) {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text').trim();
                if (/^\d{6}$/.test(paste)) {
                    paste.split('').forEach((digit, i) => {
                        if (boxes[i]) boxes[i].value = digit;
                    });
                    boxes[boxes.length - 1].focus();
                }
            });
        });
    });

    function submitRegistration() {
        const name = document.getElementById('regName').value.trim();
        const email = document.getElementById('regEmail').value.trim();
        const password = document.getElementById('regPassword').value;
        const passwordConfirm = document.getElementById('regPasswordConfirm').value;
        const otp = getEnteredRegOtp();

        if (!otp || otp.length !== 6) {
            showRegAlert('Please enter the 6-digit verification code sent to your email.');
            if (document.getElementById('otpInputSection').classList.contains('d-none')) {
                sendSignupOtp();
            }
            return;
        }

        if (password !== passwordConfirm) {
            showRegAlert('Password and confirmation password do not match.');
            return;
        }

        hideRegAlert();
        document.getElementById('btnCreateText').classList.add('d-none');
        document.getElementById('btnCreateSpinner').classList.remove('d-none');
        document.getElementById('btnCreateAccount').disabled = true;

        fetch("{{ route('otp.verify_signup') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name: name,
                email: email,
                password: password,
                password_confirmation: passwordConfirm,
                otp: otp
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                showRegAlert('Account verified! Welcome to AL-TAQWA...', true);
                window.location.href = body.redirect_url || "{{ route('dashboard') }}";
            } else {
                document.getElementById('btnCreateText').classList.remove('d-none');
                document.getElementById('btnCreateSpinner').classList.add('d-none');
                document.getElementById('btnCreateAccount').disabled = false;
                showRegAlert(body.message || 'Registration failed.');
            }
        })
        .catch(err => {
            document.getElementById('btnCreateText').classList.remove('d-none');
            document.getElementById('btnCreateSpinner').classList.add('d-none');
            document.getElementById('btnCreateAccount').disabled = false;
            showRegAlert('Network error during registration. Please try again.');
        });
    }
</script>
@endsection
