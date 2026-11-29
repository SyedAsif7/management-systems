@extends('layouts.storefront')

@section('title', $course->name . ' — AL-TAQWA Institute')

@section('content')

@php
    $sellingPrice = (float) $course->selling_price;
    $effectiveMrp = $course->effective_mrp;
    $discountPct = $course->discount_percentage;
    $thumb = ltrim($course->thumbnail_url ?: 'assets/images/courses/tafseer-ul-quran.jpg', '/');
    $batch = $course->sections->first();
@endphp

<!-- Top Breadcrumb Bar (Matching Image 6) -->
<div class="breadcrumb-banner py-2 px-3" style="background: linear-gradient(90deg, #2E7D32 0%, #43A047 50%, #6A1B9A 100%); color: #FFFFFF; font-size: 13.5px;">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="text-white text-decoration-none mr-1"><i class="fas fa-home mr-1"></i> Home</a>
        <span class="mx-1">/</span>
        <a href="{{ route('storefront.courses') }}" class="text-white text-decoration-none mr-1">Course List</a>
        <span class="mx-1">/</span>
        <span class="text-white font-weight-bold">Course Detail</span>
    </div>
</div>

<div class="container py-4" style="min-height: 75vh;">
    <div class="row">
        <!-- Main Left Column: Title, Tabs, About Us & All Classes (Matching Image 6) -->
        <div class="col-lg-8 mb-4 mb-lg-0">
            <!-- Course Title -->
            <h1 class="font-weight-bold mb-3" style="color: #1F2937; font-size: 2rem; letter-spacing: -0.3px;">
                {{ $course->name }}
            </h1>

            <!-- Section Navigation Tabs: About Us | All Classes (Matching Image 6) -->
            <ul class="nav nav-tabs border-bottom mb-4" id="courseDetailTabs" role="tablist" style="border-bottom: 2px solid #E5E7EB !important;">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold py-2 px-4" id="about-tab" data-toggle="tab" href="#aboutTabPane" role="tab" aria-controls="aboutTabPane" aria-selected="true" style="font-size: 15px; color: #1F2937; border: none; border-bottom: 3px solid #28a745; background: transparent;">
                        About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold py-2 px-4 text-muted" id="classes-tab" data-toggle="tab" href="#classesTabPane" role="tab" aria-controls="classesTabPane" aria-selected="false" style="font-size: 15px; border: none; background: transparent;">
                        All Classes
                    </a>
                </li>
            </ul>

            <!-- Tab Content Panes -->
            <div class="tab-content" id="courseDetailTabContent">
                
                <!-- TAB 1: ABOUT US (Matching Image 6) -->
                <div class="tab-pane fade show active" id="aboutTabPane" role="tabpanel" aria-labelledby="about-tab">
                    
                    <!-- Subtitle / Tagline -->
                    <p class="font-weight-semibold mb-4" style="font-size: 1.05rem; color: #374151; line-height: 1.6;">
                        {{ $course->subtitle ?: 'Understand the Qur’an. Discover Its Guidance for Your Life.' }}
                    </p>

                    <!-- Feature Bullet Points with Emojis (Matching Image 6) -->
                    <div class="mb-4 p-3 rounded" style="background: #F9FAFB; border: 1px solid #E5E7EB;">
                        <ul class="list-unstyled mb-0" style="font-size: 15px; color: #374151; line-height: 2.2;">
                            <li>
                                <span style="font-size: 17px; margin-right: 8px;">📖</span>
                                <strong>Monthly Fee:</strong> 
                                @if($course->fee_type === 'free' || $sellingPrice == 0)
                                    <span class="text-success font-weight-bold">₹0 (100% Free)</span>
                                @elseif($course->fee_type === 'monthly_subscription')
                                    <span>₹{{ number_format($sellingPrice, 0) }}</span>
                                @else
                                    <span>₹{{ number_format($sellingPrice, 0) }}</span>
                                @endif
                            </li>
                            <li>
                                <span style="font-size: 17px; margin-right: 8px;">⏳</span>
                                <strong>Duration:</strong> {{ $course->duration_label ?: '2 Years' }}
                            </li>
                            <li>
                                <span style="font-size: 17px; margin-right: 8px;">📅</span>
                                <strong>Classes:</strong> {{ $course->class_days ?: 'Saturday & Sunday' }}
                            </li>
                            <li>
                                <span style="font-size: 17px; margin-right: 8px;">🎥</span>
                                <strong>Mode:</strong> Live Classes + Recordings
                            </li>
                            <li>
                                <span style="font-size: 17px; margin-right: 8px;">👥</span>
                                <strong>Eligibility:</strong>
                                @if($course->gender_eligibility === 'sisters_only')
                                    <span style="color: #DC2626; font-weight: 700;">Sisters Only</span>
                                @else
                                    <span>Brothers &amp; Sisters</span>
                                @endif
                            </li>
                            <li>
                                <span style="font-size: 17px; margin-right: 8px;">📜</span>
                                <strong>Certification:</strong> Official Sanad Certificate upon Completion
                            </li>
                        </ul>
                    </div>

                    <!-- Refundable Policy Badge if Applicable -->
                    @if($course->fee_type === 'refundable_deposit' && $course->refund_threshold_percentage)
                        <div class="p-3 mb-4 rounded" style="background: #ECFDF5; border: 1.5px solid #10B981; border-left: 5px solid #059669;">
                            <h6 class="font-weight-bold text-success mb-1">
                                <i class="fas fa-hand-holding-usd mr-1"></i> 100% Commitment Refund Guarantee
                            </h6>
                            <p class="small text-muted mb-0" style="line-height: 1.5;">
                                Attend the scheduled live classes and score &ge;{{ $course->refund_threshold_percentage }}% on the final assessment quiz to receive a 100% full refund directly back to your account!
                            </p>
                        </div>
                    @endif

                    <!-- Detailed Description -->
                    <div class="mb-4">
                        <h4 class="font-weight-bold mb-3" style="color: #1F2937; font-size: 1.3rem;">Course Overview</h4>
                        <div style="color: #4B5563; font-size: 15px; line-height: 1.75;">
                            {!! nl2br(e($course->overview ?: 'This program is crafted to provide a deep, authentic understanding of Islamic scholarship under certified instructors. Students learn through structured weekly modules, live interactive halqas, and Q&A sessions.')) !!}
                        </div>
                    </div>

                    <!-- Assigned Faculty Scholars -->
                    @if($course->faculties && $course->faculties->isNotEmpty())
                        <div class="mb-4">
                            <h5 class="font-weight-bold mb-3" style="color: #063D2E; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                                <span>✦</span> Assigned Faculty &amp; Mentors
                            </h5>
                            <div class="d-flex flex-column" style="gap: 12px;">
                                @foreach($course->faculties as $fac)
                                    <div class="p-3 rounded d-flex align-items-center justify-content-between flex-wrap shadow-sm" style="background: #FAF8F2; border: 1.5px solid rgba(201, 163, 90, 0.35); gap: 14px; border-radius: 12px;">
                                        <div class="d-flex align-items-center" style="gap: 14px;">
                                            <div style="width: 58px; height: 58px; border-radius: 50%; overflow: hidden; background: #063D2E; flex-shrink: 0; border: 2px solid #D4AF37; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                                <img src="{{ $fac->photo_url }}" onerror="this.src='{{ asset('global_assets/images/user.png') }}'" alt="{{ $fac->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center flex-wrap" style="gap: 6px; margin-bottom: 2px;">
                                                    <strong class="text-dark" style="font-size: 15.5px;">{{ $fac->name }}</strong>
                                                    <span class="badge" style="background: #063D2E; color: #DFBA6B; font-size: 11px; padding: 3px 8px; border-radius: 4px;">{{ $fac->pivot->role_title ?: $fac->designation }}</span>
                                                </div>
                                                <span class="d-block text-muted small" style="font-size: 12.5px;">{{ $fac->department }}</span>
                                                <div class="d-flex flex-wrap text-muted mt-1" style="gap: 12px; font-size: 11.5px;">
                                                    @if($fac->credentials)<span>🎓 {{ $fac->credentials }}</span>@endif
                                                    @if($fac->experience)<span>⏳ {{ $fac->experience }}</span>@endif
                                                    @if($fac->cohort)<span>👥 {{ $fac->cohort }}</span>@endif
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="https://wa.me/919076999639?text={{ urlencode('Assalamu Alaikum, I would like to enquire about batch admissions for ' . $course->name . ' under ' . $fac->name) }}" target="_blank" class="btn btn-sm text-white font-weight-bold px-3 py-1" style="background: #25D366; border-radius: 6px; font-size: 12px; white-space: nowrap;">
                                                <i class="fab fa-whatsapp mr-1"></i> Enquire for Batch
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($batch && $batch->teacher)
                        <div class="p-3 mb-4 rounded d-flex align-items-center" style="background: #F3F4F6; border: 1px solid #E5E7EB; gap: 14px;">
                            <div style="width: 52px; height: 52px; border-radius: 50%; overflow: hidden; background: #063D2E; flex-shrink: 0;">
                                <img src="{{ asset($batch->teacher->photo ?: 'global_assets/images/user.png') }}" onerror="this.src='{{ asset('global_assets/images/user.png') }}'" alt="{{ $batch->teacher->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Instructed By</small>
                                <strong class="text-dark" style="font-size: 15px;">{{ $batch->teacher->name }}</strong>
                                <span class="d-block text-muted small">Faculty Scholar &middot; AL-TAQWA Institute</span>
                            </div>
                        </div>
                    @endif

                </div>

                <!-- TAB 2: ALL CLASSES / SYLLABUS -->
                <div class="tab-pane fade" id="classesTabPane" role="tabpanel" aria-labelledby="classes-tab">
                    <h4 class="font-weight-bold mb-3" style="color: #1F2937; font-size: 1.3rem;">Curriculum &amp; Lecture Schedule</h4>
                    <p class="text-muted small mb-3">Structured syllabus modules and live lesson schedule for enrolled students.</p>

                    <div class="accordion" id="curriculumAccordion">
                        @forelse($course->parsed_syllabus as $term => $topics)
                            <div class="card mb-3 border" style="border-radius: 8px; border-color: #E5E7EB !important; overflow: hidden;">
                                <div class="card-header p-3 d-flex justify-content-between align-items-center" style="background: #F9FAFB; cursor: pointer;">
                                    <h6 class="font-weight-bold mb-0" style="color: #1F2937; font-size: 14.5px;">
                                        <i class="fas fa-book-reader mr-2 text-success"></i> {{ $term }}
                                    </h6>
                                    <span class="badge badge-light border text-muted">Module</span>
                                </div>
                                <div class="card-body p-3 bg-white" style="font-size: 14px; color: #4B5563; line-height: 1.7;">
                                    {{ $topics }}
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center rounded" style="background: #F9FAFB; border: 1px dashed #D1D5DB;">
                                <i class="fas fa-calendar-alt fa-2x text-muted mb-2"></i>
                                <p class="text-muted small mb-0">Detailed weekly lecture notes, recordings, and reading material are unlocked in the student portal upon enrollment.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        <!-- Right Column: Sticky Checkout Sidebar (Matching Image 6) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 90px; border-radius: 12px; border: 1.5px solid #E5E7EB !important; overflow: hidden; background: #FFFFFF;">
                
                <!-- Course Graphic Thumbnail -->
                <div class="position-relative" style="aspect-ratio: 16 / 9; overflow: hidden; background: #063D2E;">
                    <img src="{{ asset($thumb) }}" onerror="this.src='{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}'" alt="{{ $course->name }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    <span class="badge position-absolute text-white font-weight-bold" style="top: 10px; right: 10px; background: rgba(6, 61, 46, 0.85); backdrop-filter: blur(4px); font-size: 10.5px; padding: 4px 10px; border-radius: 4px;">
                        {{ $course->category ? $course->category->name : 'Program' }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <!-- Pricing Display (Matching Image 6) -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="font-weight-bold" style="font-size: 26px; color: #28a745; line-height: 1;">
                                ₹ {{ $sellingPrice == 0 ? '0' : number_format($sellingPrice, 0) }}
                            </span>
                            @if($discountPct > 0)
                                <span class="badge text-white font-weight-bold" style="background: #28a745; font-size: 12px; padding: 4px 8px; border-radius: 4px;">
                                    {{ $discountPct }}% OFF
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small mt-1" style="font-size: 14px; text-decoration: line-through; color: #6B7280 !important;">
                            ₹{{ number_format($effectiveMrp, 0) }}
                        </div>
                    </div>

                    <!-- ACTION BUTTON (Matching Image 6: Guest shows "Login", Logged in shows "Buy Now") -->
                    @auth
                        @if($isEnrolled)
                            <a href="{{ route('enrollments.my_courses') }}" class="btn btn-block font-weight-bold text-white py-3 shadow-sm mb-3" style="background: #166534; border: 1.5px solid #166534; border-radius: 8px; font-size: 16px;">
                                <i class="fas fa-play-circle mr-1"></i> Access Classroom ↗
                            </a>
                        @else
                            <a href="{{ route('enrollments.checkout', $course->slug) }}" class="btn btn-block font-weight-bold text-white py-3 shadow-sm mb-3" style="background: #28a745; border: 1.5px solid #28a745; border-radius: 8px; font-size: 16px; transition: all 0.2s;">
                                Buy Now
                            </a>
                        @endif
                    @else
                        <!-- Guest User: Solid Green "Login" Button (Exact Match of Image 6) -->
                        <button type="button" class="btn btn-block font-weight-bold text-white py-3 shadow-sm mb-3" onclick="openQuickAuthModal('{{ $course->slug }}', '{{ addslashes($course->name) }}', '{{ $sellingPrice }}')" style="background: #28a745; border: 1.5px solid #28a745; border-radius: 8px; font-size: 16px; transition: all 0.2s;">
                            Login
                        </button>
                    @endauth

                    <div class="text-center">
                        <small class="text-muted d-block" style="font-size: 11.5px;">
                            <i class="fas fa-lock text-success mr-1"></i> 256-bit Secure Encryption &middot; 100% Verified
                        </small>
                    </div>

                    <hr style="border-color: #E5E7EB; margin: 16px 0;">

                    <!-- Cohort Info Pill -->
                    @if($batch)
                        <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                            <span>Batch Cohort:</span>
                            <strong class="text-dark">{{ $batch->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                            <span>Live Schedule:</span>
                            <strong class="text-dark">{{ $batch->class_timing ?: ($course->class_days ?: 'Live Sessions') }}</strong>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center small text-muted">
                        <span>Digital Sanad:</span>
                        <strong class="text-success"><i class="fas fa-check-circle"></i> Included</strong>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
#courseDetailTabs .nav-link {
    transition: all 0.2s ease;
}
#courseDetailTabs .nav-link.active {
    color: #28a745 !important;
    border-bottom: 3px solid #28a745 !important;
}
#courseDetailTabs .nav-link:hover:not(.active) {
    color: #28a745 !important;
}
</style>

@endsection
