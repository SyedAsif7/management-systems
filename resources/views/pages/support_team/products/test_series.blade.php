@extends('layouts.master')
@section('page_title', 'Test Series Products')

@section('content')
<div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #E5E0D5; overflow: hidden;">
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-file-check mr-2" style="color: #DFBA6B;"></i> Test Series Products
            </h5>
            <small class="text-white-50">Manage test series, mock exams, quizzes, and assessment packages.</small>
        </div>
        <div class="header-elements">
            <button type="button" class="btn btn-warning btn-sm font-weight-bold" data-toggle="modal" data-target="#createTestSeriesModal" style="border-radius: 6px; background: #DFBA6B; color: #063D2E; border: none;">
                <i class="icon-plus2 mr-1"></i> + Create Test Series
            </button>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.products.test_series') }}" class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div class="input-group input-group-sm" style="max-width: 320px;">
                <input type="text" name="search" class="form-control" placeholder="Search by test series title..." value="{{ $search }}">
                <div class="input-group-append">
                    <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                </div>
            </div>
            <a href="{{ route('storefront.test_series') }}" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="icon-eye mr-1"></i> View Public Storefront Page ↗
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle; font-size: 13.5px;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs text-muted">
                    <th>Test Series Title</th>
                    <th>Category</th>
                    <th>Total Tests</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testSeriesList as $ts)
                <tr>
                    <td class="font-weight-bold text-dark">{{ $ts->title }}</td>
                    <td><span class="badge badge-light border">{{ $ts->category }}</span></td>
                    <td>{{ $ts->total_tests }} Tests</td>
                    <td>{{ $ts->duration_minutes }} Mins</td>
                    <td class="font-weight-bold text-success">
                        ₹ {{ $ts->price == 0 ? 'Free' : number_format($ts->price, 0) }}
                    </td>
                    <td>
                        <span class="badge badge-success">Active</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <div class="py-3">
                            <i class="icon-file-text text-muted opacity-50 mb-2" style="font-size: 36px;"></i>
                            <h6 class="font-weight-bold text-dark">No Test Series Created Yet</h6>
                            <p class="small text-muted mb-3">Create mock exams and test series for Islamic scholars and Tajweed students.</p>
                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#createTestSeriesModal">
                                + Create First Test Series
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top py-3">
        {{ $testSeriesList->appends(['search' => $search])->links() }}
    </div>
</div>

<!-- CREATE TEST SERIES MODAL -->
<div class="modal fade" id="createTestSeriesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                <h5 class="modal-title font-weight-bold mb-0 text-white">Create Test Series</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.products.test_series.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark">Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Tajweed & Makharij Mock Exam Series" required>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">Total Tests *</label>
                            <input type="number" name="total_tests" class="form-control" value="5" min="1" required>
                        </div>
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">Duration (Mins) *</label>
                            <input type="number" name="duration_minutes" class="form-control" value="60" min="5" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">Selling Price (₹)</label>
                            <input type="number" name="price" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">MRP (₹)</label>
                            <input type="number" name="mrp" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the exam syllabus..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-link text-muted" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold">Save Test Series</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
