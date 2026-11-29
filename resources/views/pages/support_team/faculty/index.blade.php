@extends('layouts.master')

@section('page_title', 'Faculty & Scholars Management — AL-TAQWA Institute')

@section('content')
<div class="content-wrapper p-3">

    {{-- Breadcrumb Header --}}
    <div class="page-header border-bottom mb-4 pb-3" style="border-color: #E5E7EB;">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1" style="color: #063D2E; font-size: 1.6rem; letter-spacing: -0.3px;">
                    <i class="icon-user-check mr-2 text-warning"></i> Faculty &amp; Scholars Directory
                </h3>
                <p class="text-muted small mb-0">Manage certified scholars, leadership designations, assigned academic programs, and public credentials.</p>
            </div>
            <div class="col-md-6 text-md-right mt-3 mt-md-0">
                <button type="button" class="btn text-white font-weight-bold px-3 py-2 shadow-sm" data-toggle="modal" data-target="#addFacultyModal" style="background: linear-gradient(135deg, #063D2E 0%, #0F5A44 100%); border: 1.5px solid #D4AF37; border-radius: 8px;">
                    <i class="icon-plus3 mr-1"></i> Add Faculty Member
                </button>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card card-body border-0 shadow-sm" style="border-radius: 12px; background: #FFFFFF; border-left: 4px solid #063D2E !important;">
                <div class="media align-items-center">
                    <div class="media-body">
                        <span class="text-muted text-uppercase font-weight-bold small">Total Faculty</span>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $faculties->count() }}</h3>
                    </div>
                    <div class="ml-3">
                        <div style="width: 46px; height: 46px; border-radius: 10px; background: #F0F6F3; color: #063D2E; display: grid; place-items: center; font-size: 20px;">
                            <i class="icon-users4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card card-body border-0 shadow-sm" style="border-radius: 12px; background: #FFFFFF; border-left: 4px solid #D4AF37 !important;">
                <div class="media align-items-center">
                    <div class="media-body">
                        <span class="text-muted text-uppercase font-weight-bold small">Active Scholars</span>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $faculties->where('is_active', true)->count() }}</h3>
                    </div>
                    <div class="ml-3">
                        <div style="width: 46px; height: 46px; border-radius: 10px; background: #FEF9E7; color: #D4AF37; display: grid; place-items: center; font-size: 20px;">
                            <i class="icon-checkmark-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <div class="card card-body border-0 shadow-sm" style="border-radius: 12px; background: #FFFFFF; border-left: 4px solid #10B981 !important;">
                <div class="media align-items-center">
                    <div class="media-body">
                        <span class="text-muted text-uppercase font-weight-bold small">Assigned Programs</span>
                        <h3 class="font-weight-bold mb-0 text-dark">12</h3>
                    </div>
                    <div class="ml-3">
                        <div style="width: 46px; height: 46px; border-radius: 10px; background: #ECFDF5; color: #10B981; display: grid; place-items: center; font-size: 20px;">
                            <i class="icon-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-body border-0 shadow-sm" style="border-radius: 12px; background: #FFFFFF; border-left: 4px solid #8B5CF6 !important;">
                <div class="media align-items-center">
                    <div class="media-body">
                        <span class="text-muted text-uppercase font-weight-bold small">Sisters Cohorts</span>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $faculties->filter(fn($f) => str_contains(strtolower($f->cohort), 'sisters'))->count() }}</h3>
                    </div>
                    <div class="ml-3">
                        <div style="width: 46px; height: 46px; border-radius: 10px; background: #F5F3FF; color: #8B5CF6; display: grid; place-items: center; font-size: 20px;">
                            <i class="icon-heart6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Data Table --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden; background: #FFFFFF;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: #E5E7EB;">
            <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 1.15rem;">Official Faculty Directory</h5>
            <span class="badge badge-light border text-muted px-2 py-1 font-weight-bold">7 Registered Scholars</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead style="background: #F9FAFB; color: #4B5563; font-weight: 700; text-transform: uppercase; font-size: 11.5px; letter-spacing: 0.5px;">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Scholar Profile</th>
                        <th>Department &amp; Specialization</th>
                        <th>Credentials &amp; Exp</th>
                        <th>Cohort &amp; Languages</th>
                        <th>Assigned Programs</th>
                        <th>Status</th>
                        <th class="text-right" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faculties as $index => $fac)
                        @php
                            $desigColor = '#063D2E';
                            if ($fac->designation === 'Principal') $desigColor = '#B45309';
                            elseif ($fac->designation === 'Senior Faculty') $desigColor = '#047857';
                            elseif ($fac->designation === 'Faculty Lead') $desigColor = '#1D4ED8';
                        @endphp
                        <tr>
                            <td class="font-weight-bold text-muted">{{ $fac->order ?: ($index + 1) }}</td>
                            
                            {{-- Scholar Photo & Name --}}
                            <td>
                                <div class="d-flex align-items-center" style="gap: 12px;">
                                    <div style="width: 48px; height: 48px; border-radius: 50%; overflow: hidden; background: #063D2E; border: 2px solid #D4AF37; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.12);">
                                        <img src="{{ $fac->photo_url }}" onerror="this.src='{{ asset('global_assets/images/user.png') }}'" alt="{{ $fac->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block" style="font-size: 14.5px;">{{ $fac->name }}</strong>
                                        <span class="badge text-white font-weight-bold px-2 py-0.5" style="background: {{ $desigColor }}; font-size: 10.5px; border-radius: 4px;">
                                            {{ $fac->designation }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- Department & Specialization --}}
                            <td>
                                <span class="d-block font-weight-bold text-dark" style="font-size: 13px;">{{ $fac->department }}</span>
                                <small class="text-muted d-block text-truncate" style="max-width: 240px;" title="{{ $fac->specialization }}">
                                    ✦ {{ $fac->specialization ?: 'General Islamic Studies' }}
                                </small>
                            </td>

                            {{-- Credentials & Exp --}}
                            <td>
                                <span class="d-block text-dark font-weight-semibold" style="font-size: 12.5px;">
                                    🎓 {{ $fac->credentials ?: 'Authenticated Scholar' }}
                                </span>
                                <small class="text-muted">⏳ {{ $fac->experience ?: 'Experienced Instructor' }}</small>
                            </td>

                            {{-- Cohort & Languages --}}
                            <td>
                                <span class="badge badge-light border text-dark font-weight-bold px-2 py-1 mb-1 d-inline-block" style="font-size: 11px;">
                                    👥 {{ $fac->cohort ?: 'Brothers & Sisters' }}
                                </span>
                                <small class="text-muted d-block">🗣 {{ $fac->languages ?: 'Urdu · English' }}</small>
                            </td>

                            {{-- Assigned Programs --}}
                            <td>
                                <div class="d-flex flex-wrap" style="gap: 4px; max-width: 280px;">
                                    @forelse($fac->courses as $c)
                                        <span class="badge" style="background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; font-size: 11px; padding: 4px 8px; border-radius: 4px;" title="{{ $c->name }} ({{ $c->pivot->role_title }})">
                                            📖 {{ \Illuminate\Support\Str::limit($c->name, 22) }}
                                        </span>
                                    @empty
                                        <span class="text-muted small italic">No programs assigned</span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($fac->is_active)
                                    <span class="badge badge-success px-2 py-1" style="border-radius: 4px; font-size: 11px;">Active</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1" style="border-radius: 4px; font-size: 11px;">Inactive</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="text-right">
                                <div class="d-inline-flex" style="gap: 6px;">
                                    <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1" onclick="openEditFacultyModal({{ $fac->id }})" title="Edit Profile & Courses" style="border-radius: 6px;">
                                        <i class="icon-pencil5 font-size-xs"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.faculty.destroy', $fac->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove {{ $fac->name }}?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Remove Faculty" style="border-radius: 6px;">
                                            <i class="icon-trash font-size-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="icon-users4 icon-2x mb-2 text-muted"></i>
                                <p class="mb-0">No faculty members found in directory.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL 1: ADD NEW FACULTY MEMBER --}}
