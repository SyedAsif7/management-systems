{{-- Academic Administrator Dashboard --}}

{{-- Row 1: Four Interactive Executive KPI Cards --}}
<div class="row mx-n2 mx-md-n3 dash-fade-up dash-delay-1">
    {{-- Card 1: Learners & Faculty --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="{{ route('admin.learners.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">Learners</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $users->where('user_type', 'student')->count() }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $users->where('user_type', 'student')->count() }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span><i class="icon-user-tie mr-1 text-warning"></i> <b>{{ $users->where('user_type', 'teacher')->count() }}</b> Faculty</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-users4" style="color: #F4EFE6; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 2: Courses & Batches --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="{{ route('classes.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #1B4D3E 0%, #285E4D 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">Courses</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $total_courses }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $total_courses }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span><i class="icon-book3 mr-1 text-warning"></i> <b>{{ $total_sections }}</b> Batches</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-books" style="color: #F4EFE6; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 3: Enrollments --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="{{ route('enrollments.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #063D2E 0%, #0F4C3A 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">Enrollments</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $total_enrollments }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $total_enrollments }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span><i class="icon-checkmark-circle mr-1 text-success"></i> <b>{{ $active_enrollments }}</b> Active</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-certificate" style="color: #F4EFE6; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 4: Tuition Revenue --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="{{ route('enrollments.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #8A6D2B 0%, #C9A35A 100%); border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.35); box-shadow: 0 6px 18px rgba(138, 109, 43, 0.22);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #FFFFFF; letter-spacing: 0.7px; font-size: 0.72rem;">Tuition</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white" style="font-size: clamp(1.2rem, 3.6vw, 1.75rem);">&#8377;{{ number_format($total_revenue, 0) }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.92); font-size: 0.72rem;">
                        @if($pending_refunds > 0)
                            <span class="badge badge-danger">{{ $pending_refunds }} Refunds Due</span>
                        @else
                            <span><i class="icon-shield-check mr-1"></i> Accounts Settled</span>
                        @endif
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(255, 255, 255, 0.2); display: grid; place-items: center; border: 1px solid rgba(255, 255, 255, 0.4);">
                        <i class="icon-cash3" style="color: #FFFFFF; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- Row 2: Clean Quick Shortcuts Toolbar --}}
