{{-- Talib-ul-Ilm / Student Dashboard --}}

{{-- Row 1: Three Interactive Primary Metric Cards --}}
<div class="row mx-n2 mx-md-n3 dash-fade-up dash-delay-1">
    {{-- Card 1: My Courses --}}
    <div class="col-6 col-md-4 mb-3 px-2 px-md-3">
        <a href="{{ route('enrollments.my_courses') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">{{ __('ui.my_courses') }}</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $my_enrollments->count() }}" style="font-size: clamp(1.35rem, 4vw, 1.95rem);">{{ $my_enrollments->count() }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.74rem;">
                        <span><i class="icon-checkmark-circle mr-1 text-success"></i> <b>{{ $active_courses_count }}</b> Active</span>
                        <span class="d-none d-xl-inline text-white-50"> &middot; Open Classroom →</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-graduation2" style="color: #F4EFE6; font-size: 1.35rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 2: Live Classes --}}
    <div class="col-6 col-md-4 mb-3 px-2 px-md-3">
        <a href="{{ route('live_sessions.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #1B4D3E 0%, #285E4D 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">{{ __('ui.live_classes') }}</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $upcoming_sessions->count() }}" style="font-size: clamp(1.35rem, 4vw, 1.95rem);">{{ $upcoming_sessions->count() }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.74rem;">
                        <span class="dash-pulse-dot mr-1"></span>
                        <span>{{ $upcoming_sessions->count() > 0 ? 'Upcoming' : 'View Hub' }}</span>
                        <span class="d-none d-xl-inline text-white-50"> &middot; Join Live →</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-video-camera" style="color: #F4EFE6; font-size: 1.35rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 3: Sabaq / Hifz Progress --}}
    @php
        $sabaqCount = $total_sabaq_count ?? $my_hifz_logs->count();
        $latestSabaq = $my_hifz_logs->first();
    @endphp
    <div class="col-12 col-md-4 mb-3 px-2 px-md-3">
        <a href="{{ route('hifz.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #134E3E 0%, #1D6F59 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">{{ __('ui.daily_sabaq') }}</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $sabaqCount }}" style="font-size: clamp(1.35rem, 4vw, 1.95rem);">{{ $sabaqCount }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.74rem;">
                        <span><i class="icon-book mr-1 text-warning"></i> {{ $latestSabaq && $latestSabaq->sabaq_surah_ayah ? \Illuminate\Support\Str::limit($latestSabaq->sabaq_surah_ayah, 18) : 'Hifz Tracker' }}</span>
                        <span class="d-none d-xl-inline text-white-50"> &middot; View Sabaq →</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-book2" style="color: #F4EFE6; font-size: 1.35rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- Row 2: Two-Column Structured Workspace --}}
