@extends('layouts.storefront')

@section('title', 'Test Series — AL-TAQWA Institute of Islamic Studies')

@section('content')

<!-- Top Breadcrumb Bar -->
<div class="breadcrumb-banner py-2 px-3" style="background: linear-gradient(90deg, #03251C 0%, #063D2E 55%, #0B5742 100%); border-bottom: 1.5px solid rgba(201, 163, 90, 0.55); color: #E2EEE8; font-size: 13.5px;">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="text-decoration-none mr-1" style="color: #DFBA6B; font-weight: 600;"><i class="fas fa-home mr-1"></i> Home</a>
        <span class="mx-1" style="color: #8CA99D;">/</span>
        <span class="text-white font-weight-bold">Test Series List</span>
    </div>
</div>

<div class="container py-4" style="min-height: 75vh;">
    <!-- Title & Search (Matching Image 3) -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 pb-2" style="gap: 16px;">
        <h2 class="font-weight-bold mb-0" style="color: #2D3748; font-size: 1.85rem; letter-spacing: -0.3px;">Explore Our Test Series</h2>
        <form method="GET" action="{{ route('storefront.test_series') }}" class="position-relative" style="width: 100%; max-width: 360px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search by test name" style="border-radius: 6px; padding: 10px 38px 10px 14px; border: 1.5px solid #D1D5DB; font-size: 13.5px; box-shadow: none;">
            <button type="submit" class="position-absolute text-muted btn p-0" style="right: 12px; top: 50%; transform: translateY(-50%); border: none; background: transparent; font-size: 14px;">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    @if(isset($testSeries) && $testSeries->isNotEmpty())
        <!-- Test Series Grid -->
        <div class="row">
            @foreach($testSeries as $test)
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 12px; border: 1.5px solid #E5E7EB !important; overflow: hidden; background: #FFFFFF;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge badge-success px-2 py-1 mb-2" style="border-radius: 4px; font-size: 11px;">MOCK EXAM</span>
                                <h5 class="font-weight-bold text-dark mb-2">{{ $test->title }}</h5>
                                <p class="text-muted small mb-3">{{ Str::limit($test->description, 100) }}</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                <span class="font-weight-bold text-success" style="font-size: 16px;">
                                    {{ $test->price > 0 ? '₹' . number_format($test->price, 0) : 'FREE' }}
                                </span>
                                <a href="{{ route('home') }}#admissions" class="btn btn-sm btn-outline-success font-weight-bold px-3" style="border-radius: 6px;">Start Test ↗</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State (Matching Image 3 Pixel-for-Pixel) -->
        <div class="text-center py-5 my-5">
            <div class="mb-4" style="display: inline-block;">
                <svg width="86" height="96" viewBox="0 0 86 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Clipboard Body -->
                    <rect x="8" y="14" width="70" height="78" rx="8" fill="#F3F4F6" stroke="#9CA3AF" stroke-width="2.5"/>
                    <rect x="14" y="20" width="58" height="66" rx="4" fill="#FFFFFF"/>
                    <!-- Clip at Top -->
                    <rect x="28" y="6" width="30" height="16" rx="4" fill="#063D2E"/>
                    <circle cx="43" cy="14" r="3" fill="#DFBA6B"/>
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
            <h4 class="font-weight-bold mb-2" style="color: #063D2E; font-size: 1.35rem;">No Test</h4>
            <p class="text-muted" style="font-size: 14.5px;">There is no test to show you right now.</p>
        </div>
    @endif
</div>

@endsection