<div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 12px; border: 1px solid #E6E0D3; background: #FFFFFF; box-shadow: 0 3px 12px rgba(6, 61, 46, 0.04);">
    <div class="card-body py-2 px-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <span class="text-uppercase font-weight-bold d-none d-md-inline" style="color: #063D2E; font-size: 0.74rem; letter-spacing: 0.06em;">
                <i class="icon-command mr-1" style="color: #C9A35A;"></i> Quick Shortcuts
            </span>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <a href="{{ route('live_sessions.index') }}" class="btn btn-sm btn-success font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-video-camera mr-1"></i> Live Hub
                </a>
                <a href="{{ route('admin.learners.index') }}" class="btn btn-sm btn-outline-primary font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-users4 mr-1"></i> Learners
                </a>
                <a href="{{ route('classes.index') }}" class="btn btn-sm btn-outline-dark font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-books mr-1"></i> Courses
                </a>
                <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-warning text-dark font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-cash mr-1"></i> Enrollments
                </a>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-info font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-ticket mr-1"></i> Coupons
                </a>
                <a href="{{ route('admin.community.index') }}" class="btn btn-sm font-weight-semibold dash-quick-btn" style="border-radius: 8px; background: #FAF9F5; color: #063D2E; border: 1px solid #C9A35A;">
                    <i class="icon-bubbles4 mr-1"></i> Community
                </a>
                <a href="{{ route('admin.traffic.index') }}" class="btn btn-sm font-weight-semibold dash-quick-btn" style="border-radius: 8px; background: #063D2E; color: #FAF9F5; border: 1px solid #C9A35A;">
                    <i class="icon-stats-bars2 mr-1" style="color: #DFBA6B;"></i> Traffic &amp; GA4
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Two-Column Executive Grid --}}
<div class="row">
    {{-- Left 8-col: Recent Enrollments & Live Classroom Schedule --}}
    <div class="col-lg-8">

        {{-- Recent Enrollments Table --}}
        <div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 1.02rem;">
                    <i class="icon-clipboard3 mr-2" style="color: #C9A35A;"></i> Recent Enrollments &amp; Registrations
                </h6>
                <a href="{{ route('enrollments.index') }}" class="btn btn-xs btn-link font-weight-bold p-0" style="color: #0A5C45;">
                    View All ({{ $total_enrollments }}) <i class="icon-arrow-right5 ml-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #FAF9F5; font-size: 0.76rem; text-transform: uppercase; color: #64748B;">
                        <tr>
                            <th>Order Ref</th>
                            <th>Learner</th>
                            <th>Course</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_enrollments as $enr)
                        <tr>
                            <td>
                                <span class="badge badge-light font-weight-bold" style="border: 1px solid #CBD5E1; color: #063D2E;">
                                    {{ $enr->order_id ?: ('#' . $enr->id) }}
                                </span>
                            </td>
                            <td>
                                <div class="font-weight-semibold" style="color: #1E293B;">
                                    {{ $enr->student ? $enr->student->name : 'N/A' }}
                                </div>
                                <small class="text-muted">{{ $enr->student ? $enr->student->email : '' }}</small>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 190px; font-weight: 500; color: #063D2E;">
                                    {{ $enr->course ? $enr->course->name : 'Course' }}
                                </div>
                                <small class="text-muted">{{ $enr->course ? $enr->course->duration_label : '' }}</small>
                            </td>
                            <td>
                                <span class="font-weight-bold" style="color: #063D2E;">&#8377;{{ number_format($enr->amount_paid, 2) }}</span>
                            </td>
                            <td>
                                @if($enr->status === 'completed')
                                    <span class="badge badge-success px-2 py-1">Completed</span>
                                @elseif($enr->status === 'active')
                                    <span class="badge badge-primary px-2 py-1">Active</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">{{ ucfirst($enr->status) }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('enrollments.index') }}" class="btn btn-xs btn-outline-secondary py-1 px-2">
                                    View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No recent enrollment records found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Live Classes Schedule --}}
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 1.02rem;">
                    <i class="icon-video-camera mr-2 text-danger"></i> Live Classes &amp; Classroom Schedule
                </h6>
                <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-outline-success font-weight-bold">
                    <i class="icon-plus2 mr-1"></i> Schedule Session
                </a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($upcoming_sessions as $sess)
                    <div class="list-group-item dash-list-item d-flex flex-wrap align-items-center justify-content-between py-3 px-3">
                        <div class="d-flex align-items-center" style="min-width: 0; flex: 1;">
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(6, 61, 46, 0.08); color: #063D2E; display: grid; place-items: center; font-size: 1.25rem; margin-right: 14px; border: 1px solid rgba(6, 61, 46, 0.15); flex-shrink: 0;">
                                <i class="icon-play3"></i>
                            </div>
                            <div style="min-width: 0;">
                                <h6 class="mb-0 font-weight-bold text-truncate" style="color: #063D2E; font-size: 0.94rem;">
                                    {{ $sess->title }}
                                </h6>
                                <div class="text-muted font-size-xs mt-1">
                                    <span class="mr-2"><i class="icon-calendar2 mr-1"></i> {{ $sess->session_date ? $sess->session_date->format('M d, Y') : 'Scheduled' }}</span>
                                    <span class="mr-2"><i class="icon-alarm mr-1"></i> {{ $sess->start_time ?: 'Class Time' }}{{ $sess->end_time ? ' - ' . $sess->end_time : '' }}</span>
                                    <span><i class="icon-users4 mr-1"></i> {{ $sess->section ? $sess->section->name : 'All Batches' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2 mt-md-0 d-flex align-items-center flex-shrink-0" style="gap: 8px;">
                            @if($sess->status === 'live')
                                <span class="badge badge-danger py-1 px-2"><span class="dash-pulse-dot mr-1" style="background: #FFFFFF;"></span> LIVE</span>
                            @elseif($sess->status === 'completed')
                                <span class="badge badge-secondary py-1 px-2">Completed</span>
                            @else
                                <span class="badge badge-info py-1 px-2">Scheduled</span>
                            @endif

                            <a href="{{ route('live_sessions.join', $sess->id) }}" class="btn btn-sm btn-success px-3 font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                                <i class="icon-enter mr-1"></i> Open Room
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <div class="text-muted font-size-sm mb-2">
                            <i class="icon-calendar5 mr-1" style="color: #C9A35A;"></i>
                            No live sessions currently scheduled.
                        </div>
                        <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-outline-success font-weight-bold">
                            Open Live Class Hub
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Right 4-col: Feature Control, Hifz Activity & Top Programs --}}
    <div class="col-lg-4">

        {{-- Hifz Feature Control Card --}}
        <div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 1.5px solid {{ Qs::isHifzProgressEnabled() ? '#10B981' : '#EF4444' }}; background: #FFFFFF; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between" style="background: {{ Qs::isHifzProgressEnabled() ? '#ECFDF5' : '#FEF2F2' }}; border-bottom: 1px solid {{ Qs::isHifzProgressEnabled() ? '#A7F3D0' : '#FECACA' }};">
                <span class="font-size-xs font-weight-bold text-uppercase" style="color: {{ Qs::isHifzProgressEnabled() ? '#065F46' : '#991B1B' }}; letter-spacing: 0.5px;">
                    <i class="icon-switch mr-1"></i> Hifz Module Control
                </span>
                <span class="badge {{ Qs::isHifzProgressEnabled() ? 'badge-success' : 'badge-danger' }} font-weight-bold px-2 py-1">
                    {{ Qs::isHifzProgressEnabled() ? 'ON' : 'OFF' }}
                </span>
            </div>
            <div class="card-body p-3">
                <p class="font-size-xs text-muted mb-3" style="line-height: 1.45;">
                    Control whether the Hifz Memorization tracker and progress log are visible across student menus and dashboards.
                </p>
                <form action="{{ route('hifz.toggle_feature') }}" method="POST">
                    @csrf
                    <input type="hidden" name="enabled" value="{{ Qs::isHifzProgressEnabled() ? '0' : '1' }}">
                    <button type="submit" class="btn btn-sm btn-block {{ Qs::isHifzProgressEnabled() ? 'btn-outline-danger' : 'btn-success' }} font-weight-bold dash-quick-btn" style="border-radius: 8px;">
                        <i class="icon-switch2 mr-1"></i> {{ Qs::isHifzProgressEnabled() ? 'Disable Hifz Module' : 'Enable Hifz Module' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Hifz Tracker Activity (Compact) --}}
        @if(Qs::isHifzProgressEnabled() || $recent_hifz->isNotEmpty())
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 0.98rem;">
                    <i class="icon-book mr-2" style="color: #C9A35A;"></i> Hifz Activity
                </h6>
                <a href="{{ route('hifz.index') }}" class="btn btn-xs btn-outline-primary font-weight-semibold">Tracker</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush font-size-sm">
                    @forelse($recent_hifz->take(4) as $hz)
                    <div class="list-group-item dash-list-item py-2 px-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold" style="color: #063D2E;">{{ $hz->student ? $hz->student->name : 'Talib-ul-Ilm' }}</span>
                            <span class="badge badge-warning text-dark" style="background: #F4EFE6; border: 1px solid #C9A35A;">{{ $hz->sabqi_status ?: 'Evaluated' }}</span>
                        </div>
                        <small class="text-muted">{{ $hz->sabaq_surah_ayah ?: 'Ayah Log' }} &middot; {{ $hz->manzil_juz ?: 'Juz Review' }}</small>
                    </div>
                    @empty
                    <div class="p-3 text-center text-muted font-size-xs">No recent Hifz logs recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
        @endif

        {{-- Core Islamic Programs --}}
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 0.98rem;">
                    <i class="icon-graduation2 mr-2" style="color: #C9A35A;"></i> Top Enrolled Programs
                </h6>
                <a href="{{ route('classes.index') }}" class="font-size-xs font-weight-bold" style="color: #0A5C45;">Manage →</a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush font-size-sm">
                    @forelse($top_courses as $tc)
                    <a href="{{ route('storefront.course_detail', $tc->slug) }}" target="_blank" class="list-group-item list-group-item-action dash-list-item py-3 px-3 d-flex align-items-center justify-content-between" style="gap: 10px;">
                        <div class="pr-1" style="min-width: 0; flex: 1;">
                            <div class="font-weight-semibold text-truncate" style="color: #063D2E; font-size: 0.86rem;">{{ $tc->name }}</div>
                            <small class="text-muted d-block text-truncate">
                                {{ $tc->duration_label ?: 'Program' }} &middot; <strong style="color: #0A5C45;">{{ $tc->enrollments_count }} enrolled</strong>
                            </small>
                        </div>
                        <span class="btn btn-xs btn-outline-success font-weight-semibold flex-shrink-0">View</span>
                    </a>
                    @empty
                    <div class="p-3 text-center text-muted font-size-xs">No published courses available.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
