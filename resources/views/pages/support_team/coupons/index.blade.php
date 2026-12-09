@extends('layouts.master')
@section('page_title', 'Coupons Records')

@section('content')

<div class="card shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid #E5E0D5;">
    <!-- Card Header -->
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-ticket mr-2" style="color: #DFBA6B;"></i> Coupons Records
            </h5>
            <small class="text-white-50">Create promotional discount codes and percentage vouchers applicable during course enrollment checkout.</small>
        </div>
        <div class="header-elements">
            <button type="button" class="btn btn-gold font-weight-bold px-3 py-2 shadow-sm" data-toggle="modal" data-target="#addCouponModal" style="border-radius: 8px;">
                <i class="icon-plus3 mr-1"></i> + Add Coupon
            </button>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.coupons.index') }}" class="row align-items-center">
            <!-- Status Filter Pills -->
            <div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('admin.coupons.index', ['status' => 'all', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ ($status == 'all' || empty($status)) ? 'btn-success' : 'btn-outline-secondary' }}" style="border-radius: 6px 0 0 6px;">
                        All ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('admin.coupons.index', ['status' => 'active', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'active' ? 'btn-success font-weight-bold' : 'btn-outline-secondary' }}">
                        Active ({{ $stats['active'] }})
                    </a>
                    <a href="{{ route('admin.coupons.index', ['status' => 'inactive', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'inactive' ? 'btn-secondary font-weight-bold' : 'btn-outline-secondary' }}">
                        Inactive ({{ $stats['inactive'] }})
                    </a>
                    <a href="{{ route('admin.coupons.index', ['status' => 'expired', 'search' => $search, 'per_page' => $perPage]) }}" 
                       class="btn {{ $status == 'expired' ? 'btn-danger font-weight-bold' : 'btn-outline-secondary' }}" style="border-radius: 0 6px 6px 0;">
                        Expired ({{ $stats['expired'] }})
                    </a>
                </div>
            </div>

            <!-- Search and Per Page Controls -->
            <div class="col-lg-6 col-md-12 d-flex justify-content-lg-end align-items-center">
                <div class="input-group input-group-sm mr-2" style="max-width: 260px;">
                    <input type="text" name="search" class="form-control" placeholder="Search coupon code..." value="{{ $search }}">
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

    <!-- Coupons Data Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs" style="color: #4A5568; letter-spacing: 0.5px;">
                    <th style="width: 180px;">Code</th>
                    <th style="width: 150px;">Discount</th>
                    <th style="width: 120px;" class="text-center">Used Count</th>
                    <th style="width: 130px;">Type</th>
                    <th style="width: 200px;">Valid To</th>
                    <th style="width: 110px;" class="text-center">Status</th>
                    <th style="width: 140px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                <tr>
                    <td>
                        <span class="badge badge-light border text-dark font-weight-bold font-family-monospace px-3 py-2" style="font-size: 13px; letter-spacing: 1px;">
                            <i class="icon-ticket mr-1 text-warning"></i> {{ $coupon->code }}
                        </span>
                    </td>
                    <td>
                        <strong class="text-success font-size-md">
                            {{ $coupon->type === 'percentage' ? $coupon->discount . '%' : '₹' . number_format($coupon->discount, 0) }}
                        </strong>
                        @if($coupon->min_order_amount > 0)
                            <small class="text-muted d-block">Min: ₹{{ number_format($coupon->min_order_amount, 0) }}</small>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge badge-light border text-dark font-weight-bold" style="font-size: 12px;">
                            {{ $coupon->used_count }} {{ $coupon->usage_limit ? '/ ' . $coupon->usage_limit : '' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-info px-2 py-1 text-uppercase" style="font-size: 11px;">
                            {{ $coupon->type }}
                        </span>
                    </td>
                    <td>
                        @if($coupon->valid_to)
                            <span class="text-dark font-size-sm font-family-monospace">
                                {{ $coupon->valid_to->format('d/m/Y H:i:s') }}
                            </span>
                        @else
                            <span class="badge badge-light border text-muted">Never Expires</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($coupon->status === 'active' && (!$coupon->valid_to || $coupon->valid_to->isFuture()))
                            <span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 11px;">Active</span>
                        @elseif($coupon->status === 'inactive')
                            <span class="badge badge-secondary px-2 py-1 font-weight-bold" style="font-size: 11px;">Inactive</span>
                        @else
                            <span class="badge badge-danger px-2 py-1 font-weight-bold" style="font-size: 11px;">Expired</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex" style="gap: 4px;">
                            <!-- Edit Modal Trigger -->
                            <button type="button" class="btn btn-sm btn-outline-dark" data-toggle="modal" data-target="#editCouponModal{{ $coupon->id }}" title="Edit Coupon">
                                <i class="icon-pencil5"></i>
                            </button>

                            <!-- Toggle Active/Inactive -->
                            <form method="POST" action="{{ route('admin.coupons.toggle', $coupon->id) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $coupon->status === 'active' ? 'btn-outline-warning text-dark' : 'btn-outline-success' }}" title="Toggle Status">
                                    <i class="{{ $coupon->status === 'active' ? 'icon-blocked' : 'icon-checkmark4' }}"></i>
                                </button>
                            </form>

                            <!-- Delete -->
                            <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}" class="d-inline" onsubmit="return confirm('Delete coupon code {{ $coupon->code }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="icon-trash"></i>
                                </button>
                            </form>
                        </div>

                        <!-- MODAL: Edit Coupon -->
                        <div class="modal fade text-left" id="editCouponModal{{ $coupon->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                                    <form method="POST" action="{{ route('admin.coupons.update', $coupon->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                                            <h6 class="modal-title font-weight-bold text-white"><i class="icon-ticket mr-1"></i> Edit Coupon: {{ $coupon->code }}</h6>
                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold small">Coupon Code *</label>
                                                <input type="text" name="code" class="form-control text-uppercase font-family-monospace" value="{{ $coupon->code }}" required>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <label class="font-weight-bold small">Discount Value *</label>
                                                    <input type="number" step="0.01" name="discount" class="form-control" value="{{ $coupon->discount }}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="font-weight-bold small">Discount Type *</label>
                                                    <select name="type" class="form-control" required>
                                                        <option value="percentage" {{ $coupon->type === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                                        <option value="fixed" {{ $coupon->type === 'fixed' ? 'selected' : '' }}>Fixed Amount (₹)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <label class="font-weight-bold small">Min Order Amount (₹)</label>
                                                    <input type="number" name="min_order_amount" class="form-control" value="{{ $coupon->min_order_amount }}">
                                                </div>
                                                <div class="col-6">
                                                    <label class="font-weight-bold small">Usage Limit</label>
                                                    <input type="number" name="usage_limit" class="form-control" value="{{ $coupon->usage_limit }}">
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold small">Expiry Date &amp; Time</label>
                                                <input type="datetime-local" name="valid_to" class="form-control" value="{{ $coupon->valid_to ? $coupon->valid_to->format('Y-m-d\TH:i') : '' }}">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="font-weight-bold small">Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="active" {{ $coupon->status === 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $coupon->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light py-2">
                                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-success font-weight-bold">Update Coupon</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
                @empty
                <!-- Empty State -->
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="my-4">
                            <i class="icon-ticket icon-3x text-muted mb-2"></i>
                            <h5 class="font-weight-bold text-dark mb-1">No coupons found</h5>
                            <p class="text-muted font-size-sm mb-3">Create promotional voucher codes for your students.</p>
                            <button type="button" class="btn btn-gold btn-sm" data-toggle="modal" data-target="#addCouponModal">
                                <i class="icon-plus3 mr-1"></i> + Add First Coupon
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    @if($coupons->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
        <span class="text-muted font-size-sm">
            Showing {{ $coupons->firstItem() }} to {{ $coupons->lastItem() }} of {{ $coupons->total() }} coupons
        </span>
        <div>
            {{ $coupons->links() }}
        </div>
    </div>
    @endif
</div>

<!-- =========================================================================
     MODAL: + Add Coupon
     ========================================================================= -->
<div class="modal fade" id="addCouponModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-24" style="border-radius: 14px; border: 1.5px solid #D4AF37; overflow: hidden;">
            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="icon-plus3 mr-1 text-warning"></i> Add New Coupon Code
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Coupon Code *</label>
                        <input type="text" name="code" class="form-control text-uppercase font-family-monospace" placeholder="e.g. TAQWA50" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="font-weight-bold text-dark small">Discount Value *</label>
                            <input type="number" step="0.01" name="discount" class="form-control" placeholder="e.g. 50 or 100" required>
                        </div>
                        <div class="col-6">
                            <label class="font-weight-bold text-dark small">Discount Type *</label>
                            <select name="type" class="form-control" required>
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (₹)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="font-weight-bold text-dark small">Min Order Amount (₹)</label>
                            <input type="number" name="min_order_amount" class="form-control" value="0">
                        </div>
                        <div class="col-6">
                            <label class="font-weight-bold text-dark small">Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" placeholder="e.g. 100">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Valid Until (Expiry Date)</label>
                        <input type="datetime-local" name="valid_to" class="form-control">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small">Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="active">Active (Ready to redeem)</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold" style="background: #044E3B; border-color: #044E3B;">
                        Create Coupon
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
