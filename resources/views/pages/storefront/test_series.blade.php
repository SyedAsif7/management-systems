@extends('layouts.storefront')

@section('title', 'Test Series — AL-TAQWA Islamic Assessments & Quizzes')

@section('styles')
<style>
    /* Top Banner Breadcrumb (Matching Image 3) */
    .test-banner {
        background: linear-gradient(90deg, #48bb78 0%, #4a5568 50%, #805ad5 100%);
        padding: 16px 0;
        color: #ffffff;
    }
    .test-breadcrumb {
        font-size: 14.5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .test-breadcrumb a {
        color: #ffffff;
        text-decoration: none;
        opacity: 0.9;
    }
    .test-breadcrumb a:hover {
        opacity: 1;
        text-decoration: underline;
    }

    .test-container {
        max-width: 1200px;
        margin: 36px auto 60px;
        padding: 0 20px;
    }

    .test-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 50px;
        flex-wrap: wrap;
        gap: 20px;
    }
    .test-page-title {
        font-size: 24px;
        font-weight: 700;
        color: #2D3748;
        margin-bottom: 0;
    }
    .test-search-box {
        position: relative;
        width: 320px;
        max-width: 100%;
    }
    .test-search-box input {
        width: 100%;
        padding: 8px 36px 8px 14px;
        border: 1px solid #CBD5E0;
        border-radius: 6px;
        font-size: 13.5px;
        color: #2D3748;
        outline: none;
        background: #FFFFFF;
    }
    .test-search-box input:focus {
        border-color: #48bb78;
        box-shadow: 0 0 0 3px rgba(72, 187, 120, 0.15);
    }
    .test-search-box i {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #A0AEC0;
        font-size: 13px;
    }

    .test-empty-box {
        text-align: center;
        padding: 60px 20px 80px;
    }
    .test-empty-icon {
        width: 80px;
        height: auto;
        margin-bottom: 24px;
        opacity: 0.9;
    }
    .test-empty-title {
        font-size: 20px;
        font-weight: 700;
        color: #48bb78;
        margin-bottom: 8px;
    }
    .test-empty-desc {
        font-size: 14.5px;
        color: #48bb78;
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
<!-- TOP GRADIENT BANNER -->
<section class="test-banner">
    <div class="container">
        <div class="test-breadcrumb">
            <a href="{{ route('home') }}">
                <i class="fas fa-home"></i> Home
            </a>
            <span>/</span>
            <span>Test Series List</span>
        </div>
    </div>
</section>

<!-- MAIN CONTAINER -->
<main class="test-container">
    <!-- Header with Search (Matching Image 3) -->
    <form method="GET" action="{{ route('storefront.test_series') }}" class="test-header-bar">
        <h2 class="test-page-title">Explore Our Test Series</h2>
        <div class="test-search-box">
            <input type="text" name="search" placeholder="Search by test name" value="{{ $search ?? '' }}" onkeydown="if(event.key === 'Enter'){ this.form.submit(); }">
            <i class="fas fa-search"></i>
        </div>
    </form>

    @if(isset($testSeries) && $testSeries->count() > 0)
        <!-- Test Series Grid -->
        <div class="row">
            @foreach($testSeries as $item)
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border" style="border-radius: 10px; overflow: hidden; background: #FFFFFF;">
                    <div style="aspect-ratio: 16/9; background: #063D2E; display: flex; align-items: center; justify-content: center; color: #FFFFFF;">
                        <i class="fas fa-file-alt fa-3x" style="opacity: 0.8;"></i>
                    </div>
                    <div class="p-3">
                        <span class="badge badge-light border text-uppercase mb-2">{{ $item->category }}</span>
                        <h5 class="font-weight-bold text-dark mb-1">{{ $item->title }}</h5>
                        <div class="text-muted small mb-2">
                            <span><i class="fas fa-clock mr-1"></i> {{ $item->duration_minutes }} Mins</span> &bull; 
                            <span><i class="fas fa-list-ol mr-1"></i> {{ $item->total_tests }} Tests</span>
                        </div>
                        <div class="d-flex align-items-center mb-3" style="gap: 8px;">
                            <span class="font-weight-bold text-success" style="font-size: 16px;">
                                ₹ {{ $item->price == 0 ? 'Free' : number_format($item->price, 0) }}
                            </span>
                            @if($item->mrp > $item->price)
                            <span class="text-muted small" style="text-decoration: line-through;">
                                ₹ {{ number_format($item->mrp, 0) }}
                            </span>
                            @endif
                        </div>
                        <button type="button" class="btn btn-block btn-success font-weight-bold py-2" style="border-radius: 6px; font-size: 13px;">
                            Start Test Series
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <!-- Empty State (Matching Image 3) -->
        <div class="test-empty-box">
            <div class="mb-3">
                <svg class="test-empty-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="14" y="10" width="36" height="48" rx="4" fill="#EDE9FE" stroke="#A78BFA" stroke-width="2"/>
                    <path d="M22 6H42V14H22V6Z" rx="2" fill="#6366F1" stroke="#4F46E5" stroke-width="2"/>
                    <circle cx="32" cy="10" r="2" fill="#FFFFFF"/>
                    <line x1="20" y1="22" x2="44" y2="22" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="20" y1="30" x2="44" y2="30" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="20" y1="38" x2="36" y2="38" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
            <h4 class="test-empty-title">No Test</h4>
            <p class="test-empty-desc">There is no test to show you right now.</p>
        </div>
    @endif
</main>
@endsection
