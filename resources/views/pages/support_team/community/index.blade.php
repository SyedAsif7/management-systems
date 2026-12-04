@extends('layouts.master')
@section('page_title', 'Community & Batch Chat')

@section('content')

<style>
    /* Unified WhatsApp-Style Community & Batch Chat Panel */
    .community-wrapper {
        display: flex;
        height: calc(100vh - 165px);
        min-height: 540px;
        background: #FFFFFF;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #E5E0D5;
        box-shadow: 0 6px 22px rgba(6, 61, 46, 0.08);
    }

    /* Left Sidebar Channels Panel */
    .community-sidebar {
        width: 350px;
        flex-shrink: 0;
        background: #F8FAFC;
        border-right: 1px solid #E2E8F0;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .community-sidebar-header {
        padding: 14px 16px 12px;
        background: linear-gradient(180deg, #FAF8F2 0%, #F4F1E8 100%);
        border-bottom: 1px solid #E5E0D5;
    }
    .chat-search-wrap {
        position: relative;
        margin-top: 10px;
    }
    .chat-search-input {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid #DCE3EA;
        border-radius: 9999px;
        padding: 7px 14px 7px 34px;
        font-size: 13px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .chat-search-input:focus {
        border-color: #063D2E;
        box-shadow: 0 0 0 2px rgba(6, 61, 46, 0.12);
    }
    .chat-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748B;
        font-size: 13px;
        pointer-events: none;
    }

    .community-subtabs {
        display: flex;
        gap: 4px;
        background: #E7ECE8;
        border-radius: 10px;
        padding: 3px;
        margin-top: 10px;
    }
    .community-subtab-btn {
        flex: 1;
        text-align: center;
        padding: 5px 6px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 7px;
        color: #475569;
        border: none;
        background: transparent;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .community-subtab-btn.active {
        background: #063D2E;
        color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(0,0,0,0.12);
    }
    .community-subtab-btn .tab-count {
        font-size: 10px;
        opacity: 0.85;
        margin-left: 2px;
    }

    .community-channel-list {
        flex: 1;
        overflow-y: auto;
        background: #FFFFFF;
    }
    .chat-section-label {
        padding: 8px 16px 6px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #063D2E;
        background: #F4F7F5;
        border-bottom: 1px solid #EAEEF0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .community-channel-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none !important;
        color: inherit;
        transition: background 0.15s ease;
        cursor: pointer;
    }
    .community-channel-item:hover {
        background: #F7FAF8;
    }
    .community-channel-item.active {
        background: #ECFDF5;
        border-left: 4px solid #063D2E;
    }
    .chat-avatar-badge {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        color: #FFFFFF;
        flex-shrink: 0;
        margin-right: 12px;
    }
    .chat-avatar-batch {
        background: linear-gradient(135deg, #063D2E 0%, #0E624B 100%);
        border: 2px solid #C9A35A;
    }
    .chat-avatar-group {
        background: linear-gradient(135deg, #044E3B 0%, #147D64 100%);
        border: 2px solid #DFBA6B;
    }
    .chat-avatar-inbox {
        background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);
        border: 2px solid #DBEAFE;
    }

    /* Right Main Chat Thread Window */
    .community-main {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #F0F2F5;
        position: relative;
    }
    .community-main-header {
        padding: 12px 18px;
        background: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .mobile-chat-back-btn {
        display: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        color: #063D2E;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        flex-shrink: 0;
    }

    /* Doodle Pattern Background */
    .community-messages-box {
        flex: 1;
        overflow-y: auto;
        padding: 18px 20px;
        background-color: #EFEAE2;
        background-image: radial-gradient(rgba(6, 61, 46, 0.08) 0.85px, transparent 0.85px),
                          radial-gradient(rgba(201, 163, 90, 0.14) 0.85px, #EFEAE2 0.85px);
        background-size: 28px 28px;
        background-position: 0 0, 14px 14px;
    }

    /* Message Bubbles */
    .msg-row {
        display: flex;
        margin-bottom: 12px;
        align-items: flex-end;
    }
    .msg-row.msg-me {
        justify-content: flex-end;
    }
    .msg-bubble {
        max-width: min(72%, 560px);
        padding: 9px 14px 8px;
        border-radius: 12px;
        font-size: 13.8px;
        line-height: 1.48;
        position: relative;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        word-break: break-word;
    }
    .msg-row.msg-them .msg-bubble {
        background: #FFFFFF;
        color: #1E293B;
        border-bottom-left-radius: 3px;
    }
    .msg-row.msg-me .msg-bubble {
        background: #D9FDD3;
        color: #111827;
        border-bottom-right-radius: 3px;
    }
    .msg-row.msg-announcement .msg-bubble {
        background: #FEF3C7;
        border: 1px solid #F59E0B;
        color: #78350F;
    }
    .msg-sender-line {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 3px;
    }
    .msg-role-tag {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 9999px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .msg-role-ustadh { background: #E6F4EE; color: #063D2E; }
    .msg-role-admin { background: #FEF3C7; color: #92400E; }
    .msg-role-student { background: #EEF2FF; color: #3730A3; }
    .msg-time {
        font-size: 10.5px;
        opacity: 0.65;
        margin-left: 8px;
        white-space: nowrap;
        float: right;
        margin-top: 4px;
    }

    /* Bottom Input Bar */
    .chat-attachment-preview {
        padding: 6px 16px;
        background: #F8FAFC;
        border-top: 1px solid #E2E8F0;
        font-size: 12px;
        color: #063D2E;
        display: none;
        align-items: center;
        justify-content: space-between;
    }
    .community-input-bar {
        padding: 10px 14px;
        background: #F0F2F5;
        border-top: 1px solid #E2E8F0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .community-input-box {
        flex: 1;
        min-width: 0;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 24px;
        padding: 9px 16px;
        font-size: 13.8px;
        outline: none;
    }
    .community-input-box:focus {
        border-color: #063D2E;
        box-shadow: 0 0 0 2px rgba(6, 61, 46, 0.14);
    }
    .community-send-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #063D2E;
        color: #FFFFFF;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
        flex-shrink: 0;
        transition: transform 0.15s, background 0.15s;
    }
    .community-send-btn:hover {
        transform: scale(1.05);
        background: #042E22;
    }
    .chat-readonly-bar {
        padding: 12px 16px;
        background: #FFFBEB;
        border-top: 1px solid #FDE68A;
        color: #92400E;
        font-size: 12.5px;
        font-weight: 600;
        text-align: center;
    }

    /* Mobile Single-Pane WhatsApp Flow */
    @media (max-width: 768px) {
        .page-header {
            display: none !important;
        }
        .content {
            padding: 8px 10px 4px !important;
        }
        .community-wrapper {
            height: calc(100dvh - 166px) !important;
            max-height: calc(100dvh - 166px) !important;
            min-height: 360px !important;
            border-radius: 12px;
        }
        .community-sidebar {
            width: 100%;
            border-right: none;
        }
        .community-wrapper.mobile-show-list .community-main {
            display: none;
        }
        .community-wrapper.mobile-show-thread .community-sidebar {
            display: none;
        }
        .community-wrapper.mobile-show-thread .mobile-chat-back-btn {
            display: inline-flex;
        }
        .community-main-header {
            padding: 10px 12px;
        }
        .community-messages-box {
            padding: 14px 12px;
        }
        .msg-bubble {
            max-width: 85%;
            font-size: 13.2px;
        }
        .community-input-bar {
            padding: 8px 10px;
            gap: 6px;
        }
    }
</style>

<div class="community-wrapper {{ $hasExplicitSelection ? 'mobile-show-thread' : 'mobile-show-list' }}" id="communityWrapper">
    <!-- =====================================================================
         LEFT PANEL: Student Batch Chats, Open Community & Support Inbox
         ===================================================================== -->
    <div class="community-sidebar">
        <div class="community-sidebar-header">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="font-weight-bold mb-0" style="color: #063D2E; font-size: 15px;">
                        <i class="icon-bubbles4 mr-1" style="color: #C9A35A;"></i> Chats &amp; Batches
                    </h6>
                    <small class="text-muted" style="font-size: 11px;">
                        @if($isAdmin)
                            All Institute &amp; Batch Channels
                        @elseif($isTeacher)
                            Your Teaching Batches &amp; Circles
                        @else
                            Your Enrolled Batches &amp; Community
                        @endif
                    </small>
                </div>
                @if($isAdmin)
                <button type="button" class="btn btn-sm font-weight-bold shadow-none" data-toggle="modal" data-target="#newCommunityModal" style="border-radius: 8px; font-size: 12px; background: #063D2E; color: #FFFFFF;">
                    <i class="icon-plus3 mr-1 text-warning"></i> New
                </button>
                @endif
            </div>

            <div class="chat-search-wrap">
                <i class="icon-search4 chat-search-icon"></i>
                <input type="text" id="chatChannelSearch" class="chat-search-input" placeholder="Search batches or community..." oninput="filterChatChannels()">
            </div>

            <div class="community-subtabs" role="tablist">
                <button type="button" class="community-subtab-btn active" data-tab="all" onclick="switchChannelTab('all')">
                    All
                </button>
                <button type="button" class="community-subtab-btn" data-tab="batches" onclick="switchChannelTab('batches')">
                    Batches<span class="tab-count">({{ $batches->count() }})</span>
                </button>
                <button type="button" class="community-subtab-btn" data-tab="groups" onclick="switchChannelTab('groups')">
                    Community<span class="tab-count">({{ $groups->count() }})</span>
                </button>
                <button type="button" class="community-subtab-btn" data-tab="inbox" onclick="switchChannelTab('inbox')">
                    Inbox<span class="tab-count">({{ $inboxes->count() }})</span>
                </button>
            </div>
        </div>

        <div class="community-channel-list" id="channelListScroll">
            <!-- Section 1: Batch-Wise Chats -->
            <div class="chat-group-section" data-section="batches">
                <div class="chat-section-label">
                    <span><i class="icon-graduation2 mr-1 text-warning"></i> Batch-Wise Chats</span>
                    <span class="badge badge-success" style="font-size: 10px;">{{ $batches->count() }}</span>
                </div>
                @forelse($batches as $batchCh)
                <a href="{{ route($baseRoutePrefix . '.index', ['community_id' => $batchCh->id]) }}"
                   class="community-channel-item {{ ($activeCommunity && $activeCommunity->id === $batchCh->id) ? 'active' : '' }}"
                   data-channel-type="batches"
                   data-search="{{ strtolower($batchCh->name . ' ' . ($batchCh->description ?? '')) }}">
                    <div class="chat-avatar-badge chat-avatar-batch">
                        {{ strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $batchCh->name) ?: 'BT', 0, 2)) }}
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark text-truncate" style="font-size: 13.5px; max-width: 185px;">{{ $batchCh->name }}</strong>
                            <small class="text-muted" style="font-size: 11px; flex-shrink: 0;">
                                {{ $batchCh->latest_message ? $batchCh->latest_message->created_at->format('h:i A') : '' }}
                            </small>
                        </div>
                        <small class="text-muted text-truncate d-block" style="font-size: 11.8px;">
                            @if($batchCh->latest_message)
                                {{ ($batchCh->latest_message->sender ? $batchCh->latest_message->sender->name . ': ' : '') . ($batchCh->latest_message->message ?: 'Attachment') }}
                            @else
                                {{ $batchCh->description ?: 'Dedicated cohort discussion room' }}
                            @endif
                        </small>
                    </div>
                </a>
                @empty
                <div class="p-3 text-center text-muted small" data-empty-msg="batches">
                    No active batch chat assigned yet. Enroll in a course batch to join its discussion room.
                </div>
                @endforelse
            </div>

            <!-- Section 2: Institute Community Groups -->
            <div class="chat-group-section" data-section="groups">
                <div class="chat-section-label">
                    <span><i class="icon-bubbles4 mr-1 text-success"></i> Community Circles</span>
                    <span class="badge badge-secondary" style="font-size: 10px;">{{ $groups->count() }}</span>
                </div>
                @forelse($groups as $grp)
                <a href="{{ route($baseRoutePrefix . '.index', ['community_id' => $grp->id]) }}"
                   class="community-channel-item {{ ($activeCommunity && $activeCommunity->id === $grp->id) ? 'active' : '' }}"
                   data-channel-type="groups"
                   data-search="{{ strtolower($grp->name . ' ' . ($grp->description ?? '')) }}">
                    <div class="chat-avatar-badge chat-avatar-group">
                        {{ strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $grp->name) ?: 'CM', 0, 2)) }}
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark text-truncate" style="font-size: 13.5px; max-width: 185px;">{{ $grp->name }}</strong>
                            <small class="text-muted" style="font-size: 11px; flex-shrink: 0;">
                                {{ $grp->latest_message ? $grp->latest_message->created_at->format('h:i A') : '' }}
                            </small>
                        </div>
                        <small class="text-muted text-truncate d-block" style="font-size: 11.8px;">
                            @if($grp->latest_message)
                                {{ ($grp->latest_message->sender ? $grp->latest_message->sender->name . ': ' : '') . ($grp->latest_message->message ?: 'Attachment') }}
                            @else
                                {{ $grp->description ?: 'Institute community discussion' }}
                            @endif
                        </small>
                    </div>
                </a>
                @empty
                <div class="p-3 text-center text-muted small" data-empty-msg="groups">
                    No community circles available yet.
                </div>
                @endforelse
            </div>

            <!-- Section 3: Advisory & Inboxes -->
            <div class="chat-group-section" data-section="inbox">
                <div class="chat-section-label">
                    <span><i class="icon-envelop2 mr-1 text-primary"></i> Advisory &amp; Support</span>
                    <span class="badge badge-info" style="font-size: 10px;">{{ $inboxes->count() }}</span>
                </div>
                @forelse($inboxes as $inb)
                <a href="{{ route($baseRoutePrefix . '.index', ['community_id' => $inb->id]) }}"
                   class="community-channel-item {{ ($activeCommunity && $activeCommunity->id === $inb->id) ? 'active' : '' }}"
                   data-channel-type="inbox"
                   data-search="{{ strtolower($inb->name . ' ' . ($inb->description ?? '')) }}">
                    <div class="chat-avatar-badge chat-avatar-inbox">
                        {{ strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $inb->name) ?: 'IN', 0, 2)) }}
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark text-truncate" style="font-size: 13.5px; max-width: 185px;">{{ $inb->name }}</strong>
                            <small class="text-muted" style="font-size: 11px; flex-shrink: 0;">
                                {{ $inb->latest_message ? $inb->latest_message->created_at->format('h:i A') : '' }}
                            </small>
                        </div>
                        <small class="text-muted text-truncate d-block" style="font-size: 11.8px;">
                            {{ $inb->latest_message ? $inb->latest_message->message : 'Direct academic advisory channel' }}
                        </small>
                    </div>
                </a>
                @empty
                <div class="p-3 text-center text-muted small" data-empty-msg="inbox">
                    No direct advisory inbox channels.
                </div>
                @endforelse

                <!-- Direct WhatsApp Helpdesk Link -->
                <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode('Assalamu Alaikum, I need student support at AL-TAQWA Institute') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="community-channel-item"
                   data-channel-type="inbox"
                   data-search="whatsapp admissions helpdesk live support"
                   style="background: #F4FBF7;">
                    <div class="chat-avatar-badge" style="background: #25D366;">
                        <i class="icon-phone2"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark text-truncate" style="font-size: 13.5px;">WhatsApp Admissions Desk</strong>
                            <span class="badge badge-success" style="font-size: 10px;">External &#8599;</span>
                        </div>
                        <small class="text-muted text-truncate d-block" style="font-size: 11.8px;">
                            Instant WhatsApp message to AL-TAQWA support
                        </small>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- =====================================================================
         RIGHT PANEL: Interactive Chat Thread Window
         ===================================================================== -->
    <div class="community-main">
        @if($activeCommunity)
            <div class="community-main-header">
                <div class="d-flex align-items-center" style="min-width: 0; gap: 10px;">
                    <a href="{{ route($baseRoutePrefix . '.index') }}" class="mobile-chat-back-btn" aria-label="Back to Chats">
                        <i class="icon-arrow-left8"></i>
                    </a>
                    <div class="chat-avatar-badge {{ $activeCommunity->type === 'cohort' ? 'chat-avatar-batch' : ($activeCommunity->type === 'inbox' ? 'chat-avatar-inbox' : 'chat-avatar-group') }}" style="margin-right: 0; width: 40px; height: 40px;">
                        {{ strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $activeCommunity->name) ?: 'CH', 0, 2)) }}
                    </div>
                    <div style="min-width: 0;">
                        <h6 class="font-weight-bold text-dark mb-0 text-truncate" style="font-size: 14.5px;">{{ $activeCommunity->name }}</h6>
                        <small class="text-muted d-block text-truncate" style="font-size: 11.5px;">
                            @if($activeCommunity->is_announcement_only)
                                <span class="text-warning font-weight-bold"><i class="icon-megaphone mr-1"></i> Announcements Only</span>
                            @elseif($activeCommunity->type === 'cohort')
                                <span class="text-success font-weight-semibold"><i class="icon-graduation2 mr-1"></i> Batch Group Chat</span>
                            @elseif($activeCommunity->type === 'inbox')
                                <span class="text-primary font-weight-semibold"><i class="icon-envelop2 mr-1"></i> Advisory Support</span>
                            @else
                                <span class="text-success"><i class="icon-primitive-dot mr-1"></i> Institute Community</span>
                            @endif
                            @if($activeCommunity->my_class)
                                &middot; {{ $activeCommunity->my_class->name }}
                            @endif
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center flex-shrink-0" style="gap: 6px;">
                    <button type="button" onclick="pollNewMessages(true)" class="btn btn-sm btn-light border" title="Refresh Messages" style="border-radius: 8px;">
                        <i class="icon-sync"></i>
                    </button>
                    @if($canModerateActive)
                    <form method="POST" action="{{ route($baseRoutePrefix . '.toggle_announcement', $activeCommunity->id) }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $activeCommunity->is_announcement_only ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-secondary' }}" title="Toggle Announcement Only" style="border-radius: 8px;">
                            <i class="icon-megaphone"></i>
                            <span class="d-none d-lg-inline ml-1">{{ $activeCommunity->is_announcement_only ? 'Announcements Only' : 'Moderate' }}</span>
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Messages Thread Container -->
            <div class="community-messages-box" id="messagesBox">
                @forelse($activeCommunity->messages as $msg)
                    @php
                        $sender = $msg->sender;
                        $senderRole = 'Student';
                        $roleClass = 'msg-role-student';
                        if ($sender && in_array($sender->user_type, ['super_admin', 'admin'], true)) {
                            $senderRole = 'Admin';
                            $roleClass = 'msg-role-admin';
                        } elseif ($sender && $sender->user_type === 'teacher') {
                            $senderRole = 'Ustadh';
                            $roleClass = 'msg-role-ustadh';
                        }
                    @endphp
                    <div class="msg-row {{ $msg->sender_id === auth()->id() ? 'msg-me' : 'msg-them' }} {{ $msg->is_announcement ? 'msg-announcement' : '' }}" data-msg-id="{{ $msg->id }}">
                        <div class="msg-bubble">
                            @if($msg->sender_id !== auth()->id())
                                <div class="msg-sender-line">
                                    <small class="font-weight-bold" style="color: #063D2E;">{{ $sender ? $sender->name : 'Member' }}</small>
                                    <span class="msg-role-tag {{ $roleClass }}">{{ $senderRole }}</span>
                                </div>
                            @endif

                            @if($msg->is_announcement)
                                <div class="badge badge-warning text-dark font-weight-bold mb-1" style="font-size: 10px;">
                                    <i class="icon-megaphone mr-1"></i> OFFICIAL ANNOUNCEMENT
                                </div>
                            @endif

                            @if($msg->message)
                                <div>{{ $msg->message }}</div>
                            @endif

                            @if($msg->attachment_path)
                                <div class="mt-2">
                                    @if($msg->attachment_type === 'image')
                                        <img src="{{ asset($msg->attachment_path) }}" alt="attachment" class="img-fluid rounded border" style="max-height: 200px;">
                                    @elseif($msg->attachment_type === 'audio')
                                        <audio controls style="max-width: 100%; height: 34px;">
                                            <source src="{{ asset($msg->attachment_path) }}">
                                        </audio>
                                    @else
                                        <a href="{{ asset($msg->attachment_path) }}" target="_blank" class="btn btn-sm btn-light border">
                                            <i class="icon-file-text2 mr-1 text-danger"></i> View Attachment
                                        </a>
                                    @endif
                                </div>
                            @endif

                            <span class="msg-time">{{ $msg->created_at ? $msg->created_at->format('h:i A') : '' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted" id="emptyChatPlaceholder">
                        <i class="icon-bubbles4 icon-3x mb-2 text-muted"></i>
                        <h6 class="font-weight-bold text-dark">Welcome to {{ $activeCommunity->name }}</h6>
                        <p class="small mb-0">
                            {{ $canPostActive ? 'Post an update, note, or announcement below.' : 'Messages and announcements from your Ustadhs and Admins will appear here.' }}
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- Selected Attachment Preview Strip -->
            <div class="chat-attachment-preview" id="chatAttachmentPreview">
                <span><i class="icon-attachment mr-1"></i> <strong id="chatAttachmentName"></strong></span>
                <button type="button" class="btn btn-xs btn-link text-danger p-0" onclick="clearChatAttachment()">Remove</button>
            </div>

            <!-- Bottom Input Bar (Only Admin & Teacher can send; Students see read-only notice) -->
            @if(!$canPostActive || ($activeCommunity->is_announcement_only && !$canModerateActive))
                <div class="chat-readonly-bar" id="chatReadOnlyBanner">
                    <i class="icon-megaphone mr-1"></i> Read-only feed &mdash; only Admins &amp; Ustadhs can send messages here.
                </div>
            @else
                <form method="POST" action="{{ route($baseRoutePrefix . '.send', $activeCommunity->id) }}" enctype="multipart/form-data" class="community-input-bar" id="chatMessageForm">
                    @csrf
                    <label for="chatAttachmentInput" class="btn btn-light border mb-0 text-muted" style="border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0;" title="Attach File">
                        <i class="icon-attachment font-size-base"></i>
                    </label>
                    <input type="file" id="chatAttachmentInput" name="attachment" style="display: none;" onchange="showAttachmentNotice(this)">

                    @if($canModerateActive)
                    <div class="custom-control custom-checkbox mr-1 flex-shrink-0" title="Mark as Official Announcement">
                        <input type="checkbox" class="custom-control-input" id="checkAnnouncement" name="is_announcement" value="1">
                        <label class="custom-control-label font-size-xs text-muted" for="checkAnnouncement" style="cursor: pointer;">&#128227;<span class="d-none d-sm-inline ml-1">Announce</span></label>
                    </div>
                    @endif

                    <input type="text" name="message" id="chatTextInput" class="community-input-box" placeholder="Type a message..." autocomplete="off">

                    <button type="submit" class="community-send-btn" id="chatSendBtn" title="Send Message">
                        <i class="icon-paperplane"></i>
                    </button>
                </form>
            @endif
        @else
            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center p-4 text-muted">
                <i class="icon-bubbles4 icon-4x text-muted mb-3"></i>
                <h5 class="font-weight-bold text-dark">No Chat Channel Selected</h5>
                <p class="font-size-sm mb-0">Select a batch chat or community group from the left panel to start messaging.</p>
            </div>
        @endif
    </div>
</div>

@if($isAdmin)
<!-- =========================================================================
     MODAL: + New Channel (Admin Only)
     ========================================================================= -->
<div class="modal fade" id="newCommunityModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-24" style="border-radius: 14px; border: 1.5px solid #D4AF37; overflow: hidden;">
            <form method="POST" action="{{ route($baseRoutePrefix . '.store_channel') }}">
                @csrf
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="icon-bubbles4 mr-1 text-warning"></i> Create Community or Batch Channel
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Channel Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Tafseer Weekend Batch Circle" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Channel Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="cohort">Batch-Wise Chat (Particular Enrolled Batch)</option>
                            <option value="group">Community Group (Course or Institute-Wide)</option>
                            <option value="inbox">Inbox (Advisory / Support Channel)</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Link to Specific Student Batch (Optional)</label>
                        <select name="section_id" class="form-control">
                            <option value="">None (Not tied to a single batch)</option>
                            @foreach($sections as $sec)
                                <option value="{{ $sec->id }}">{{ ($sec->my_class ? $sec->my_class->name . ' — ' : '') . $sec->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Link to Course / Program (Optional)</label>
                        <select name="my_class_id" class="form-control">
                            <option value="">None (Open Institute Community)</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Description</label>
                        <textarea name="description" rows="2" class="form-control" placeholder="Purpose of this circle..."></textarea>
                    </div>

                    <div class="custom-control custom-checkbox mb-0">
                        <input type="checkbox" class="custom-control-input" id="checkNewAnnouncementOnly" name="is_announcement_only" value="1">
                        <label class="custom-control-label font-size-sm text-dark" for="checkNewAnnouncementOnly">
                            Announcement-Only channel (Only Ustadhs &amp; Admins can broadcast messages)
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold" style="background: #044E3B; border-color: #044E3B;">
                        Create Channel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
    var activeChannelTab = 'all';

    function switchChannelTab(tab) {
        activeChannelTab = tab;
        document.querySelectorAll('.community-subtab-btn').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-tab') === tab);
        });
        document.querySelectorAll('.chat-group-section').forEach(function (sec) {
            if (tab === 'all') {
                sec.style.display = 'block';
            } else {
                sec.style.display = (sec.getAttribute('data-section') === tab) ? 'block' : 'none';
            }
        });
        filterChatChannels();
    }

    function filterChatChannels() {
        var input = document.getElementById('chatChannelSearch');
        var term = input ? input.value.trim().toLowerCase() : '';
        document.querySelectorAll('.community-channel-item').forEach(function (item) {
            var hay = item.getAttribute('data-search') || '';
            item.style.display = (!term || hay.indexOf(term) !== -1) ? 'flex' : 'none';
        });
    }

    function showAttachmentNotice(input) {
        var preview = document.getElementById('chatAttachmentPreview');
        var nameEl = document.getElementById('chatAttachmentName');
        if (input.files && input.files[0]) {
            nameEl.textContent = input.files[0].name;
            preview.style.display = 'flex';
        }
    }

    function clearChatAttachment() {
        var input = document.getElementById('chatAttachmentInput');
        var preview = document.getElementById('chatAttachmentPreview');
        if (input) input.value = '';
        if (preview) preview.style.display = 'none';
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getLastMessageId() {
        var box = document.getElementById('messagesBox');
        if (!box) return 0;
        var rows = box.querySelectorAll('.msg-row[data-msg-id]');
        if (!rows.length) return 0;
        return parseInt(rows[rows.length - 1].getAttribute('data-msg-id'), 10) || 0;
    }

    function appendMessageBubble(msg) {
        var box = document.getElementById('messagesBox');
        if (!box || box.querySelector('.msg-row[data-msg-id="' + msg.id + '"]')) return;

        var emptyPlaceholder = document.getElementById('emptyChatPlaceholder');
        if (emptyPlaceholder) emptyPlaceholder.remove();

        var row = document.createElement('div');
        row.className = 'msg-row ' + (msg.is_me ? 'msg-me' : 'msg-them') + (msg.is_announcement ? ' msg-announcement' : '');
        row.setAttribute('data-msg-id', msg.id);

        var roleClass = 'msg-role-student';
        if (msg.sender_role === 'Admin') roleClass = 'msg-role-admin';
        else if (msg.sender_role === 'Ustadh') roleClass = 'msg-role-ustadh';

        var html = '<div class="msg-bubble">';
        if (!msg.is_me) {
            html += '<div class="msg-sender-line">' +
                        '<small class="font-weight-bold" style="color: #063D2E;">' + escapeHtml(msg.sender_name) + '</small>' +
                        '<span class="msg-role-tag ' + roleClass + '">' + escapeHtml(msg.sender_role || 'Member') + '</span>' +
                    '</div>';
        }
        if (msg.is_announcement) {
            html += '<div class="badge badge-warning text-dark font-weight-bold mb-1" style="font-size: 10px;"><i class="icon-megaphone mr-1"></i> OFFICIAL ANNOUNCEMENT</div>';
        }
        if (msg.message) {
            html += '<div>' + escapeHtml(msg.message) + '</div>';
        }
        if (msg.attachment_path) {
            html += '<div class="mt-2">';
            if (msg.attachment_type === 'image') {
                html += '<img src="' + escapeHtml(msg.attachment_path) + '" alt="attachment" class="img-fluid rounded border" style="max-height: 200px;">';
            } else if (msg.attachment_type === 'audio') {
                html += '<audio controls style="max-width: 100%; height: 34px;"><source src="' + escapeHtml(msg.attachment_path) + '"></audio>';
            } else {
                html += '<a href="' + escapeHtml(msg.attachment_path) + '" target="_blank" class="btn btn-sm btn-light border"><i class="icon-file-text2 mr-1 text-danger"></i> View Attachment</a>';
            }
            html += '</div>';
        }
        html += '<span class="msg-time">' + escapeHtml(msg.created_time) + '</span></div>';

        row.innerHTML = html;
        box.appendChild(row);
        box.scrollTop = box.scrollHeight;
    }

    @if($activeCommunity)
    var chatMessagesUrl = "{{ route($baseRoutePrefix . '.messages', $activeCommunity->id) }}";
    var isPolling = false;

    function pollNewMessages(force) {
        if (isPolling) return;
        isPolling = true;
        var afterId = getLastMessageId();
        fetch(chatMessagesUrl + '?after_id=' + afterId, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.success && Array.isArray(data.messages)) {
                data.messages.forEach(appendMessageBubble);
            }
        })
        .catch(function () { /* ignore background polling hiccup */ })
        .finally(function () { isPolling = false; });
    }
    @endif

    document.addEventListener('DOMContentLoaded', function () {
        var box = document.getElementById('messagesBox');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }

        var form = document.getElementById('chatMessageForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                var textEl = document.getElementById('chatTextInput');
                var fileEl = document.getElementById('chatAttachmentInput');
                var hasText = textEl && textEl.value.trim().length > 0;
                var hasFile = fileEl && fileEl.files && fileEl.files.length > 0;
                if (!hasText && !hasFile) {
                    e.preventDefault();
                    return;
                }

                e.preventDefault();
                var sendBtn = document.getElementById('chatSendBtn');
                if (sendBtn) sendBtn.disabled = true;

                var formData = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
                .then(function (result) {
                    if (result.ok && result.data && result.data.success && result.data.message) {
                        appendMessageBubble(result.data.message);
                        if (textEl) textEl.value = '';
                        clearChatAttachment();
                        var annCheck = document.getElementById('checkAnnouncement');
                        if (annCheck) annCheck.checked = false;
                    } else if (result.data && result.data.message) {
                        alert(result.data.message);
                    }
                })
                .catch(function () {
                    form.submit();
                })
                .finally(function () {
                    if (sendBtn) sendBtn.disabled = false;
                    if (textEl) textEl.focus();
                });
            });
        }

        @if($activeCommunity)
        setInterval(function () {
            if (!document.hidden) {
                pollNewMessages(false);
            }
        }, 8000);
        @endif
    });
</script>

@endsection
