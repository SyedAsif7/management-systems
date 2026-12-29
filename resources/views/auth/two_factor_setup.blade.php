@extends('layouts.login_master')

@section('page_title', 'Set Up Two-Factor Authentication — AL-TAQWA Institute')

@section('content')
<div class="page-content login-cover" style="min-height: calc(100vh - 160px); background: #f1f3f3 !important;">
    <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">
        <div class="content d-flex justify-content-center align-items-center">
            <div class="login-form-container" style="width: 100%; max-width: 520px;">
                <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 162, 90, 0.728); overflow: hidden; background: #fff;">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <span class="badge px-3 py-1 mb-2" style="background: #F6ECD0; color: #7A5A10; border: 1px solid #C9A35A; border-radius: 999px; font-size: 11px; font-weight: 700;">
                                <i class="icon-shield-check mr-1"></i> Mandatory {{ ucwords(str_replace('_', ' ', $user->user_type)) }} 2FA Setup
                            </span>
                            <h4 class="mb-1 font-weight-bold" style="color: #063D2E; font-family: var(--font-serif, Georgia, serif);">Protect Your Faculty Account</h4>
                            <p class="text-muted small mb-0">
                                Two-Factor Authentication is required for Teachers and Admins. Choose Authenticator App or Email OTP below to activate 2FA and continue.
                            </p>
                        </div>

                        @if (session('flash_danger'))
                        <div class="alert alert-warning" style="border-radius: 8px; font-size: 13px;">{{ session('flash_danger') }}</div>
                        @endif
                        @if (session('status'))
                        <div class="alert alert-success" style="border-radius: 8px; font-size: 13px;">{{ session('status') }}</div>
                        @endif
                        @if ($errors->any())
                        <div class="alert alert-danger" style="border-radius: 8px; font-size: 13px;">{{ implode(' ', $errors->all()) }}</div>
                        @endif

                        <ul class="nav nav-pills nav-justified mb-3" role="tablist" style="gap: 8px;">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" data-toggle="pill" href="#setup-auth-app" style="border-radius: 10px; border: 1px solid #C9A35A;">
                                    <i class="icon-mobile mr-1"></i> Authenticator App
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" data-toggle="pill" href="#setup-email-otp" style="border-radius: 10px; border: 1px solid #C9A35A;">
                                    <i class="icon-mail5 mr-1"></i> Email Code
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="setup-auth-app">
                                <div class="text-center p-3 rounded mb-3" style="background: #FAF9F5; border: 1px solid #E5E0D5;">
                                    <img src="{{ $qrUrl }}" alt="2FA QR Code" style="width: 165px; height: 165px; border: 4px solid #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);" class="mb-2">
                                    <div class="small text-muted mb-1">Scan with Google Authenticator, Authy, or Microsoft Authenticator, or enter key manually:</div>
                                    <code class="px-2 py-1 d-inline-block font-weight-bold" style="background: #EAF4EF; color: #063D2E; border-radius: 6px; font-size: 13px;">{{ $secret }}</code>
                                </div>

                                <form method="POST" action="{{ route('2fa.setup.store') }}">
                                    @csrf
                                    <input type="hidden" name="method" value="authenticator">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold" style="color: #063D2E;">Enter 6-Digit Code from App</label>
                                        <input type="text" name="code" inputmode="numeric" maxlength="6" required placeholder="000000" class="form-control text-center font-weight-bold" style="font-size: 18px; letter-spacing: 5px; border-radius: 10px; border: 1.5px solid #C9A35A;">
                                    </div>
                                    <label class="form-check-label d-inline-flex align-items-center mb-3 small" style="color: #063D2E;">
                                        <input type="checkbox" name="trust_device" value="1" class="mr-2"> Trust this browser for 30 days
                                    </label>
                                    <button type="submit" class="btn btn-block text-white font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border-radius: 12px; padding: 11px;">
                                        Activate Authenticator 2FA &amp; Continue
                                    </button>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="setup-email-otp">
                                <div class="p-3 rounded mb-3 text-center" style="background: #FAF9F5; border: 1px solid #E5E0D5;">
                                    <div class="small text-muted mb-2">Receive a 6-digit verification code at <strong>{{ $maskedEmail }}</strong></div>
                                    <form method="POST" action="{{ route('2fa.setup.store') }}">
                                        @csrf
                                        <input type="hidden" name="method" value="email">
                                        <input type="hidden" name="action" value="send_email">
                                        <button type="submit" class="btn btn-sm font-weight-bold" style="background: #EAF4EF; color: #063D2E; border: 1px solid #063D2E; border-radius: 8px;">
                                            <i class="icon-paperplane mr-1"></i> Send Verification Code Now
                                        </button>
                                    </form>
                                </div>

                                <form method="POST" action="{{ route('2fa.setup.store') }}">
                                    @csrf
                                    <input type="hidden" name="method" value="email">
                                    <input type="hidden" name="action" value="confirm">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold" style="color: #063D2E;">Enter 6-Digit Code from Email</label>
                                        <input type="text" name="code" inputmode="numeric" maxlength="6" required placeholder="000000" class="form-control text-center font-weight-bold" style="font-size: 18px; letter-spacing: 5px; border-radius: 10px; border: 1.5px solid #C9A35A;">
                                    </div>
                                    <label class="form-check-label d-inline-flex align-items-center mb-3 small" style="color: #063D2E;">
                                        <input type="checkbox" name="trust_device" value="1" class="mr-2"> Trust this browser for 30 days
                                    </label>
                                    <button type="submit" class="btn btn-block text-white font-weight-bold" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border-radius: 12px; padding: 11px;">
                                        Activate Email 2FA &amp; Continue
                                    </button>
                                </form>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('2fa.cancel') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-link btn-block btn-sm text-muted font-weight-semibold">
                                <i class="icon-arrow-left8 mr-1"></i> Cancel and Return to Sign In
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
