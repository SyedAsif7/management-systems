@extends('layouts.master')
@section('page_title', 'Digital Products Catalog')

@section('content')
<div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #E5E0D5; overflow: hidden;">
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-cart-add mr-2" style="color: #DFBA6B;"></i> Digital Products Catalog
            </h5>
            <small class="text-white-50">Manage e-books, Sanad PDF study guides, audio sets, kits, and lecture notes.</small>
        </div>
        <div class="header-elements">
            <button type="button" class="btn btn-warning btn-sm font-weight-bold" data-toggle="modal" data-target="#createDigitalProductModal" style="border-radius: 6px; background: #DFBA6B; color: #063D2E; border: none;">
                <i class="icon-plus2 mr-1"></i> + Add Digital Product
            </button>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.products.digital_products') }}" class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div class="input-group input-group-sm" style="max-width: 320px;">
                <input type="text" name="search" class="form-control" placeholder="Search digital products..." value="{{ $search }}">
                <div class="input-group-append">
                    <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                </div>
            </div>
            <a href="{{ route('storefront.store') }}" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="icon-eye mr-1"></i> View Public Store Page ↗
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle; font-size: 13.5px;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs text-muted">
                    <th>Product Name</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>MRP</th>
                    <th>Sales</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($digitalProducts as $dp)
                <tr>
                    <td>
                        <strong class="text-dark">{{ $dp->name }}</strong><br>
                        <small class="text-muted">{{ $dp->category }}</small>
                    </td>
                    <td>
                        <span class="badge badge-light border text-uppercase">{{ $dp->type }}</span>
                    </td>
                    <td class="font-weight-bold text-success">
                        ₹ {{ $dp->price == 0 ? 'Free' : number_format($dp->price, 0) }}
                    </td>
                    <td class="text-muted small" style="text-decoration: line-through;">
                        ₹ {{ number_format($dp->mrp, 0) }}
                    </td>
                    <td>{{ $dp->sales_count }} sold</td>
                    <td>
                        <span class="badge badge-success">Active</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <div class="py-3">
                            <i class="icon-folder-download text-muted opacity-50 mb-2" style="font-size: 36px;"></i>
                            <h6 class="font-weight-bold text-dark">No Digital Products Added Yet</h6>
                            <p class="small text-muted mb-3">Upload Islamic textbooks, Noorani Qaida workbooks, and audio recordings.</p>
                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#createDigitalProductModal">
                                + Add First Product
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top py-3">
        {{ $digitalProducts->appends(['search' => $search])->links() }}
    </div>
</div>

<!-- CREATE DIGITAL PRODUCT MODAL -->
<div class="modal fade" id="createDigitalProductModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3" style="background: #044E3B; color: #FFFFFF;">
                <h5 class="modal-title font-weight-bold mb-0 text-white">Add Digital Product</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.products.digital_products.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark">Product Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Arabic Grammar Illustrated Guide PDF" required>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">Type *</label>
                            <select name="type" class="form-control" required>
                                <option value="ebook">E-Book (PDF)</option>
                                <option value="notes">Lecture Notes</option>
                                <option value="audio">Audio Recitation</option>
                                <option value="kit">Study Kit / Tools</option>
                            </select>
                        </div>
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">Category</label>
                            <input type="text" name="category" class="form-control" value="Islamic Studies">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">Price (₹)</label>
                            <input type="number" name="price" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-6 form-group mb-3">
                            <label class="small font-weight-bold text-dark">MRP (₹)</label>
                            <input type="number" name="mrp" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-dark">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Overview of contents, author, and edition..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-link text-muted" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold">Save Digital Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
