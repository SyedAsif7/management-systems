@extends('layouts.login_master')

@section('page_title', 'Two-Factor Verification — AL-TAQWA Institute')

@section('content')
<div class="page-content login-cover" style="min-height: calc(100vh - 160px); background: #f1f3f3 !important;">
    <div class="content-wrapper" style="min-height: calc(100vh - 160px); display: flex; flex-direction: column; justify-content: center; padding: 30px 0;">
        <div class="content d-flex justify-content-center align-items-center">
            <div class="login-form-container" style="width: 100%; max-width: 450px;">
                <div class="card mb-0 shadow-lg" style="border-radius: 18px; border: 2px solid rgba(201, 162, 90, 0.728); overflow: hidden; background: #fff;">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" style="width: 72px; height: 72px; object-fit: contain;" class="mb-2 mx-auto d-block">
                            <span class="badge px-3 py-1 mb-2" style="background: #EAF4EF; color: #063D2E; border: 1px solid #C9A35A; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px;">
                                <i class="icon-shield-check mr-1"></i>
                                {{ ucwords(str_replace('_', ' ', $user->user_type)) }} Two-Factor Authentication
                            </span>
                            <h4 class="mb-1 font-weight-bold" style="color: #063D2E; font-family: var(--font-serif, Georgia, serif);">Verify Your Identity</h4>
                            <p class="text-muted small mb-0">
                                @if($method === 'authenticator')
                                    Enter the 6-digit code from your Authenticator App (Google Authenticator / Authy) for <strong>{{ $user->name }}</strong>.
                                @else
                                    We sent a 6-digit verification code to <strong>{{ $maskedEmail }}</strong>. Enter it below to finish signing in.
                                @endif
                            </p>
                        </div>

                        @if (session('flash_danger'))
                        <div class="alert alert-warning alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            {{ session('flash_danger') }}
                        </div>
                        @endif

                        @if (session('status'))
                        <div class="alert alert-success alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            {{ session('status') }}
                        </div>
                        @endif

                        @if ($errors->any())
                        <div class="alert alert-danger alert-styled-left alert-dismissible" style="border-radius: 8px; font-size: 13px;">
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            {{ implode(' ', $errors->all()) }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('2fa.verify') }}" id="twoFactorVerifyForm">
                            @csrf

                            <div id="otpCodeWrap" class="form-group mb-3">
                                <label class="small font-weight-bold mb-1" style="color: #063D2E;">
                                    <i class="icon-key mr-1"></i> 6-Digit Verification Code
                                </label>
                                <input type="text"
                                       name="code"
                                       id="twoFactorCodeInput"
                                       inputmode="numeric"
                                       autocomplete="one-time-code"
                                       maxlength="12"
                                       autofocus
                                       placeholder="000000"
                                       class="form-control text-center font-weight-bold"
                                       style="border-radius: 10px; padding: 12px 14px; font-size: 20px; letter-spacing: 6px; border: 1.5px solid #C9A35A; color: #063D2E;">
                            </div>

                            <div id="recoveryCodeWrap" class="form-group mb-3 d-none">
                                <label class="small font-weight-bold mb-1" style="color: #063D2E;">
                                    <i class="icon-lifebuoy mr-1"></i> Backup Recovery Code
                                </label>
                                <input type="text"
                                       name="recovery_code"
                                       id="twoFactorRecoveryInput"
                                       maxlength="16"
                                       placeholder="ABCD-EFGH"
                                       class="form-control text-center font-weight-bold text-uppercase"
                                       style="border-radius: 10px; padding: 12px 14px; font-size: 16px; letter-spacing: 3px; border: 1.5px solid #063D2E; color: #063D2E;">
                                <small class="form-text text-muted text-center">Single-use recovery code ({{ $remainingRecoveryCount }} remaining)</small>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: 8px;">
                                <label class="form-check-label d-inline-flex align-items-center mb-0 small" style="color: #063D2E; cursor: pointer;">
                                    <input type="checkbox" name="trust_device" value="1" class="mr-2" {{ old('trust_device') ? 'checked' : '' }}>
                                    Trust this browser for 30 days
                                </label>

                                @if($remainingRecoveryCount > 0)
                                    <a href="#" id="toggleRecoveryModeLink" class="small font-weight-bold" style="color: #9F7E3A;">
                                        Use a recovery code
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-block text-white shadow-sm font-weight-bold mb-2" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: none; border-radius: 12px; padding: 11px; font-size: 14px;">
                                Verify &amp; Enter Portal <i class="icon-circle-right2 ml-1"></i>
                            </button>
                        </form>

                        @if($method === 'email')
                            <form method="POST" action="{{ route('2fa.resend') }}" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-block btn-sm font-weight-bold" style="border: 1.5px solid #C9A35A; color: #063D2E; background: #FAF9F5; border-radius: 10px; padding: 8px;">
                                    <i class="icon-mail5 mr-1"></i> Resend Email Verification Code
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('2fa.cancel') }}" class="mt-2">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleLink = document.getElementById('toggleRecoveryModeLink');
    const otpWrap = document.getElementById('otpCodeWrap');
    const recoveryWrap = document.getElementById('recoveryCodeWrap');
    const otpInput = document.getElementById('twoFactorCodeInput');
    const recInput = document.getElementById('twoFactorRecoveryInput');

    if (toggleLink && otpWrap && recoveryWrap) {
        toggleLink.addEventListener('click', function(e) {
            e.preventDefault();
            const showingRecovery = !recoveryWrap.classList.contains('d-none');
            if (showingRecovery) {
                recoveryWrap.classList.add('d-none');
                otpWrap.classList.remove('d-none');
                recInput.value = '';
                otpInput.focus();
                toggleLink.textContent = 'Use a recovery code';
            } else {
                otpWrap.classList.add('d-none');
                recoveryWrap.classList.remove('d-none');
                otpInput.value = '';
                recInput.focus();
                toggleLink.textContent = 'Use 6-digit code instead';
            }
        });
    }
});
</script>
@endsection
