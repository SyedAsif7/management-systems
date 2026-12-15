@extends('layouts.master')
@section('page_title', 'Live Classes')

@section('content')

<style>
    /* Clean dark emerald Live Classes workspace inside master layout */
    .content-wrapper,
    .content {
        background: #052E22 !important;
    }
    .page-header {
        display: none !important;
    }
    .content {
        padding: 0 !important;
    }

    .lc-page {
        min-height: calc(100vh - 64px);
        background: linear-gradient(180deg, #06392B 0%, #04281D 100%);
        color: #FFFFFF;
        padding-bottom: 92px;
        font-family: 'Outfit', 'Inter', sans-serif;
    }

    /* Sticky Top Header matching < Live Classes bar */
    .lc-topbar {
        background: #063D2E;
        border-bottom: 1.5px solid #C9A35A;
        padding: 13px 18px;
        position: sticky;
        top: 0;
        z-index: 40;
    }
    .lc-topbar-inner {
        max-width: 720px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .lc-back-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .lc-back-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF !important;
        text-decoration: none !important;
        background: rgba(255, 255, 255, 0.08);
        transition: background 0.15s ease;
        flex-shrink: 0;
    }
    .lc-back-btn:hover {
        background: rgba(255, 255, 255, 0.16);
    }
    .lc-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #FFFFFF;
        margin: 0;
        letter-spacing: -0.01em;
    }
    .lc-schedule-btn {
        background: #D4AF37;
        color: #052E22 !important;
        border: none;
        border-radius: 9px;
        padding: 7px 13px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }
    .lc-schedule-btn:hover {
        background: #E2BE4C;
    }

    /* Main Container */
    .lc-container {
        max-width: 720px;
        margin: 0 auto;
        padding: 16px 16px 24px;
    }

    /* Segmented Tabs: Live | Upcoming | Completed */
    .lc-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        background: #134A3B;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 4px;
        margin-bottom: 18px;
    }
    .lc-tab-btn {
        flex: 1;
        border: none;
        background: transparent;
        color: #A7C4B8;
        font-size: 0.92rem;
        font-weight: 500;
        padding: 10px 8px;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.18s ease;
        text-align: center;
        outline: none !important;
    }
    .lc-tab-btn:hover {
        color: #FFFFFF;
    }
    .lc-tab-btn.active {
        background: #0F7A43;
        color: #FFFFFF;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
    }

    .lc-panel {
        display: none;
    }
    .lc-panel.active {
        display: block;
    }

    /* Session Card */
    .lc-card {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.13);
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.26);
        margin-bottom: 16px;
        background: #0B4031;
    }
    .lc-card-top {
        background: #0B4031;
        padding: 16px;
    }
    .lc-card-head {
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }
    .lc-cam-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #145946;
        border: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #C9A35A;
    }
    .lc-card-meta {
        flex: 1;
        min-width: 0;
    }
    .lc-card-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }
    .lc-card-title {
        font-size: 1.03rem;
        font-weight: 700;
        color: #FFFFFF;
        margin: 0;
        line-height: 1.3;
    }
    .lc-card-sub {
        font-size: 0.86rem;
        color: #B8D0C6;
        margin-top: 2px;
        line-height: 1.35;
    }
    .lc-card-time {
        font-size: 0.80rem;
        color: #9BB8AC;
        margin-top: 6px;
    }

    /* Status Pills */
    .lc-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 7px;
        font-size: 0.71rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        flex-shrink: 0;
        line-height: 1.2;
    }
    .lc-badge-live {
        background: #FDECEC;
        color: #D93025;
    }
    .lc-badge-live-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #E53935;
        display: inline-block;
        animation: lcPulse 1.5s infinite;
    }
    @keyframes lcPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.82); }
    }
    .lc-badge-upcoming {
        background: #E5EEF9;
        color: #2E5D8E;
    }
    .lc-badge-ended {
        background: #E4F0EC;
        color: #17694A;
    }

    /* Staff Controls Row inside Card Top */
    .lc-staff-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed rgba(255, 255, 255, 0.14);
    }
    .lc-staff-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #E2EFE9 !important;
        border-radius: 7px;
        padding: 4px 10px;
        font-size: 0.74rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none !important;
    }
    .lc-staff-btn:hover {
        background: rgba(255, 255, 255, 0.18);
    }

    /* White Card Bottom / Middle Section */
    .lc-card-white {
        background: #FFFFFF;
        color: #1E293B;
        padding: 14px 16px;
    }
    .lc-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .lc-helper-text {
        color: #8C989D;
        font-size: 0.85rem;
        font-weight: 500;
        line-height: 1.35;
    }
    .lc-join-btn {
        background: #0B6B46;
        color: #FFFFFF !important;
        border: none;
        border-bottom: 2.5px solid #C9A35A;
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.15s ease, background 0.15s ease;
    }
    .lc-join-btn:hover {
        background: #0D7A4F;
        transform: translateY(-1px);
    }
    .lc-outline-btn {
        background: #FFFFFF;
        border: 1.5px solid #0B5D3E;
        color: #C68B2C !important;
        border-radius: 10px;
        padding: 7px 15px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .lc-outline-btn:hover {
        background: #F6FAF8;
    }
    .lc-outline-btn.reminded {
        background: #ECFDF5;
        border-color: #059669;
        color: #065F46 !important;
    }

    /* Teacher Notes inside Completed Card */
    .lc-notes-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #8C989D;
        margin-bottom: 8px;
    }
    .lc-note-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
    }
    .lc-note-item + .lc-note-item {
        border-top: 1px solid #E5E7EB;
    }
    .lc-note-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #F6EED8;
        color: #B98727;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .lc-note-info {
        flex: 1;
        min-width: 0;
    }
    .lc-note-title {
        font-size: 0.90rem;
        font-weight: 600;
        color: #1F2937;
        line-height: 1.3;
    }
    .lc-note-sub {
        font-size: 0.78rem;
        color: #8C989D;
        margin-top: 2px;
    }

    /* Class Test Footer Strip on Completed Cards */
    .lc-test-strip {
        background: #0B4031;
        border-top: 2px dotted rgba(255, 255, 255, 0.24);
        padding: 13px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .lc-test-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .lc-test-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #FFFFFF;
        color: #0B5D3E;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .lc-test-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #FFFFFF;
        line-height: 1.25;
    }
    .lc-test-sub {
        font-size: 0.78rem;
        color: #A7C4B8;
        margin-top: 2px;
    }
    .lc-score-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 1px 7px;
        border-radius: 999px;
        background: rgba(212, 175, 55, 0.22);
        color: #F3D17A;
        font-size: 0.71rem;
        font-weight: 700;
    }

    /* Demo Caption */
    .lc-demo-caption {
        text-align: center;
        color: #9BB8AC;
        font-size: 0.81rem;
        line-height: 1.45;
        margin: 18px auto 6px;
        max-width: 420px;
    }

    /* Toast feedback */
    .lc-toast {
        position: fixed;
        bottom: 84px;
        left: 50%;
        transform: translateX(-50%) translateY(16px);
        background: #0B4031;
        color: #FFFFFF;
        border: 1px solid #C9A35A;
        padding: 10px 18px;
        border-radius: 999px;
        font-size: 0.84rem;
        font-weight: 600;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: all 0.22s ease;
    }
    .lc-toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    @media (min-width: 769px) {
        .lc-page {
            padding-bottom: 36px;
        }
        .lc-toast {
            bottom: 28px;
        }
    }
