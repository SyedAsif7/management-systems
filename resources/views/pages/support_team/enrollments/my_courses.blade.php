@extends('layouts.master')
@section('page_title', 'My Enrolled Courses')

@section('content')

<style>
    .mc-hero-banner {
        background: linear-gradient(135deg, #03251C 0%, #063D2E 60%, #0B5742 100%);
        border: 2px solid #C9A35A;
        border-radius: 16px;
        padding: 24px 26px;
        color: #FFFFFF;
        box-shadow: 0 10px 26px rgba(6, 61, 46, 0.16);
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
    }
    .mc-hero-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(201, 163, 90, 0.16) 1px, transparent 1px);
        background-size: 22px 22px;
        pointer-events: none;
    }
    .mc-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    .mc-eyebrow {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #DFBA6B;
        margin-bottom: 5px;
    }
    .mc-hero-title {
        font-family: 'Playfair Display', 'Amiri', Georgia, serif;
        font-size: clamp(1.35rem, 2.5vw, 1.8rem);
        font-weight: 700;
        color: #FFFFFF;
        margin: 0 0 5px;
        line-height: 1.25;
    }
    .mc-hero-sub {
        color: #D3E6DC;
        font-size: 0.88rem;
        margin: 0;
        max-width: 600px;
    }
    .mc-browse-btn {
        background: linear-gradient(135deg, #C9A35A 0%, #DFBA6B 100%);
        color: #03251C !important;
        border: none;
        border-radius: 9999px;
        padding: 10px 22px;
        font-size: 0.85rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 4px 14px rgba(201, 163, 90, 0.35);
        text-decoration: none !important;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .mc-browse-btn:hover {
        background: linear-gradient(135deg, #DFBA6B 0%, #EBD08C 100%);
        transform: translateY(-1px);
    }

    /* Quick Summary Pills Row */
    .mc-summary-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }
    .mc-summary-box {
        background: #FFFFFF;
        border: 1.5px solid #E5E0D5;
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        box-shadow: 0 3px 10px rgba(6, 61, 46, 0.04);
    }
    .mc-summary-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #ECFDF5;
        color: #063D2E;
        border: 1px solid #A7F3D0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }
    .mc-summary-icon--gold {
        background: #FCF7E8;
        color: #8C6A23;
        border-color: rgba(201, 163, 90, 0.45);
    }
    .mc-summary-val {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.15rem;
        font-weight: 700;
        color: #063D2E;
        line-height: 1.05;
    }
    .mc-summary-lbl {
        font-size: 0.67rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #5F7369;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Course Cards */
    .mc-card {
        background: #FFFFFF;
        border: 1.5px solid #E5E0D5;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(6, 61, 46, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        display: flex;
        flex-direction: column;
    }
    .mc-grid .mc-card {
        height: 100%;
    }
    .mc-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(6, 61, 46, 0.11);
        border-color: #C9A35A;
    }
    .mc-card--featured {
        border-top: 4px solid #C9A35A;
        height: auto;
    }
    .mc-thumb-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #063D2E;
        overflow: hidden;
        flex-shrink: 0;
    }
    .mc-thumb-wrap--side {
        width: 100%;
        aspect-ratio: 16 / 9;
        height: 100%;
    }
    .mc-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .mc-status-pill {
        position: absolute;
        top: 12px;
        left: 12px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #ECFDF5;
        color: #065F46;
        border: 1px solid #A7F3D0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    }
    .mc-duration-pill {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: rgba(3, 37, 28, 0.85);
        color: #F7E7B4;
        border: 1px solid rgba(201, 163, 90, 0.5);
        backdrop-filter: blur(4px);
    }
    .mc-card-body {
        padding: 20px 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
    }
    .mc-course-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.22rem;
        font-weight: 700;
        color: #063D2E;
        margin: 0 0 6px;
        line-height: 1.3;
    }
    .mc-course-sub {
        color: #5F7369;
        font-size: 0.86rem;
        line-height: 1.5;
        margin: 0 0 14px;
    }
    .mc-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .mc-meta-chip {
        background: #FAF9F5;
        border: 1px solid #EFECE4;
        border-radius: 10px;
        padding: 8px 12px;
    }
    .mc-meta-label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #5F7369;
        margin-bottom: 2px;
    }
    .mc-meta-val {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: #14261F;
    }
    .mc-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding-top: 14px;
        border-top: 1.5px solid #EFECE4;
    }
    .mc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 9999px;
        padding: 8px 16px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .mc-btn-primary {
        background: linear-gradient(135deg, #063D2E 0%, #0B5742 100%);
        color: #FFFFFF !important;
        border: 1.5px solid #063D2E;
        box-shadow: 0 3px 10px rgba(6, 61, 46, 0.2);
    }
    .mc-btn-primary:hover {
        background: #0B5742;
        transform: translateY(-1px);
    }
    .mc-btn-live {
        background: #ECFDF5;
        color: #065F46 !important;
        border: 1.5px solid #A7F3D0;
    }
    .mc-btn-live:hover {
        background: #D1FAE5;
        border-color: #059669;
    }
    .mc-btn-cert {
        background: #FCF7E8;
        color: #8C6A23 !important;
        border: 1.5px solid rgba(201, 163, 90, 0.65);
    }
    .mc-btn-cert:hover {
        background: #F5E6BC;
        color: #03251C !important;
    }
    .mc-empty-card {
        background: #FFFFFF;
        border: 1.5px solid #E5E0D5;
        border-radius: 18px;
        padding: 48px 24px;
        text-align: center;
        box-shadow: 0 8px 24px rgba(6, 61, 46, 0.05);
    }
    @media (max-width: 767.98px) {
        .mc-hero-banner {
            padding: 18px;
        }
        .mc-summary-row {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 16px;
        }
        .mc-summary-box {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 9px 6px;
            gap: 5px;
            border-radius: 11px;
        }
        .mc-summary-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            font-size: 0.82rem;
        }
        .mc-summary-val {
            font-size: 1.05rem;
        }
        .mc-summary-lbl {
            font-size: 0.58rem;
            letter-spacing: 0.02em;
            max-width: 100%;
        }
        .mc-meta-grid {
            grid-template-columns: 1fr;
        }
        .mc-thumb-wrap--side {
            min-height: 180px;
            aspect-ratio: 16 / 9;
        }
        .mc-btn {
            flex: 1 1 auto;
        }
    }
