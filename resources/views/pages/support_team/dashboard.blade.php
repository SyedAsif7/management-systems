@extends('layouts.master')
@section('page_title', 'Institute Dashboard')
@section('content')

<style>
    @keyframes dashFadeUp {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes dashWatermarkFloat {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-6px) rotate(-1deg); }
    }
    @keyframes dashPulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(1.35); }
    }
    .dash-fade-up {
        animation: dashFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .dash-delay-1 { animation-delay: 0.06s; }
    .dash-delay-2 { animation-delay: 0.12s; }
    .dash-delay-3 { animation-delay: 0.18s; }
    .dash-delay-4 { animation-delay: 0.24s; }

    .arabic-watermark {
        animation: dashWatermarkFloat 8s ease-in-out infinite;
    }
    .dash-pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22C55E;
        animation: dashPulseDot 1.8s ease-in-out infinite;
    }
    .dash-card-interactive {
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
    }
    .dash-card-interactive:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(6, 61, 46, 0.16) !important;
        border-color: rgba(201, 163, 90, 0.75) !important;
    }
    .dash-course-card {
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
    }
    .dash-course-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(6, 61, 46, 0.12) !important;
        border-color: #C9A35A !important;
    }
    .dash-course-card:hover .dash-course-thumb {
        transform: scale(1.04);
    }
    .dash-course-thumb {
        transition: transform 0.38s ease;
    }
    .dash-quick-btn {
        transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
    }
    .dash-quick-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(6, 61, 46, 0.12);
    }
    .dash-list-item {
        transition: background-color 0.18s ease, padding-left 0.18s ease;
    }
    .dash-list-item:hover {
        background-color: #FAF9F5;
    }
    @media (prefers-reduced-motion: reduce) {
        .dash-fade-up, .arabic-watermark, .dash-pulse-dot {
            animation: none !important;
        }
        .dash-card-interactive, .dash-course-card, .dash-course-thumb, .dash-quick-btn {
            transition: none !important;
        }
    }
</style>

{{-- Academy Welcome Banner --}}
<div class="card mb-4 welcome-banner-card dash-fade-up" style="border-radius: 14px; background: linear-gradient(135deg, #063D2E 0%, #0A5C45 60%, #134E3E 100%); border: 2px solid #C9A35A; box-shadow: 0 6px 20px rgba(6, 61, 46, 0.22); overflow: hidden; position: relative;">
    <div class="arabic-watermark" style="position: absolute; right: -14px; bottom: -28px; opacity: 0.08; font-size: clamp(7rem, 16vw, 13.5rem); color: #FAF9F5; pointer-events: none; font-family: 'Amiri', serif; line-height: 1;">
        تقوى
    </div>
    <div class="card-body p-3 p-md-4 text-white">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center flex-wrap mb-2" style="gap: 8px;">
                    <span class="badge px-2 px-md-3 py-1" style="background: rgba(201, 163, 90, 0.25); color: #F4EFE6; border: 1px solid #C9A35A; font-weight: 700; letter-spacing: 0.9px; font-size: 0.72rem;">
                        AL-TAQWA INSTITUTE OF ISLAMIC STUDIES
                    </span>
                    <span class="text-uppercase font-size-xs" style="color: #DFBA6B; letter-spacing: 1.1px; font-weight: 600;">
                        Taleem &bull; Tarbiyah &bull; Tazkiyah
                    </span>
                </div>
                <h2 class="mb-1 font-weight-bold text-white" style="font-family: 'Amiri', serif; font-size: clamp(1.45rem, 4.5vw, 1.95rem);">
                    Assalamu Alaikum, {{ Auth::user()->name }}
                </h2>
                <p class="mb-0 font-size-sm" style="color: rgba(255, 255, 255, 0.88); max-width: 560px; line-height: 1.55;">
                    @if(Qs::userIsStudent())
                        Continue your enrolled Islamic programs, join scheduled live classes, and manage your learner profile cleanly in one place.
                    @else
                        Welcome to your institute portal. Manage courses, live halqas, learners, and academic workflows seamlessly.
                    @endif
                </p>
            </div>
            <div class="col-lg-4 text-left text-lg-right mt-3 mt-lg-0">
                <div class="d-inline-block text-left p-3 rounded w-100 w-lg-auto" style="background: rgba(0, 0, 0, 0.22); border: 1px solid rgba(201, 163, 90, 0.35); backdrop-filter: blur(4px);">
                    <div class="font-size-xs text-uppercase" style="color: #DFBA6B; font-weight: 700; letter-spacing: 0.05em;">Account Role</div>
                    <div class="font-weight-bold text-white font-size-sm mt-1">
                        @if(Qs::userIsTeamSA())
                            <i class="icon-shield-check mr-1 text-warning"></i> Academic Administrator
                        @elseif(Qs::userIsTeacher())
                            <i class="icon-user-tie mr-1 text-warning"></i> Ustadh &amp; Faculty Member
                        @elseif(Qs::userIsStudent())
                            <i class="icon-graduation2 mr-1 text-warning"></i> Talib-ul-Ilm (Student)
                        @else
                            {{ ucwords(str_replace('_', ' ', Auth::user()->user_type)) }}
                        @endif
                    </div>
                    <div class="font-size-xs mt-1" style="color: rgba(255, 255, 255, 0.78);">
                        <i class="icon-calendar2 mr-1"></i> Session {{ Qs::getSetting('current_session') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Role-Tailored Structured Dashboard Content --}}
@if(Qs::userIsTeamSA())
    @include('pages.support_team.dashboard.admin')
@elseif(Qs::userIsTeacher())
    @include('pages.support_team.dashboard.teacher')
@elseif(Qs::userIsStudent())
    @include('pages.support_team.dashboard.student')
@else
    @if(isset($users))
    <div class="row">
        <div class="col-sm-6 col-xl-4">
            <div class="card card-body bg-blue-400 has-bg-image">
                <div class="media">
                    <div class="media-body">
                        <h3 class="mb-0">{{ $users->where('user_type', 'student')->count() }}</h3>
                        <span class="text-uppercase font-size-xs font-weight-bold">Total Students</span>
                    </div>
                    <div class="ml-3 align-self-center">
                        <i class="icon-users4 icon-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endif

@endsection

@section('scripts')
<script>
    (function () {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        document.querySelectorAll('.dash-countup[data-target]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-target'), 10);
            if (isNaN(target) || target <= 0) return;
            var start = 0;
            var duration = 450;
            var startTime = null;
            function step(ts) {
                if (!startTime) startTime = ts;
                var progress = Math.min((ts - startTime) / duration, 1);
                el.textContent = Math.round(start + (target - start) * progress);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    el.textContent = target;
                }
            }
            el.textContent = '0';
            window.requestAnimationFrame(step);
        });
    })();
</script>
@endsection
