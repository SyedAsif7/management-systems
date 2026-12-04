{{-- Ustadh / Teacher Faculty Dashboard --}}

{{-- Row 1: Four Interactive Teaching Metric Cards --}}
<div class="row mx-n2 mx-md-n3 dash-fade-up dash-delay-1">
    {{-- Card 1: Assigned Cohorts --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="#my-halqas" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">My Halqas</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $total_batches }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $total_batches }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span><i class="icon-users4 mr-1 text-warning"></i> Assigned Cohorts</span>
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

    {{-- Card 2: Students Guided --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="#my-halqas" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #1B4D3E 0%, #285E4D 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">Seekers</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $total_students }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $total_students }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span><i class="icon-graduation2 mr-1 text-warning"></i> Enrolled Students</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-users" style="color: #F4EFE6; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 3: Live Classes --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="{{ route('live_sessions.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #063D2E 0%, #0F4C3A 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">Live Classes</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $upcoming_sessions->count() }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $upcoming_sessions->count() }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span class="dash-pulse-dot mr-1"></span>
                        <span>Scheduled Hub</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-video-camera" style="color: #F4EFE6; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Card 4: Hifz Logs --}}
    <div class="col-6 col-xl-3 mb-3 px-2 px-md-3">
        <a href="{{ route('hifz.index') }}" class="card card-body text-white p-3 h-100 text-decoration-none d-block dash-card-interactive" style="background: linear-gradient(135deg, #134E3E 0%, #1D6F59 100%); border-radius: 14px; border: 1px solid rgba(201, 163, 90, 0.45); box-shadow: 0 6px 18px rgba(6, 61, 46, 0.14);">
            <div class="media align-items-center">
                <div class="media-body" style="min-width: 0;">
                    <span class="text-uppercase font-weight-bold d-block text-truncate" style="color: #DFBA6B; letter-spacing: 0.7px; font-size: 0.72rem;">Hifz Logs</span>
                    <h2 class="mb-0 font-weight-bold mt-1 text-white dash-countup" data-target="{{ $total_hifz_logs ?? 0 }}" style="font-size: clamp(1.3rem, 3.8vw, 1.85rem);">{{ $total_hifz_logs ?? 0 }}</h2>
                    <div class="mt-1 text-truncate" style="color: rgba(255, 255, 255, 0.88); font-size: 0.72rem;">
                        <span><i class="icon-book mr-1 text-warning"></i> Sabaq Tracker</span>
                    </div>
                </div>
                <div class="ml-2 ml-sm-3 align-self-center d-none d-sm-block">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(201, 163, 90, 0.2); display: grid; place-items: center; border: 1px solid #C9A35A;">
                        <i class="icon-book2" style="color: #F4EFE6; font-size: 1.25rem;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- Row 2: Clean Teaching Shortcuts Toolbar --}}
<div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 12px; border: 1px solid #E6E0D3; background: #FFFFFF; box-shadow: 0 3px 12px rgba(6, 61, 46, 0.04);">
    <div class="card-body py-2 px-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <span class="text-uppercase font-weight-bold d-none d-md-inline" style="color: #063D2E; font-size: 0.74rem; letter-spacing: 0.06em;">
                <i class="icon-command mr-1" style="color: #C9A35A;"></i> Faculty Shortcuts
            </span>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <a href="{{ route('live_sessions.index') }}" class="btn btn-sm btn-success font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-video-camera mr-1"></i> Live Class Hub
                </a>
                <a href="{{ route('hifz.index') }}" class="btn btn-sm btn-outline-primary font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-book mr-1"></i> Record Sabaq
                </a>
                <a href="{{ route('marks.index') }}" class="btn btn-sm btn-outline-dark font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                    <i class="icon-pencil5 mr-1"></i> Marks &amp; Grades
                </a>
                <a href="{{ route('my_account') }}" class="btn btn-sm font-weight-semibold dash-quick-btn" style="border-radius: 8px; background: #FAF9F5; color: #063D2E; border: 1px solid #C9A35A;">
                    <i class="icon-user mr-1"></i> My Profile
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Two-Column Structured Workspace --}}
<div class="row">
    {{-- Left 7-col: Assigned Halqas + Live Schedule --}}
    <div class="col-lg-7">

        {{-- Assigned Cohorts --}}
        <div id="my-halqas" class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 1.02rem;">
                    <i class="icon-books mr-2" style="color: #C9A35A;"></i> Assigned Cohorts &amp; Halqas
                </h6>
                <span class="badge badge-success px-2 py-1 font-weight-bold">{{ $my_sections->count() }} Assigned</span>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($my_sections as $sec)
                    <div class="list-group-item dash-list-item p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                            <div style="min-width: 0; flex: 1;">
                                <span class="badge badge-light border mb-1" style="color: #063D2E; font-weight: 700;">
                                    {{ $sec->my_class ? $sec->my_class->name : 'Course' }}
                                </span>
                                <h6 class="mb-1 font-weight-bold text-truncate" style="color: #063D2E;">
                                    {{ $sec->name }}
                                </h6>
                                <div class="text-muted font-size-xs">
                                    <span class="mr-3"><i class="icon-alarm mr-1 text-primary"></i> {{ $sec->class_timing ?: 'Standard Schedule' }}</span>
                                    <span><i class="icon-calendar2 mr-1 text-success"></i> {{ $sec->my_class ? $sec->my_class->class_days : 'Sat & Sun' }}</span>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="{{ ($sec->meeting_link || $sec->live_room_id) ? ($sec->meeting_link ?: route('live_sessions.smart_join', $sec->live_room_id)) : route('live_sessions.index') }}"
                                   class="btn btn-sm btn-success font-weight-semibold dash-quick-btn"
                                   style="border-radius: 8px;"
                                   @if($sec->meeting_link) target="_blank" @endif>
                                    <i class="icon-video-camera mr-1"></i> Start Room
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted font-size-sm">
                        No cohorts assigned to your faculty account yet.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Live Halqas Schedule --}}
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 1.02rem;">
                    <i class="icon-play3 mr-2 text-danger"></i> Live Classes Schedule
                </h6>
                <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-outline-success font-weight-bold">
                    <i class="icon-plus2 mr-1"></i> Add Session
                </a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($upcoming_sessions as $sess)
                    <div class="list-group-item dash-list-item d-flex flex-wrap align-items-center justify-content-between p-3" style="gap: 10px;">
                        <div style="min-width: 0; flex: 1;">
                            <h6 class="mb-1 font-weight-bold text-truncate" style="color: #063D2E;">{{ $sess->title }}</h6>
                            <div class="text-muted font-size-xs">
                                <span class="mr-2"><i class="icon-calendar mr-1"></i> {{ $sess->session_date ? $sess->session_date->format('l, M d') : 'Scheduled' }}</span>
                                <span class="mr-2"><i class="icon-alarm mr-1"></i> {{ $sess->start_time }}{{ $sess->end_time ? ' - ' . $sess->end_time : '' }}</span>
                                <span><i class="icon-users4 mr-1"></i> {{ $sess->section ? $sess->section->name : 'Batch' }}</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="{{ $sess->meeting_url ?: route('live_sessions.join', $sess->id) }}" @if($sess->meeting_url) target="_blank" @endif class="btn btn-sm btn-success px-3 font-weight-semibold dash-quick-btn" style="border-radius: 8px;">
                                <i class="icon-enter mr-1"></i> Enter Room
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center">
                        <div class="text-muted font-size-sm mb-2">
                            <i class="icon-calendar5 mr-1" style="color: #C9A35A;"></i>
                            No upcoming live sessions scheduled yet.
                        </div>
                        <a href="{{ route('live_sessions.index') }}" class="btn btn-xs btn-outline-success font-weight-bold">
                            Schedule a Live Class
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Right 5-col: Sabaq Evaluations + Faculty Guidance --}}
    <div class="col-lg-5">

        {{-- Recent Sabaq Evaluations --}}
        <div class="card mb-4 dash-fade-up dash-delay-2" style="border-radius: 14px; border: 1px solid #E5E0D5; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            <div class="card-header bg-white header-elements-inline py-3 border-bottom" style="border-color: #EFECE4 !important;">
                <h6 class="card-title font-weight-bold mb-0" style="color: #063D2E; font-size: 0.98rem;">
                    <i class="icon-book mr-2" style="color: #C9A35A;"></i> Recent Sabaq Evaluations
                </h6>
                <a href="{{ route('hifz.index') }}" class="btn btn-xs btn-outline-primary font-weight-semibold">
                    Record New
                </a>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush font-size-sm">
                    @forelse($recent_hifz as $hz)
                    <div class="list-group-item dash-list-item py-3 px-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-weight-bold" style="color: #063D2E;">
                                {{ $hz->student ? $hz->student->name : 'Talib-ul-Ilm' }}
                            </span>
                            <span class="badge badge-warning text-dark font-weight-semibold" style="background: #F4EFE6; border: 1px solid #C9A35A;">
                                {{ $hz->sabqi_status ?: 'Evaluated' }}
                            </span>
                        </div>
                        <div class="text-muted font-size-xs">
                            <i class="icon-bookmark mr-1 text-primary"></i> <b>Sabaq:</b> {{ $hz->sabaq_surah_ayah ?: 'Ayat Recited' }}
                        </div>
                        @if($hz->ustadh_remarks)
                        <div class="p-2 rounded mt-2" style="background: #FAF9F5; border-left: 3px solid #C9A35A; font-size: 0.78rem; font-style: italic; color: #475569;">
                            "{{ $hz->ustadh_remarks }}"
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted font-size-sm">
                        No recitation evaluations logged yet. Click <strong>Record New</strong> to log Sabaq &amp; Manzil.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Faculty Sacred Trust & Quick Profile Card --}}
        <div class="card mb-4 dash-fade-up dash-delay-3" style="border-radius: 14px; background: #FAF9F5; border: 1px solid #E5E0D5; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #063D2E; color: #C9A35A; display: grid; place-items: center; margin-right: 12px; flex-shrink: 0;">
                        <i class="icon-lamp2"></i>
                    </div>
                    <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">Faculty Guidelines &amp; Account</h6>
                </div>
                <ul class="font-size-xs text-muted pl-3 mb-3" style="line-height: 1.6;">
                    <li>Open live Halqa rooms promptly and upload session notes &amp; replays in the Live Hub.</li>
                    <li>Update student Sabaq, Sabqi, and Manzil milestones consistently.</li>
                </ul>
                <a href="{{ route('my_account') }}" class="btn btn-sm btn-block font-weight-bold text-white dash-quick-btn" style="background: #063D2E; border-radius: 8px;">
                    <i class="icon-cog5 mr-1"></i> Edit Faculty Profile &amp; Password
                </a>
            </div>
        </div>

    </div>
</div>
