@extends('layouts.master')

@section('page_title', 'YouTube Channel Connected')

@section('content')
<div class="container py-4" style="max-width: 760px;">
    <div class="card shadow-sm border-0" style="border-top: 4px solid #C9A35A; border-radius: 14px; overflow: hidden;">
        <div class="card-header text-white py-3 px-4" style="background: linear-gradient(135deg, #042a20 0%, #063D2E 100%);">
            <h5 class="mb-0 font-weight-bold text-white">
                <i class="icon-checkmark-circle mr-2" style="color: #DFBA6B;"></i>
                AL-TAQWA YouTube Channel Authorized
            </h5>
        </div>
        <div class="card-body p-4">
            @if(!empty($refreshToken))
                <div class="alert alert-success border-0 mb-3" style="background: #eaf4ef; color: #042a20;">
                    <strong>Success!</strong> Google OAuth returned an offline refresh token and it has been saved safely in your LMS settings.
                </div>

                <p class="text-muted small mb-2">
                    Copy your <code>YOUTUBE_REFRESH_TOKEN</code> below into <strong>Vercel &rarr; Settings &rarr; Environment Variables</strong> so it persists permanently across deployments (shown once for security):
                </p>

                <div class="form-group">
                    <label class="font-weight-bold small text-uppercase" style="color: #0b5a3f;">YOUTUBE_REFRESH_TOKEN</label>
                    <div class="input-group">
                        <input type="text"
                               id="ytRefreshTokenOutput"
                               class="form-control font-weight-bold"
                               value="{{ $refreshToken }}"
                               readonly
                               style="background: #fcfbf7; border: 1.5px solid #c9a24b; color: #042a20;">
                        <div class="input-group-append">
                            <button type="button"
                                    class="btn font-weight-bold"
                                    style="background: #063D2E; color: #FFFFFF;"
                                    onclick="copyYtRefreshToken()">
                                Copy Token
                            </button>
                        </div>
                    </div>
                    <small id="ytCopyNotice" class="text-success font-weight-bold d-none mt-1">Copied to clipboard!</small>
                </div>
            @elseif(!empty($hasStoredToken))
                <div class="alert alert-info border-0 mb-3">
                    Google authorized your account, and your existing stored <strong>YouTube Refresh Token</strong> remains active.
                </div>
            @else
                <div class="alert alert-warning border-0 mb-3">
                    Google did not return a new <code>refresh_token</code>. Please re-run <strong>Connect YouTube</strong> and make sure you approve offline access.
                </div>
            @endif

            <div class="mt-4 d-flex flex-wrap" style="gap: 10px;">
                <a href="{{ route('live_sessions.index') }}" class="btn font-weight-bold px-4" style="background: #063D2E; color: #FFFFFF; border-radius: 999px;">
                    Back to Live Classes &rarr;
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary font-weight-bold px-4" style="border-radius: 999px;">
                    Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function copyYtRefreshToken() {
    var input = document.getElementById('ytRefreshTokenOutput');
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value);
    } else {
        document.execCommand('copy');
    }
    var notice = document.getElementById('ytCopyNotice');
    if (notice) notice.classList.remove('d-none');
}
</script>
@endsection
