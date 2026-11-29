@extends('layouts.login_master')

@section('page_title', 'AL-TAQWA Institute — Institute Login')

@section('content')
    <div class="page-content login-cover" style="min-height: calc(100vh - 160px);">

        <!-- Main content -->
        <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">

            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">

                <div class="login-form-container" style="width: 100%; max-width: 440px;">
                    <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 163, 90, 0.5); overflow: hidden; background: #FFFFFF;">
                        
                        <!-- Header Banner -->
                        <div class="card-body p-4 pb-2">
                            <div class="text-center mb-3">
                                <img src="{{ asset('assets/images/altaqwa-logo.png') }}" onerror="this.src='{{ asset('global_assets/images/altaqwa_emblem.jpg') }}'" alt="AL-TAQWA Logo" style="width: 80px; height: 80px; border-radius: 16px; border: 2.5px solid #C9A35A; box-shadow: 0 6px 18px rgba(0,0,0,0.25); background: #000000; object-fit: cover;" class="mb-2 mt-1">
                                <h4 class="mb-0 font-weight-bold" style="color: #063D2E; letter-spacing: 0.5px; font-family: var(--font-serif, Georgia, serif);">AL-TAQWA INSTITUTE</h4>
                                <span class="d-block text-muted small" style="letter-spacing: 0.3px;">Taleem &bull; Tarbiyah &bull; Tazkiyah</span>
                            </div>

                            <!-- Auth Mode Switch Tabs -->
                            <div class="d-flex p-1 mb-3" style="background: #FAF8F2; border: 1.5px solid #E2D9C8; border-radius: 10px;">
                                <button type="button" id="tabPassword" class="btn btn-sm flex-fill font-weight-bold active-tab text-nowrap" onclick="switchLoginMode('password')" style="border-radius: 8px; font-size: 12px; padding: 7px 6px; transition: all 0.2s;">
                                    <i class="icon-key mr-1"></i> Password<span class="d-none d-sm-inline"> Login</span>
                                </button>
                                <button type="button" id="tabOtp" class="btn btn-sm flex-fill font-weight-bold text-nowrap" onclick="switchLoginMode('otp')" style="border-radius: 8px; font-size: 12px; padding: 7px 6px; transition: all 0.2s; color: #063D2E;">
                                    <i class="icon-mail5 mr-1"></i> Email OTP<span class="d-none d-sm-inline"> Login</span>
                                </button>
                            </div>

                            <!-- Status & Error Alert Container -->
                            <div id="otpAlert" class="alert d-none" role="alert" style="border-radius: 8px; font-size: 13px;"></div>

                            @if (session('flash_danger'))
                            <div class="alert alert-warning alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                <span class="font-weight-semibold"><i class="icon-alarm mr-1"></i></span> {{ session('flash_danger') }}
                            </div>
                            @endif

                            @if (session('status'))
                            <div class="alert alert-success alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                <span class="font-weight-semibold"><i class="icon-checkmark4 mr-1"></i></span> {{ session('status') }}
                            </div>
                            @endif

                            @if ($errors->any())
                            <div class="alert alert-danger alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                <span class="font-weight-semibold">Oops!</span> {{ implode('<br>', $errors->all()) }}
                            </div>
                            @endif

                            <!-- SECTION 1: Standard Password Login -->
                            <div id="passwordLoginForm">
                                <!-- Quick Test Credentials -->
                                <div class="d-flex justify-content-center flex-wrap mb-3" style="gap: 5px;">
                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold role-chip" data-user="syedasif" data-pass="cj" style="font-size: 10.5px; padding: 3px 10px; border-radius: 999px; border: 1px solid #063D2E; color: #063D2E;">
                                        Student (Syed Asif)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold role-chip" data-user="ahmed" data-pass="cj" style="font-size: 10.5px; padding: 3px 10px; border-radius: 999px; border: 1px solid #063D2E; color: #063D2E;">
                                        Teacher (Ahmed)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold role-chip" data-user="admin" data-pass="cj" style="font-size: 10.5px; padding: 3px 10px; border-radius: 999px; border: 1px solid #063D2E; color: #063D2E;">
                                        Admin
                                    </button>
                                </div>

                                <form method="post" action="{{ route('login') }}" id="loginForm">
                                    @csrf
                                    @if(request()->filled('return_to'))
                                        <input type="hidden" name="return_to" value="{{ request('return_to') }}">
                                    @endif
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-muted mb-1">Login ID or Registered Email</label>
                                        <input type="text" class="form-control" name="identity" id="identityField" value="{{ old('identity') }}" placeholder="Username or Email" required autofocus style="border-radius: 8px; padding: 11px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>

                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-muted mb-1">{{ __('Password') }}</label>
                                        <input required name="password" id="passwordField" type="password" class="form-control" placeholder="{{ __('Password') }}" style="border-radius: 8px; padding: 11px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>

                                    <div class="form-group d-flex align-items-center mb-3">
                                        <div class="form-check mb-0">
                                            <label class="form-check-label text-muted" style="font-size: 12.5px;">
                                                <input type="checkbox" name="remember" class="form-input-styled" {{ old('remember') ? 'checked' : '' }} data-fouc>
                                                Remember me
                                            </label>
                                        </div>

                                        <a href="{{ route('password.request') }}" class="ml-auto small font-weight-bold" style="color: #9F7E3A;">Forgot password?</a>
                                    </div>

                                    <div class="form-group mb-2">
                                        <button type="submit" class="btn btn-block text-white shadow-sm font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 8px; padding: 11px; font-size: 14px; letter-spacing: 0.5px;">
                                            Sign in with Password <i class="icon-circle-right2 ml-1"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- SECTION 2: Email OTP Login -->
                            <div id="otpLoginForm" class="d-none">
                                <div class="text-center mb-3">
                                    <div class="small text-muted">Passwordless instant login with 6-digit email code</div>
                                </div>

                                <!-- Step 2A: Email Input -->
                                <div id="otpEmailStep">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted mb-1">Your Registered Email</label>
                                        <div class="input-group">
                                            <input type="email" id="otpLoginEmail" class="form-control" placeholder="student@example.com" style="border-radius: 8px; padding: 11px 14px; border: 1.5px solid #CBD5E0;">
                                        </div>
                                    </div>

                                    <button type="button" id="btnSendLoginOtp" class="btn btn-block text-white font-weight-bold shadow-sm" onclick="sendLoginOtp()" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 8px; padding: 11px; font-size: 14px;">
                                        <span id="btnSendText"><i class="icon-paperplane mr-1"></i> Send Verification Code</span>
                                        <span id="btnSendSpinner" class="d-none"><i class="icon-spinner2 spinner mr-1"></i> Sending...</span>
                                    </button>
                                </div>

                                <!-- Step 2B: 6-Digit OTP Verification -->
                                <div id="otpVerifyStep" class="d-none">
                                    <div class="text-center mb-3">
                                        <span class="badge" style="background: #FAF8F2; color: #063D2E; border: 1px solid #C9A35A; padding: 4px 12px; font-size: 11px;">
                                            Code sent to <b id="otpSentToEmail"></b>
                                        </span>
                                    </div>

                                    <label class="small font-weight-bold text-muted d-block text-center mb-2">Enter 6-Digit Code</label>
                                    
                                    <!-- 6-Digit Input Boxes -->
                                    <div class="d-flex justify-content-center mb-3" style="gap: 8px;">
                                        <input type="text" maxlength="1" class="otp-box-digit" data-index="0" inputmode="numeric" autofocus autocomplete="one-time-code">
                                        <input type="text" maxlength="1" class="otp-box-digit" data-index="1" inputmode="numeric">
                                        <input type="text" maxlength="1" class="otp-box-digit" data-index="2" inputmode="numeric">
                                        <input type="text" maxlength="1" class="otp-box-digit" data-index="3" inputmode="numeric">
                                        <input type="text" maxlength="1" class="otp-box-digit" data-index="4" inputmode="numeric">
                                        <input type="text" maxlength="1" class="otp-box-digit" data-index="5" inputmode="numeric">
                                    </div>

                                    <!-- Countdown & Resend Button -->
                                    <div class="text-center mb-3">
                                        <span id="resendCountdownText" class="small text-muted">
                                            Resend code in <b id="countdownSeconds" style="color: #063D2E;">60</b>s
                                        </span>
                                        <button type="button" id="btnResendOtp" class="btn btn-link p-0 small font-weight-bold d-none" onclick="resendLoginOtp()" style="color: #9F7E3A; text-decoration: underline;">
                                            Resend Verification Code
                                        </button>
                                    </div>

                                    <button type="button" id="btnVerifyLoginOtp" class="btn btn-block text-white font-weight-bold shadow-sm mb-2" onclick="verifyLoginOtp()" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 8px; padding: 11px; font-size: 14px;">
                                        <span id="btnVerifyText"><i class="icon-checkmark4 mr-1"></i> Verify &amp; Sign In</span>
                                        <span id="btnVerifySpinner" class="d-none"><i class="icon-spinner2 spinner mr-1"></i> Verifying...</span>
                                    </button>

                                    <div class="text-center mt-2">
                                        <button type="button" class="btn btn-link p-0 small text-muted font-weight-semibold" onclick="changeLoginEmail()">
                                            &larr; Use a different email
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Links -->
                            <div class="text-center mt-3 pt-2 border-top">
                                <div class="small text-muted mb-1">
                                    New Talib-ul-Ilm? <a href="{{ route('register') }}" class="font-weight-bold" style="color: #063D2E;">Create Student Account &rarr;</a>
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
    .active-tab {
        background: #063D2E !important;
        color: #FFFFFF !important;
        box-shadow: 0 2px 6px rgba(6, 61, 46, 0.2);
    }
    .otp-box-digit {
        width: 46px;
        height: 52px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        color: #063D2E;
        border: 2px solid #CBD5E0;
        border-radius: 10px;
        background: #FAF8F2;
        outline: none;
        transition: all 0.2s;
    }
    .otp-box-digit:focus {
        border-color: #C9A35A;
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(201, 163, 90, 0.25);
    }
