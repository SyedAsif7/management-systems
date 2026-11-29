@extends('layouts.master')
@section('page_title', 'Course Products Catalog')

@section('content')
<div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #E5E0D5; overflow: hidden;">
    <div class="card-header header-elements-inline py-3" style="background: linear-gradient(135deg, #044E3B 0%, #063D2E 100%); color: #FFFFFF;">
        <div>
            <h5 class="card-title text-white font-weight-bold mb-0">
                <i class="icon-books mr-2" style="color: #DFBA6B;"></i> Course Products
            </h5>
            <small class="text-white-50">Manage published courses, pricing, discounts, and live enrollment statuses.</small>
        </div>
        <div class="header-elements">
            <a href="{{ route('classes.index') }}" class="btn btn-warning btn-sm font-weight-bold" style="border-radius: 6px; background: #DFBA6B; color: #063D2E; border: none;">
                <i class="icon-plus2 mr-1"></i> Add / Edit Curriculum
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form method="GET" action="{{ route('admin.products.courses') }}" class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div class="input-group input-group-sm" style="max-width: 320px;">
                <input type="text" name="search" class="form-control" placeholder="Search by course name..." value="{{ $search }}">
                <div class="input-group-append">
                    <button class="btn btn-dark" type="submit"><i class="icon-search4"></i></button>
                </div>
            </div>
            <span class="badge badge-light border text-muted">Total: {{ $courses->total() }} Courses</span>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle; font-size: 13.5px;">
            <thead style="background: #FAF8F2; border-bottom: 2px solid #E5E0D5;">
                <tr class="text-uppercase font-size-xs text-muted">
                    <th>Course Name</th>
                    <th>Category</th>
                    <th>Selling Price</th>
                    <th>MRP</th>
                    <th>Discount</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $c)
                @php
                    $selling = (float) $c->selling_price;
                    $mrp = (float) $c->effective_mrp;
                    $discount = $c->discount_percentage;
                @endphp
                <tr>
                    <td>
                        <strong class="text-dark">{{ $c->name }}</strong><br>
                        <small class="text-muted text-monospace">/courses/{{ $c->slug }}</small>
                    </td>
                    <td>
                        <span class="badge badge-light border">{{ $c->class_type ? $c->class_type->name : 'General' }}</span>
                    </td>
                    <td class="font-weight-bold text-success">
                        ₹ {{ $selling == 0 ? '0 (Free)' : number_format($selling, 0) }}
                    </td>
                    <td class="text-muted small" style="text-decoration: line-through;">
                        ₹ {{ number_format($mrp, 0) }}
                    </td>
                    <td>
                        @if($discount > 0)
                            <span class="badge badge-success">{{ $discount }}% OFF</span>
                        @else
                            <span class="badge badge-light text-muted">Regular</span>
                        @endif
                    </td>
                    <td>
                        @if($c->is_published)
                            <span class="badge badge-success"><i class="icon-checkmark2 mr-1"></i> Published</span>
                        @else
                            <span class="badge badge-secondary">Draft</span>
                        @endif
                    </td>
                    <td class="text-right">
                        @if($c->slug)
                        <a href="{{ route('storefront.course_detail', $c->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary mr-1" title="View Storefront Page">
                            <i class="icon-eye"></i> Storefront ↗
                        </a>
                        @endif
                        <a href="{{ route('classes.edit', $c->id) }}" class="btn btn-sm btn-outline-dark" title="Edit Course">
                            <i class="icon-pencil7"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        No courses found matching your criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top py-3">
        {{ $courses->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection
