@extends('layouts.master')
@section('page_title', 'Learner Records')

@section('content')

<div class="card shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid #E5E0D5;">
    <!-- Top Bar with Actions -->
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-users4 mr-2" style="color: #DFBA6B;"></i> Learner Records
            </h5>
            <small class="text-white-50">Manage all registered students, batch cohorts, course progress & 360° academic profiles.</small>
        </div>
        <div class="header-elements" style="gap: 8px;">
            <!-- + Add learner -->
            <button type="button" class="btn btn-gold btn-sm font-weight-bold px-3 py-2 shadow-sm" data-toggle="modal" data-target="#addLearnerModal" style="border-radius: 8px;">
                <i class="icon-plus3 mr-1"></i> + Add learner
            </button>

            <!-- Import -->
            <button type="button" class="btn btn-outline-light btn-sm font-weight-bold px-3 py-2" data-toggle="modal" data-target="#importLearnersModal" style="border-radius: 8px; border-color: rgba(255,255,255,0.4);">
                <i class="icon-upload mr-1"></i> Import
            </button>

            <!-- Export -->
            <a href="{{ route('admin.learners.export') }}" class="btn btn-outline-light btn-sm font-weight-bold px-3 py-2" style="border-radius: 8px; border-color: rgba(255,255,255,0.4);">
                <i class="icon-download mr-1"></i> Export
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.learners.index') }}" class="row align-items-center">
            <div class="col-lg-7 col-md-12 mb-2 mb-lg-0 d-flex align-items-center">
                <!-- Field Selector Dropdown -->
                <select name="field" class="form-control form-control-sm mr-2" style="width: 140px; border-radius: 6px;">
                    <option value="name" {{ $field == 'name' ? 'selected' : '' }}>Name</option>
                    <option value="email" {{ $field == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="phone" {{ $field == 'phone' ? 'selected' : '' }}>Phone Number</option>
                </select>

                <!-- Search Input with "Search by name, press Enter" placeholder -->
                <div class="input-group input-group-sm flex-grow-1" style="max-width: 380px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by {{ $field }}, press Enter" value="{{ $search }}" style="border-radius: 6px 0 0 6px;">
                    <div class="input-group-append">
                        <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                    </div>
                </div>

                @if($search)
                    <a href="{{ route('admin.learners.index') }}" class="btn btn-sm btn-link text-muted ml-2">Reset</a>
                @endif
            </div>

            <!-- Stats & Per Page -->
            <div class="col-lg-5 col-md-12 d-flex justify-content-lg-end align-items-center">
                <span class="badge badge-light border mr-3 px-2 py-1 font-size-sm">
                    Total: <strong class="text-dark">{{ number_format($totalLearners) }}</strong> Learners
                </span>

                <select name="per_page" class="form-control form-control-sm" style="width: 90px;" onchange="this.form.submit()">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 / page</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 / page</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 / page</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 / page</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Learner Records Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs" style="color: #4A5568; letter-spacing: 0.5px;">
                    <th style="width: 280px;">Name</th>
                    <th style="width: 250px;">Email</th>
                    <th style="width: 220px;">Last Login</th>
                    <th style="width: 180px;">Phone Number</th>
                    <th style="width: 110px;" class="text-center">Status</th>
                    <th style="width: 120px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($learners as $student)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <!-- Circular Initials Avatar Badge (e.g. SA for Syed Asif) -->
                            <div class="mr-3 rounded-circle text-white d-flex align-items-center justify-content-center font-weight-bold shadow-sm" 
                                 style="width: 38px; height: 38px; background: #044E3B; font-size: 13.5px; border: 2px solid #D4AF37; flex-shrink: 0;">
                                {{ $student->avatar_initials }}
                            </div>
                            <div>
                                <a href="{{ route('admin.learners.show', $student->id) }}" class="text-dark font-weight-bold font-size-sm hover-gold">
                                    {{ $student->name }}
                                </a>
                                <small class="text-muted d-block font-size-xs">
                                    @include('partials.coin_icon', ['size' => 13]) {{ $student->coins_balance ?? 0 }} Taqwa Coins
                                </small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="mailto:{{ $student->email }}" class="text-primary font-size-sm">
                            <i class="icon-envelop mr-1"></i> {{ $student->email }}
                        </a>
                    </td>
                    <td>
                        @if($student->last_login_at)
                            <span class="text-dark font-size-sm font-family-monospace">
                                {{ \Carbon\Carbon::parse($student->last_login_at)->format('Y-m-d ; H:i:s') }}
                            </span>
                        @else
                            <span class="badge badge-light border text-muted">Never Logged In</span>
                        @endif
                    </td>
                    <td>
                        @if($student->phone)
                            <span class="text-dark font-size-sm">
                                <i class="icon-phone mr-1 text-muted"></i> {{ $student->phone }}
                            </span>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($student->is_active)
                            <span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 11px;">Active</span>
                        @else
                            <span class="badge badge-secondary px-2 py-1 font-weight-bold" style="font-size: 11px;">Deactivated</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex" style="gap: 4px;">
                            <!-- View Eye Icon -> Opens Learner Profile -->
                            <a href="{{ route('admin.learners.show', $student->id) }}" class="btn btn-sm btn-outline-dark" title="View Learner 360 Profile">
                                <i class="icon-eye"></i>
                            </a>

                            <!-- Delete Trash Icon with Confirmation -->
                            <form method="POST" action="{{ route('admin.learners.destroy', $student->id) }}" class="d-inline" onsubmit="return confirm('Permanently delete student {{ $student->name }}? All course enrollments and history will be wiped.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Learner">
                                    <i class="icon-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <!-- Empty State -->
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="my-4">
                            <i class="icon-users4 icon-3x text-muted mb-2"></i>
                            <h5 class="font-weight-bold text-dark mb-1">No learners found</h5>
                            <p class="text-muted font-size-sm mb-3">No student records match your query.</p>
                            <button type="button" class="btn btn-gold btn-sm" data-toggle="modal" data-target="#addLearnerModal">
                                <i class="icon-plus3 mr-1"></i> Add First Learner
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Numbered Pagination Footer -->
    @if($learners->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
        <span class="text-muted font-size-sm">
            Showing {{ $learners->firstItem() }} to {{ $learners->lastItem() }} of {{ $learners->total() }} learners
        </span>
        <div>
            {{ $learners->links() }}
        </div>
    </div>
    @endif
</div>

<!-- =========================================================================
     MODAL 1: + Add Learner
     ========================================================================= -->
<div class="modal fade" id="addLearnerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-24" style="border-radius: 14px; border: 1.5px solid #D4AF37; overflow: hidden;">
            <form method="POST" action="{{ route('admin.learners.store') }}">
                @csrf
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="icon-user-plus mr-1 text-warning"></i> Add New Learner
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Syed Asif" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. asif@altaqwa.com" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="e.g. +91 98765 43210">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small">Initial Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter min 6 characters" value="Taqwa@2026" required minlength="6">
                        <small class="text-muted">Default: <code>Taqwa@2026</code> (Student can change after login)</small>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold" style="background: #044E3B; border-color: #044E3B;">
                        Create Learner Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL 2: Import Learners via CSV
     ========================================================================= -->
<div class="modal fade" id="importLearnersModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-24" style="border-radius: 14px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.learners.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header py-3 px-4" style="background: #044E3B; color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="icon-upload mr-1 text-warning"></i> Bulk Import Learners (CSV)
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted font-size-sm mb-3">
                        Upload a CSV spreadsheet with learner rows. The system will automatically create student accounts and skip duplicates.
                    </p>

                    <div class="p-3 mb-3 rounded" style="background: #FAF8F2; border: 1px dashed #D4AF37;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="text-dark d-block">Need the CSV format?</strong>
                                <small class="text-muted">Columns: Name, Email, Phone, Password</small>
                            </div>
                            <a href="{{ route('admin.learners.sample_csv') }}" class="btn btn-sm btn-gold font-weight-bold">
                                <i class="icon-download mr-1"></i> Sample CSV
                            </a>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small">Select CSV File *</label>
                        <input type="file" name="csv_file" class="form-control-file border p-2 rounded" accept=".csv,text/csv" required>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold" style="background: #044E3B; border-color: #044E3B;">
                        Upload &amp; Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
