@extends('layouts.login_master')

@section('page_title', 'AL-TAQWA Institute of Islamic Studies — Student Registration (Talib-ul-Ilm)')

@section('content')
    <div class="page-content login-cover" style="min-height: calc(100vh - 160px); background: #f1f3f3 !important;">

        <!-- Main content -->
        <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">

            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">

                <div class="register-form-container" style="width: 100%; max-width: 480px;">
                    <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid hsla(39, 51%, 57%, 0.726); overflow: hidden; background: #FFFFFF;">
                        
                        <!-- Header Banner -->
                        <div class="card-body p-4 pb-3">
                            <div class="text-center mb-3">
                                <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" style="width: 80px; height: 80px; border-radius: 0; border: none; box-shadow: none; background: transparent; object-fit: contain;" class="mb-2 mt-1 mx-auto d-block">
                                <h4 class="mb-0 font-weight-bold" style="color: #063D2E; letter-spacing: 0.5px; font-family: var(--font-serif, Georgia, serif);">TALIB-UL-ILM REGISTRATION</h4>
                                <span class="d-block text-muted small" style="letter-spacing: 0.3px;">Verified Student Account Creation</span>
                            </div>

                            <!-- Welcome Bonus Ribbon -->
                            <div class="p-2 mb-3 text-center" style="background: #FAF8F2; border: 1.5px solid #C9A35A; border-radius: 10px;">
                                <span style="font-size: 13px; font-weight: 700; color: #063D2E;">
                                    @include('partials.coin_icon', ['size' => 15]) +50 Welcome Taqwa Coins
                                </span>
                                <div class="small text-muted" style="font-size: 11px;">Credited to your wallet instantly upon registration</div>
                            </div>

                            @if ($errors->any())
                            <div class="alert alert-danger alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                <span class="font-weight-semibold">Please check your details:</span> {{ implode(' ', $errors->all()) }}
                            </div>
                            @endif

                            <div id="signupClientAlert" class="alert alert-danger d-none" role="alert" style="border-radius: 8px; font-size: 13px;"></div>

                            <!-- Direct Student Registration Form -->
                            <form method="POST" action="{{ route('register') }}" id="signupForm">
                                @csrf

                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted mb-1">Full Legal / Academic Name *</label>
                                    <input type="text" name="name" id="regName" value="{{ old('name') }}" class="form-control" placeholder="e.g. Syed Asif" required minlength="2" maxlength="100" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                </div>

                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted mb-1">Your Email Address *</label>
                                    <input type="email" name="email" id="regEmail" value="{{ old('email') }}" class="form-control" placeholder="student@gmail.com" required maxlength="255" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                </div>

                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted mb-1">WhatsApp / Phone Number *</label>
                                    <input type="tel" name="phone" id="regPhone" value="{{ old('phone') }}" class="form-control" placeholder="+91 90769 99639" required inputmode="tel" maxlength="18" oninput="this.value=this.value.replace(/[^0-9+\s\-()]/g,'')" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group mb-2">
                                        <label class="small font-weight-bold text-muted mb-1">Choose Password *</label>
                                        <input type="password" name="password" id="regPassword" class="form-control" placeholder="Min 6 characters" required minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="small font-weight-bold text-muted mb-1">Confirm Password *</label>
                                        <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="Repeat password" required minlength="6" style="border-radius: 8px; padding: 10px 14px; border: 1.5px solid #CBD5E0;">
                                    </div>
                                </div>

                                <div class="form-group mb-2">
                                    <button type="submit" class="btn btn-block text-white shadow-sm font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: 1.5px solid #C9A35A; border-radius: 8px; padding: 11px; font-size: 14px; letter-spacing: 0.5px;">
                                        Create Student Account &rarr;
                                    </button>
                                </div>
                            </form>

                            <script>
                                document.getElementById('signupForm')?.addEventListener('submit', function (e) {
                                    const alertBox = document.getElementById('signupClientAlert');
                                    const email = (document.getElementById('regEmail')?.value || '').trim();
                                    const phone = (document.getElementById('regPhone')?.value || '').trim();
                                    const pass = document.getElementById('regPassword')?.value || '';
                                    const confirm = document.getElementById('regPasswordConfirm')?.value || '';
                                    const digits = phone.replace(/\D/g, '');
                                    const domain = (email.split('@')[1] || '');
                                    const emailValid = /^[a-zA-Z0-9._%+\-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,10}$/.test(email)
                                        && !/^(gmail|yahoo|outlook|hotmail|icloud|protonmail)\.[a-z]{2,4}\.[a-z]{2,4}$/i.test(domain);

                                    let err = '';
                                    if (!emailValid) {
                                        err = 'Please enter a valid email address (e.g. name@gmail.com).';
                                    } else if (!/^\+?[0-9][0-9\s\-()]{8,19}$/.test(phone) || digits.length < 10 || digits.length > 15) {
                                        err = 'Please enter a valid 10 to 15 digit WhatsApp / phone number (digits only).';
                                    } else if (pass.length < 6) {
                                        err = 'Password must be at least 6 characters.';
                                    } else if (pass !== confirm) {
                                        err = 'Password and Confirm Password do not match.';
                                    }

                                    if (err) {
                                        e.preventDefault();
                                        if (alertBox) {
                                            alertBox.textContent = err;
                                            alertBox.classList.remove('d-none');
                                        }
                                    } else if (alertBox) {
                                        alertBox.classList.add('d-none');
                                    }
                                });
                            </script>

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
@endsection
