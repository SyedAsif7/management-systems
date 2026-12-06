@extends('layouts.storefront')

@section('title', 'Store — AL-TAQWA Institute')

@section('content')

<!-- Top Breadcrumb Bar (Matching Image 1) -->
<div class="breadcrumb-banner py-2 px-3" style="background: linear-gradient(90deg, #2E7D32 0%, #43A047 50%, #6A1B9A 100%); color: #FFFFFF; font-size: 13.5px;">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="text-white text-decoration-none mr-1"><i class="fas fa-home mr-1"></i> Home</a>
        <span class="mx-1">/</span>
        <span class="text-white font-weight-bold">Store</span>
    </div>
</div>

<div class="container py-4" style="min-height: 75vh;">
    <!-- Filter Bar (Search Product & Sort By) Matching Image 1 -->
    <form method="GET" action="{{ route('storefront.store') }}" class="row mb-5 align-items-center">
        <div class="col-md-9 mb-3 mb-md-0">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search Product" style="border-radius: 6px; padding: 10px 14px; border: 1.5px solid #D1D5DB; font-size: 14px; box-shadow: none;">
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-control" onchange="this.form.submit()" style="border-radius: 6px; padding: 9px 12px; border: 1.5px solid #D1D5DB; font-size: 14px; box-shadow: none; cursor: pointer;">
                <option value="">Sort By</option>
                <option value="price_low" {{ ($sortBy ?? '') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high" {{ ($sortBy ?? '') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="newest" {{ ($sortBy ?? '') === 'newest' ? 'selected' : '' }}>Newest</option>
            </select>
        </div>
    </form>

    @if(isset($products) && $products->isNotEmpty())
        <!-- Products Grid -->
        <div class="row">
            @foreach($products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 12px; border: 1.5px solid #E5E7EB !important; overflow: hidden; background: #FFFFFF;">
                        <div style="height: 180px; background: #F3F4F6; display: grid; place-items: center; overflow: hidden;">
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="font-size: 42px; color: #044E3B;"><i class="fas fa-book-open"></i></div>
                            @endif
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="font-weight-bold text-dark mb-1" style="font-size: 15px;">{{ $product->name }}</h6>
                                <p class="text-muted small mb-2" style="font-size: 12.5px;">{{ Str::limit($product->description, 70) }}</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="font-weight-bold d-inline-flex align-items-center" style="color: #063D2E; font-size: 15px; gap: 5px;">
                                    @if(($product->coin_price ?? 0) > 0)
                                        @include('partials.coin_icon', ['size' => 16]) {{ $product->coin_price }} Coins
                                    @elseif($product->price > 0)
                                        ₹{{ number_format($product->price, 0) }}
                                    @else
                                        FREE PDF
                                    @endif
                                </span>
                                <a href="{{ route('coin_store.index') }}" class="btn btn-sm btn-success px-3 font-weight-bold" style="border-radius: 6px; background: #063D2E; border-color: #063D2E;">Unlock in Store</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State (Matching Image 1 Pixel-for-Pixel) -->
        <div class="text-center py-5 my-5">
            <div class="mb-4" style="display: inline-block;">
                <svg width="86" height="96" viewBox="0 0 86 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Clipboard Body -->
                    <rect x="8" y="14" width="70" height="78" rx="8" fill="#F3F4F6" stroke="#9CA3AF" stroke-width="2.5"/>
                    <rect x="14" y="20" width="58" height="66" rx="4" fill="#FFFFFF"/>
                    <!-- Clip at Top -->
                    <rect x="28" y="6" width="30" height="16" rx="4" fill="#6A1B9A"/>
                    <circle cx="43" cy="14" r="3" fill="#FFFFFF"/>
                    <!-- Sheet Lines -->
                    <circle cx="24" cy="36" r="2.5" fill="#9CA3AF"/>
                    <rect x="32" y="34" width="30" height="4" rx="2" fill="#E5E7EB"/>
                    <circle cx="24" cy="48" r="2.5" fill="#9CA3AF"/>
                    <rect x="32" y="46" width="24" height="4" rx="2" fill="#E5E7EB"/>
                    <circle cx="24" cy="60" r="2.5" fill="#9CA3AF"/>
                    <rect x="32" y="58" width="28" height="4" rx="2" fill="#E5E7EB"/>
                    <!-- Curled Page Corner -->
                    <path d="M56 70 L72 86 L56 86 Z" fill="#D1D5DB"/>
                </svg>
            </div>
            <h4 class="font-weight-bold mb-2" style="color: #28a745; font-size: 1.35rem;">No Product</h4>
            <p class="text-muted" style="font-size: 14.5px;">There is no product to show you right now.</p>
        </div>
    @endif
</div>

@endsection
