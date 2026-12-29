@extends('layouts.master')
@section('page_title', 'All Student Enrollments & Marksheets')

@section('content')

<div class="card">
    <div class="card-header header-elements-inline" style="background-color: #064E3B; color: #fff;">
        <h5 class="card-title text-white font-weight-bold">
            <i class="icon-users mr-2 text-warning"></i> Master Student Enrollment &amp; Marksheet Registry
        </h5>
        @if(in_array(Auth::user()->user_type, ['admin', 'super_admin']))
            <a href="{{ route('enrollments.refund_queue') }}" class="btn btn-warning btn-sm font-weight-bold">
                <i class="icon-cash mr-1"></i> Refund Queue
            </a>
        @endif
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Academic Cards</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enr)
                        @php
                            $hasAcademicCards = (bool) ($enr->course && $enr->course->isAcademicCardsEnabled());
                            $isSixMonthsPlus = (bool) ($enr->course && $enr->course->hasMinimumSixMonthDuration());
                            $marksList = is_array($enr->marksheet_marks) ? $enr->marksheet_marks : [];
                            $reportData = is_array($enr->report_card_data) ? $enr->report_card_data : [];
                            $certRef = $enr->order_id ?: Qs::hash($enr->id);
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $enr->student ? $enr->student->name : 'N/A' }}</strong>
                                <div class="small text-muted">{{ $enr->student ? $enr->student->email : '' }}</div>
                            </td>
                            <td>
                                {{ $enr->course ? $enr->course->name : 'N/A' }}
                                @if($enr->course && $enr->course->duration_label)
                                    <span class="badge badge-light border ml-1">{{ $enr->course->duration_label }}</span>
                                @endif
                                @if($hasAcademicCards)
                                    <div><span class="badge badge-warning text-dark mt-1">Result &amp; Report Card Active</span></div>
                                @elseif(!$isSixMonthsPlus)
                                    <div><span class="badge badge-light border text-muted mt-1">&lt; 6 Mo &bull; Certificate Only</span></div>
                                @endif
                            </td>
                            <td>{{ $enr->batch ? $enr->batch->name : 'N/A' }}</td>
                            <td><strong>₹{{ number_format($enr->amount_paid, 2) }}</strong></td>
                            <td>
                                <span class="badge badge-{{ $enr->status === 'active' ? 'success' : ($enr->status === 'completed' ? 'primary' : 'secondary') }}">
                                    {{ ucfirst($enr->status) }}
                                </span>
                            </td>
                            <td>
                                @if($hasAcademicCards)
                                    <span class="small font-weight-semibold text-success">
                                        {{ count($marksList) }} subject(s) &bull; Report Ready
                                    </span>
                                @else
                                    <span class="small text-muted">Certificate Only</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <button type="button"
                                        class="btn btn-sm font-weight-semibold text-white open-marksheet-modal"
                                        style="background: #063D2E; border: 1px solid #C9A35A;"
                                        data-action="{{ route('enrollments.save_marksheet', $enr->id) }}"
                                        data-student="{{ $enr->student ? $enr->student->name : 'Student' }}"
                                        data-course="{{ $enr->course ? $enr->course->name : 'Course' }}"
                                        data-status="{{ $enr->status ?: 'active' }}"
                                        data-has-marksheet="{{ $hasAcademicCards ? '1' : '0' }}"
                                        data-duration-ok="{{ $isSixMonthsPlus ? '1' : '0' }}"
                                        data-marks='@json($marksList)'
                                        data-report='@json($reportData)'>
                                    <i class="icon-pencil7 mr-1"></i> Edit Result &amp; Report
                                </button>
                                @if($enr->status === 'completed' || $enr->order_id)
                                    <a href="{{ route('storefront.download_certificate', $certRef) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-dark font-weight-semibold ml-1"
                                       title="Download Sanad / Marksheet PDF">
                                        <i class="icon-file-pdf"></i> PDF
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No active enrollments recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $enrollments->links() }}
        </div>
    </div>
</div>