<div class="modal fade" id="addFacultyModal" tabindex="-1" role="dialog" aria-labelledby="addFacultyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-24" style="border-radius: 16px; overflow: hidden;">
            <form action="{{ route('admin.faculty.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header py-3 px-4" style="background: #063D2E; color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold mb-0" id="addFacultyModalLabel" style="color: #DFBA6B;">
                        <i class="icon-plus3 mr-1"></i> Add Faculty Scholar Profile
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Full Name &amp; Title *</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Ustadha Ayesha Khan" required style="border-radius: 8px;">
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Official Designation *</label>
                            <select name="designation" class="form-control" required style="border-radius: 8px;">
                                <option value="Principal">Principal</option>
                                <option value="Senior Faculty">Senior Faculty</option>
                                <option value="Faculty Lead">Faculty Lead</option>
                                <option value="Faculty Member" selected>Faculty Member</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Academic Department *</label>
                            <input type="text" name="department" class="form-control" placeholder="e.g. Islamic Studies & Academic Leadership" required style="border-radius: 8px;">
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Teaching Cohort</label>
                            <input type="text" name="cohort" class="form-control" placeholder="e.g. Sisters Only, Brothers & Sisters" style="border-radius: 8px;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Educational Credentials</label>
                            <input type="text" name="credentials" class="form-control" placeholder="e.g. Alimiyyah Degree · Sanad" style="border-radius: 8px;">
                        </div>

                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Teaching Experience</label>
                            <input type="text" name="experience" class="form-control" placeholder="e.g. 10+ Years Experience" style="border-radius: 8px;">
                        </div>

                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Languages</label>
                            <input type="text" name="languages" class="form-control" placeholder="e.g. Urdu · English · Arabic" style="border-radius: 8px;">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Specialization</label>
                        <input type="text" name="specialization" class="form-control" placeholder="e.g. Tafseer, Classical Arabic, Tajweed Mastery" style="border-radius: 8px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Professional Biography</label>
                        <textarea name="biography" class="form-control" rows="3" placeholder="Enter verified professional biography..." style="border-radius: 8px;"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Additional Responsibilities (One per line)</label>
                        <textarea name="responsibilities" class="form-control" rows="3" placeholder="Overall academic supervision&#10;Curriculum and syllabus monitoring&#10;Examination oversight" style="border-radius: 8px;"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Profile Photograph</label>
                        <input type="file" name="photo_file" class="form-control-file border p-2 rounded" accept="image/*" style="border-radius: 8px;">
                        <small class="text-muted">Or enter image URL path below:</small>
                        <input type="text" name="photo_url" class="form-control mt-1" placeholder="assets/images/faculty/ayesha-khan.png" style="border-radius: 8px;">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small mb-2 d-block">Assign Programs / Courses</label>
                        <div class="row p-2 border rounded" style="background: #F9FAFB; max-height: 200px; overflow-y: auto;">
                            @foreach($courses as $c)
                                <div class="col-md-6 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="assigned_courses[]" value="{{ $c->id }}" class="custom-control-input" id="course_add_{{ $c->id }}">
                                        <label class="custom-control-label small font-weight-bold text-dark" for="course_add_{{ $c->id }}">
                                            {{ $c->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-3 px-4 bg-light border-top">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn text-white font-weight-bold" style="background: #063D2E; border: 1.5px solid #D4AF37; border-radius: 8px;">Save Faculty Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL 2: EDIT FACULTY MEMBER --}}
