@extends('layouts.login_master')

@section('page_title', 'AL-TAQWA Institute of Islamic Studies — Institute Login')

@section('content')
    <div class="page-content login-cover" style="min-height: calc(100vh - 160px);">

        <!-- Main content -->
        <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">

            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">

                <div class="login-form-container" style="width: 100%; max-width: 440px;">
                    <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 163, 90, 0.5); overflow: hidden; background: #FFFFFF;">
                        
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
                                            Sign In to Institute <i class="icon-circle-right2 ml-1"></i>
                                        </button>
                                    </div>
                                </form>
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