{{-- Manual Teacher/Admin Subject Marksheet Editor Modal --}}
<div class="modal fade" id="marksheetEditorModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px; border: 2px solid #C9A35A; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #063D2E, #0A5C45);">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0">
                        <i class="icon-certificate mr-1 text-warning"></i> Completion Status, Result Card &amp; Report Card
                    </h5>
                    <small id="msModalSubtitle" class="text-white-50"></small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="POST" id="marksheetModalForm" action="#">
                @csrf
                <div class="modal-body p-3 p-md-4">
                    <div id="msDurationBlockedAlert" class="alert alert-info small d-none">
                        <strong>Certificate-Only Course (&lt; 6 Months):</strong> This course is under 6 months duration, so only the Sanad Certificate is issued (Result Card &amp; Report Card apply only to courses &ge; 6 months).
                    </div>
                    <div id="msCourseDisabledAlert" class="alert alert-warning small d-none">
                        <strong>Note:</strong> Result Card &amp; Report Card (Pages 2 &amp; 3) are currently <b>OFF</b> for this course. Enable <em>Result &amp; Report Card</em> under <b>Courses &amp; Programs → Edit Course</b> for this 6+ month program.
                    </div>

                    <div class="form-group row align-items-center mb-3">
                        <label for="msStatusSelect" class="col-md-4 col-form-label font-weight-semibold">Enrollment Completion Status</label>
                        <div class="col-md-8">
                            <select name="status" id="msStatusSelect" class="form-control">
                                <option value="active">Active (In Progress)</option>
                                <option value="completed">Completed (Issue Sanad + Result &amp; Report Card)</option>
                                <option value="scholarship">Scholarship</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong style="color: #063D2E;">1. Result Card &mdash; Subject-wise Marks (Manual Teacher Entry)</strong>
                        <button type="button" id="addSubjectRowBtn" class="btn btn-sm font-weight-semibold" style="background: #FAF9F5; color: #063D2E; border: 1px solid #C9A35A;">
                            + Add Subject
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-3">
                            <thead style="background: #FAF9F5;">
                                <tr>
                                    <th>Subject / Module Name</th>
                                    <th width="120">Max Marks</th>
                                    <th width="130">Obtained Marks</th>
                                    <th width="50" class="text-center">Del</th>
                                </tr>
                            </thead>
                            <tbody id="msSubjectsTbody"></tbody>
                        </table>
                    </div>

                    <div class="p-3 rounded mb-2" style="background: #FAF9F5; border: 1px solid #D9E2DC;">
                        <strong class="d-block mb-2" style="color: #063D2E;">2. Report Card &mdash; Attendance, Tarbiyah &amp; Faculty Remarks</strong>
                        <div class="row">
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-semibold mb-1">Attendance %</label>
                                <input type="number" step="0.5" min="0" max="100" name="attendance_pct" id="rcAttendancePct" class="form-control form-control-sm" value="92">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-semibold mb-1">Classes Attended</label>
                                <input type="text" name="classes_attended" id="rcClassesAttended" class="form-control form-control-sm" placeholder="e.g. 44 / 48 Classes">
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-semibold mb-1">Assignments / Sabaq</label>
                                <select name="assignments_grade" id="rcAssignmentsGrade" class="form-control form-control-sm">
                                    <option value="Excellent">Excellent</option>
                                    <option value="Very Good">Very Good</option>
                                    <option value="Good">Good</option>
                                    <option value="Satisfactory">Satisfactory</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-semibold mb-1">Punctuality</label>
                                <select name="punctuality_rating" id="rcPunctuality" class="form-control form-control-sm">
                                    <option value="Excellent">Excellent</option>
                                    <option value="Very Good">Very Good</option>
                                    <option value="Good">Good</option>
                                    <option value="Needs Improvement">Needs Improvement</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-semibold mb-1">Adab &amp; Conduct</label>
                                <select name="conduct_rating" id="rcConduct" class="form-control form-control-sm">
                                    <option value="Exemplary Adab &amp; Akhlaq">Exemplary Adab &amp; Akhlaq</option>
                                    <option value="Excellent">Excellent</option>
                                    <option value="Very Good">Very Good</option>
                                    <option value="Good">Good</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="small font-weight-semibold mb-1">Class Participation</label>
                                <select name="participation_rating" id="rcParticipation" class="form-control form-control-sm">
                                    <option value="Active &amp; Engaged">Active &amp; Engaged</option>
                                    <option value="Consistent">Consistent</option>
                                    <option value="Moderate">Moderate</option>
                                    <option value="Needs Encouragement">Needs Encouragement</option>
                                </select>
                            </div>
                            <div class="col-12 form-group mb-0">
                                <label class="small font-weight-semibold mb-1">Teacher / Ustadh Evaluation Remarks</label>
                                <textarea name="teacher_remarks" id="rcTeacherRemarks" rows="2" class="form-control form-control-sm" placeholder="Enter student progress, Tajweed/Hifz consistency, and overall encouragement..."></textarea>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">Tip: Ensure the student has also added their <b>Profile Photo, Parent/Guardian Name, and Address</b> in <em>My Account</em> so they appear cleanly on Pages 2 &amp; 3 of the PDF.</small>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white font-weight-bold" style="background: #063D2E; border: 1px solid #C9A35A;">
                        <i class="icon-floppy-disk mr-1"></i> Save Result &amp; Report Card
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
(function () {
    const tbody = document.getElementById('msSubjectsTbody');
    const form = document.getElementById('marksheetModalForm');
    const subtitle = document.getElementById('msModalSubtitle');
    const statusSelect = document.getElementById('msStatusSelect');
    const disabledAlert = document.getElementById('msCourseDisabledAlert');
    const durationBlockedAlert = document.getElementById('msDurationBlockedAlert');

    function addRow(subject = '', max = 100, obtained = '') {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="subjects[]" class="form-control form-control-sm" placeholder="e.g. Tafseer-ul-Qur'an" value="${String(subject).replace(/"/g, '&quot;')}"></td>
            <td><input type="number" name="max_marks[]" class="form-control form-control-sm" min="1" max="1000" step="0.5" value="${max || 100}"></td>
            <td><input type="number" name="obtained_marks[]" class="form-control form-control-sm" min="0" max="1000" step="0.5" placeholder="0" value="${obtained !== '' && obtained !== null ? obtained : ''}"></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-link text-danger p-0 remove-ms-row" title="Remove">&times;</button></td>
        `;
        tbody.appendChild(tr);
    }

    document.getElementById('addSubjectRowBtn')?.addEventListener('click', function () {
        addRow('', 100, '');
    });

    tbody?.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-ms-row')) {
            e.target.closest('tr')?.remove();
        }
    });

    document.querySelectorAll('.open-marksheet-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            form.action = btn.getAttribute('data-action');
            subtitle.textContent = btn.getAttribute('data-student') + ' — ' + btn.getAttribute('data-course');
            statusSelect.value = btn.getAttribute('data-status') || 'active';

            const hasMs = btn.getAttribute('data-has-marksheet') === '1';
            const durationOk = btn.getAttribute('data-duration-ok') === '1';
            durationBlockedAlert.classList.toggle('d-none', durationOk);
            disabledAlert.classList.toggle('d-none', !durationOk || hasMs);

            let marks = [];
            let rc = {};
            try {
                marks = JSON.parse(btn.getAttribute('data-marks') || '[]') || [];
            } catch (err) {
                marks = [];
            }
            try {
                rc = JSON.parse(btn.getAttribute('data-report') || '{}') || {};
            } catch (err) {
                rc = {};
            }

            document.getElementById('rcAttendancePct').value = (rc.attendance_pct !== undefined && rc.attendance_pct !== null) ? rc.attendance_pct : 92;
            document.getElementById('rcClassesAttended').value = rc.classes_attended || '';
            document.getElementById('rcAssignmentsGrade').value = rc.assignments_grade || 'Excellent';
            document.getElementById('rcPunctuality').value = rc.punctuality_rating || 'Excellent';
            document.getElementById('rcConduct').value = rc.conduct_rating || 'Exemplary Adab & Akhlaq';
            document.getElementById('rcParticipation').value = rc.participation_rating || 'Active & Engaged';
            document.getElementById('rcTeacherRemarks').value = rc.teacher_remarks || '';

            tbody.innerHTML = '';
            if (marks.length > 0) {
                marks.forEach(function (m) {
                    addRow(m.subject || '', m.max_marks || 100, m.obtained_marks ?? '');
                });
            } else {
                addRow('', 100, '');
                addRow('', 100, '');
            }

            $('#marksheetEditorModal').modal('show');
        });
    });
})();
</script>
@endsection