</style>

<script>
    let resendTimer = null;
    let secondsLeft = 60;

    function switchLoginMode(mode) {
        if (mode === 'password') {
            document.getElementById('passwordLoginForm').classList.remove('d-none');
            document.getElementById('otpLoginForm').classList.add('d-none');
            document.getElementById('tabPassword').classList.add('active-tab');
            document.getElementById('tabOtp').classList.remove('active-tab');
        } else {
            document.getElementById('passwordLoginForm').classList.add('d-none');
            document.getElementById('otpLoginForm').classList.remove('d-none');
            document.getElementById('tabPassword').classList.remove('active-tab');
            document.getElementById('tabOtp').classList.add('active-tab');
            document.getElementById('otpLoginEmail').focus();
        }
        hideAlert();
    }

    function showAlert(msg, isSuccess = false) {
        const al = document.getElementById('otpAlert');
        al.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-danger');
        al.innerHTML = (isSuccess ? '<i class="icon-checkmark4 mr-1"></i> ' : '<i class="icon-alert mr-1"></i> ') + msg;
        al.classList.remove('d-none');
    }

    function hideAlert() {
        document.getElementById('otpAlert').classList.add('d-none');
    }

    function startResendCountdown(duration) {
        secondsLeft = duration || 60;
        document.getElementById('resendCountdownText').classList.remove('d-none');
        document.getElementById('btnResendOtp').classList.add('d-none');
        document.getElementById('countdownSeconds').textContent = secondsLeft;

        clearInterval(resendTimer);
        resendTimer = setInterval(() => {
            secondsLeft--;
            document.getElementById('countdownSeconds').textContent = secondsLeft;
            if (secondsLeft <= 0) {
                clearInterval(resendTimer);
                document.getElementById('resendCountdownText').classList.add('d-none');
                document.getElementById('btnResendOtp').classList.remove('d-none');
            }
        }, 1000);
    }

    function sendLoginOtp() {
        const email = document.getElementById('otpLoginEmail').value.trim();
        if (!email) {
            showAlert('Please enter your registered email address.');
            return;
        }

        hideAlert();
        document.getElementById('btnSendText').classList.add('d-none');
        document.getElementById('btnSendSpinner').classList.remove('d-none');
        document.getElementById('btnSendLoginOtp').disabled = true;

        fetch("{{ route('otp.send') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email, purpose: 'login' })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            document.getElementById('btnSendText').classList.remove('d-none');
            document.getElementById('btnSendSpinner').classList.add('d-none');
            document.getElementById('btnSendLoginOtp').disabled = false;

            if (status === 200 && body.success) {
                document.getElementById('otpSentToEmail').textContent = email;
                document.getElementById('otpEmailStep').classList.add('d-none');
                document.getElementById('otpVerifyStep').classList.remove('d-none');
                startResendCountdown(body.cooldown || 60);
                showAlert(body.message, true);
                
                // Focus first OTP box
                setTimeout(() => {
                    const first = document.querySelector('.otp-box-digit[data-index="0"]');
                    if (first) first.focus();
                }, 200);
            } else {
                showAlert(body.message || 'Failed to dispatch verification code.');
            }
        })
        .catch(err => {
            document.getElementById('btnSendText').classList.remove('d-none');
            document.getElementById('btnSendSpinner').classList.add('d-none');
            document.getElementById('btnSendLoginOtp').disabled = false;
            showAlert('Network error. Please try again.');
        });
    }

    function resendLoginOtp() {
        sendLoginOtp();
    }

    function changeLoginEmail() {
        clearInterval(resendTimer);
        document.getElementById('otpVerifyStep').classList.add('d-none');
        document.getElementById('otpEmailStep').classList.remove('d-none');
        hideAlert();
    }

    // OTP Boxes Auto-advance & Paste support
    document.addEventListener('DOMContentLoaded', function() {
        const boxes = document.querySelectorAll('.otp-box-digit');

        boxes.forEach((box, idx) => {
            box.addEventListener('input', function(e) {
                const val = this.value;
                if (val.length === 1 && idx < boxes.length - 1) {
                    boxes[idx + 1].focus();
                }
                checkOtpComplete();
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
                    checkOtpComplete();
                }
            });
        });

        // Quick Role chip selector
        document.querySelectorAll('.role-chip').forEach(btn => {
            btn.addEventListener('click', function() {
                switchLoginMode('password');
                document.getElementById('identityField').value = this.dataset.user;
                document.getElementById('passwordField').value = this.dataset.pass;
            });
        });
    });

    function getEnteredOtp() {
        let code = '';
        document.querySelectorAll('.otp-box-digit').forEach(b => code += b.value);
        return code;
    }

    function checkOtpComplete() {
        if (getEnteredOtp().length === 6) {
            verifyLoginOtp();
        }
    }

    function verifyLoginOtp() {
        const email = document.getElementById('otpLoginEmail').value.trim();
        const otp = getEnteredOtp();

        if (otp.length !== 6) {
            showAlert('Please enter the full 6-digit code.');
            return;
        }

        hideAlert();
        document.getElementById('btnVerifyText').classList.add('d-none');
        document.getElementById('btnVerifySpinner').classList.remove('d-none');
        document.getElementById('btnVerifyLoginOtp').disabled = true;

        fetch("{{ route('otp.verify_login') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email, otp: otp, return_to: '{{ request('return_to') }}' })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                showAlert('Verified! Redirecting to your dashboard...', true);
                window.location.href = body.redirect_url || "{{ route('dashboard') }}";
            } else {
                document.getElementById('btnVerifyText').classList.remove('d-none');
                document.getElementById('btnVerifySpinner').classList.add('d-none');
                document.getElementById('btnVerifyLoginOtp').disabled = false;
                showAlert(body.message || 'Invalid code.');
            }
        })
        .catch(err => {
            document.getElementById('btnVerifyText').classList.remove('d-none');
            document.getElementById('btnVerifySpinner').classList.add('d-none');
            document.getElementById('btnVerifyLoginOtp').disabled = false;
            showAlert('Network error. Please try again.');
        });
    }
</script>
@endsection