<div class="modal fade" id="editFacultyModal" tabindex="-1" role="dialog" aria-labelledby="editFacultyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-24" style="border-radius: 16px; overflow: hidden;">
            <form id="editFacultyForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header py-3 px-4" style="background: #063D2E; color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold mb-0" id="editFacultyModalLabel" style="color: #DFBA6B;">
                        <i class="icon-pencil5 mr-1"></i> Edit Faculty Scholar Profile
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Full Name &amp; Title *</label>
                            <input type="text" id="editName" name="name" class="form-control" required style="border-radius: 8px;">
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Official Designation *</label>
                            <select id="editDesignation" name="designation" class="form-control" required style="border-radius: 8px;">
                                <option value="Principal">Principal</option>
                                <option value="Senior Faculty">Senior Faculty</option>
                                <option value="Faculty Lead">Faculty Lead</option>
                                <option value="Faculty Member">Faculty Member</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Academic Department *</label>
                            <input type="text" id="editDepartment" name="department" class="form-control" required style="border-radius: 8px;">
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Teaching Cohort</label>
                            <input type="text" id="editCohort" name="cohort" class="form-control" style="border-radius: 8px;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Educational Credentials</label>
                            <input type="text" id="editCredentials" name="credentials" class="form-control" style="border-radius: 8px;">
                        </div>

                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Teaching Experience</label>
                            <input type="text" id="editExperience" name="experience" class="form-control" style="border-radius: 8px;">
                        </div>

                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-dark small mb-1">Languages</label>
                            <input type="text" id="editLanguages" name="languages" class="form-control" style="border-radius: 8px;">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Specialization</label>
                        <input type="text" id="editSpecialization" name="specialization" class="form-control" style="border-radius: 8px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Professional Biography</label>
                        <textarea id="editBiography" name="biography" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Additional Responsibilities (One per line)</label>
                        <textarea id="editResponsibilities" name="responsibilities" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">Update Photograph</label>
                        <input type="file" name="photo_file" class="form-control-file border p-2 rounded" accept="image/*" style="border-radius: 8px;">
                        <input type="text" id="editPhotoUrl" name="photo_url" class="form-control mt-1" placeholder="assets/images/faculty/ayesha-khan.png" style="border-radius: 8px;">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small mb-2 d-block">Assigned Programs / Courses</label>
                        <div class="row p-2 border rounded" style="background: #F9FAFB; max-height: 200px; overflow-y: auto;">
                            @foreach($courses as $c)
                                <div class="col-md-6 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="assigned_courses[]" value="{{ $c->id }}" class="custom-control-input edit-course-checkbox" id="course_edit_{{ $c->id }}">
                                        <label class="custom-control-label small font-weight-bold text-dark" for="course_edit_{{ $c->id }}">
                                            {{ $c->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-3 px-4 bg-light border-top">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn text-white font-weight-bold" style="background: #063D2E; border: 1.5px solid #D4AF37; border-radius: 8px;">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditFacultyModal(id) {
    fetch('{{ url("admin/faculty") }}/' + id)
        .then(res => res.json())
        .then(data => {
            document.getElementById('editFacultyForm').action = '{{ url("admin/faculty") }}/' + data.id;
            document.getElementById('editName').value = data.name || '';
            document.getElementById('editDesignation').value = data.designation || 'Faculty Member';
            document.getElementById('editDepartment').value = data.department || '';
            document.getElementById('editCohort').value = data.cohort || '';
            document.getElementById('editCredentials').value = data.credentials || '';
            document.getElementById('editExperience').value = data.experience || '';
            document.getElementById('editLanguages').value = data.languages || '';
            document.getElementById('editSpecialization').value = data.specialization || '';
            document.getElementById('editBiography').value = data.biography || '';
            document.getElementById('editResponsibilities').value = data.responsibilities || '';
            document.getElementById('editPhotoUrl').value = data.photo || '';

            // Reset checkboxes
            document.querySelectorAll('.edit-course-checkbox').forEach(cb => cb.checked = false);

            // Check assigned courses
            if (data.courses && Array.isArray(data.courses)) {
                data.courses.forEach(c => {
                    const cb = document.getElementById('course_edit_' + c.id);
                    if (cb) cb.checked = true;
                });
            }

            $('#editFacultyModal').modal('show');
        })
        .catch(err => {
            alert('Failed to load faculty details. Please refresh and try again.');
        });
}
</script>
@endsection
