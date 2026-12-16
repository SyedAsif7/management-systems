@extends('layouts.login_master')

@section('page_title', 'AL-TAQWA Institute of Islamic Studies — Password Recovery')

@section('content')
    <div class="page-content login-cover" style="min-height: calc(100vh - 160px);">

        <!-- Main content -->
        <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">

            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">

                <div class="forgot-form-container" style="width: 100%; max-width: 440px;">
                    <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 163, 90, 0.5); overflow: hidden; background: #FFFFFF;">
                        
                        <div class="card-body p-4 pb-2">
                            <div class="text-center mb-3">
                                <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" style="width: 80px; height: 80px; border-radius: 0; border: none; box-shadow: none; background: transparent; object-fit: contain;" class="mb-2 mt-1 mx-auto d-block">
                                <h4 class="mb-0 font-weight-bold" style="color: #063D2E; letter-spacing: 0.5px; font-family: var(--font-serif, Georgia, serif);">PASSWORD RECOVERY</h4>
                                <span class="d-block text-muted small" style="letter-spacing: 0.3px;">Reset Password via Secure 6-Digit Email OTP</span>
                            </div>

                            <!-- Status & Error Alert Container -->
                            <div id="forgotAlert" class="alert d-none" role="alert" style="border-radius: 8px; font-size: 13px;"></div>

                            <form id="forgotPasswordForm" onsubmit="event.preventDefault(); submitPasswordReset();">
                                <!-- Step 1: Email Input -->
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted mb-1">Your Registered Email</label>
                                    <div class="input-group responsive-otp-input-group">
                                        <input type="email" id="forgotEmail" class="form-control" placeholder="student@example.com" required style="border-radius: 8px 0 0 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                        <div class="input-group-append">
                                            <button type="button" id="btnSendForgotOtp" class="btn text-white font-weight-bold px-3" onclick="sendForgotOtp()" style="background: #063D2E; border-radius: 0 8px 8px 0; font-size: 12.5px;">
                                                <span id="btnSendForgotText"><i class="icon-paperplane mr-1"></i> Send Code</span>
                                                <span id="btnSendForgotSpinner" class="d-none"><i class="icon-spinner2 spinner"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted" style="font-size: 11px;">We will send a 6-digit verification code to this email</small>
                                </div>

                                <!-- Step 2: 6-Digit OTP Box (Revealed on send) -->
                                <div id="forgotOtpSection" class="p-3 mb-3 d-none" style="background: #FAF8F2; border: 1.5px dashed #C9A35A; border-radius: 12px;">
                                    <label class="small font-weight-bold text-dark d-block text-center mb-1">
                                        Enter 6-Digit Verification Code
                                    </label>
                                    <div class="text-center small text-muted mb-2">
                                        Sent to <b id="forgotSentEmailText"></b>
                                    </div>

                                    <div class="d-flex justify-content-center mb-2" style="gap: 6px;">
                                        <input type="text" maxlength="1" class="forgot-otp-digit" data-index="0" inputmode="numeric">
                                        <input type="text" maxlength="1" class="forgot-otp-digit" data-index="1" inputmode="numeric">
                                        <input type="text" maxlength="1" class="forgot-otp-digit" data-index="2" inputmode="numeric">
                                        <input type="text" maxlength="1" class="forgot-otp-digit" data-index="3" inputmode="numeric">
                                        <input type="text" maxlength="1" class="forgot-otp-digit" data-index="4" inputmode="numeric">
                                        <input type="text" maxlength="1" class="forgot-otp-digit" data-index="5" inputmode="numeric">
                                    </div>

                                    <div class="text-center">
                                        <span id="forgotResendTimerText" class="small text-muted">
                                            Resend in <b id="forgotCountdownSeconds" style="color: #063D2E;">60</b>s
                                        </span>
                                        <button type="button" id="btnForgotResendOtp" class="btn btn-link p-0 small font-weight-bold d-none" onclick="sendForgotOtp()" style="color: #9F7E3A; text-decoration: underline;">
                                            Resend Code
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 3: New Password Inputs (Revealed on send) -->
                                <div id="newPasswordSection" class="d-none">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-muted mb-1">New Password</label>
                                        <input type="password" id="newPassword" class="form-control" placeholder="Min 6 characters" minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted mb-1">Confirm New Password</label>
                                        <input type="password" id="newPasswordConfirm" class="form-control" placeholder="Repeat new password" minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>

                                    <div class="form-group mb-2">
                                        <button type="submit" id="btnResetPassword" class="btn btn-block text-white shadow-sm font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 8px; padding: 11px; font-size: 14px; letter-spacing: 0.5px;">
                                            <span id="btnResetText"><i class="icon-checkmark4 mr-1"></i> Verify Code &amp; Reset Password</span>
                                            <span id="btnResetSpinner" class="d-none"><i class="icon-spinner2 spinner mr-1"></i> Updating Password...</span>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Footer Links -->
                            <div class="text-center mt-3 pt-2 border-top">
                                <a href="{{ route('login') }}" class="small text-muted font-weight-semibold">
                                    <i class="icon-arrow-left52 mr-1"></i> Return to Sign In
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<style>
    .forgot-otp-digit {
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
    .forgot-otp-digit:focus {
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
        .forgot-otp-digit {
            width: 38px !important;
            height: 44px !important;
            font-size: 17px !important;
        }
    }
</style>

<script>
    let forgotTimer = null;
    let forgotSecondsLeft = 60;

    function showForgotAlert(msg, isSuccess = false) {
        const al = document.getElementById('forgotAlert');
        al.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-danger');
        al.innerHTML = (isSuccess ? '<i class="icon-checkmark4 mr-1"></i> ' : '<i class="icon-alert mr-1"></i> ') + msg;
        al.classList.remove('d-none');
    }

    function hideForgotAlert() {
        document.getElementById('forgotAlert').classList.add('d-none');
    }

    function startForgotCountdown(duration) {
        forgotSecondsLeft = duration || 60;
        document.getElementById('forgotResendTimerText').classList.remove('d-none');
        document.getElementById('btnForgotResendOtp').classList.add('d-none');
        document.getElementById('forgotCountdownSeconds').textContent = forgotSecondsLeft;

        clearInterval(forgotTimer);
        forgotTimer = setInterval(() => {
            forgotSecondsLeft--;
            document.getElementById('forgotCountdownSeconds').textContent = forgotSecondsLeft;
            if (forgotSecondsLeft <= 0) {
                clearInterval(forgotTimer);
                document.getElementById('forgotResendTimerText').classList.add('d-none');
                document.getElementById('btnForgotResendOtp').classList.remove('d-none');
            }
        }, 1000);
    }

    function sendForgotOtp() {
        const email = document.getElementById('forgotEmail').value.trim();
        if (!email) {
            showForgotAlert('Please enter your registered email address.');
            document.getElementById('forgotEmail').focus();
            return;
        }

        hideForgotAlert();
        document.getElementById('btnSendForgotText').classList.add('d-none');
        document.getElementById('btnSendForgotSpinner').classList.remove('d-none');
        document.getElementById('btnSendForgotOtp').disabled = true;

        fetch("{{ route('otp.send') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email, purpose: 'forgot_password' })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            document.getElementById('btnSendForgotText').classList.remove('d-none');
            document.getElementById('btnSendForgotSpinner').classList.add('d-none');
            document.getElementById('btnSendForgotOtp').disabled = false;

            if (status === 200 && body.success) {
                document.getElementById('forgotSentEmailText').textContent = email;
                document.getElementById('forgotOtpSection').classList.remove('d-none');
                document.getElementById('newPasswordSection').classList.remove('d-none');
                document.getElementById('forgotEmail').readOnly = true;
                startForgotCountdown(body.cooldown || 60);
                showForgotAlert(body.message, true);

                setTimeout(() => {
                    const first = document.querySelector('.forgot-otp-digit[data-index="0"]');
                    if (first) first.focus();
                }, 200);
            } else {
                showForgotAlert(body.message || 'Failed to dispatch verification code.');
            }
        })
        .catch(err => {
            document.getElementById('btnSendForgotText').classList.remove('d-none');
            document.getElementById('btnSendForgotSpinner').classList.add('d-none');
            document.getElementById('btnSendForgotOtp').disabled = false;
            showForgotAlert('Network error. Please try again.');
        });
    }

    function getEnteredForgotOtp() {
        let code = '';
        document.querySelectorAll('.forgot-otp-digit').forEach(b => code += b.value);
        return code;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const boxes = document.querySelectorAll('.forgot-otp-digit');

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

    function submitPasswordReset() {
        const email = document.getElementById('forgotEmail').value.trim();
        const password = document.getElementById('newPassword').value;
        const passwordConfirm = document.getElementById('newPasswordConfirm').value;
        const otp = getEnteredForgotOtp();

        if (!otp || otp.length !== 6) {
            showForgotAlert('Please enter the 6-digit code sent to your email.');
            return;
        }

        if (!password || password.length < 6) {
            showForgotAlert('Password must be at least 6 characters.');
            return;
        }

        if (password !== passwordConfirm) {
            showForgotAlert('Passwords do not match.');
            return;
        }

        hideForgotAlert();
        document.getElementById('btnResetText').classList.add('d-none');
        document.getElementById('btnResetSpinner').classList.remove('d-none');
        document.getElementById('btnResetPassword').disabled = true;

        fetch("{{ route('otp.verify_forgot_password') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                email: email,
                password: password,
                password_confirmation: passwordConfirm,
                otp: otp
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                showForgotAlert(body.message + ' Redirecting to login...', true);
                setTimeout(() => {
                    window.location.href = body.redirect_url || "{{ route('login') }}";
                }, 1500);
            } else {
                document.getElementById('btnResetText').classList.remove('d-none');
                document.getElementById('btnResetSpinner').classList.add('d-none');
                document.getElementById('btnResetPassword').disabled = false;
                showForgotAlert(body.message || 'Failed to reset password.');
            }
        })
        .catch(err => {
            document.getElementById('btnResetText').classList.remove('d-none');
            document.getElementById('btnResetSpinner').classList.add('d-none');
            document.getElementById('btnResetPassword').disabled = false;
            showForgotAlert('Network error. Please try again.');
        });
    }
</script>
@endsection