</style>

{{-- Hero Banner --}}
<div class="mc-hero-banner">
    <div class="mc-hero-inner">
        <div>
            <span class="mc-eyebrow">Student Learning Portal</span>
            <h2 class="mc-hero-title">My Enrolled Programs &amp; Active Batches</h2>
            <p class="mc-hero-sub">Access your enrolled Islamic studies classrooms, join scheduled live sessions, and view verified Sanad certificates.</p>
        </div>
        <a href="{{ route('storefront.courses') }}" class="mc-browse-btn">
            <i class="icon-plus2"></i> Browse More Courses
        </a>
    </div>
</div>

@if($enrollments->isNotEmpty())
    {{-- Quick Summary Row --}}
    <div class="mc-summary-row">
        <div class="mc-summary-box">
            <span class="mc-summary-icon"><i class="icon-books"></i></span>
            <div style="min-width: 0; max-width: 100%;">
                <div class="mc-summary-val">{{ $enrollments->count() }}</div>
                <div class="mc-summary-lbl">{{ \Illuminate\Support\Str::plural('Program', $enrollments->count()) }}</div>
            </div>
        </div>
        <div class="mc-summary-box">
            <span class="mc-summary-icon mc-summary-icon--gold"><i class="icon-checkmark-circle"></i></span>
            <div style="min-width: 0; max-width: 100%;">
                <div class="mc-summary-val">{{ $enrollments->where('status', 'active')->count() }}</div>
                <div class="mc-summary-lbl">Active</div>
            </div>
        </div>
        <div class="mc-summary-box">
            <span class="mc-summary-icon"><i class="icon-certificate"></i></span>
            <div style="min-width: 0; max-width: 100%;">
                <div class="mc-summary-val">{{ $enrollments->whereNotNull('order_id')->count() }}</div>
                <div class="mc-summary-lbl">Certificates</div>
            </div>
        </div>
    </div>

    @if($enrollments->count() === 1)
        @php $enr = $enrollments->first(); @endphp
        <div class="mc-card mc-card--featured">
            <div class="row no-gutters align-items-stretch">
                <div class="col-md-5">
                    <div class="mc-thumb-wrap mc-thumb-wrap--side">
                        <img src="{{ $enr->course && $enr->course->thumbnail_url ? asset(ltrim($enr->course->thumbnail_url, '/')) : asset('assets/images/courses/tafseer-ul-quran.jpg') }}"
                             onerror="this.src='{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}'"
                             class="mc-thumb-img"
                             alt="{{ $enr->course ? $enr->course->name : 'Course' }}">
                        <span class="mc-status-pill">{{ strtoupper($enr->status) }}</span>
                        @if($enr->course && $enr->course->duration_label)
                            <span class="mc-duration-pill">{{ $enr->course->duration_label }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-7 d-flex">
                    <div class="mc-card-body w-100">
                        <div>
                            <h3 class="mc-course-title">{{ $enr->course ? $enr->course->name : 'Program' }}</h3>
                            @if($enr->course && $enr->course->subtitle)
                                <p class="mc-course-sub">{{ \Illuminate\Support\Str::limit($enr->course->subtitle, 140) }}</p>
                            @endif

                            <div class="mc-meta-grid">
                                <div class="mc-meta-chip">
                                    <span class="mc-meta-label">Assigned Cohort</span>
                                    <span class="mc-meta-val">{{ $enr->batch ? $enr->batch->name : 'General Community Batch' }}</span>
                                </div>
                                <div class="mc-meta-chip">
                                    <span class="mc-meta-label">Schedule &amp; Mode</span>
                                    <span class="mc-meta-val">{{ $enr->course && $enr->course->class_days ? $enr->course->class_days : 'Live Interactive Classes' }}</span>
                                </div>
                                @if($enr->valid_until)
                                    <div class="mc-meta-chip">
                                        <span class="mc-meta-label">Access Valid Until</span>
                                        <span class="mc-meta-val">{{ \Carbon\Carbon::parse($enr->valid_until)->format('d M, Y') }}</span>
                                    </div>
                                @endif
                                @if($enr->eligible_for_refund)
                                    <div class="mc-meta-chip" style="background: #ECFDF5; border-color: #A7F3D0;">
                                        <span class="mc-meta-label" style="color: #065F46;">Refund Guarantee</span>
                                        <span class="mc-meta-val" style="color: #065F46;">Eligible ({{ ucfirst($enr->refund_status) }})</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mc-actions">
                            @if($enr->course && $enr->course->slug)
                                <a href="{{ route('storefront.course_detail', $enr->course->slug) }}" class="mc-btn mc-btn-primary">
                                    <i class="icon-book3"></i> Enter Course
                                </a>
                            @endif
                            <a href="{{ route('live_sessions.index') }}" class="mc-btn mc-btn-live">
                                <i class="icon-video-camera"></i> Live Classes
                            </a>
                            @if($enr->order_id)
                                <a href="{{ route('storefront.verify_certificate', $enr->order_id) }}" class="mc-btn mc-btn-cert" target="_blank">
                                    <i class="icon-certificate"></i> {{ ($enr->course && $enr->course->isAcademicCardsEnabled()) ? 'Certificate, Result & Report' : 'View Certificate' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row mc-grid">
            @foreach($enrollments as $enr)
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="mc-card">
                        <div class="mc-thumb-wrap">
                            <img src="{{ $enr->course && $enr->course->thumbnail_url ? asset(ltrim($enr->course->thumbnail_url, '/')) : asset('assets/images/courses/tafseer-ul-quran.jpg') }}"
                                 onerror="this.src='{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}'"
                                 class="mc-thumb-img"
                                 alt="{{ $enr->course ? $enr->course->name : 'Course' }}">
                            <span class="mc-status-pill">{{ strtoupper($enr->status) }}</span>
                            @if($enr->course && $enr->course->duration_label)
                                <span class="mc-duration-pill">{{ $enr->course->duration_label }}</span>
                            @endif
                        </div>
                        <div class="mc-card-body">
                            <div>
                                <h4 class="mc-course-title" style="font-size: 1.08rem;">{{ $enr->course ? $enr->course->name : 'Program' }}</h4>
                                <div class="mc-meta-grid mt-2" style="grid-template-columns: 1fr;">
                                    <div class="mc-meta-chip">
                                        <span class="mc-meta-label">Assigned Cohort</span>
                                        <span class="mc-meta-val">{{ $enr->batch ? $enr->batch->name : 'Active Cohort' }}</span>
                                    </div>
                                    @if($enr->valid_until)
                                        <div class="mc-meta-chip">
                                            <span class="mc-meta-label">Valid Until</span>
                                            <span class="mc-meta-val">{{ \Carbon\Carbon::parse($enr->valid_until)->format('d M, Y') }}</span>
                                        </div>
                                    @endif
                                </div>
                                @if($enr->eligible_for_refund)
                                    <div class="mt-2 p-2 rounded small font-weight-bold" style="background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;">
                                        <i class="icon-checkmark-circle mr-1"></i> Refund Eligible ({{ ucfirst($enr->refund_status) }})
                                    </div>
                                @endif
                            </div>

                            <div class="mc-actions">
                                @if($enr->course && $enr->course->slug)
                                    <a href="{{ route('storefront.course_detail', $enr->course->slug) }}" class="mc-btn mc-btn-primary">
                                        <i class="icon-book3"></i> Enter Course
                                    </a>
                                @endif
                                <a href="{{ route('live_sessions.index') }}" class="mc-btn mc-btn-live">
                                    <i class="icon-video-camera"></i> Live Classes
                                </a>
                                @if($enr->order_id)
                                    <a href="{{ route('storefront.verify_certificate', $enr->order_id) }}" class="mc-btn mc-btn-cert" target="_blank">
                                        <i class="icon-certificate"></i> View Certificate
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@else
    <div class="mc-empty-card">
        <div class="mb-3 d-inline-flex align-items-center justify-content-center" style="width: 64px; height: 64px; border-radius: 18px; background: #ECFDF5; color: #063D2E; border: 1.5px solid #A7F3D0; font-size: 1.8rem;">
            <i class="icon-books"></i>
        </div>
        <h4 class="font-weight-bold mb-2" style="color: #063D2E; font-family: 'Playfair Display', Georgia, serif;">You are not currently enrolled in any courses.</h4>
        <p class="text-muted small mb-4">Explore our 12 certified Islamic courses and begin your guided studies today.</p>
        <a href="{{ route('storefront.courses') }}" class="mc-browse-btn">
            Browse Course Catalog
        </a>
    </div>
@endif

@endsection
