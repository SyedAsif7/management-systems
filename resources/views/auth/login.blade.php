@extends('layouts.login_master')

@section('page_title', 'AL-TAQWA Institute of Islamic Studies — Institute Login')


   <style>
    /* Register Divider */
    .login-divider {
        display: flex;
        align-items: center;
        text-align: center;
        gap: 8px;
    }

    .login-divider::before,
    .login-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #D9E2DC;
    }

    /* Register Button */
    .login-register {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 11px 15px;
        border: 1.5px solid #0A5C45;
        border-radius: 12px;
        color: #063D2E !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.25s ease;
    }

    .login-register:hover {
        /* background: #063D2E; */
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        color: #FFFFFF !important;
        /* border-color: #063D2E; */
    }

    /* Homepage Link */
    .login-home {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 15px;
        color: #315B4D !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }

    .login-home:hover {
        color: #B08B42 !important;
    }

    .login-cover .uniform-checker span.checked {
        border-color: #063D2E;
        background-color: #063D2E;
        color: #FFFFFF;
    }

    .login-action-row {
        display: flex;
        align-items: stretch;
        gap: 10px;
    }

    .login-action-row .login-register,
    .login-action-row .login-home {
        flex: 1 1 0;
        min-width: 0;
        min-height: 42px;
        margin-top: 0;
        padding: 8px 6px;
        border: 1.5px solid #0A5C45;
        border-radius: 12px;
        font-size: 11px;
        text-align: center;
    }

    .login-action-row .login-home,
    .login-action-row .login-home i {
        color: #052e23 !important;
    }

    .login-action-row .login-home:hover {
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        color: #FFFFFF !important;
    }

    .login-action-row .login-home:hover i {
        color: #FFFFFF !important;
    }

    @media (max-width: 768px), (max-height: 720px) {
        .login-cover {
            min-height: auto !important;
        }

        .login-cover .content-wrapper {
            min-height: 0 !important;
            height: auto;
            justify-content: flex-start !important;
            overflow: visible !important;
            padding: 18px 0 115px !important;
        }

        .login-cover .content {
            align-items: flex-start !important;
        }
    }
</style>
@section('content')
    <div class="page-content login-cover" style="min-height: calc(100vh - 160px); background: #f1f3f3 !important;">

        <!-- Main content -->
        <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">

            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">

                <div class="login-form-container" style="width: 100%; max-width: 440px;">
                    <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 162, 90, 0.728); overflow: hidden;background: #fff">
                        
                        <!-- Header Banner -->
                        <div class="card-body p-4 pb-3">
                            <div class="text-center mb-3">
                                <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" style="width: 84px; height: 84px; border-radius: 0; border: none; box-shadow: none; background: transparent; object-fit: contain;" class="mb-2 mt-1 mx-auto d-block">
                                <h4 class="mb-0 font-weight-bold" style="color: #063D2E; letter-spacing: 0.4px; font-family: var(--font-serif, Georgia, serif); font-size: 1.08rem;">AL-TAQWA INSTITUTE OF ISLAMIC STUDIES</h4>
                                <span class="d-block text-muted small" style="letter-spacing: 0.3px;">Taleem &bull; Tarbiyah &bull; Tazkiyah</span>
                            </div>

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

                            <!-- Standard Password Login Form -->
                            <div id="passwordLoginForm">
                                @if(config('app.env') !== 'production')
                                <!-- Quick Test Credentials (Development Only) -->
                                <div class="d-flex justify-content-center flex-wrap mb-3" style="gap: 5px;">
                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold role-chip" data-user="syedasif" data-pass="cj" style="font-size: 10.5px; padding: 3px 10px; border-radius: 999px; border: 1px solid #063D2E; color: #063D2E;">
                                        Student (Syed Asif)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold role-chip" data-user="ahmed" data-pass="cj" style="font-size: 10.5px; padding: 3px 10px; border-radius: 999px; border: 1px solid #063D2E; color: #063D2E;">
                                        Teacher (Ahmed)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold role-chip" data-user="admin" data-pass="admin123" style="font-size: 10.5px; padding: 3px 10px; border-radius: 999px; border: 1px solid #063D2E; color: #063D2E;">
                                        Admin
                                    </button>
                                </div>
                                @endif

                                <form method="post" action="{{ route('login') }}" id="loginForm">
                                    @csrf
                                    @if(request()->filled('return_to'))
                                        <input type="hidden" name="return_to" value="{{ request('return_to') }}">
                                    @endif
                                    <div class="form-group mb-2">
                                      <label class="small font-weight-bold mb-1" style=" color: #063D2E">
                                        <i class="icon-user mr-1"></i>
                                        Login ID or Registered Email
                                    </label>
                                        <input type="text" class="form-control" name="identity" id="identityField" value="{{ old('identity') }}" placeholder="Enter your Email or Username" required autofocus style="border-radius: 8px; padding: 11px 14px; border: 1.5px solid #e0e8ef;">
                                    </div>

                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold mb-1" style="color: #063D2E">
                                            <i class="icon-lock mr-1"></i>{{ __('Password') }}</label>
                                        <input required name="password" id="passwordField" type="password" class="form-control" placeholder="{{ __('Enter your Password') }}" style="border-radius: 8px; padding: 11px 14px; border: 1.5px solid #e0e8ef;">
                                    </div>

                                    <div class="form-group d-flex align-items-center mb-3">
                                        <div class="form-check mb-0">
                                            <label class="form-check-label text-muted" style="font-size: 12.5px;">
                                                <input type="checkbox" name="remember" class="form-input-styled" {{ old('remember') ? 'checked' : '' }} data-fouc>
                                                 <label  style="color: #063D2E">
                                                Remember me</label>
                                            </label>
                                        </div>

                                        <a href="{{ route('password.request') }}" class="ml-auto small font-weight-bold" style="color: #9F7E3A;">Forgot password?</a>
                                    </div>

                                    <div class="form-group mb-2">
                                        <button type="submit" class="btn btn-block text-white shadow-sm font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 12px; padding: 11px; font-size: 14px; letter-spacing: 0.5px;">
                                            Sign In to Institute <i class="icon-circle-right2 ml-1"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Register -->
                        <div class="login-divider mt-2 mb-2">
                            <span style="font-size:13px;font-weight:700;color:#063d2e;">
                                New Talib-ul-Ilm?
                            </span>
                        </div>

                        <div class="login-action-row">
                             <a href="{{ route('home') }}" class="login-home">
                                <i class="icon-circle-left2 mr-2"></i>
                                Back to Homepage
                            </a>
                            
                            <a href="{{ route('register') }}" class="login-register">
                                <i class="icon-user-plus mr-1"></i>
                                Create New Account
                                 <i class="icon-arrow-right52 mr-1"></i>
                            </a>

                           
                        </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<script>
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Quick Role chip selector
        document.querySelectorAll('.role-chip').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('identityField').value = this.dataset.user;
                document.getElementById('passwordField').value = this.dataset.pass;
            });
        });
    });
</script>
@endsection