</style>

<div class="lc-page">
    {{-- App-Style Top Bar --}}
    <div class="lc-topbar">
        <div class="lc-topbar-inner">
            <div class="lc-back-title">
                <a href="{{ route('dashboard') }}" class="lc-back-btn" aria-label="Back to Dashboard">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <h1 class="lc-title">Live Classes</h1>
            </div>

            @if($isStaff)
                <button type="button" class="lc-schedule-btn" data-toggle="modal" data-target="#scheduleSessionModal">
                    <i class="icon-plus2"></i> Schedule Class
                </button>
            @endif
        </div>
    </div>

    <div class="lc-container">
        @if(session('flash_success'))
            <div class="alert alert-success border-0 mb-3" style="border-radius: 10px;">
                {{ session('flash_success') }}
            </div>
        @endif

        {{-- Segmented Tab Bar --}}
        <div class="lc-tabs" role="tablist" aria-label="Live Classes Filter">
            <button type="button"
                    class="lc-tab-btn {{ $activeTab === 'live' ? 'active' : '' }}"
                    data-tab="live"
                    role="tab"
                    aria-selected="{{ $activeTab === 'live' ? 'true' : 'false' }}">
                Live
            </button>
            <button type="button"
                    class="lc-tab-btn {{ $activeTab === 'upcoming' ? 'active' : '' }}"
                    data-tab="upcoming"
                    role="tab"
                    aria-selected="{{ $activeTab === 'upcoming' ? 'true' : 'false' }}">
                Upcoming
            </button>
            <button type="button"
                    class="lc-tab-btn {{ $activeTab === 'completed' ? 'active' : '' }}"
                    data-tab="completed"
                    role="tab"
                    aria-selected="{{ $activeTab === 'completed' ? 'true' : 'false' }}">
                Completed
            </button>
        </div>

        {{-- TAB 1: LIVE --}}
        <div class="lc-panel {{ $activeTab === 'live' ? 'active' : '' }}" id="lc-panel-live" role="tabpanel">
            @foreach($liveCards as $card)
                <div class="lc-card">
                    <div class="lc-card-top">
                        <div class="lc-card-head">
                            <div class="lc-cam-box" aria-hidden="true">
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="6" width="14" height="12" rx="2.2"></rect>
                                    <polygon points="16 10 22 7 22 17 16 14 16 10"></polygon>
                                </svg>
                            </div>
                            <div class="lc-card-meta">
                                <div class="lc-card-title-row">
                                    <h2 class="lc-card-title">{{ $card['title'] }}</h2>
                                    <span class="lc-badge lc-badge-live">
                                        <span class="lc-badge-live-dot"></span> LIVE
                                    </span>
                                </div>
                                <div class="lc-card-sub">{{ $card['subtitle'] }}</div>
                                <div class="lc-card-time">{{ $card['time_meta'] }}</div>
                            </div>
                        </div>

                        @if($isStaff && empty($card['is_demo']))
                            <div class="lc-staff-bar">
                                <form action="{{ route('live_sessions.update_status', $card['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="lc-staff-btn">End Class</button>
                                </form>
                                <button type="button" class="lc-staff-btn" data-toggle="modal" data-target="#attachRecordingModal{{ $card['id'] }}">
                                    Attach Notes / Replay
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="lc-card-white">
                        <div class="lc-action-row">
                            <span class="lc-helper-text">{{ $card['helper_text'] }}</span>
                            @if(!empty($card['can_join']))
                                <a href="{{ $card['join_url'] }}" class="lc-join-btn">Join Class</a>
                            @else
                                <button type="button" class="lc-join-btn" disabled aria-disabled="true" style="opacity: 0.55; cursor: not-allowed;">Join Class</button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            @if($isDemoLive)
                <p class="lc-demo-caption">
                    Sample classes (demo) · Teacher notes and class tests appear here when enabled by the teacher
                </p>
            @endif
        </div>

        {{-- TAB 2: UPCOMING --}}
        <div class="lc-panel {{ $activeTab === 'upcoming' ? 'active' : '' }}" id="lc-panel-upcoming" role="tabpanel">
            @foreach($upcomingCards as $card)
                <div class="lc-card">
                    <div class="lc-card-top">
                        <div class="lc-card-head">
                            <div class="lc-cam-box" aria-hidden="true">
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="6" width="14" height="12" rx="2.2"></rect>
                                    <polygon points="16 10 22 7 22 17 16 14 16 10"></polygon>
                                </svg>
                            </div>
                            <div class="lc-card-meta">
                                <div class="lc-card-title-row">
                                    <h2 class="lc-card-title">{{ $card['title'] }}</h2>
                                    <span class="lc-badge lc-badge-upcoming">UPCOMING</span>
                                </div>
                                <div class="lc-card-sub">{{ $card['subtitle'] }}</div>
                                <div class="lc-card-time">{{ $card['time_meta'] }}</div>
                            </div>
                        </div>

                        @if($isStaff && empty($card['is_demo']))
                            <div class="lc-staff-bar">
                                <form action="{{ route('live_sessions.update_status', $card['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="live">
                                    <button type="submit" class="lc-staff-btn">Go Live Now</button>
                                </form>
                                <form action="{{ route('live_sessions.update_status', $card['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="lc-staff-btn">Mark Completed</button>
                                </form>
                                <a href="{{ $card['join_url'] }}" class="lc-staff-btn">Open Room</a>
                            </div>
                        @endif
                    </div>

                    <div class="lc-card-white">
                        <div class="lc-action-row">
                            <span class="lc-helper-text">{{ $card['helper_text'] }}</span>
                            <button type="button"
                                    class="lc-outline-btn lc-remind-btn"
                                    data-remind-id="{{ $card['id'] }}"
                                    data-remind-title="{{ $card['title'] }}">
                                Remind me
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            @if($isDemoUpcoming)
                <p class="lc-demo-caption">
                    Sample classes (demo) · Teacher notes and class tests appear here when enabled by the teacher
                </p>
            @endif
        </div>

        {{-- TAB 3: COMPLETED --}}
        <div class="lc-panel {{ $activeTab === 'completed' ? 'active' : '' }}" id="lc-panel-completed" role="tabpanel">
            @foreach($completedCards as $card)
                <div class="lc-card">
                    <div class="lc-card-top">
                        <div class="lc-card-head">
                            <div class="lc-cam-box" aria-hidden="true">
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="6" width="14" height="12" rx="2.2"></rect>
                                    <polygon points="16 10 22 7 22 17 16 14 16 10"></polygon>
                                </svg>
                            </div>
                            <div class="lc-card-meta">
                                <div class="lc-card-title-row">
                                    <h2 class="lc-card-title">{{ $card['title'] }}</h2>
                                    <span class="lc-badge lc-badge-ended">ENDED</span>
                                </div>
                                <div class="lc-card-sub">{{ $card['subtitle'] }}</div>
                                <div class="lc-card-time">{{ $card['time_meta'] }}</div>
                            </div>
                        </div>

                        @if($isStaff && empty($card['is_demo']))
                            <div class="lc-staff-bar">
                                <button type="button" class="lc-staff-btn" data-toggle="modal" data-target="#attachRecordingModal{{ $card['id'] }}">
                                    Add Notes / Replay
                                </button>
                                <form action="{{ route('live_sessions.update_toggles', $card['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="notes_enabled" value="{{ !empty($card['notes_enabled']) ? '0' : '1' }}">
                                    <button type="submit" class="lc-staff-btn" style="{{ !empty($card['notes_enabled']) ? 'border-color: #22C55E; color: #86EFAC !important;' : '' }}">
                                        Notes: {{ !empty($card['notes_enabled']) ? 'ON' : 'OFF' }}
                                    </button>
                                </form>
                                <form action="{{ route('live_sessions.update_toggles', $card['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="test_enabled" value="{{ !empty($card['test_enabled']) ? '0' : '1' }}">
                                    <button type="submit" class="lc-staff-btn" style="{{ !empty($card['test_enabled']) ? 'border-color: #D4AF37; color: #FDE68A !important;' : '' }}">
                                        Test: {{ !empty($card['test_enabled']) ? 'ON' : 'OFF' }}
                                    </button>
                                </form>
                                <form action="{{ route('live_sessions.destroy', $card['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this live session?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="lc-staff-btn text-danger">Delete</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    {{-- Teacher Notes White Section (Only visible when Teacher enables & attaches notes/PDF/replay) --}}
                    @if(!empty($card['has_notes']) && !empty($card['notes']))
                    <div class="lc-card-white">
                        <div class="lc-notes-label">TEACHER NOTES</div>
                        @foreach($card['notes'] as $note)
                            <div class="lc-note-item">
                                <div class="lc-note-icon-box" aria-hidden="true">
                                    @if(($note['type'] ?? 'notes') === 'pdf')
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <text x="7.2" y="17" font-size="6.2" font-weight="bold" fill="currentColor" stroke="none">PDF</text>
                                        </svg>
                                    @elseif(($note['type'] ?? 'notes') === 'video')
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                                        </svg>
                                    @else
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="8" y1="13" x2="16" y2="13"></line>
                                            <line x1="8" y1="17" x2="13" y2="17"></line>
                                        </svg>
                                    @endif
                                </div>
                                <div class="lc-note-info">
                                    <div class="lc-note-title">{{ $note['title'] }}</div>
                                    <div class="lc-note-sub">{{ $note['meta'] ?? 'Notes · 1 min read' }}</div>
                                </div>
                                @if(!empty($note['url']))
                                    <a href="{{ $note['url'] }}" target="_blank" rel="noopener" class="lc-outline-btn">Open</a>
                                @else
                                    <button type="button"
                                            class="lc-outline-btn lc-open-note-btn"
                                            data-note-title="{{ $note['title'] }}"
                                            data-note-meta="{{ $card['title'] }} · {{ $note['meta'] ?? 'Notes' }}"
                                            data-note-content="{{ $note['content'] ?? '' }}">
                                        Open
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- Dark Emerald Class Test Footer Strip (Only visible when Teacher enables Class Test) --}}
                    @if(!empty($card['has_test']))
                    @php
                        $savedScore = $latestScores[$card['test_key']] ?? null;
                    @endphp
                    <div class="lc-test-strip">
                        <div class="lc-test-left">
                            <div class="lc-test-icon-box" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
                                    <rect x="9" y="3" width="6" height="4" rx="1"></rect>
                                    <path d="M9 14l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="lc-test-title">
                                    {{ $card['test_title'] ?? 'Class Test' }}
                                    @if($savedScore)
                                        <span class="lc-score-pill">{{ $savedScore['score'] }}/{{ $savedScore['total'] }}</span>
                                    @endif
                                </div>
                                <div class="lc-test-sub">{{ $card['test_meta'] ?? '5 questions · 10 min' }}</div>
                            </div>
                        </div>
                        <a href="{{ $card['test_url'] }}" class="lc-join-btn">Start Test</a>
                    </div>
                    @endif
                </div>
            @endforeach

            @if($isDemoCompleted)
                <p class="lc-demo-caption">
                    Sample classes (demo) · Teacher notes and class tests appear here when enabled by the teacher
                </p>
            @endif
        </div>
    </div>
