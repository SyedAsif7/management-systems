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
                        <th>Marksheet</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enr)
                        @php
                            $hasMarksheet = (bool) ($enr->course && $enr->course->has_marksheet);
                            $marksList = is_array($enr->marksheet_marks) ? $enr->marksheet_marks : [];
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
                                @if($hasMarksheet)
                                    <div><span class="badge badge-warning text-dark mt-1">Marksheet Enabled</span></div>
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
                                @if($hasMarksheet)
                                    <span class="small font-weight-semibold text-success">
                                        {{ count($marksList) }} subject(s)
                                    </span>
                                @else
                                    <span class="small text-muted">Cert Only</span>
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
                                        data-has-marksheet="{{ $hasMarksheet ? '1' : '0' }}"
                                        data-marks='@json($marksList)'>
                                    <i class="icon-pencil7 mr-1"></i> Edit Marks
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
                        <i class="icon-certificate mr-1 text-warning"></i> Course Completion &amp; Subject Marksheet
                    </h5>
                    <small id="msModalSubtitle" class="text-white-50"></small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="POST" id="marksheetModalForm" action="#">
                @csrf
                <div class="modal-body p-3 p-md-4">
                    <div id="msCourseDisabledAlert" class="alert alert-warning small d-none">
                        <strong>Note:</strong> Official Marksheet (Page 2) is currently <b>OFF</b> for this course. Enable <em>Official Marksheet</em> under <b>Courses &amp; Programs → Edit Course</b> for long-term programs so Page 2 attaches to the student's Certificate PDF.
                    </div>

                    <div class="form-group row align-items-center mb-3">
                        <label for="msStatusSelect" class="col-md-4 col-form-label font-weight-semibold">Enrollment Completion Status</label>
                        <div class="col-md-8">
                            <select name="status" id="msStatusSelect" class="form-control">
                                <option value="active">Active (In Progress)</option>
                                <option value="completed">Completed (Issue Final Sanad &amp; Marksheet)</option>
                                <option value="scholarship">Scholarship</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong style="color: #063D2E;">Subject-wise Marks (Manual Teacher Entry)</strong>
                        <button type="button" id="addSubjectRowBtn" class="btn btn-sm font-weight-semibold" style="background: #FAF9F5; color: #063D2E; border: 1px solid #C9A35A;">
                            + Add Subject
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-2">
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
                    <small class="text-muted">Tip: Ensure the student has also added their <b>Profile Photo, Parent/Guardian Name, and Address</b> in <em>My Account</em> so they appear cleanly on Page 2 of the PDF.</small>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white font-weight-bold" style="background: #063D2E; border: 1px solid #C9A35A;">
                        <i class="icon-floppy-disk mr-1"></i> Save Marksheet &amp; Status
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
            disabledAlert.classList.toggle('d-none', hasMs);

            let marks = [];
            try {
                marks = JSON.parse(btn.getAttribute('data-marks') || '[]') || [];
            } catch (err) {
                marks = [];
            }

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
