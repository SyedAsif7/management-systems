@extends('layouts.master')
@section('page_title', 'Email Campaigns')

@section('content')

<div class="card shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid #E5E0D5;">
    <!-- Card Header -->
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-envelop5 mr-2" style="color: #DFBA6B;"></i> Email Campaigns
            </h5>
            <small class="text-white-50">Create, schedule and broadcast targeted email newsletters, academic announcements & scholarship alerts.</small>
        </div>
        <div class="header-elements">
            <button type="button" class="btn btn-gold font-weight-bold px-3 py-2 shadow-sm" data-toggle="modal" data-target="#createCampaignModal" style="border-radius: 8px;">
                <i class="icon-plus3 mr-1"></i> + Create
            </button>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.campaigns.index') }}" class="row align-items-center">
            <!-- Status Filter Pills -->
            <div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('admin.campaigns.index', ['status' => 'all', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ ($status == 'all' || empty($status)) ? 'btn-success' : 'btn-outline-secondary' }}" style="border-radius: 6px 0 0 6px;">
                        All ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('admin.campaigns.index', ['status' => 'sent', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'sent' ? 'btn-success font-weight-bold' : 'btn-outline-secondary' }}">
                        Sent ({{ $stats['sent'] }})
                    </a>
                    <a href="{{ route('admin.campaigns.index', ['status' => 'scheduled', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'scheduled' ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-secondary' }}">
                        Scheduled ({{ $stats['scheduled'] }})
                    </a>
                    <a href="{{ route('admin.campaigns.index', ['status' => 'draft', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'draft' ? 'btn-secondary font-weight-bold' : 'btn-outline-secondary' }}">
                        Draft ({{ $stats['draft'] }})
                    </a>
                    <a href="{{ route('admin.campaigns.index', ['status' => 'failed', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'failed' ? 'btn-danger font-weight-bold' : 'btn-outline-secondary' }}" style="border-radius: 0 6px 6px 0;">
                        Failed ({{ $stats['failed'] }})
                    </a>
                </div>
            </div>

            <!-- Search and Per Page Controls -->
            <div class="col-lg-6 col-md-12 d-flex justify-content-lg-end align-items-center">
                <div class="input-group input-group-sm mr-2" style="max-width: 260px;">
                    <input type="text" name="search" class="form-control" placeholder="Search campaign title..." value="{{ $search }}">
                    <div class="input-group-append">
                        <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                    </div>
                </div>

                <select name="per_page" class="form-control form-control-sm" style="width: 85px;" onchange="this.form.submit()">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 / page</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 / page</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 / page</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Campaigns Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs" style="color: #4A5568; letter-spacing: 0.5px;">
                    <th style="width: 240px;">Title</th>
                    <th style="width: 120px;" class="text-center">Success Count</th>
                    <th style="width: 120px;" class="text-center">Total Sent</th>
                    <th style="width: 120px;" class="text-center">Failed Count</th>
                    <th style="width: 180px;">Scheduled On</th>
                    <th style="width: 120px;" class="text-center">Status</th>
                    <th style="width: 140px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                <tr>
                    <td>
                        <strong class="d-block text-dark font-size-sm">{{ $camp->title }}</strong>
                        <small class="text-muted d-block text-truncate" style="max-width: 220px;" title="{{ $camp->subject }}">
                            <i class="icon-mail-read mr-1"></i> {{ $camp->subject }}
                        </small>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 12px;">
                            {{ number_format($camp->success_count) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-light border text-dark font-weight-bold" style="font-size: 12px;">
                            {{ number_format($camp->total_sent) }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($camp->failed_count > 0)
                            <span class="badge badge-danger px-2 py-1 font-weight-bold" style="font-size: 12px;">
                                {{ number_format($camp->failed_count) }}
                            </span>
                        @else
                            <span class="text-muted small">0</span>
                        @endif
                    </td>
                    <td>
                        @if($camp->scheduled_at)
                            <span class="text-dark font-size-sm font-family-monospace">
                                {{ $camp->scheduled_at->format('Y-m-d ; H:i') }}
                            </span>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $camp->status_badge }} px-2 py-1 text-uppercase font-weight-bold" style="font-size: 10.5px;">
                            {{ $camp->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex" style="gap: 4px;">
                            <!-- View Report Modal Trigger -->
                            <button type="button" class="btn btn-sm btn-outline-dark" data-toggle="modal" data-target="#viewReportModal{{ $camp->id }}" title="View Report">
                                <i class="icon-file-text2"></i>
                            </button>

                            <!-- Duplicate -->
                            <form method="POST" action="{{ route('admin.campaigns.duplicate', $camp->id) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Duplicate Campaign">
                                    <i class="icon-copy3"></i>
                                </button>
                            </form>

                            <!-- Delete -->
                            <form method="POST" action="{{ route('admin.campaigns.destroy', $camp->id) }}" class="d-inline" onsubmit="return confirm('Delete this email campaign record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="icon-trash"></i>
                                </button>
                            </form>
                        </div>

                        <!-- MODAL: View Campaign Report -->
                        <div class="modal fade text-left" id="viewReportModal{{ $camp->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                                    <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                                        <h6 class="modal-title font-weight-bold text-white">
                                            <i class="icon-envelop mr-1"></i> Campaign Report: {{ $camp->title }}
                                        </h6>
                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <!-- Delivery Metrics Bar -->
                                        <div class="row text-center mb-4">
                                            <div class="col-4">
                                                <div class="p-3 rounded border" style="background: #F0FDF4; border-color: #BBF7D0 !important;">
                                                    <small class="text-success font-weight-bold d-block text-uppercase">Delivered</small>
                                                    <h3 class="mb-0 text-success font-weight-bold">{{ $camp->success_count }}</h3>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="p-3 rounded border" style="background: #F8FAFC;">
                                                    <small class="text-muted font-weight-bold d-block text-uppercase">Total Queued</small>
                                                    <h3 class="mb-0 text-dark font-weight-bold">{{ $camp->total_sent }}</h3>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="p-3 rounded border" style="background: #FEF2F2; border-color: #FECACA !important;">
                                                    <small class="text-danger font-weight-bold d-block text-uppercase">Failed</small>
                                                    <h3 class="mb-0 text-danger font-weight-bold">{{ $camp->failed_count }}</h3>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted d-block text-uppercase font-size-xs font-weight-bold">Target Audience</small>
                                            <span class="badge badge-light border text-dark font-weight-bold">
                                                {{ ucwords(str_replace('_', ' ', $camp->target_audience)) }}
                                            </span>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted d-block text-uppercase font-size-xs font-weight-bold">Subject Line</small>
                                            <strong class="text-dark">{{ $camp->subject }}</strong>
                                        </div>

                                        <h6 class="font-weight-bold text-dark mb-1">Message Preview:</h6>
                                        <div class="p-3 bg-white border rounded" style="max-height: 250px; overflow-y: auto;">
                                            {!! $camp->message !!}
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light py-2">
                                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
                @empty
                <!-- Empty State (Matching Reference Design: "No Campaign — There is no campaign to show you right now.") -->
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="my-4">
                            <svg width="68" height="68" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-3">
                                <rect x="14" y="10" width="36" height="48" rx="4" fill="#EDE9FE" stroke="#A78BFA" stroke-width="2"/>
                                <path d="M22 6H42V14H22V6Z" rx="2" fill="#6366F1" stroke="#4F46E5" stroke-width="2"/>
                                <circle cx="32" cy="10" r="2" fill="#FFFFFF"/>
                                <line x1="20" y1="22" x2="44" y2="22" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                <line x1="20" y1="30" x2="44" y2="30" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                                <line x1="20" y1="38" x2="36" y2="38" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                            <h5 class="font-weight-bold text-dark mb-1">No Campaign</h5>
                            <p class="text-muted font-size-sm mb-3">There is no campaign to show you right now.</p>
                            <button type="button" class="btn btn-gold btn-sm font-weight-bold px-3 py-2" data-toggle="modal" data-target="#createCampaignModal">
                                <i class="icon-plus3 mr-1"></i> + Create First Campaign
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    @if($campaigns->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
        <span class="text-muted font-size-sm">
            Showing {{ $campaigns->firstItem() }} to {{ $campaigns->lastItem() }} of {{ $campaigns->total() }} entries
        </span>
        <div>
            {{ $campaigns->links() }}
        </div>
    </div>
    @endif
</div>

<!-- =========================================================================
     MODAL: Create Email Campaign (+ Create)
     ========================================================================= -->
<div class="modal fade" id="createCampaignModal" tabindex="-1" role="dialog" aria-labelledby="createCampaignModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-24" style="border-radius: 14px; border: 1.5px solid #D4AF37; overflow: hidden;">
            <form method="POST" action="{{ route('admin.campaigns.store') }}" id="createCampaignForm">
                @csrf
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
                    <div>
                        <h5 class="modal-title font-weight-bold text-white mb-0" id="createCampaignModalLabel">
                            <i class="icon-plus3 mr-1 text-warning"></i> Create Email Campaign
                        </h5>
                        <small class="text-white-50">Draft message, choose audience, and dispatch or schedule via AWS SES / SMTP.</small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body p-4">
                    <!-- Internal Name -->
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Name * <span class="text-muted font-weight-normal">(Internal campaign name)</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Ramadan Special Discount Admission Drive" required>
                    </div>

                    <!-- Subject Line -->
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Subject * <span class="text-muted font-weight-normal">(Recipient inbox subject line)</span></label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g. Special 50% Off: Deepen Your Qur'an Connection this Ramadan" required>
                    </div>

                    <!-- Target Audience -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold text-dark small">Send To &mdash; Target Audience Type *</label>
                            <select name="target_audience" id="targetAudienceSelect" class="form-control" required onchange="handleAudienceChange(this.value)">
                                <option value="all_learners">All Learners (Active Students)</option>
                                <option value="enrolled_students">Enrolled Students (By Course/Batch)</option>
                                <option value="enquiries">Enquiries (Storefront Visitors)</option>
                                <option value="ai_leads">AI Leads (High-intent Leads)</option>
                                <option value="custom">Custom Email List</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="courseFilterGroup" style="display: none;">
                            <label class="font-weight-bold text-dark small">Select Specific Course</label>
                            <select name="audience_filter" class="form-control">
                                <option value="">All Published Courses</option>
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Custom Emails Input (Conditional) -->
                    <div class="form-group mb-3" id="customEmailsGroup" style="display: none;">
                        <label class="font-weight-bold text-dark small">Comma-separated Emails</label>
                        <textarea name="custom_emails" rows="2" class="form-control" placeholder="student1@gmail.com, student2@yahoo.com"></textarea>
                    </div>

                    <!-- Message Body (Rich Formatting) -->
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Message *</label>
                        <!-- Formatting Toolbar -->
                        <div class="btn-toolbar p-1 bg-light border rounded-top" role="toolbar" style="gap: 4px;">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary font-weight-bold" onclick="formatEditor('bold')" title="Bold"><b>B</b></button>
                                <button type="button" class="btn btn-outline-secondary font-italic" onclick="formatEditor('italic')" title="Italic"><i>I</i></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="formatEditor('underline')" title="Underline"><u>U</u></button>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary" onclick="formatEditor('insertUnorderedList')" title="Bullet List"><i class="icon-list2"></i></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="formatEditor('insertOrderedList')" title="Numbered List"><i class="icon-list-numbered"></i></button>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary" onclick="insertLink()" title="Insert Link"><i class="icon-link"></i></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="formatEditor('formatBlock', '<h3>')" title="Heading"><b>H3</b></button>
                                <button type="button" class="btn btn-outline-secondary" onclick="formatEditor('removeFormat')" title="Clear Formatting"><i class="icon-eraser2"></i></button>
                            </div>
                        </div>
                        <div id="richMessageEditor" contenteditable="true" class="p-3 border rounded-bottom bg-white" style="min-height: 160px; max-height: 300px; overflow-y: auto; outline: none; line-height: 1.6;">
                            <p>Assalamu Alaikum wa Rahmatullahi wa Barakatuh,</p>
                            <p>We are delighted to share an exciting update from the faculty at <strong>AL-TAQWA Institute</strong>.</p>
                            <p>Write your announcement here...</p>
                        </div>
                        <textarea name="message" id="hiddenMessageInput" style="display: none;"></textarea>
                    </div>

                    <!-- When Scheduled Toggle Cards (Matching Reference Specification) -->
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small d-block mb-2">When Scheduled</label>
                        <div class="row">
                            <div class="col-6">
                                <div class="card p-3 text-center cursor-pointer border schedule-card active" id="cardScheduleNow" onclick="setScheduleMode('now')" style="border-radius: 10px; cursor: pointer; border-color: #044E3B !important; background: #F0FBF7;">
                                    <input type="radio" name="schedule_mode" value="now" id="radioNow" checked style="display: none;">
                                    <h6 class="font-weight-bold mb-1" style="color: #044E3B;"><i class="icon-paperplane mr-1"></i> Now</h6>
                                    <small class="text-muted">Broadcast immediately via AWS SES</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card p-3 text-center cursor-pointer border schedule-card" id="cardScheduleLater" onclick="setScheduleMode('scheduled')" style="border-radius: 10px; cursor: pointer;">
                                    <input type="radio" name="schedule_mode" value="scheduled" id="radioScheduled" style="display: none;">
                                    <h6 class="font-weight-bold mb-1 text-dark"><i class="icon-alarm mr-1"></i> Scheduled</h6>
                                    <small class="text-muted">Set specific future date &amp; time</small>
                                </div>
                            </div>
                        </div>

                        <!-- Date Time Picker (revealed on Scheduled) -->
                        <div id="scheduleDateTimePicker" class="mt-3 p-3 bg-light rounded border" style="display: none;">
                            <label class="font-weight-bold text-dark small">Select Dispatch Date &amp; Time *</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" style="max-width: 280px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light py-3 px-4 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold px-4 py-2 shadow-sm" style="background: #044E3B; border-color: #044E3B;">
                        <i class="icon-paperplane mr-1"></i> Save &amp; Dispatch Campaign
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function handleAudienceChange(val) {
        document.getElementById('courseFilterGroup').style.display = (val === 'enrolled_students') ? 'block' : 'none';
        document.getElementById('customEmailsGroup').style.display = (val === 'custom') ? 'block' : 'none';
    }

    function setScheduleMode(mode) {
        if (mode === 'now') {
            document.getElementById('radioNow').checked = true;
            document.getElementById('cardScheduleNow').classList.add('active');
            document.getElementById('cardScheduleNow').style.borderColor = '#044E3B';
            document.getElementById('cardScheduleNow').style.background = '#F0FBF7';

            document.getElementById('radioScheduled').checked = false;
            document.getElementById('cardScheduleLater').classList.remove('active');
            document.getElementById('cardScheduleLater').style.borderColor = '#E5E0D5';
            document.getElementById('cardScheduleLater').style.background = '#FFFFFF';

            document.getElementById('scheduleDateTimePicker').style.display = 'none';
        } else {
            document.getElementById('radioScheduled').checked = true;
            document.getElementById('cardScheduleLater').classList.add('active');
            document.getElementById('cardScheduleLater').style.borderColor = '#044E3B';
            document.getElementById('cardScheduleLater').style.background = '#F0FBF7';

            document.getElementById('radioNow').checked = false;
            document.getElementById('cardScheduleNow').classList.remove('active');
            document.getElementById('cardScheduleNow').style.borderColor = '#E5E0D5';
            document.getElementById('cardScheduleNow').style.background = '#FFFFFF';

            document.getElementById('scheduleDateTimePicker').style.display = 'block';
        }
    }

    function formatEditor(command, value = null) {
        document.execCommand(command, false, value);
        document.getElementById('richMessageEditor').focus();
    }

    function insertLink() {
        const url = prompt('Enter the link URL (e.g. https://www.altaqwainstitute.in/courses):');
        if (url) {
            document.execCommand('createLink', false, url);
        }
    }

    document.getElementById('createCampaignForm').addEventListener('submit', function() {
        const editorContent = document.getElementById('richMessageEditor').innerHTML;
        document.getElementById('hiddenMessageInput').value = editorContent;
    });
</script>

@endsection