<div class="row mt-1">
    {{-- Left Column: Enrolled Courses + Live Classroom Schedule --}}
    <div class="col-lg-8">

        {{-- Section 1: My Enrolled Courses --}}
        <div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 1.02rem;">
                    <i class="icon-books mr-2" style="color: #C9A35A;"></i> {{ __('ui.my_enrolled_courses') }}
                </h6>
                <a href="{{ route('enrollments.my_courses') }}" class="btn btn-xs btn-link font-weight-bold p-0" style="color: #0A5C45;">
                    {{ __('ui.view_all') }} <i class="icon-arrow-right5 ml-1"></i>
                </a>
            </div>

            <div class="card-body p-3">
                @if($my_enrollments->isNotEmpty())
                    @if($my_enrollments->count() === 1)
                        @php $enr = $my_enrollments->first(); @endphp
                        <div class="card mb-0 dash-course-card" style="border: 1.5px solid #E5E0D5; border-radius: 12px; overflow: hidden; background: #FFFFFF;">
                            <div class="row no-gutters align-items-stretch">
                                <div class="col-sm-5" style="min-height: 170px; overflow: hidden; position: relative; background: #063D2E;">
                                    @if($enr->course && $enr->course->thumbnail_url)
                                        <img src="{{ $enr->course->thumbnail_url }}" alt="{{ $enr->course->name }}" class="dash-course-thumb" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.92;">
                                    @else
                                        <div style="width: 100%; height: 100%; display: grid; place-items: center; color: #C9A35A; font-size: 2.5rem;">
                                            <i class="icon-book3"></i>
                                        </div>
                                    @endif
                                    <span class="badge {{ $enr->status === 'completed' ? 'badge-success' : 'badge-primary' }} px-2 py-1" style="position: absolute; top: 10px; left: 10px;">
                                        {{ ucfirst($enr->status) }}
                                    </span>
                                </div>
                                <div class="col-sm-7">
                                    <div class="card-body p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <h5 class="font-weight-bold mb-1" style="color: #063D2E;">
                                                {{ $enr->course ? $enr->course->name : 'Course' }}
                                            </h5>
                                            <div class="text-muted font-size-xs mb-2">
                                                <span class="mr-2"><i class="icon-calendar2 mr-1 text-success"></i> {{ $enr->course ? $enr->course->class_days : 'Sat & Sun' }}</span>
                                                <span><i class="icon-clock mr-1 text-primary"></i> {{ $enr->course ? $enr->course->duration_label : 'Self-Paced / Cohort' }}</span>
                                            </div>
                                            @if($enr->batch)
                                                <div class="font-size-xs text-dark font-weight-semibold mb-2">
                                                    <i class="icon-users4 mr-1 text-muted"></i> Cohort: {{ $enr->batch->name }}
                                                </div>
                                            @endif
                                            @if($enr->course && $enr->course->subtitle)
                                                <p class="text-muted font-size-xs mb-0">{{ \Illuminate\Support\Str::limit($enr->course->subtitle, 100) }}</p>
                                            @endif
                                        </div>

                                        <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center" style="gap: 8px;">
                                            <a href="{{ ($enr->course && $enr->course->slug) ? route('storefront.course_detail', $enr->course->slug) : route('enrollments.my_courses') }}" class="btn btn-sm btn-primary font-weight-bold dash-quick-btn">
                                                <i class="icon-book3 mr-1"></i> Enter Course
                                            </a>
                                            <a href="{{ route('live_sessions.index') }}" class="btn btn-sm btn-success font-weight-bold dash-quick-btn">
                                                <i class="icon-video-camera mr-1"></i> Live Classes
                                            </a>
                                            @if($enr->status === 'completed' && $enr->order_id)
                                                <a href="{{ route('storefront.download_certificate', $enr->order_id) }}" class="btn btn-sm btn-gold font-weight-bold dash-quick-btn">
                                                    <i class="icon-file-pdf mr-1"></i> Sanad PDF
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            @foreach($my_enrollments as $enr)
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 mb-0 dash-course-card" style="border: 1.5px solid #E5E0D5; border-radius: 12px; overflow: hidden; background: #FFFFFF;">
                                    <div style="height: 126px; overflow: hidden; position: relative; background: #063D2E;">
                                        @if($enr->course && $enr->course->thumbnail_url)
                                            <img src="{{ $enr->course->thumbnail_url }}" alt="{{ $enr->course->name }}" class="dash-course-thumb" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.9;">
                                        @else
                                            <div style="width: 100%; height: 100%; display: grid; place-items: center; color: #C9A35A; font-size: 2rem;">
                                                <i class="icon-book3"></i>
                                            </div>
                                        @endif
                                        <span class="badge {{ $enr->status === 'completed' ? 'badge-success' : 'badge-primary' }} px-2 py-1" style="position: absolute; top: 10px; right: 10px;">
                                            {{ ucfirst($enr->status) }}
                                        </span>
                                    </div>
                                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                                        <div>
                                            <h6 class="font-weight-bold mb-1" style="color: #063D2E; font-size: 0.95rem; line-height: 1.3;">
                                                {{ $enr->course ? $enr->course->name : 'Course' }}
                                            </h6>
                                            <div class="text-muted font-size-xs mb-2">
                                                <span><i class="icon-calendar2 mr-1 text-success"></i> {{ $enr->course ? $enr->course->class_days : 'Sat & Sun' }}</span> &middot;
                                                <span><i class="icon-clock mr-1 text-primary"></i> {{ $enr->course ? $enr->course->duration_label : 'Program' }}</span>
                                            </div>
                                            @if($enr->batch)
                                                <div class="font-size-xs mb-2 text-dark font-weight-semibold">
                                                    <i class="icon-users4 mr-1 text-muted"></i> Cohort: {{ $enr->batch->name }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center" style="gap: 6px;">
                                            <a href="{{ ($enr->course && $enr->course->slug) ? route('storefront.course_detail', $enr->course->slug) : route('enrollments.my_courses') }}" class="btn btn-xs btn-primary font-weight-bold">
                                                <i class="icon-book3 mr-1"></i> Enter Course
                                            </a>
                                            <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-success font-weight-bold">
                                                <i class="icon-video-camera mr-1"></i> Live Classes
                                            </a>
                                            @if($enr->status === 'completed' && $enr->order_id)
                                                <a href="{{ route('storefront.download_certificate', $enr->order_id) }}" class="btn btn-xs btn-gold font-weight-bold">
                                                    <i class="icon-file-pdf mr-1"></i> PDF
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
                    <div class="text-center py-4">
                        <i class="icon-graduation2 icon-3x text-muted opacity-50 mb-2"></i>
                        <h6 class="font-weight-bold text-dark">Start Your Sacred Learning Journey</h6>
                        <p class="text-muted font-size-sm">Explore our authentic courses in Qur'an, Tajweed, Arabic, and Islamic Studies.</p>
                        <a href="{{ route('storefront.courses') }}" class="btn btn-sm btn-success px-3 font-weight-bold">
                            <i class="icon-search4 mr-1"></i> Explore Courses
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Section 2: Live Classroom Schedule --}}
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 1.02rem;">
                    <i class="icon-video-camera mr-2 text-danger"></i> Live Classes &amp; Classroom Schedule
                </h6>
                <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-outline-success font-weight-bold">
                    <i class="icon-enter mr-1"></i> Open Live Hub
                </a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($upcoming_sessions as $sess)
                    <div class="list-group-item dash-list-item d-flex flex-wrap align-items-center justify-content-between p-3">
                        <div class="d-flex align-items-center">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(6, 61, 46, 0.08); color: #063D2E; display: grid; place-items: center; font-size: 1.25rem; margin-right: 14px; border: 1px solid rgba(6, 61, 46, 0.15);">
                                <i class="icon-play3"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 font-weight-bold" style="color: #063D2E;">{{ $sess->title }}</h6>
                                <div class="text-muted font-size-xs">
                                    <span class="mr-2"><i class="icon-calendar mr-1"></i> {{ $sess->session_date ? $sess->session_date->format('l, M d') : 'Scheduled' }}</span>
                                    <span class="mr-2"><i class="icon-alarm mr-1"></i> {{ $sess->start_time }}{{ $sess->end_time ? ' - ' . $sess->end_time : '' }}</span>
                                    <span><i class="icon-users4 mr-1"></i> {{ $sess->section ? $sess->section->name : 'Cohort' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2 mt-md-0">
                            @if($sess->status === 'live')
                                <a href="{{ route('live_sessions.join', $sess->id) }}" class="btn btn-sm btn-success px-3 font-weight-semibold dash-quick-btn" style="border-radius: 8px;" data-no-instant>
                                    <i class="icon-video-camera mr-1"></i> Join Class
                                </a>
                            @else
                                <button type="button" class="btn btn-sm btn-secondary px-3 font-weight-semibold" disabled aria-disabled="true" style="border-radius: 8px; opacity: 0.65; cursor: not-allowed;" title="Join Class enables once the teacher starts the live class">
                                    <i class="icon-clock mr-1"></i> Starts Soon
                                </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <div class="text-muted font-size-sm mb-2">
                            <i class="icon-calendar5 mr-1" style="color: #C9A35A;"></i>
                            No upcoming live sessions scheduled right now.
                        </div>
                        <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-outline-success font-weight-bold">
                            Check Class Replays &amp; Live Hub
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Right Column: Contextual Study Progress, Certificates, Recommendations & Account --}}
    <div class="col-lg-4">

        {{-- Verified Sanads (Shown only when completed certificates exist) --}}
        @if($completed_certs->isNotEmpty())
        <div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 2px solid #C9A35A; background: #FAF9F5; box-shadow: 0 4px 15px rgba(201, 163, 90, 0.18);">
            <div class="card-header header-elements-inline py-3 border-bottom" style="background: transparent; border-color: rgba(201, 163, 90, 0.3) !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E;">
                    <i class="icon-certificate mr-2" style="color: #C9A35A;"></i> Verified Certificates ({{ $completed_certs->count() }})
                </h6>
            </div>
            <div class="card-body p-3">
                @foreach($completed_certs as $cert)
                <div class="p-3 mb-2 rounded bg-white" style="border: 1px solid #E2E8F0;">
                    <h6 class="mb-1 font-weight-bold" style="color: #063D2E; font-size: 0.9rem;">
                        {{ $cert->course ? $cert->course->name : 'Completed Course' }}
                    </h6>
                    <div class="mt-2 d-flex justify-content-between align-items-center">
                        <span class="badge badge-success font-size-xs">Certified</span>
                        @if($cert->order_id)
                        <a href="{{ route('storefront.verify_certificate', $cert->order_id) }}" target="_blank" class="btn btn-xs btn-outline-warning text-dark font-weight-bold">
                            View Sanad ↗
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Hifz Memorization Progress (Shown only when enabled AND student has Hifz records) --}}
        @if(Qs::isHifzProgressEnabled() && $my_hifz_logs->isNotEmpty())
        <div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 0.98rem;">
                    <i class="icon-book mr-2" style="color: #C9A35A;"></i> Hifz Progress
                </h6>
                <a href="{{ route('hifz.index') }}" class="btn btn-xs btn-outline-primary">View Log</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush font-size-sm">
                    @foreach($my_hifz_logs->take(4) as $hz)
                    <div class="list-group-item dash-list-item py-2 px-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold" style="color: #063D2E;">{{ $hz->sabaq_surah_ayah ?: 'Sabaq' }}</span>
                            <span class="badge badge-warning text-dark" style="background: #F4EFE6; border: 1px solid #C9A35A;">{{ $hz->sabqi_status ?: 'Graded' }}</span>
                        </div>
                        <small class="text-muted">{{ $hz->date ? $hz->date->format('M d, Y') : 'Recent' }} &middot; {{ $hz->manzil_juz ?: 'Juz Review' }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Recommended Courses (Filtered to un-enrolled courses) --}}
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 0.98rem;">
                    <i class="icon-graduation2 mr-2" style="color: #C9A35A;"></i> Recommended Programs
                </h6>
                <a href="{{ route('storefront.courses') }}" class="font-size-xs font-weight-bold" style="color: #0A5C45;">All Courses →</a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush font-size-sm">
                    @forelse($featured_courses as $fc)
                    <a href="{{ route('storefront.course_detail', $fc->slug) }}" class="list-group-item list-group-item-action dash-list-item py-3 px-3 d-flex align-items-center justify-content-between" style="gap: 10px;">
                        <div class="pr-1" style="min-width: 0; flex: 1;">
                            <div class="font-weight-semibold text-truncate" style="color: #063D2E; font-size: 0.86rem;">{{ $fc->name }}</div>
                            <small class="text-muted d-block text-truncate">{{ $fc->duration_label ?: 'Program' }} &middot; <strong style="color: #0A5C45;">{{ $fc->formatted_price }}</strong></small>
                        </div>
                        <span class="btn btn-xs btn-outline-success font-weight-semibold flex-shrink-0">Explore</span>
                    </a>
                    @empty
                    <div class="p-3 text-center text-muted font-size-xs">You have explored our featured programs. <a href="{{ route('storefront.courses') }}">Browse all courses</a>.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Account & Support Shortcuts Card --}}
        <div class="card mb-4 dash-fade-up dash-delay-4" style="border-radius: 14px; border: 1px solid #E5E0D5; background: #FAF9F5; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
            <div class="card-body p-3">
                <div class="font-weight-bold mb-1" style="color: #063D2E; font-size: 0.94rem;">
                    <i class="icon-user-check mr-1" style="color: #C9A35A;"></i> Learner Account &amp; Help
                </div>
                <p class="text-muted font-size-xs mb-3">Keep your contact details up to date or view your full enrollment &amp; payment history.</p>
                <div class="d-flex flex-column" style="gap: 8px;">
                    <a href="{{ route('my_account') }}" class="btn btn-sm btn-block font-weight-bold text-white dash-quick-btn" style="background: #063D2E; border-radius: 8px;">
                        <i class="icon-cog5 mr-1"></i> Edit Profile &amp; Purchase History
                    </a>
                    <a href="https://wa.me/919076999639" target="_blank" class="btn btn-sm btn-block btn-outline-success font-weight-bold dash-quick-btn" style="border-radius: 8px;">
                        <i class="icon-bubbles4 mr-1"></i> Student Support on WhatsApp
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
