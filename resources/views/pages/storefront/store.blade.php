@extends('layouts.storefront')

@section('title', 'Store — AL-TAQWA Institute')

@section('content')

<style>
    .store-hero-bar {
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        border-bottom: 2px solid #C9A35A;
        color: #FFFFFF;
        padding: 20px 0;
    }
    .store-coin-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(201, 163, 90, 0.22);
        border: 1px solid #C9A35A;
        border-radius: 999px;
        padding: 6px 14px;
        color: #DFBA6B;
        font-weight: 700;
        font-size: 0.9rem;
    }
    .store-tabs {
        display: inline-flex;
        gap: 4px;
        background: #E7ECE8;
        border-radius: 10px;
        padding: 4px;
    }
    .store-tab-link {
        padding: 7px 15px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155 !important;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .store-tab-link.active {
        background: #063D2E;
        color: #FFFFFF !important;
    }
    .store-pdf-card {
        border: 1.5px solid #E5E0D5;
        border-radius: 14px;
        overflow: hidden;
        background: #FFFFFF;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 14px rgba(6, 61, 46, 0.06);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .store-pdf-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(6, 61, 46, 0.12);
    }
    .store-pdf-cover {
        height: 156px;
        background: linear-gradient(135deg, #063D2E 0%, #0E6B47 100%);
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #DFBA6B;
        overflow: hidden;
    }
    .store-pdf-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .store-cat-chip {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(255, 255, 255, 0.94);
        color: #063D2E;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .store-size-chip {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(5, 46, 34, 0.88);
        color: #F3D17A;
        border: 1px solid rgba(201, 163, 90, 0.6);
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .store-card-body {
        padding: 15px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .store-price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #EFECE4;
        margin-top: 12px;
    }
    .store-coin-price {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 800;
        color: #063D2E;
        font-size: 0.96rem;
    }
    @media (max-width: 768px) {
        .store-main-container {
            padding-bottom: 92px !important;
        }
    }
</style>

{{-- Store Header Bar --}}
<div class="store-hero-bar">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 12px;">
            <div>
                <div class="mb-1" style="font-size: 0.8rem; color: #D1E7DD;">
                    <a href="{{ Auth::check() ? route('dashboard') : route('home') }}" class="text-white-50 text-decoration-none">
                        <i class="fas fa-home mr-1"></i> {{ Auth::check() ? 'Dashboard' : 'Home' }}
                    </a>
                    <span class="mx-1">/</span>
                    <span class="text-warning font-weight-bold">Store</span>
                </div>
                <h2 class="font-weight-bold text-white mb-1" style="font-size: 1.55rem; font-family: var(--font-sans);">
                    AL-TAQWA PDF Store
                </h2>
                <p class="mb-0" style="color: #D1E7DD; font-size: 0.88rem;">
                    Self-created Islamic PDFs, notes &amp; study guides — unlock using your Taqwa Coins.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                @auth
                    <span class="store-coin-pill">
                        @include('partials.coin_icon', ['size' => 17])
                        <span>{{ $userCoins ?? 0 }} Coins</span>
                    </span>
                @endauth

                @if(!empty($isStaff))
                    <button type="button" class="btn btn-warning btn-sm font-weight-bold px-3" data-toggle="modal" data-target="#uploadPdfModal" style="border-radius: 9px; color: #052E22; background: #D4AF37; border-color: #D4AF37;">
                        <i class="fas fa-upload mr-1"></i> Upload PDF
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="container py-4 store-main-container" style="min-height: 70vh;">
    @if(session('flash_success'))
        <div class="alert alert-success border-0 mb-3" style="border-radius: 10px;">{{ session('flash_success') }}</div>
    @endif
    @if(session('flash_danger'))
        <div class="alert alert-danger border-0 mb-3" style="border-radius: 10px;">{{ session('flash_danger') }}</div>
    @endif

    {{-- Tabs + Search + Sort Toolbar --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 12px;">
        @auth
            <div class="store-tabs">
                <a href="{{ route('storefront.store', array_filter(['search' => $search ?? '', 'sort' => $sortBy ?? ''])) }}"
                   class="store-tab-link {{ ($activeTab ?? 'all') === 'all' ? 'active' : '' }}">
                    All PDFs ({{ isset($products) ? $products->count() : 0 }})
                </a>
                <a href="{{ route('storefront.store', array_filter(['tab' => 'unlocked', 'search' => $search ?? '', 'sort' => $sortBy ?? ''])) }}"
                   class="store-tab-link {{ ($activeTab ?? 'all') === 'unlocked' ? 'active' : '' }}">
                    My Unlocked ({{ isset($unlockedProducts) ? $unlockedProducts->count() : 0 }})
                </a>
            </div>
        @else
            <h5 class="font-weight-bold mb-0" style="color: #063D2E; font-family: var(--font-sans);">Browse Study PDFs</h5>
        @endauth

        <form method="GET" action="{{ route('storefront.store') }}" class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            @if(($activeTab ?? 'all') === 'unlocked')
                <input type="hidden" name="tab" value="unlocked">
            @endif
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Search PDF..." style="border-radius: 8px; padding: 8px 12px; border: 1.5px solid #D1D5DB; min-width: 190px; height: auto;">
            <select name="sort" class="form-control form-control-sm" onchange="this.form.submit()" style="border-radius: 8px; padding: 8px 12px; border: 1.5px solid #D1D5DB; width: auto; height: auto; cursor: pointer;">
                <option value="">Sort: Newest</option>
                <option value="price_low" {{ ($sortBy ?? '') === 'price_low' ? 'selected' : '' }}>Coins: Low to High</option>
                <option value="price_high" {{ ($sortBy ?? '') === 'price_high' ? 'selected' : '' }}>Coins: High to Low</option>
            </select>
            <button type="submit" class="btn btn-sm font-weight-bold text-white px-3" style="background: #063D2E; border-radius: 8px; padding: 8px 14px;">Search</button>
        </form>
    </div>

    @php
        $displayList = (($activeTab ?? 'all') === 'unlocked' && isset($unlockedProducts))
            ? $unlockedProducts
            : ($products ?? collect());
        $ownedList = $purchasedIds ?? [];
        $coinsBal = $userCoins ?? 0;
    @endphp

    @if($displayList->isNotEmpty())
        <div class="row">
            @foreach($displayList as $product)
                @php
                    $isOwned = in_array((int) $product->id, $ownedList, true);
                    $canAccess = !empty($isStaff) || (Auth::check() && ($isOwned || ((int) ($product->coin_price ?? 0) === 0)));
                    $coinCost = (int) ($product->coin_price ?? 0);
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="store-pdf-card">
                        <div class="store-pdf-cover">
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="text-center">
                                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="8" y1="13" x2="16" y2="13"></line>
                                        <line x1="8" y1="17" x2="13" y2="17"></line>
                                    </svg>
                                </div>
                            @endif
                            <span class="store-cat-chip">{{ $product->category ?: 'PDF Study Pack' }}</span>
                            <span class="store-size-chip">PDF &middot; {{ $product->formatted_file_size }}</span>
                        </div>

                        <div class="store-card-body">
                            <div>
                                <h6 class="font-weight-bold mb-1" style="color: #063D2E; font-size: 0.98rem; font-family: var(--font-sans);">{{ $product->name }}</h6>
                                @if($product->description)
                                    <p class="text-muted small mb-0" style="line-height: 1.45;">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
                                @endif
                            </div>

                            <div>
                                <div class="store-price-row">
                                    <span class="store-coin-price">
                                        @if($coinCost > 0)
                                            @include('partials.coin_icon', ['size' => 16])
                                            <span>{{ $coinCost }} Coins</span>
                                        @else
                                            <span class="badge badge-success px-2 py-1">FREE PDF</span>
                                        @endif
                                    </span>

                                    @guest
                                        <a href="{{ route('login') }}"
                                           onclick="if(window.openQuickAuthModal){ openQuickAuthModal(); toggleQuickAuthMode('login'); return false; }"
                                           class="btn btn-sm font-weight-bold text-white px-3"
                                           style="background: #063D2E; border-radius: 8px;">
                                            Login to Unlock
                                        </a>
                                    @else
                                        @if($canAccess)
                                            <div class="d-flex align-items-center" style="gap: 5px;">
                                                <a href="{{ route('storefront.store.download', $product->id) }}" target="_blank" class="btn btn-sm btn-success font-weight-bold px-2" style="border-radius: 8px; background: #0B6B46; border-color: #0B6B46;">
                                                    Open PDF
                                                </a>
                                                <a href="{{ route('storefront.store.download', [$product->id, 'dl' => 1]) }}" class="btn btn-sm btn-outline-success px-2" style="border-radius: 8px;" title="Download PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        @elseif($coinsBal >= $coinCost)
                                            <form action="{{ route('storefront.store.buy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Spend {{ $coinCost }} Coins to unlock {{ addslashes($product->name) }}?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm font-weight-bold text-white px-3" style="background: #063D2E; border-radius: 8px;">
                                                    Unlock PDF
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('storefront.zikr_durood') }}" class="btn btn-sm btn-outline-warning text-dark font-weight-bold px-2" style="border-radius: 8px; font-size: 0.76rem;" title="Earn Coins via Tasbeeh & Durood">
                                                Need {{ $coinCost - $coinsBal }} more
                                            </a>
                                        @endif
                                    @endguest
                                </div>

                                @if(!empty($isStaff))
                                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                        <small class="text-muted">Purchased: {{ $product->purchases()->count() }}x</small>
                                        <form action="{{ route('storefront.store.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this PDF from Store?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" style="border-radius: 6px; font-size: 0.75rem;">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-5 my-4">
            <div class="mb-4" style="display: inline-block;">
                <svg width="86" height="96" viewBox="0 0 86 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="8" y="14" width="70" height="78" rx="8" fill="#F3F4F6" stroke="#9CA3AF" stroke-width="2.5"/>
                    <rect x="14" y="20" width="58" height="66" rx="4" fill="#FFFFFF"/>
                    <rect x="28" y="6" width="30" height="16" rx="4" fill="#063D2E"/>
                    <circle cx="43" cy="14" r="3" fill="#DFBA6B"/>
                    <circle cx="24" cy="36" r="2.5" fill="#9CA3AF"/>
                    <rect x="32" y="34" width="30" height="4" rx="2" fill="#E5E7EB"/>
                    <circle cx="24" cy="48" r="2.5" fill="#9CA3AF"/>
                    <rect x="32" y="46" width="24" height="4" rx="2" fill="#E5E7EB"/>
                    <circle cx="24" cy="60" r="2.5" fill="#9CA3AF"/>
                    <rect x="32" y="58" width="28" height="4" rx="2" fill="#E5E7EB"/>
                    <path d="M56 70 L72 86 L56 86 Z" fill="#D1D5DB"/>
                </svg>
            </div>
            <h4 class="font-weight-bold mb-2" style="color: #063D2E; font-size: 1.35rem; font-family: var(--font-sans);">
                {{ ($activeTab ?? 'all') === 'unlocked' ? 'No Unlocked PDFs Yet' : 'No Product' }}
            </h4>
            <p class="text-muted mb-3" style="font-size: 14.5px;">
                @if(($activeTab ?? 'all') === 'unlocked')
                    Unlock any PDF in All PDFs using your Taqwa Coins to read it anytime.
                @elseif(!empty($isStaff))
                    Upload your first self-created PDF using the Upload PDF button and set a Coin price.
                @else
                    There is no product to show you right now.
                @endif
            </p>
            @if(!empty($isStaff))
                <button type="button" class="btn font-weight-bold text-white px-4" data-toggle="modal" data-target="#uploadPdfModal" style="background: #063D2E; border-radius: 9px;">
                    <i class="fas fa-upload mr-1"></i> Upload First PDF
                </button>
            @endif
        </div>
    @endif
</div>

{{-- Upload PDF Modal (Admin & Teachers) --}}
@if(!empty($isStaff))
    <div class="modal fade" id="uploadPdfModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
                <form action="{{ route('storefront.store.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header" style="background: #063D2E; color: #FFFFFF;">
                        <h6 class="modal-title font-weight-bold mb-0">
                            <i class="fas fa-file-pdf mr-2 text-warning"></i> Upload PDF for Coin Sale
                        </h6>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-left">
                        <div class="form-group">
                            <label class="font-weight-bold">PDF Title <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Complete Tajweed Notes PDF" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Category</label>
                                <select name="category" class="form-control">
                                    <option value="PDF Study Pack">PDF Study Pack</option>
                                    <option value="Book / Kitaab">Book / Kitaab</option>
                                    <option value="Revision Notes">Revision Notes</option>
                                    <option value="Duas & Sunnah">Duas &amp; Sunnah</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Price in Coins <span class="text-danger">*</span></label>
                                <input type="number" name="coin_price" class="form-control" value="50" min="0" max="100000" required>
                                <small class="text-muted">Set 0 for free PDF</small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Description</label>
                            <textarea name="description" rows="2" class="form-control" placeholder="What topics or surahs are included in this PDF?"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Upload PDF File (.pdf, max 20 MB) <span class="text-danger">*</span></label>
                            <input type="file" name="pdf_file" accept="application/pdf,.pdf" class="form-control-file" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Cover Image (optional)</label>
                            <input type="file" name="cover_image" accept="image/*" class="form-control-file">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn font-weight-bold text-white" style="background: #063D2E;">Publish PDF to Store</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection
