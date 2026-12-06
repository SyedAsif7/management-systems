@extends('layouts.master')
@section('page_title', 'Personalized Push Notifications')

@section('content')

<style>
    .pn-card {
        border-radius: 14px;
        border: 1.5px solid #E5E0D5;
        box-shadow: 0 4px 16px rgba(6, 61, 46, 0.05);
        overflow: hidden;
        background: #FFFFFF;
    }
    .pn-header {
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        color: #FFFFFF;
        padding: 16px 20px;
        border-bottom: 1.5px solid #C9A35A;
    }
    .pn-student-list {
        max-height: 260px;
        overflow-y: auto;
        border: 1px solid #D1D5DB;
        border-radius: 10px;
        padding: 8px;
        background: #F8FAFC;
    }
    .pn-student-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 8px;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        margin-bottom: 6px;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }
    .pn-student-row:hover {
        border-color: #063D2E;
        background: #F0FDF4;
    }
    .pn-token-btn {
        background: rgba(6, 61, 46, 0.08);
        color: #063D2E;
        border: 1px solid rgba(6, 61, 46, 0.25);
        border-radius: 999px;
        padding: 2px 10px;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
    }
    .pn-token-btn:hover {
        background: #063D2E;
        color: #FFFFFF;
    }
    .pn-preview-box {
        background: #063D2E;
        color: #FFFFFF;
        border: 1.5px solid #C9A35A;
        border-radius: 12px;
        padding: 14px 16px;
    }
</style>

<div class="row">
    {{-- Left: Send Personalized Push Notification Composer --}}
    <div class="col-lg-5 mb-4">
        <div class="pn-card">
            <div class="pn-header">
                <h5 class="font-weight-bold mb-1 text-white">
                    <i class="icon-bell3 mr-2 text-warning"></i> Send Personalized Push Notification
                </h5>
                <div class="small" style="color: #D1E7DD;">
                    Target specific students, cohorts, or courses with live in-app &amp; browser alerts.
                </div>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.push_notifications.store') }}" method="POST" id="pnComposerForm">
                    @csrf

                    {{-- Audience Target Selector --}}
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Target Audience</label>
                        <select name="target_type" id="pnTargetType" class="form-control font-weight-semibold" required>
                            <option value="students" {{ old('target_type', 'students') === 'students' ? 'selected' : '' }}>Personalized Students (Select Specific Students)</option>
                            <option value="batch" {{ old('target_type') === 'batch' ? 'selected' : '' }}>Specific Batch / Cohort</option>
                            <option value="course" {{ old('target_type') === 'course' ? 'selected' : '' }}>Specific Course</option>
                            <option value="all_students" {{ old('target_type') === 'all_students' ? 'selected' : '' }}>All Enrolled &amp; Registered Students ({{ $students->count() }})</option>
                        </select>
                    </div>

                    {{-- Panel: Specific Students Checklist --}}
                    <div id="pnStudentsWrap" class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="font-weight-bold text-dark mb-0">
                                Select Students (<span id="pnSelectedCount">0</span> selected)
                            </label>
                            <div class="btn-group btn-group-xs">
                                <button type="button" class="btn btn-outline-success btn-sm py-0 px-2" id="pnSelectAllBtn">Select Visible</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" id="pnClearAllBtn">Clear</button>
                            </div>
                        </div>

                        <input type="text" id="pnStudentSearch" class="form-control form-control-sm mb-2" placeholder="Filter student by name, email or batch...">

                        <div class="pn-student-list" id="pnStudentList">
                            @forelse($students as $st)
                                @php
                                    $tags = isset($studentMeta[$st->id]) ? implode(', ', $studentMeta[$st->id]) : 'Student';
                                    $checked = in_array($st->id, (array) old('student_ids', []));
                                @endphp
                                <label class="pn-student-row" data-search="{{ strtolower($st->name . ' ' . $st->email . ' ' . $tags) }}">
                                    <div class="d-flex align-items-center" style="gap: 10px; min-width: 0;">
                                        <input type="checkbox"
                                               name="student_ids[]"
                                               value="{{ $st->id }}"
                                               class="pn-student-check"
                                               data-name="{{ $st->name }}"
                                               data-coins="{{ (int) ($st->coins_balance ?? 0) }}"
                                               {{ $checked ? 'checked' : '' }}>
                                        <div style="min-width: 0;">
                                            <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.88rem;">{{ $st->name }}</div>
                                            <div class="small text-muted text-truncate" style="font-size: 0.75rem;">{{ $st->email }} &middot; {{ $tags }}</div>
                                        </div>
                                    </div>
                                    <span class="badge badge-light border text-dark flex-shrink-0" style="font-size: 0.72rem;">
                                        {{ (int) ($st->coins_balance ?? 0) }} Coins
                                    </span>
                                </label>
                            @empty
                                <div class="text-center py-3 text-muted small">No students registered yet.</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Panel: Specific Batch --}}
                    <div id="pnBatchWrap" class="form-group d-none">
                        <label class="font-weight-bold text-dark">Select Cohort / Batch</label>
                        <select name="section_id" class="form-control">
                            <option value="">-- Choose Batch --</option>
                            @foreach($batches as $b)
                                <option value="{{ $b->id }}" {{ (string) old('section_id') === (string) $b->id ? 'selected' : '' }}>
                                    {{ $b->my_class ? $b->my_class->name . ' — ' : '' }}{{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Panel: Specific Course --}}
                    <div id="pnCourseWrap" class="form-group d-none">
                        <label class="font-weight-bold text-dark">Select Course</label>
                        <select name="my_class_id" class="form-control">
                            <option value="">-- Choose Course --</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}" {{ (string) old('my_class_id') === (string) $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Title & Personalization Tokens --}}
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="font-weight-bold text-dark mb-0">Notification Title <span class="text-danger">*</span></label>
                            <div class="d-flex" style="gap: 4px;">
                                <button type="button" class="pn-token-btn" data-token="{first_name}" data-target="pnTitleInput">+{first_name}</button>
                                <button type="button" class="pn-token-btn" data-token="{name}" data-target="pnTitleInput">+{name}</button>
                            </div>
                        </div>
                        <input type="text" name="title" id="pnTitleInput" class="form-control" value="{{ old('title', 'Assalamu Alaikum {first_name}!') }}" placeholder="e.g. Assalamu Alaikum {first_name}, Live Class starting soon" required>
                    </div>

                    {{-- Message --}}
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="font-weight-bold text-dark mb-0">Message <span class="text-danger">*</span></label>
                            <div class="d-flex" style="gap: 4px;">
                                <button type="button" class="pn-token-btn" data-token="{name}" data-target="pnMessageInput">+{name}</button>
                                <button type="button" class="pn-token-btn" data-token="{coins}" data-target="pnMessageInput">+{coins}</button>
                            </div>
                        </div>
                        <textarea name="message" id="pnMessageInput" rows="3" class="form-control" placeholder="Write a personalized update for the selected student(s)..." required>{{ old('message') }}</textarea>
                    </div>

                    {{-- Priority + Action Link --}}
                    <div class="row">
                        <div class="col-md-5 form-group">
                            <label class="font-weight-bold text-dark">Priority</label>
                            <select name="priority" class="form-control">
                                <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="important" {{ old('priority') === 'important' ? 'selected' : '' }}>Important</option>
                                <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent Alert</option>
                            </select>
                        </div>
                        <div class="col-md-7 form-group">
                            <label class="font-weight-bold text-dark">Open Link (optional)</label>
                            <input type="text" name="action_url" class="form-control" value="{{ old('action_url', '/dashboard') }}" placeholder="/live_sessions, /store, /hifz">
                        </div>
                    </div>

                    {{-- Live Preview --}}
                    <div class="pn-preview-box mb-3">
                        <div class="small text-warning font-weight-bold text-uppercase mb-1" style="letter-spacing: 0.06em; font-size: 0.7rem;">Live Personalized Preview</div>
                        <div class="font-weight-bold" id="pnPreviewTitle" style="font-size: 0.95rem;">Assalamu Alaikum Student!</div>
                        <div class="small mt-1" id="pnPreviewMsg" style="color: #D1E7DD;">Your personalized notification message will appear here...</div>
                    </div>

                    <button type="submit" class="btn btn-success btn-block font-weight-bold py-2" style="background: #063D2E; border-color: #063D2E; border-radius: 10px;">
                        <i class="icon-paperplane mr-1"></i> Send Push Notification
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right: Sent Push Notification History & Delivery Metrics --}}
    <div class="col-lg-7 mb-4">
        <div class="pn-card">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
                <div>
                    <h5 class="font-weight-bold mb-0" style="color: #063D2E;">Sent Push Notification Log</h5>
                    <small class="text-muted">Live delivery &amp; read receipts across targeted students</small>
                </div>
                <span class="badge badge-success px-3 py-1" style="border-radius: 999px;">
                    {{ $campaigns->count() }} Campaigns
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Notification</th>
                            <th>Audience</th>
                            <th>Pushed / Read</th>
                            <th>Sent</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaigns as $camp)
                            @php
                                $totalRec = isset($camp->recipients_count) ? $camp->recipients_count : $camp->recipients_count;
                                $pushed = isset($camp->pushed_count) ? $camp->pushed_count : 0;
                                $read = isset($camp->read_count) ? $camp->read_count : 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $camp->title }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($camp->message, 75) }}</div>
                                    @if($camp->priority !== 'normal')
                                        <span class="badge {{ $camp->priority === 'urgent' ? 'badge-danger' : 'badge-warning' }} mt-1" style="font-size: 0.68rem;">
                                            {{ strtoupper($camp->priority) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-light border text-dark">
                                        {{ ucwords(str_replace('_', ' ', $camp->target_type)) }}
                                    </span>
                                    <div class="small text-muted mt-1">{{ $totalRec }} student(s)</div>
                                </td>
                                <td>
                                    <div class="small font-weight-semibold text-success">
                                        <i class="icon-bell-check mr-1"></i> Pushed: {{ $pushed }}/{{ $totalRec }}
                                    </div>
                                    <div class="small text-primary">
                                        <i class="icon-eye mr-1"></i> Read: {{ $read }}/{{ $totalRec }}
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    {{ $camp->sent_at ? $camp->sent_at->diffForHumans() : ($camp->created_at ? $camp->created_at->diffForHumans() : 'Now') }}
                                </td>
                                <td class="text-right">
                                    <form action="{{ route('admin.push_notifications.destroy', $camp->id) }}" method="POST" onsubmit="return confirm('Delete this push notification campaign?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger" style="border-radius: 6px;">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="icon-bell2 icon-2x mb-2 text-muted opacity-50"></i>
                                    <div>No push notifications sent yet. Use the composer on the left to send one to specific students.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var targetSelect = document.getElementById('pnTargetType');
    var studentsWrap = document.getElementById('pnStudentsWrap');
    var batchWrap = document.getElementById('pnBatchWrap');
    var courseWrap = document.getElementById('pnCourseWrap');
    var searchInput = document.getElementById('pnStudentSearch');
    var checkboxes = document.querySelectorAll('.pn-student-check');
    var selectedCountEl = document.getElementById('pnSelectedCount');
    var titleInput = document.getElementById('pnTitleInput');
    var msgInput = document.getElementById('pnMessageInput');
    var previewTitleEl = document.getElementById('pnPreviewTitle');
    var previewMsgEl = document.getElementById('pnPreviewMsg');

    function syncTargetVisibility() {
        var val = targetSelect.value;
        studentsWrap.classList.toggle('d-none', val !== 'students');
        batchWrap.classList.toggle('d-none', val !== 'batch');
        courseWrap.classList.toggle('d-none', val !== 'course');
    }

    function updateSelectionStatsAndPreview() {
        var count = 0;
        var sampleName = 'Syed Asif';
        var sampleCoins = '94';
        checkboxes.forEach(function (cb) {
            if (cb.checked) {
                if (count === 0) {
                    sampleName = cb.getAttribute('data-name') || sampleName;
                    sampleCoins = cb.getAttribute('data-coins') || sampleCoins;
                }
                count++;
            }
        });
        selectedCountEl.textContent = count;

        var firstName = sampleName.split(/\s+/)[0] || sampleName;
        var replaceTokens = function (str) {
            return (str || '')
                .replace(/\{name\}/g, sampleName)
                .replace(/\{first_name\}/g, firstName)
                .replace(/\{coins\}/g, sampleCoins);
        };
        previewTitleEl.textContent = replaceTokens(titleInput.value) || 'Notification Title';
        previewMsgEl.textContent = replaceTokens(msgInput.value) || 'Your personalized notification message will appear here...';
    }

    targetSelect.addEventListener('change', syncTargetVisibility);
    titleInput.addEventListener('input', updateSelectionStatsAndPreview);
    msgInput.addEventListener('input', updateSelectionStatsAndPreview);
    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', updateSelectionStatsAndPreview);
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = searchInput.value.trim().toLowerCase();
            document.querySelectorAll('.pn-student-row').forEach(function (row) {
                var txt = row.getAttribute('data-search') || '';
                row.style.display = (q === '' || txt.indexOf(q) !== -1) ? 'flex' : 'none';
            });
        });
    }

    document.getElementById('pnSelectAllBtn').addEventListener('click', function () {
        document.querySelectorAll('.pn-student-row').forEach(function (row) {
            if (row.style.display !== 'none') {
                var cb = row.querySelector('.pn-student-check');
                if (cb) cb.checked = true;
            }
        });
        updateSelectionStatsAndPreview();
    });

    document.getElementById('pnClearAllBtn').addEventListener('click', function () {
        checkboxes.forEach(function (cb) { cb.checked = false; });
        updateSelectionStatsAndPreview();
    });

    document.querySelectorAll('.pn-token-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var token = btn.getAttribute('data-token');
            var field = document.getElementById(targetId);
            if (!field) return;
            var start = field.selectionStart || field.value.length;
            var end = field.selectionEnd || field.value.length;
            field.value = field.value.slice(0, start) + token + field.value.slice(end);
            field.focus();
            updateSelectionStatsAndPreview();
        });
    });

    syncTargetVisibility();
    updateSelectionStatsAndPreview();
});
</script>
@endsection
