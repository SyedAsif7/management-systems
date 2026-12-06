@extends('layouts.master')
@section('page_title', 'PDF & Coin Store')

@section('content')

<style>
    .cs-hero {
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        border: 1.5px solid #C9A35A;
        border-radius: 16px;
        padding: 18px 20px;
        color: #FFFFFF;
        margin-bottom: 18px;
        box-shadow: 0 8px 24px rgba(6, 61, 46, 0.16);
    }
    .cs-coin-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(201, 163, 90, 0.2);
        border: 1px solid #C9A35A;
        border-radius: 999px;
        padding: 6px 14px;
        font-weight: 700;
        color: #DFBA6B;
        font-size: 0.9rem;
    }
    .cs-tabs {
        display: inline-flex;
        gap: 4px;
        background: #E7ECE8;
        border-radius: 10px;
        padding: 4px;
    }
    .cs-tab-link {
        padding: 7px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155 !important;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .cs-tab-link.active {
        background: #063D2E;
        color: #FFFFFF !important;
    }
    .cs-card {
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
    .cs-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(6, 61, 46, 0.12);
    }
    .cs-cover {
        height: 145px;
        background: linear-gradient(135deg, #063D2E 0%, #0E6B47 100%);
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #DFBA6B;
        overflow: hidden;
    }
    .cs-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .cs-pdf-chip {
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
    .cs-cat-chip {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(255, 255, 255, 0.94);
        color: #063D2E;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.71rem;
        font-weight: 700;
    }
    .cs-card-body {
        padding: 15px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .cs-price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #EFECE4;
        margin-top: 12px;
    }
    .cs-coin-price {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 800;
        color: #063D2E;
        font-size: 0.96rem;
    }
</style>

{{-- Hero Banner --}}
<div class="cs-hero">
    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold text-white mb-1">
                <i class="icon-bag mr-2 text-warning"></i> AL-TAQWA PDF Store
            </h4>
            <p class="mb-0" style="color: #D1E7DD; font-size: 0.88rem;">
                Unlock exclusive teacher-created PDFs, notes &amp; study guides using your Taqwa Coins.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
            <span class="cs-coin-badge">
                @include('partials.coin_icon', ['size' => 17])
                <span>{{ $userCoins }} Coins</span>
            </span>

            @if($isStaff)
                <button type="button" class="btn btn-warning btn-sm font-weight-bold px-3" data-toggle="modal" data-target="#uploadPdfModal" style="border-radius: 9px;">
                    <i class="icon-upload4 mr-1"></i> Upload PDF
                </button>
            @endif
        </div>
    </div>
</div>

@if(session('flash_success'))
    <div class="alert alert-success border-0 mb-3" style="border-radius: 10px;">{{ session('flash_success') }}</div>
@endif
@if(session('flash_danger'))
    <div class="alert alert-danger border-0 mb-3" style="border-radius: 10px;">{{ session('flash_danger') }}</div>
@endif

{{-- Filter + Tabs Toolbar --}}
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 12px;">
    <div class="cs-tabs">
        <a href="{{ route('coin_store.index', array_filter(['search' => $search])) }}"
           class="cs-tab-link {{ $activeTab === 'all' ? 'active' : '' }}">
            All PDFs ({{ $products->count() }})
        </a>
        <a href="{{ route('coin_store.index', array_filter(['tab' => 'unlocked', 'search' => $search])) }}"
           class="cs-tab-link {{ $activeTab === 'unlocked' ? 'active' : '' }}">
            My Unlocked ({{ $unlockedProducts->count() }})
        </a>
    </div>

    <form method="GET" action="{{ route('coin_store.index') }}" class="d-flex" style="gap: 6px; min-width: 240px;">
        <input type="hidden" name="tab" value="{{ $activeTab }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search PDF title..." style="border-radius: 8px;">
        <button type="submit" class="btn btn-sm btn-primary" style="border-radius: 8px;">Search</button>
    </form>
</div>

@php
    $displayList = $activeTab === 'unlocked' ? $unlockedProducts : $products;
@endphp

@if($displayList->isNotEmpty())
    <div class="row">
        @foreach($displayList as $product)
            @php
                $isOwned = in_array((int) $product->id, $purchasedIds, true);
                $canAccess = $isStaff || $isOwned || ((int) $product->coin_price === 0);
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                <div class="cs-card">
                    <div class="cs-cover">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div class="text-center">
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="8" y1="13" x2="16" y2="13"></line>
                                    <line x1="8" y1="17" x2="13" y2="17"></line>
                                </svg>
                            </div>
                        @endif
                        <span class="cs-cat-chip">{{ $product->category ?: 'PDF Study Pack' }}</span>
                        <span class="cs-pdf-chip">PDF &middot; {{ $product->formatted_file_size }}</span>
                    </div>

                    <div class="cs-card-body">
                        <div>
                            <h6 class="font-weight-bold mb-1" style="color: #063D2E; font-size: 0.98rem;">{{ $product->name }}</h6>
                            @if($product->description)
                                <p class="text-muted small mb-0" style="line-height: 1.45;">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
                            @endif
                        </div>

                        <div>
                            <div class="cs-price-row">
                                <span class="cs-coin-price">
                                    @if($product->coin_price > 0)
                                        @include('partials.coin_icon', ['size' => 16])
                                        <span>{{ $product->coin_price }} Coins</span>
                                    @else
                                        <span class="badge badge-success px-2 py-1">FREE PDF</span>
                                    @endif
                                </span>

                                @if($canAccess)
                                    <div class="d-flex align-items-center" style="gap: 5px;">
                                        <a href="{{ route('coin_store.download', $product->id) }}" target="_blank" class="btn btn-sm btn-success font-weight-bold px-2" style="border-radius: 8px;">
                                            Open PDF
                                        </a>
                                        <a href="{{ route('coin_store.download', [$product->id, 'dl' => 1]) }}" class="btn btn-sm btn-outline-success px-2" style="border-radius: 8px;" title="Download PDF">
                                            <i class="icon-download"></i>
                                        </a>
                                    </div>
                                @elseif($userCoins >= $product->coin_price)
                                    <form action="{{ route('coin_store.buy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Spend {{ $product->coin_price }} Coins to unlock {{ addslashes($product->name) }}?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary font-weight-bold px-3" style="border-radius: 8px;">
                                            Unlock PDF
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('storefront.zikr_durood') }}" class="btn btn-sm btn-outline-warning text-dark font-weight-bold px-2" style="border-radius: 8px; font-size: 0.76rem;" title="Earn Coins via Tasbeeh & Durood">
                                        Need {{ $product->coin_price - $userCoins }} more
                                    </a>
                                @endif
                            </div>

                            @if($isStaff)
                                <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Purchased: {{ $product->purchases()->count() }}x</small>
                                    <form action="{{ route('coin_store.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this PDF from the Store?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger" style="border-radius: 6px;">Delete</button>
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
    <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 16px;">
        <div class="card-body">
            <div class="mb-3" style="color: #063D2E; font-size: 2.5rem;">
                <i class="icon-file-pdf"></i>
            </div>
            <h5 class="font-weight-bold" style="color: #063D2E;">
                {{ $activeTab === 'unlocked' ? 'No Unlocked PDFs Yet' : 'No PDFs in Store Yet' }}
            </h5>
            <p class="text-muted mb-3">
                @if($activeTab === 'unlocked')
                    Browse All PDFs and redeem your Taqwa Coins to unlock study guides &amp; books.
                @elseif($isStaff)
                    Upload your first self-created PDF using the Upload PDF button above and set a Coin price.
                @else
                    New PDF study packs created by your teachers will appear here soon.
                @endif
            </p>
            @if($isStaff)
                <button type="button" class="btn btn-success font-weight-bold px-4" data-toggle="modal" data-target="#uploadPdfModal" style="border-radius: 9px;">
                    <i class="icon-upload4 mr-1"></i> Upload First PDF
                </button>
            @endif
        </div>
    </div>
@endif

{{-- Upload PDF Modal (Admin / Teachers) --}}
@if($isStaff)
    <div class="modal fade" id="uploadPdfModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
                <form action="{{ route('coin_store.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header" style="background: #063D2E; color: #FFFFFF;">
                        <h6 class="modal-title font-weight-bold">
                            <i class="icon-file-pdf mr-2 text-warning"></i> Upload PDF for Coin Sale
                        </h6>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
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
                        <button type="submit" class="btn btn-success font-weight-bold">Publish PDF to Store</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection
