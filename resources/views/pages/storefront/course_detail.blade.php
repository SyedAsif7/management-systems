@extends('layouts.storefront')

@section('title', $course->name . ' — AL-TAQWA Institute of Islamic Studies')

@section('content')

@php
    $sellingPrice = (float) $course->selling_price;
    $effectiveMrp = $course->effective_mrp;
    $discountPct = $course->discount_percentage;
    $thumb = ltrim($course->thumbnail_url ?: 'assets/images/courses/tafseer-ul-quran.jpg', '/');
    $batch = $course->sections->first();
@endphp

<!-- Top Breadcrumb Bar -->
<div class="breadcrumb-banner py-2 px-3" style="background: linear-gradient(90deg, #03251C 0%, #063D2E 55%, #0B5742 100%); border-bottom: 1.5px solid rgba(201, 163, 90, 0.55); color: #E2EEE8; font-size: 13.5px;">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="text-decoration-none mr-1" style="color: #DFBA6B; font-weight: 600;"><i class="fas fa-home mr-1"></i> Home</a>
        <span class="mx-1" style="color: #8CA99D;">/</span>
        <a href="{{ route('storefront.courses') }}" class="text-decoration-none mr-1" style="color: #DFBA6B; font-weight: 600;">Course List</a>
        <span class="mx-1" style="color: #8CA99D;">/</span>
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
                    <a class="nav-link active font-weight-bold py-2 px-4" id="about-tab" data-toggle="tab" href="#aboutTabPane" role="tab" aria-controls="aboutTabPane" aria-selected="true" style="font-size: 15px; color: #063D2E; border: none; border-bottom: 3px solid #C9A35A; background: transparent;">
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

                    <!-- Course Details Card (Matching Design 1 & 2, Sisters-only portrait image) -->
                    @php
                        $isSistersOnly = ($course->gender_eligibility === 'sisters_only');
                        $isFreeCourse = ($course->fee_type === 'free' || $sellingPrice == 0);
                        $isOneTimeCourse = in_array($course->fee_type, ['one_time', 'refundable_deposit'], true);
                        $feeTitle = $isFreeCourse ? 'Program Fee' : ($isOneTimeCourse ? 'Course Fee' : 'Monthly Fee');
                    @endphp

                    <div class="d-flex align-items-center mb-3" style="gap: 14px;">
                        <span class="d-inline-flex align-items-center font-weight-bold text-white" style="background: #064E3B; border-radius: 999px; padding: 8px 18px; font-size: 14.5px; gap: 8px; flex-shrink: 0;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                            Course Details
                        </span>
                        <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                    </div>

                    <div class="mb-4 p-3 p-md-4" style="background: #FCFBF8; border: 1.5px solid #E5E0D5; border-radius: 16px; box-shadow: 0 6px 20px rgba(6, 61, 46, 0.05);">
                        <div class="cd-details-layout">
                            @if($isSistersOnly)
                                <div class="cd-sisters-photo-wrap">
                                    <img src="{{ asset('assets/images/sisters-course-study.jpg') }}"
                                         onerror="this.src='{{ asset('assets/images/courses/alima-course.jpg') }}'"
                                         alt="{{ $course->name }} — Sisters Only Sanctuary"
                                         style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                </div>
                            @endif

                            <div class="cd-specs-list">
                                <div class="cd-spec-row">
                                    <span class="cd-spec-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                            <path d="M16 12h4"></path>
                                        </svg>
                                    </span>
                                    <span class="cd-spec-label">{{ $feeTitle }}</span>
                                    <span class="cd-spec-sep">|</span>
                                    <span class="cd-spec-val">
                                        @if($isFreeCourse)
                                            <span class="cd-pill-emerald">₹0 (100% Free)</span>
                                        @elseif($course->fee_type === 'refundable_deposit')
                                            <span class="cd-pill-emerald">₹{{ number_format($sellingPrice, 0) }} (One-Time · Refundable)</span>
                                        @elseif($isOneTimeCourse)
                                            <span class="cd-pill-emerald">₹{{ number_format($sellingPrice, 0) }} (One-Time Fee)</span>
                                        @else
                                            <span class="cd-pill-emerald">₹{{ number_format($sellingPrice, 0) }} / month</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="cd-spec-row">
                                    <span class="cd-spec-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 2h14"></path>
                                            <path d="M5 22h14"></path>
                                            <path d="M6 2v5l6 5 6-5V2"></path>
                                            <path d="M6 22v-5l6-5 6 5v5"></path>
                                        </svg>
                                    </span>
                                    <span class="cd-spec-label">Duration</span>
                                    <span class="cd-spec-sep">|</span>
                                    <span class="cd-spec-val">{{ $course->duration_label ?: '2 Years' }}</span>
                                </div>

                                <div class="cd-spec-row">
                                    <span class="cd-spec-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                    </span>
                                    <span class="cd-spec-label">Classes</span>
                                    <span class="cd-spec-sep">|</span>
                                    <span class="cd-spec-val">{{ $course->class_days ?: 'Saturday & Sunday' }}</span>
                                </div>

                                <div class="cd-spec-row">
                                    <span class="cd-spec-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                                            <polygon points="16 10 22 7 22 17 16 14 16 10"></polygon>
                                        </svg>
                                    </span>
                                    <span class="cd-spec-label">Mode</span>
                                    <span class="cd-spec-sep">|</span>
                                    <span class="cd-spec-val">Live Classes + Recordings</span>
                                </div>

                                <div class="cd-spec-row">
                                    <span class="cd-spec-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                    </span>
                                    <span class="cd-spec-label">Eligibility</span>
                                    <span class="cd-spec-sep">|</span>
                                    <span class="cd-spec-val">
                                        @if($isSistersOnly)
                                            <span class="cd-pill-emerald">Sisters Only</span>
                                        @else
                                            <span>Brothers &amp; Sisters</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="cd-spec-row">
                                    <span class="cd-spec-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <circle cx="12" cy="14" r="2.5"></circle>
                                        </svg>
                                    </span>
                                    <span class="cd-spec-label">Certification</span>
                                    <span class="cd-spec-sep">|</span>
                                    <span class="cd-spec-val">Official Sanad Certificate upon Completion</span>
                                </div>
                            </div>
                        </div>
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

                    <!-- Course Overview (Styled Emerald Pill Header + Clean Card) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3" style="gap: 14px;">
                            <span class="d-inline-flex align-items-center font-weight-bold text-white" style="background: #064E3B; border-radius: 999px; padding: 8px 18px; font-size: 14.5px; gap: 8px; flex-shrink: 0;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="8" y1="13" x2="16" y2="13"></line>
                                    <line x1="8" y1="17" x2="13" y2="17"></line>
                                </svg>
                                Course Overview
                            </span>
                            <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                        </div>

                        <div class="p-3 p-md-4" style="background: #FFFFFF; border: 1.5px solid #E5E0D5; border-radius: 14px; color: #1F2937; font-size: 15px; line-height: 1.75; box-shadow: 0 3px 12px rgba(6, 61, 46, 0.04);">
                            {!! nl2br(e($course->overview ?: 'This program is crafted to provide a deep, authentic understanding of Islamic scholarship under certified instructors. Students learn through structured weekly modules, live interactive halqas, and Q&A sessions.')) !!}
                        </div>
                    </div>

                    <!-- Official Sanad Certificate Highlight Strip -->
                    <div class="mb-4 d-flex align-items-center" style="background: linear-gradient(90deg, #FAF1DB 0%, #FFFFFF 52%, #F6E6BC 100%); border: 1px solid #E2CFA0; border-radius: 14px; padding: 14px 20px; gap: 16px;">
                        <div style="flex-shrink: 0; display: flex; align-items: center;">
                            <svg width="42" height="42" viewBox="0 0 42 42" fill="none" aria-hidden="true">
                                <circle cx="21" cy="17" r="13" fill="#064E3B" stroke="#C9A35A" stroke-width="2"/>
                                <circle cx="21" cy="17" r="9.5" stroke="#DFBA6B" stroke-width="1.2"/>
                                <polygon points="21,11.5 22.8,15.1 26.8,15.7 23.9,18.5 24.6,22.4 21,20.5 17.4,22.4 18.1,18.5 15.2,15.7 19.2,15.1" fill="#F3D17A"/>
                                <path d="M15 28L12.5 39L18 35.5L21 39V29.5" fill="#064E3B"/>
                                <path d="M27 28L29.5 39L24 35.5L21 39V29.5" fill="#0A5C45"/>
                            </svg>
                        </div>
                        <div style="width: 1px; height: 34px; background: #CBD5E1; flex-shrink: 0;"></div>
                        <div>
                            <div class="font-weight-bold" style="color: #063D2E; font-size: 1.05rem; line-height: 1.25;">Official Sanad Certificate</div>
                            <div style="color: #374151; font-size: 0.90rem;">upon Successful Completion</div>
                        </div>
                    </div>

                    <!-- Assigned Faculty Scholars -->
                    @if($course->faculties && $course->faculties->isNotEmpty())
                        <div class="mb-4">
                            <h5 class="font-weight-bold mb-3" style="color: #063D2E; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A35A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                                Assigned Faculty &amp; Mentors
                            </h5>
                            <div class="d-flex flex-column" style="gap: 12px;">
                                @foreach($course->faculties as $fac)
                                    @php
                                        $hasCustomPhoto = !empty($fac->photo) && strpos($fac->photo, 'assets/images/faculty/') === false;
                                    @endphp
                                    <div class="p-3 rounded d-flex align-items-center justify-content-between flex-wrap shadow-sm" style="background: #FAF8F2; border: 1.5px solid rgba(201, 163, 90, 0.35); gap: 14px; border-radius: 12px;">
                                        <div class="d-flex align-items-center" style="gap: 14px;">
                                            <div style="width: 56px; height: 56px; border-radius: 50%; overflow: hidden; background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); flex-shrink: 0; border: 2px solid #C9A35A; box-shadow: 0 2px 8px rgba(0,0,0,0.12); display: flex; align-items: center; justify-content: center;">
                                                @if($hasCustomPhoto)
                                                    <img src="{{ $fac->photo_url }}" alt="{{ $fac->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <span style="font-family: var(--font-serif, Georgia, serif); color: #DFBA6B; font-weight: 800; font-size: 1.15rem; letter-spacing: 0.04em;">{{ $fac->initials }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center flex-wrap" style="gap: 6px; margin-bottom: 2px;">
                                                    <strong class="text-dark" style="font-size: 15.5px;">{{ $fac->name }}</strong>
                                                    <span class="badge" style="background: #063D2E; color: #DFBA6B; font-size: 11px; padding: 3px 8px; border-radius: 4px;">{{ $fac->pivot->role_title ?: $fac->designation }}</span>
                                                </div>
                                                <span class="d-block text-muted small" style="font-size: 12.5px;">{{ $fac->department }}</span>
                                                <div class="d-flex flex-wrap text-muted mt-1" style="gap: 12px; font-size: 11.5px; align-items: center;">
                                                    @if($fac->credentials)
                                                        <span class="d-inline-flex align-items-center" style="gap: 4px;">
                                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#064E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                                            {{ $fac->credentials }}
                                                        </span>
                                                    @endif
                                                    @if($fac->experience)
                                                        <span class="d-inline-flex align-items-center" style="gap: 4px;">
                                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#064E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 2h14M5 22h14M6 2v5l6 5 6-5V2M6 22v-5l6-5 6 5v5"/></svg>
                                                            {{ $fac->experience }}
                                                        </span>
                                                    @endif
                                                    @if($fac->cohort)
                                                        <span class="d-inline-flex align-items-center" style="gap: 4px;">
                                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#064E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                                            {{ $fac->cohort }}
                                                        </span>
                                                    @endif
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

        <!-- Right Column: Sticky Checkout Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 94px; z-index: 10; border-radius: 12px; border: 1.5px solid #E5E0D5 !important; overflow: hidden; background: #FFFFFF;">
                
                <!-- Course Graphic Thumbnail -->
                <div class="position-relative" style="aspect-ratio: 16 / 9; overflow: hidden; background: #063D2E;">
                    <img src="{{ asset($thumb) }}" onerror="this.src='{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}'" alt="{{ $course->name }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    <span class="badge position-absolute text-white font-weight-bold" style="top: 10px; right: 10px; background: rgba(6, 61, 46, 0.85); backdrop-filter: blur(4px); font-size: 10.5px; padding: 4px 10px; border-radius: 4px;">
                        {{ $course->category ? $course->category->name : 'Program' }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <!-- Pricing Display -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="font-weight-bold" style="font-size: 26px; color: #063D2E; line-height: 1;">
                                ₹ {{ $sellingPrice == 0 ? '0' : number_format($sellingPrice, 0) }}
                                @if(!$isFreeCourse && $sellingPrice > 0)
                                    <span style="font-size: 14px; font-weight: 600; color: #4B5563;">{{ $isOneTimeCourse ? 'One-Time' : '/ month' }}</span>
                                @endif
                            </span>
                            @if($discountPct > 0)
                                <span class="badge text-white font-weight-bold" style="background: #0A5C45; font-size: 12px; padding: 4px 8px; border-radius: 4px;">
                                    {{ $discountPct }}% OFF
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small mt-1" style="font-size: 14px; text-decoration: line-through; color: #6B7280 !important;">
                            ₹{{ number_format($effectiveMrp, 0) }}
                        </div>
                    </div>

                    <!-- ACTION BUTTON -->
                    @auth
                        @if($isEnrolled)
                            <a href="{{ route('enrollments.my_courses') }}" class="btn btn-block font-weight-bold text-white py-3 shadow-sm mb-3" style="background: #063D2E; border: 1.5px solid #C9A35A; border-radius: 8px; font-size: 16px;">
                                <i class="fas fa-play-circle mr-1"></i> Access Classroom ↗
                            </a>
                        @else
                            <a href="{{ route('enrollments.checkout', $course->slug) }}" class="btn btn-block font-weight-bold text-white py-3 shadow-sm mb-3" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: 1.5px solid #C9A35A; border-radius: 8px; font-size: 16px; transition: all 0.2s;">
                                Buy Now
                            </a>
                        @endif
                    @else
                        <!-- Guest User: Login / Sign Up CTA -->
                        <button type="button" class="btn btn-block font-weight-bold text-white py-3 shadow-sm mb-3" onclick="openQuickAuthModal('{{ $course->slug }}', '{{ addslashes($course->name) }}', '{{ $sellingPrice }}')" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border: 1.5px solid #C9A35A; border-radius: 8px; font-size: 16px; transition: all 0.2s;">
                            Login / Sign Up to Enroll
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
.cd-details-layout {
    display: flex;
    align-items: stretch;
    gap: 22px;
}
.cd-sisters-photo-wrap {
    width: 215px;
    border-radius: 14px;
    overflow: hidden;
    flex-shrink: 0;
    border: 1.5px solid rgba(201, 163, 90, 0.45);
    box-shadow: 0 6px 18px rgba(6, 61, 46, 0.12);
    background: #064E3B;
}
.cd-specs-list {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
}
.cd-spec-row {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14.5px;
    color: #1F2937;
    line-height: 1.4;
}
.cd-spec-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #E4F2EC;
    color: #064E3B;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.cd-spec-label {
    font-weight: 700;
    color: #111827;
    min-width: 96px;
    flex-shrink: 0;
}
.cd-spec-sep {
    color: #CBD5E1;
    font-weight: 400;
    flex-shrink: 0;
}
.cd-spec-val {
    color: #1F2937;
    font-weight: 500;
}
.cd-pill-emerald {
    display: inline-block;
    background: #064E3B;
    color: #FFFFFF;
    font-weight: 700;
    font-size: 13px;
    padding: 4px 14px;
    border-radius: 999px;
    line-height: 1.3;
}
@media (max-width: 640px) {
    .cd-details-layout {
        flex-direction: column;
    }
    .cd-sisters-photo-wrap {
        width: 100%;
        max-width: 260px;
        margin: 0 auto;
        aspect-ratio: 3 / 4;
    }
    .cd-spec-label {
        min-width: 86px;
    }
}
#courseDetailTabs .nav-link {
    transition: all 0.2s ease;
}
#courseDetailTabs .nav-link.active {
    color: #063D2E !important;
    border-bottom: 3px solid #C9A35A !important;
}
#courseDetailTabs .nav-link:hover:not(.active) {
    color: #0A5C45 !important;
}
</style>

@endsection
