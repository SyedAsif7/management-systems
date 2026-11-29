@extends('layouts.master')
@section('page_title', 'Community & Batch Groups Hub')

@section('content')

<style>
    /* Split-Pane WhatsApp/Telegram Style Interface (Matching Image 15) */
    .community-wrapper {
        display: flex;
        height: calc(100vh - 160px);
        min-height: 560px;
        background: #FFFFFF;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #E5E0D5;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    /* Left Sidebar Channels Panel */
    .community-sidebar {
        width: 340px;
        flex-shrink: 0;
        background: #F8FAFC;
        border-right: 1px solid #E2E8F0;
        display: flex;
        flex-direction: column;
    }
    .community-sidebar-header {
        padding: 16px 20px;
        background: #FAF8F2;
        border-bottom: 1px solid #E2E8F0;
    }
    .community-subtabs {
        display: flex;
        background: #E2E8F0;
        border-radius: 8px;
        padding: 3px;
        margin-top: 12px;
    }
    .community-subtab-btn {
        flex: 1;
        text-align: center;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        color: #64748B;
        text-decoration: none !important;
        transition: all 0.2s;
        border: none;
        background: transparent;
        cursor: pointer;
    }
    .community-subtab-btn.active {
        background: #FFFFFF;
        color: #044E3B;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .community-channel-list {
        flex: 1;
        overflow-y: auto;
    }
    .community-channel-item {
        display: flex;
        align-items: center;
        padding: 14px 18px;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none !important;
        color: inherit;
        transition: background 0.15s;
        cursor: pointer;
    }
    .community-channel-item:hover {
        background: #F1F5F9;
    }
    .community-channel-item.active {
        background: #F0FBF7;
        border-left: 4px solid #044E3B;
    }

    /* Right Main Chat Thread Window */
    .community-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #F0F2F5;
        position: relative;
    }
    .community-main-header {
        padding: 14px 24px;
        background: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Doodle Pattern Background (Matching Image 15) */
    .community-messages-box {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
        background-color: #EFEAE2;
        background-image: radial-gradient(#CBD5E1 0.75px, transparent 0.75px), radial-gradient(#CBD5E1 0.75px, #EFEAE2 0.75px);
        background-size: 30px 30px;
        background-position: 0 0, 15px 15px;
    }

    /* Message Bubbles */
    .msg-row {
        display: flex;
        margin-bottom: 14px;
        align-items: flex-end;
    }
    .msg-row.msg-me {
        justify-content: flex-end;
    }
    .msg-bubble {
        max-width: 68%;
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
        position: relative;
        box-shadow: 0 1px 2px rgba(0,0,0,0.12);
    }
    .msg-row.msg-them .msg-bubble {
        background: #FFFFFF;
        color: #1E293B;
        border-bottom-left-radius: 2px;
    }
    .msg-row.msg-me .msg-bubble {
        background: #D9FDD3;
        color: #111827;
        border-bottom-right-radius: 2px;
    }
    .msg-row.msg-announcement .msg-bubble {
        background: #FEF3C7;
        border: 1px solid #FCD34D;
        color: #78350F;
    }
    .msg-time {
        font-size: 11px;
        opacity: 0.65;
        margin-left: 8px;
        white-space: nowrap;
        float: right;
        margin-top: 4px;
    }

    /* Bottom Input Bar */
    .community-input-bar {
        padding: 14px 20px;
        background: #F0F2F5;
        border-top: 1px solid #E2E8F0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .community-input-box {
        flex: 1;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 24px;
        padding: 10px 18px;
        font-size: 14px;
        outline: none;
    }
    .community-input-box:focus {
        border-color: #044E3B;
        box-shadow: 0 0 0 2px rgba(4, 78, 59, 0.15);
    }
    .community-send-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #044E3B;
        color: #FFFFFF;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .community-send-btn:hover {
        transform: scale(1.05);
        background: #063D2E;
    }
</style>

<div class="community-wrapper">
    <!-- =====================================================================
         LEFT PANEL: Channels, Groups & Inboxes
         ===================================================================== -->
    <div class="community-sidebar">
        <!-- Header with + New Community Button -->
        <div class="community-sidebar-header">
            <button type="button" class="btn btn-outline-dark btn-block font-weight-bold py-2 shadow-none" data-toggle="modal" data-target="#newCommunityModal" style="border-radius: 8px; font-size: 13.5px; border-color: #CBD5E1; background: #FFFFFF;">
                <i class="icon-plus3 mr-1 text-success"></i> + New Community
            </button>

            <!-- Sub-Tabs: Groups and Inbox (Matching Image 15) -->
            <div class="community-subtabs">
                <button type="button" class="community-subtab-btn active" id="btnTabGroups" onclick="switchChannelTab('groups')">
                    Groups
                </button>
                <button type="button" class="community-subtab-btn" id="btnTabInbox" onclick="switchChannelTab('inbox')">
                    Inbox
                </button>
            </div>
        </div>

        <!-- Groups Tab Channels -->
        <div class="community-channel-list" id="channelListGroups">
            @forelse($groups as $grp)
            <a href="{{ route('admin.community.index', ['community_id' => $grp->id]) }}" class="community-channel-item {{ ($activeCommunity && $activeCommunity->id === $grp->id) ? 'active' : '' }}">
                <div class="mr-3 rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold" 
                     style="width: 42px; height: 42px; background: #044E3B; border: 2px solid #D4AF37; font-size: 14px; flex-shrink: 0;">
                    {{ strtoupper(substr($grp->name, 0, 2)) }}
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark font-size-sm text-truncate" style="max-width: 170px;">{{ $grp->name }}</strong>
                        <small class="text-muted font-size-xs">
                            {{ $grp->latest_message ? $grp->latest_message->created_at->format('h:i A') : '' }}
                        </small>
                    </div>
                    <small class="text-muted text-truncate d-block" style="font-size: 12px;">
                        @if($grp->latest_message)
                            {{ $grp->latest_message->message }}
                        @else
                            {{ $grp->description ?: 'Cohort discussion channel' }}
                        @endif
                    </small>
                </div>
            </a>
            @empty
            <div class="p-4 text-center text-muted small">
                No active groups. Click <strong>+ New Community</strong> to create one.
            </div>
            @endforelse
        </div>

        <!-- Inbox Tab Channels (Initially hidden) -->
        <div class="community-channel-list" id="channelListInbox" style="display: none;">
            @forelse($inboxes as $inb)
            <a href="{{ route('admin.community.index', ['community_id' => $inb->id]) }}" class="community-channel-item {{ ($activeCommunity && $activeCommunity->id === $inb->id) ? 'active' : '' }}">
                <div class="mr-3 rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold" 
                     style="width: 42px; height: 42px; background: #3B82F6; font-size: 14px; flex-shrink: 0;">
                    {{ strtoupper(substr($inb->name, 0, 2)) }}
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark font-size-sm text-truncate" style="max-width: 170px;">{{ $inb->name }}</strong>
                        <small class="text-muted font-size-xs">
                            {{ $inb->latest_message ? $inb->latest_message->created_at->format('h:i A') : '' }}
                        </small>
                    </div>
                    <small class="text-muted text-truncate d-block" style="font-size: 12px;">
                        {{ $inb->latest_message ? $inb->latest_message->message : 'Direct advisory channel' }}
                    </small>
                </div>
            </a>
            @empty
            <div class="p-4 text-center text-muted small">
                No inbox channels yet.
            </div>
            @endforelse
        </div>
    </div>

    <!-- =====================================================================
         RIGHT PANEL: Interactive Chat Thread Window with Doodle Pattern
         ===================================================================== -->
    <div class="community-main">
        @if($activeCommunity)
            <!-- Active Header -->
            <div class="community-main-header">
                <div class="d-flex align-items-center">
                    <div class="mr-3 rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold" 
                         style="width: 42px; height: 42px; background: #044E3B; border: 2px solid #D4AF37;">
                        {{ strtoupper(substr($activeCommunity->name, 0, 2)) }}
                    </div>
                    <div>
                        <h6 class="font-weight-bold text-dark mb-0">{{ $activeCommunity->name }}</h6>
                        <small class="text-muted">
                            @if($activeCommunity->is_announcement_only)
                                <span class="text-warning font-weight-bold"><i class="icon-megaphone mr-1"></i> Announcement Only (Ustadhs)</span>
                            @else
                                <span class="text-success"><i class="icon-primitive-dot mr-1"></i> Active Discussion &middot; Batch Members</span>
                            @endif
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <!-- Announcement Mode Toggle -->
                    <form method="POST" action="{{ route('admin.community.toggle_announcement', $activeCommunity->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $activeCommunity->is_announcement_only ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-secondary' }}" title="Toggle Announcement Only">
                            <i class="icon-megaphone mr-1"></i> {{ $activeCommunity->is_announcement_only ? 'Announcements Only: ON' : 'Make Announcements Only' }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Messages Thread Container with Pattern Background -->
            <div class="community-messages-box" id="messagesBox">
                @forelse($activeCommunity->messages as $msg)
                <div class="msg-row {{ $msg->sender_id === auth()->id() ? 'msg-me' : 'msg-them' }} {{ $msg->is_announcement ? 'msg-announcement' : '' }}">
                    <div class="msg-bubble">
                        @if($msg->sender_id !== auth()->id())
                            <small class="font-weight-bold d-block mb-1" style="color: #044E3B;">{{ $msg->sender ? $msg->sender->name : 'Member' }}</small>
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
                                @else
                                    <a href="{{ asset($msg->attachment_path) }}" target="_blank" class="btn btn-sm btn-light border">
                                        <i class="icon-file-pdf mr-1 text-danger"></i> View Attached Document
                                    </a>
                                @endif
                            </div>
                        @endif

                        <span class="msg-time">{{ $msg->created_at->format('h:i A') }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-muted">
                    <i class="icon-bubbles4 icon-3x mb-2 text-muted"></i>
                    <h6 class="font-weight-bold text-dark">Welcome to {{ $activeCommunity->name }}!</h6>
                    <p class="small">Be the first to post a study reflection or announcement in this channel.</p>
                </div>
                @endforelse
            </div>

            <!-- Bottom Input Bar -->
            <form method="POST" action="{{ route('admin.community.send', $activeCommunity->id) }}" enctype="multipart/form-data" class="community-input-bar" id="chatMessageForm">
                @csrf
                <!-- File Attachment Button -->
                <label for="chatAttachmentInput" class="btn btn-light border mb-0 cursor-pointer text-muted" style="border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;" title="Attach File / Document">
                    <i class="icon-attachment font-size-base"></i>
                </label>
                <input type="file" id="chatAttachmentInput" name="attachment" style="display: none;" onchange="showAttachmentNotice(this)">

                <!-- Announcement Checkbox Toggle for Ustadh -->
                <div class="custom-control custom-checkbox mr-1" title="Mark as Official Announcement">
                    <input type="checkbox" class="custom-control-input" id="checkAnnouncement" name="is_announcement" value="1">
                    <label class="custom-control-label font-size-xs text-muted" for="checkAnnouncement">📢 Announcement</label>
                </div>

                <!-- Text Input -->
                <input type="text" name="message" class="community-input-box" placeholder="Type a message or announcement..." autocomplete="off" required>

                <!-- Send Button -->
                <button type="submit" class="community-send-btn" title="Send Message">
                    <i class="icon-paperplane"></i>
                </button>
            </form>
        @else
            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center p-5 text-muted">
                <i class="icon-bubbles4 icon-4x text-muted mb-3"></i>
                <h5 class="font-weight-bold text-dark">No Community Selected</h5>
                <p class="font-size-sm">Select a group or inbox channel from the left panel to start messaging.</p>
            </div>
        @endif
    </div>
</div>

<!-- =========================================================================
     MODAL: + New Community
     ========================================================================= -->
<div class="modal fade" id="newCommunityModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-24" style="border-radius: 14px; border: 1.5px solid #D4AF37; overflow: hidden;">
            <form method="POST" action="{{ route('admin.community.store_channel') }}">
                @csrf
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="icon-bubbles4 mr-1 text-warning"></i> Create New Community Channel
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
                            <option value="group">Group (Batch / Cohort Discussion)</option>
                            <option value="inbox">Inbox (One-to-One Support Channel)</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Link to Course / Program (Optional)</label>
                        <select name="my_class_id" class="form-control">
                            <option value="">None (Open Community)</option>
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
                        Create Community
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function switchChannelTab(tab) {
        if (tab === 'groups') {
            document.getElementById('btnTabGroups').classList.add('active');
            document.getElementById('btnTabInbox').classList.remove('active');
            document.getElementById('channelListGroups').style.display = 'block';
            document.getElementById('channelListInbox').style.display = 'none';
        } else {
            document.getElementById('btnTabInbox').classList.add('active');
            document.getElementById('btnTabGroups').classList.remove('active');
            document.getElementById('channelListInbox').style.display = 'block';
            document.getElementById('channelListGroups').style.display = 'none';
        }
    }

    function showAttachmentNotice(input) {
        if (input.files && input.files[0]) {
            alert('File attached: ' + input.files[0].name);
        }
    }

    // Scroll to bottom of chat automatically on load
    window.addEventListener('load', function() {
        const box = document.getElementById('messagesBox');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    });
</script>

@endsection