</div>

<div id="lcToast" class="lc-toast" role="status" aria-live="polite"></div>

{{-- Teacher Notes In-App Reader Modal --}}
<div class="modal fade" id="teacherNoteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="background: #0B4031; color: #FFFFFF; border-radius: 16px; border: 1px solid #C9A35A;">
            <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
                <div>
                    <h5 class="modal-title font-weight-bold text-white mb-0" id="lcNoteModalTitle">Teacher Notes</h5>
                    <small class="text-warning" id="lcNoteModalMeta"></small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background: #FFFFFF; color: #1E293B; white-space: pre-line; font-size: 0.95rem; line-height: 1.65; padding: 20px;" id="lcNoteModalBody">
            </div>
            <div class="modal-footer" style="background: #F8FAFC; border-top: 1px solid #E2E8F0; border-bottom-left-radius: 15px; border-bottom-right-radius: 15px;">
                <button type="button" class="btn btn-sm font-weight-bold" style="background: #0B6B46; color: #FFFFFF; border-radius: 8px; padding: 7px 18px;" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Staff Modals for Real DB Sessions --}}
@if($isStaff)
    @foreach($sessions as $s)
        <div class="modal fade" id="attachRecordingModal{{ $s->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{ route('live_sessions.update_recording', $s->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header bg-dark text-white">
                            <h6 class="modal-title font-weight-bold">Attach Teacher Notes &amp; Replay — {{ $s->title }}</h6>
                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body text-dark">
                            <input type="hidden" name="notes_enabled_submitted" value="1">
                            <input type="hidden" name="test_enabled_submitted" value="1">

                            <div class="p-2 mb-3 rounded" style="background: #F4EFE6; border: 1px solid #C9A35A;">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="notes_enabled" value="1" id="notesEnabledCheck{{ $s->id }}" {{ $s->notes_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label font-weight-bold text-dark" for="notesEnabledCheck{{ $s->id }}">
                                        Enable &amp; Send Teacher Notes / PDF to Students
                                    </label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="test_enabled" value="1" id="testEnabledCheck{{ $s->id }}" {{ $s->test_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label font-weight-bold text-dark" for="testEnabledCheck{{ $s->id }}">
                                        Enable Class Test for Students
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Recording URL (optional):</label>
                                <input type="url" name="recording_url" class="form-control" placeholder="https://..." value="{{ $s->recording_url }}">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Study Notes PDF URL (optional):</label>
                                <input type="url" name="notes_pdf_url" class="form-control" placeholder="https://..." value="{{ $s->notes_pdf_url }}">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Note Title (optional):</label>
                                <input type="text" name="note_title" class="form-control" placeholder="e.g. Surah Al-Baqarah — Class Summary">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Note Summary Text (optional):</label>
                                <textarea name="note_content" rows="3" class="form-control" placeholder="Enter class takeaways for students..."></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-7 form-group mb-0">
                                    <label class="font-weight-bold">Class Test Title (optional):</label>
                                    <input type="text" name="test_title" class="form-control" value="{{ $s->test_title ?: 'Class Test' }}">
                                </div>
                                <div class="col-md-5 form-group mb-0">
                                    <label class="font-weight-bold">Test Duration (min):</label>
                                    <input type="number" name="test_duration_minutes" class="form-control" value="{{ $s->test_duration_minutes ?: 10 }}" min="2" max="180">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success font-weight-bold">Save &amp; Mark Completed</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="scheduleSessionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('live_sessions.store') }}" method="POST">
                    @csrf
                    <div class="modal-header" style="background: #063D2E; color: #FFFFFF;">
                        <h6 class="modal-title font-weight-bold">Schedule Live Class</h6>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="form-group">
                            <label class="font-weight-bold">Select Cohort / Batch:</label>
                            <select name="section_id" class="form-control" required>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec->id }}">
                                        {{ $sec->my_class ? $sec->my_class->name : 'Course' }} — {{ $sec->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Class Title:</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Tajweed Practice" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Teacher Name (optional):</label>
                                <input type="text" name="teacher_name" class="form-control" placeholder="e.g. Ustaad Abdullah">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Initial Status:</label>
                                <select name="status" class="form-control">
                                    <option value="scheduled">Upcoming</option>
                                    <option value="live">Live Now</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Date:</label>
                                <input type="date" name="session_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Start Time:</label>
                                <input type="text" name="start_time" class="form-control" value="6:00 PM" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Duration (min):</label>
                                <input type="number" name="duration_minutes" class="form-control" value="60" min="10" max="360">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Room ID (optional):</label>
                            <input type="text" name="live_room_id" class="form-control font-monospace" placeholder="altaqwa-room-name">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">YouTube / Recording URL (optional):</label>
                            <input type="url" name="recording_url" class="form-control" placeholder="https://youtu.be/... or https://www.youtube.com/watch?v=...">
                            <small class="text-muted">Paste an Unlisted YouTube link for class replay (you can also add this later via Notes / Replay).</small>
                        </div>
                        <div class="p-2 rounded" style="background: #F4EFE6; border: 1px solid #C9A35A;">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="notes_enabled" value="1" id="schedNotesEnabled">
                                <label class="form-check-label font-weight-bold text-dark" for="schedNotesEnabled">
                                    Enable Teacher Notes / PDF (optional)
                                </label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="test_enabled" value="1" id="schedTestEnabled">
                                <label class="form-check-label font-weight-bold text-dark" for="schedTestEnabled">
                                    Enable Class Test after session (optional)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success font-weight-bold">Save Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection

@section('scripts')
<script>
(function () {
    var tabButtons = document.querySelectorAll('.lc-tab-btn');
    var panels = document.querySelectorAll('.lc-panel');
    var toastEl = document.getElementById('lcToast');
    var toastTimer = null;

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toastEl.classList.remove('show');
        }, 2600);
    }

    function activateTab(tabName) {
        tabButtons.forEach(function (btn) {
            var isMatch = btn.getAttribute('data-tab') === tabName;
            btn.classList.toggle('active', isMatch);
            btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });
        panels.forEach(function (panel) {
            panel.classList.toggle('active', panel.id === 'lc-panel-' + tabName);
        });
        if (window.history && window.history.replaceState) {
            var url = new URL(window.location.href);
            url.searchParams.set('tab', tabName);
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activateTab(btn.getAttribute('data-tab'));
        });
    });

    // Remind me toggle persisted cleanly in localStorage
    var storageKey = 'altaqwa_live_reminders_v1';
    var savedReminders = {};
    try {
        savedReminders = JSON.parse(localStorage.getItem(storageKey) || '{}') || {};
    } catch (e) {
        savedReminders = {};
    }

    document.querySelectorAll('.lc-remind-btn').forEach(function (btn) {
        var id = btn.getAttribute('data-remind-id');
        var title = btn.getAttribute('data-remind-title');
        if (savedReminders[id]) {
            btn.classList.add('reminded');
            btn.textContent = 'Reminded ✓';
        }
        btn.addEventListener('click', function () {
            if (savedReminders[id]) {
                delete savedReminders[id];
                btn.classList.remove('reminded');
                btn.textContent = 'Remind me';
                showToast('Reminder removed for ' + title);
            } else {
                savedReminders[id] = true;
                btn.classList.add('reminded');
                btn.textContent = 'Reminded ✓';
                showToast('Reminder set for ' + title);
            }
            try {
                localStorage.setItem(storageKey, JSON.stringify(savedReminders));
            } catch (e) {}
        });
    });

    // Teacher Note modal reader
    document.querySelectorAll('.lc-open-note-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var title = btn.getAttribute('data-note-title') || 'Teacher Notes';
            var meta = btn.getAttribute('data-note-meta') || '';
            var content = btn.getAttribute('data-note-content') || '';
            document.getElementById('lcNoteModalTitle').textContent = title;
            document.getElementById('lcNoteModalMeta').textContent = meta;
            document.getElementById('lcNoteModalBody').textContent = content;
            if (window.jQuery) {
                window.jQuery('#teacherNoteModal').modal('show');
            }
        });
    });
})();
</script>
@endsection
