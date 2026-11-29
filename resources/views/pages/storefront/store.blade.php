@extends('layouts.storefront')

@section('title', 'Store — AL-TAQWA Islamic Study Materials & Kits')

@section('styles')
<style>
    /* Top Banner Breadcrumb (Matching Image 1) */
    .store-banner {
        background: linear-gradient(90deg, #48bb78 0%, #4a5568 50%, #805ad5 100%);
        padding: 16px 0;
        color: #ffffff;
    }
    .store-breadcrumb {
        font-size: 14.5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .store-breadcrumb a {
        color: #ffffff;
        text-decoration: none;
        opacity: 0.9;
    }
    .store-breadcrumb a:hover {
        opacity: 1;
        text-decoration: underline;
    }

    .store-container {
        max-width: 1200px;
        margin: 30px auto 60px;
        padding: 0 20px;
    }

    .store-filter-bar {
        display: flex;
        gap: 16px;
        align-items: center;
        margin-bottom: 50px;
    }
    .store-search-box {
        flex: 1;
        position: relative;
    }
    .store-search-box input {
        width: 100%;
        padding: 10px 16px;
        border: 1px solid #CBD5E0;
        border-radius: 6px;
        font-size: 14px;
        color: #2D3748;
        outline: none;
        background: #FFFFFF;
    }
    .store-search-box input:focus {
        border-color: #48bb78;
        box-shadow: 0 0 0 3px rgba(72, 187, 120, 0.15);
    }
    .store-sort-select {
        width: 200px;
        padding: 10px 14px;
        border: 1px solid #CBD5E0;
        border-radius: 6px;
        font-size: 14px;
        color: #4A5568;
        background: #FFFFFF;
        outline: none;
        cursor: pointer;
    }

    .store-empty-box {
        text-align: center;
        padding: 60px 20px 80px;
    }
    .store-empty-icon {
        width: 80px;
        height: auto;
        margin-bottom: 24px;
        opacity: 0.9;
    }
    .store-empty-title {
        font-size: 20px;
        font-weight: 700;
        color: #48bb78;
        margin-bottom: 8px;
    }
    .store-empty-desc {
        font-size: 14.5px;
        color: #48bb78;
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
<!-- TOP GRADIENT BANNER -->
<section class="store-banner">
    <div class="container">
        <div class="store-breadcrumb">
            <a href="{{ route('home') }}">
                <i class="fas fa-home"></i> Home
            </a>
            <span>/</span>
            <span>Store</span>
        </div>
    </div>
</section>

<!-- MAIN CONTAINER -->
<main class="store-container">
    <!-- Filter & Search Bar -->
    <div class="store-filter-bar">
        <div class="store-search-box">
            <input type="text" placeholder="Search Product">
        </div>
        <div>
            <select class="store-sort-select">
                <option value="">Sort By</option>
                <option value="price_low">Price: Low to High</option>
                <option value="price_high">Price: High to Low</option>
                <option value="latest">Latest</option>
            </select>
        </div>
    </div>

    <!-- Empty State (Matching Image 1) -->
    <div class="store-empty-box">
        <div class="mb-3">
            <svg class="store-empty-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="14" y="10" width="36" height="48" rx="4" fill="#EDE9FE" stroke="#A78BFA" stroke-width="2"/>
                <path d="M22 6H42V14H22V6Z" rx="2" fill="#6366F1" stroke="#4F46E5" stroke-width="2"/>
                <circle cx="32" cy="10" r="2" fill="#FFFFFF"/>
                <line x1="20" y1="22" x2="44" y2="22" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="20" y1="30" x2="44" y2="30" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="20" y1="38" x2="36" y2="38" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>
        <h4 class="store-empty-title">No Product</h4>
        <p class="store-empty-desc">There is no product to show you right now.</p>
    </div>
</main>
@endsection
