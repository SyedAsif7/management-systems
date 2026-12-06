@extends('layouts.storefront')

@section('title', 'Store — AL-TAQWA Institute')

@section('content')

<style>
    .st-admin-shell {
        background: #FFFFFF;
        min-height: 75vh;
        padding: 28px 0 84px;
    }
    .st-mode-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
        padding-bottom: 14px;
        border-bottom: 1px solid #E5E7EB;
    }
    .st-mode-pills {
        display: inline-flex;
        gap: 6px;
        background: #F1F5F9;
        padding: 4px;
        border-radius: 10px;
    }
    .st-mode-pill {
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569 !important;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .st-mode-pill.active {
        background: #063D2E;
        color: #FFFFFF !important;
        box-shadow: 0 2px 6px rgba(6, 61, 46, 0.2);
    }

    /* Digital Products Table View (Screenshot 1) */
    .dp-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
    }
    .dp-title {
        font-family: var(--font-sans, 'Inter', sans-serif);
        font-size: 1.45rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 4px;
    }
    .dp-sub {
        color: #6B7280;
        font-size: 0.90rem;
        margin: 0;
    }
    .dp-add-btn {
        background: #6D5BD0;
        color: #FFFFFF !important;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(109, 91, 208, 0.22);
        transition: background 0.15s ease;
    }
    .dp-add-btn:hover {
        background: #5A48BE;
    }
    .dp-table-wrap {
        background: #FFFFFF;
        border: 1px solid #F1F5F9;
        border-radius: 12px;
        overflow-x: auto;
    }
    .dp-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    .dp-table thead th {
        background: #F8FAFC;
        color: #4338CA;
        font-size: 0.83rem;
        font-weight: 700;
        padding: 13px 16px;
        border-bottom: 1px solid #E5E7EB;
        white-space: nowrap;
    }
    .dp-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #F1F5F9;
        color: #374151;
        font-size: 0.90rem;
        vertical-align: middle;
    }
    .dp-status-badge {
        display: inline-block;
        border: none;
        border-radius: 6px;
        padding: 4px 11px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }
    .dp-status-published {
        background: #DCFCE7;
        color: #166534;
    }
    .dp-status-unpublished {
        background: #64748B;
        color: #FFFFFF;
    }
    .dp-action-icon {
        background: transparent;
        border: none;
        color: #6B7280;
        padding: 5px 6px;
        cursor: pointer;
        font-size: 0.95rem;
        text-decoration: none !important;
        transition: color 0.15s ease;
    }
    .dp-action-icon:hover {
        color: #111827;
    }
    .dp-action-icon.delete:hover {
        color: #DC2626;
    }

    /* What would you like to create? Form (Screenshot 2) */
    .dp-create-wrap {
        max-width: 920px;
        margin: 0 auto;
        padding: 10px 0 30px;
    }
    .dp-create-heading {
        text-align: center;
        font-family: var(--font-sans, 'Inter', sans-serif);
        font-size: 1.45rem;
        font-weight: 700;
        color: #4338CA;
        margin-bottom: 24px;
    }
    .dp-label {
        font-size: 0.84rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block;
    }
    .dp-input {
        width: 100%;
        border: 1px solid #D1D5DB;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.92rem;
        color: #111827;
        background: #FFFFFF;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .dp-input:focus {
        border-color: #6D5BD0;
    }
    .dp-type-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin: 22px 0;
    }
    @media (max-width: 768px) {
        .dp-type-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 520px) {
        .dp-type-grid {
            grid-template-columns: 1fr;
        }
    }
    .dp-type-card {
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        padding: 16px;
        background: #FFFFFF;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        text-align: left;
        transition: all 0.16s ease;
    }
    .dp-type-card:hover {
        border-color: #A5B4FC;
        background: #FAFAFF;
    }
    .dp-type-card.selected {
        border: 1.5px solid #6D5BD0;
        background: #F9F8FF;
        box-shadow: 0 2px 10px rgba(109, 91, 208, 0.12);
    }
    .dp-type-icon {
        font-size: 1.35rem;
        color: #4B5563;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .dp-type-card.selected .dp-type-icon,
    .dp-type-card.selected .dp-type-name {
        color: #5B48C4;
    }
    .dp-type-name {
        font-size: 0.98rem;
        font-weight: 600;
        color: #4B5563;
        margin-bottom: 3px;
    }
    .dp-type-desc {
        font-size: 0.77rem;
        color: #6B7280;
        line-height: 1.35;
    }
    .dp-details-box {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 20px;
        margin-top: 8px;
    }

    /* Customer Storefront Styles */
    .store-hero-bar {
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        border-bottom: 2px solid #C9A35A;
        color: #FFFFFF;
        padding: 18px 0;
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
        font-size: 0.88rem;
    }
    .store-type-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .store-type-chip {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #334155 !important;
        border-radius: 999px;
        padding: 5px 14px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .store-type-chip.active {
        background: #063D2E;
        border-color: #063D2E;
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
        height: 152px;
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
        font-size: 0.71rem;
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
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: lowercase;
    }
    .store-label-ribbon {
        display: inline-block;
        background: #FEF3C7;
        color: #92400E;
        border-radius: 5px;
        padding: 2px 7px;
        font-size: 0.69rem;
        font-weight: 700;
        margin-bottom: 5px;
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
        font-size: 0.95rem;
    }
    @media (max-width: 768px) {
        .store-main-container,
        .st-admin-shell {
            padding-bottom: 92px !important;
        }
    }
</style>

@if(!empty($isStaff) && in_array($activeTab ?? 'manage', ['manage', 'create']))
    {{-- ================================================================
         ADMIN / TEACHER DIGITAL PRODUCTS STUDIO (Screenshots 1 & 2)
         ================================================================ --}}
    <div class="st-admin-shell">
        <div class="container">
            @if(session('flash_success'))
                <div class="alert alert-success border-0 mb-3" style="border-radius: 8px;">{{ session('flash_success') }}</div>
            @endif
            @if(session('flash_danger'))
                <div class="alert alert-danger border-0 mb-3" style="border-radius: 8px;">{{ session('flash_danger') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger border-0 mb-3" style="border-radius: 8px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <div class="st-mode-bar">
                <div class="st-mode-pills">
                    <a href="{{ route('storefront.store', ['tab' => 'manage']) }}" class="st-mode-pill {{ ($activeTab ?? '') === 'manage' ? 'active' : '' }}">
                        <i class="fas fa-list-ul mr-1"></i> Digital Products
                    </a>
                    <a href="{{ route('storefront.store', ['tab' => 'create']) }}" class="st-mode-pill {{ ($activeTab ?? '') === 'create' ? 'active' : '' }}">
                        <i class="fas fa-plus mr-1"></i> Add Product
                    </a>
                    <a href="{{ route('storefront.store', ['tab' => 'all']) }}" class="st-mode-pill">
                        <i class="fas fa-store mr-1"></i> Preview Storefront
                    </a>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Dashboard
                </a>
            </div>

            @if(($activeTab ?? 'manage') === 'create')
                {{-- SCREENSHOT 2: "What would you like to create?" --}}
                <div class="dp-create-wrap">
                    <h2 class="dp-create-heading">What would you like to create?</h2>

                    <form action="{{ route('storefront.store.upload') }}" method="POST" enctype="multipart/form-data" id="dpCreateForm">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="dp-label" for="dpTitleInput">Digital product title *</label>
                            <input type="text" id="dpTitleInput" name="name" class="dp-input" value="{{ old('name') }}" placeholder="Enter Product Title" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-2">
                                <label class="dp-label" for="dpCategorySelect">Product Category</label>
                                <select id="dpCategorySelect" name="category" class="dp-input">
                                    <option value="PDF Study Pack" {{ old('category') === 'PDF Study Pack' ? 'selected' : '' }}>PDF Study Pack</option>
                                    <option value="E-Books & Guides" {{ old('category') === 'E-Books & Guides' ? 'selected' : '' }}>E-Books &amp; Guides</option>
                                    <option value="Tajweed & Qur'an" {{ old('category') === "Tajweed & Qur'an" ? 'selected' : '' }}>Tajweed &amp; Qur'an</option>
                                    <option value="Video Workshops" {{ old('category') === 'Video Workshops' ? 'selected' : '' }}>Video Workshops</option>
                                    <option value="Islamic Art & Templates" {{ old('category') === 'Islamic Art & Templates' ? 'selected' : '' }}>Islamic Art &amp; Templates</option>
                                    <option value="Physical Merchandise & Books" {{ old('category') === 'Physical Merchandise & Books' ? 'selected' : '' }}>Physical Merchandise &amp; Books</option>
                                    <option value="Code, Keys & Notes" {{ old('category') === 'Code, Keys & Notes' ? 'selected' : '' }}>Code, Keys &amp; Notes</option>
                                    <option value="Private Links & Access" {{ old('category') === 'Private Links & Access' ? 'selected' : '' }}>Private Links &amp; Access</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group mb-2">
                                <label class="dp-label" for="dpLabelSelect">Product label</label>
                                <select id="dpLabelSelect" name="product_label" class="dp-input">
                                    <option value="">Select Label</option>
                                    <option value="New" {{ old('product_label') === 'New' ? 'selected' : '' }}>New</option>
                                    <option value="Best Seller" {{ old('product_label') === 'Best Seller' ? 'selected' : '' }}>Best Seller</option>
                                    <option value="Featured" {{ old('product_label') === 'Featured' ? 'selected' : '' }}>Featured</option>
                                    <option value="Coin Exclusive" {{ old('product_label') === 'Coin Exclusive' ? 'selected' : '' }}>Coin Exclusive</option>
                                    <option value="Free" {{ old('product_label') === 'Free' ? 'selected' : '' }}>Free</option>
                                </select>
                            </div>
                        </div>

                        <input type="hidden" name="product_type" id="dpSelectedType" value="{{ old('product_type', 'document') }}">

                        {{-- 6 Product Type Selector Cards --}}
                        <div class="dp-type-grid" id="dpTypeGrid">
                            <button type="button" class="dp-type-card {{ old('product_type', 'document') === 'document' ? 'selected' : '' }}" data-ptype="document">
                                <span class="dp-type-icon"><i class="far fa-file-alt"></i></span>
                                <div>
                                    <div class="dp-type-name">document</div>
                                    <div class="dp-type-desc">Sell ebooks, study notes, design templates, or any other file</div>
                                </div>
                            </button>

                            <button type="button" class="dp-type-card {{ old('product_type') === 'video' ? 'selected' : '' }}" data-ptype="video">
                                <span class="dp-type-icon"><i class="fas fa-video"></i></span>
                                <div>
                                    <div class="dp-type-name">video</div>
                                    <div class="dp-type-desc">Receive payments for your workshops, tutorials, or exclusive content</div>
                                </div>
                            </button>

                            <button type="button" class="dp-type-card {{ old('product_type') === 'image' ? 'selected' : '' }}" data-ptype="image">
                                <span class="dp-type-icon"><i class="far fa-image"></i></span>
                                <div>
                                    <div class="dp-type-name">image</div>
                                    <div class="dp-type-desc">Sell art, wallpapers, templates, cheat sheets, and much more</div>
                                </div>
                            </button>

                            <button type="button" class="dp-type-card {{ old('product_type') === 'physical_goods' ? 'selected' : '' }}" data-ptype="physical_goods">
                                <span class="dp-type-icon"><i class="fas fa-truck"></i></span>
                                <div>
                                    <div class="dp-type-name">physical_goods</div>
                                    <div class="dp-type-desc">Sell merchandise, books, flashcards, paintings, and much more</div>
                                </div>
                            </button>

                            <button type="button" class="dp-type-card {{ old('product_type') === 'text' ? 'selected' : '' }}" data-ptype="text">
                                <span class="dp-type-icon"><i class="far fa-file-lines"></i></span>
                                <div>
                                    <div class="dp-type-name">text</div>
                                    <div class="dp-type-desc">Receive payments for stock tips, code snippets, keys, passwords, etc.</div>
                                </div>
                            </button>

                            <button type="button" class="dp-type-card {{ old('product_type') === 'link' ? 'selected' : '' }}" data-ptype="link">
                                <span class="dp-type-icon"><i class="fas fa-link"></i></span>
                                <div>
                                    <div class="dp-type-name">link</div>
                                    <div class="dp-type-desc">Monetize your private communities, bots, drive links, design templates, etc.</div>
                                </div>
                            </button>
                        </div>

                        {{-- Dynamic Content + Coins Pricing Box --}}
                        <div class="dp-details-box">
                            <div class="row">
                                <div class="col-md-6 form-group" id="dpFileFieldWrap">
                                    <label class="dp-label" id="dpFileFieldLabel">Upload Product File (PDF, Doc, Image, Video, ZIP — max 50MB)</label>
                                    <input type="file" name="product_file" id="dpProductFileInput" class="dp-input" style="padding: 7px 10px;">
                                </div>

                                <div class="col-md-6 form-group d-none" id="dpUrlFieldWrap">
                                    <label class="dp-label" id="dpUrlFieldLabel">Protected Link / Video URL</label>
                                    <input type="url" name="external_url" class="dp-input" value="{{ old('external_url') }}" placeholder="https://...">
                                </div>

                                <div class="col-md-6 form-group d-none" id="dpStockFieldWrap">
                                    <label class="dp-label">Stock Quantity (leave blank for unlimited)</label>
                                    <input type="number" name="stock_quantity" class="dp-input" value="{{ old('stock_quantity', 25) }}" min="0">
                                </div>

                                <div class="col-12 form-group d-none" id="dpTextFieldWrap">
                                    <label class="dp-label">Protected Text / Notes / Keys (unlocked after Coin purchase)</label>
                                    <textarea name="text_content" rows="4" class="dp-input" placeholder="Enter protected text, study notes, keys, or instructions...">{{ old('text_content') }}</textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="dp-label">Price in Coins *</label>
                                    <input type="number" name="coin_price" class="dp-input" value="{{ old('coin_price', 50) }}" min="0" max="100000" required>
                                    <small class="text-muted">Set 0 for free unlock</small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="dp-label">Status</label>
                                    <select name="is_active" class="dp-input">
                                        <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Published (Visible in Store)</option>
                                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Unpublished (Draft)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="dp-label">Cover Thumbnail (optional)</label>
                                    <input type="file" name="cover_image" accept="image/*" class="dp-input" style="padding: 7px 10px;">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="dp-label">Description (optional)</label>
                                <textarea name="description" rows="2" class="dp-input" placeholder="Short summary shown to students in the Store...">{{ old('description') }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end" style="gap: 10px;">
                                <a href="{{ route('storefront.store', ['tab' => 'manage']) }}" class="btn btn-light border px-4" style="border-radius: 8px; font-weight: 600;">Cancel</a>
                                <button type="submit" class="dp-add-btn">Create Digital Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            @else
                {{-- SCREENSHOT 1: "Digital Products" Table --}}
                <div class="dp-header">
                    <div>
                        <h1 class="dp-title">Digital Products</h1>
                        <p class="dp-sub">Create digital downloads like ebooks, workbooks, guides, and more.</p>
                    </div>
                    <a href="{{ route('storefront.store', ['tab' => 'create']) }}" class="dp-add-btn">
                        + Add Digital Product
                    </a>
                </div>

                <div class="dp-table-wrap">
                    <table class="dp-table">
                        <thead>
                            <tr>
                                <th>Digital Product Name</th>
                                <th>Product Type</th>
                                <th>Sales</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($manageProducts as $item)
                                @php
                                    $ptype = $item->product_type ?: 'document';
                                    $salesCount = isset($item->purchases_count) ? (int) $item->purchases_count : 0;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $item->name }}</div>
                                        <div class="small text-muted d-flex align-items-center" style="gap: 6px;">
                                            <span>{{ $item->coin_price > 0 ? $item->coin_price . ' Coins' : 'Free' }}</span>
                                            @if($item->product_label)
                                                <span>&middot; {{ $item->product_label }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $ptype }}</td>
                                    <td>{{ $salesCount }}</td>
                                    <td>
                                        <form action="{{ route('storefront.store.toggle_status', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="dp-status-badge {{ $item->is_active ? 'dp-status-published' : 'dp-status-unpublished' }}" title="Click to toggle Published/Unpublished">
                                                {{ $item->is_active ? 'Published' : 'Unpublished' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="d-inline-flex align-items-center" style="gap: 4px;">
                                            <button type="button"
                                                    class="dp-action-icon dp-edit-trigger"
                                                    title="Edit product"
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name }}"
                                                    data-category="{{ $item->category }}"
                                                    data-label="{{ $item->product_label }}"
                                                    data-coins="{{ $item->coin_price }}"
                                                    data-active="{{ $item->is_active ? 1 : 0 }}"
                                                    data-desc="{{ $item->description }}"
                                                    data-url="{{ $item->external_url }}"
                                                    data-text="{{ $item->text_content }}"
                                                    data-stock="{{ $item->stock_quantity }}">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </button>

                                            @if($item->file_path || $item->external_url)
                                                <a href="{{ route('storefront.store.download', $item->id) }}" target="_blank" class="dp-action-icon" title="Preview / Open">
                                                    <i class="far fa-eye"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('storefront.store', ['tab' => 'all', 'search' => $item->name]) }}" class="dp-action-icon" title="Preview in Store">
                                                    <i class="far fa-eye"></i>
                                                </a>
                                            @endif

                                            <form action="{{ route('storefront.store.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete {{ addslashes($item->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dp-action-icon delete" title="Delete product">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No products created yet. Click <strong>+ Add Digital Product</strong> to create your first Document, Video, Image, Physical Good, Text, or Link product.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Clean Pagination + Per-Page Bar --}}
                <div class="d-flex flex-wrap align-items-center justify-content-center mt-4" style="gap: 14px;">
                    @if(method_exists($manageProducts, 'links'))
                        <div>{{ $manageProducts->links() }}</div>
                    @endif
                    <form method="GET" action="{{ route('storefront.store') }}" class="d-inline-flex align-items-center">
                        <input type="hidden" name="tab" value="manage">
                        <select name="per_page" class="form-control form-control-sm" onchange="this.form.submit()" style="width: 72px; border-radius: 8px;">
                            <option value="12" {{ ($perPage ?? 12) == 12 ? 'selected' : '' }}>12</option>
                            <option value="24" {{ ($perPage ?? 12) == 24 ? 'selected' : '' }}>24</option>
                            <option value="50" {{ ($perPage ?? 12) == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </form>
                </div>
            @endif
        </div>
    </div>

    {{-- Quick Edit Product Modal --}}
    <div class="modal fade" id="dpEditModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <form id="dpEditForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header" style="background: #063D2E; color: #FFFFFF;">
                        <h6 class="modal-title font-weight-bold mb-0">Edit Digital Product</h6>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-left">
                        <div class="form-group">
                            <label class="dp-label">Title *</label>
                            <input type="text" name="name" id="editName" class="dp-input" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="dp-label">Price in Coins *</label>
                                <input type="number" name="coin_price" id="editCoins" class="dp-input" min="0" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="dp-label">Status</label>
                                <select name="is_active" id="editActive" class="dp-input">
                                    <option value="1">Published</option>
                                    <option value="0">Unpublished</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label class="dp-label">Description</label>
                            <textarea name="description" id="editDesc" rows="2" class="dp-input"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="dp-add-btn py-2">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var typeCards = document.querySelectorAll('#dpTypeGrid .dp-type-card');
            var hiddenType = document.getElementById('dpSelectedType');
            var fileWrap = document.getElementById('dpFileFieldWrap');
            var fileLabel = document.getElementById('dpFileFieldLabel');
            var urlWrap = document.getElementById('dpUrlFieldWrap');
            var urlLabel = document.getElementById('dpUrlFieldLabel');
            var textWrap = document.getElementById('dpTextFieldWrap');
            var stockWrap = document.getElementById('dpStockFieldWrap');

            function syncTypeFields(ptype) {
                if (!hiddenType) return;
                hiddenType.value = ptype;
                typeCards.forEach(function (c) {
                    c.classList.toggle('selected', c.getAttribute('data-ptype') === ptype);
                });

                if (fileWrap) fileWrap.classList.toggle('d-none', !['document', 'video', 'image'].includes(ptype));
                if (urlWrap) urlWrap.classList.toggle('d-none', !['video', 'link'].includes(ptype));
                if (textWrap) textWrap.classList.toggle('d-none', ptype !== 'text');
                if (stockWrap) stockWrap.classList.toggle('d-none', ptype !== 'physical_goods');

                if (fileLabel) {
                    if (ptype === 'video') fileLabel.textContent = 'Upload Video File (optional if URL provided)';
                    else if (ptype === 'image') fileLabel.textContent = 'Upload Artwork / Wallpaper / Cheat Sheet Image *';
                    else fileLabel.textContent = 'Upload Document / PDF File *';
                }
                if (urlLabel) {
                    urlLabel.textContent = ptype === 'video' ? 'Video URL (YouTube / Vimeo / Drive — optional if uploading video)' : 'Protected Link / Drive / Community URL *';
                }
            }

            if (hiddenType) {
                syncTypeFields(hiddenType.value || 'document');
                typeCards.forEach(function (card) {
                    card.addEventListener('click', function () {
                        syncTypeFields(card.getAttribute('data-ptype'));
                    });
                });
            }

            document.querySelectorAll('.dp-edit-trigger').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var id = btn.getAttribute('data-id');
                    var form = document.getElementById('dpEditForm');
                    form.action = "{{ url('/store') }}/" + id;
                    document.getElementById('editName').value = btn.getAttribute('data-name') || '';
                    document.getElementById('editCoins').value = btn.getAttribute('data-coins') || 0;
                    document.getElementById('editActive').value = btn.getAttribute('data-active') || '1';
                    document.getElementById('editDesc').value = btn.getAttribute('data-desc') || '';
                    if (window.jQuery) {
                        window.jQuery('#dpEditModal').modal('show');
                    }
                });
            });
        });
    </script>

@else
    {{-- ================================================================
         COMPLETE STOREFRONT (ALL 6 PRODUCT TYPES + COIN UNLOCK)
         ================================================================ --}}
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
                    <h2 class="font-weight-bold text-white mb-1" style="font-size: 1.5rem; font-family: var(--font-sans);">
                        AL-TAQWA Complete Store
                    </h2>
                    <p class="mb-0" style="color: #D1E7DD; font-size: 0.88rem;">
                        Explore PDFs, videos, art, study packs, resources &amp; exclusive merchandise with your Taqwa Coins.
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
                        <a href="{{ route('storefront.store', ['tab' => 'manage']) }}" class="btn btn-light btn-sm font-weight-bold px-3" style="border-radius: 9px;">
                            <i class="fas fa-cog mr-1"></i> Manage Products
                        </a>
                        <a href="{{ route('storefront.store', ['tab' => 'create']) }}" class="btn btn-warning btn-sm font-weight-bold px-3" style="border-radius: 9px; color: #052E22; background: #D4AF37; border-color: #D4AF37;">
                            + Add Digital Product
                        </a>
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

        {{-- Product Type Filter Chips --}}
        @php
            $filterTypes = ['all' => 'All Products'] + \App\Models\DigitalProduct::PRODUCT_TYPES;
        @endphp
        <div class="store-type-filter-bar">
            @foreach($filterTypes as $tKey => $tLabel)
                <a href="{{ route('storefront.store', array_filter(['tab' => $activeTab ?? 'all', 'type' => $tKey === 'all' ? null : $tKey, 'search' => $search ?? '', 'sort' => $sortBy ?? ''])) }}"
                   class="store-type-chip {{ ($typeFilter ?? 'all') === $tKey ? 'active' : '' }}">
                    {{ $tLabel }}
                </a>
            @endforeach
        </div>

        {{-- Tabs + Search + Sort --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 12px;">
            @auth
                <div class="st-mode-pills">
                    <a href="{{ route('storefront.store', array_filter(['tab' => 'all', 'type' => ($typeFilter ?? 'all') !== 'all' ? $typeFilter : null, 'search' => $search ?? '', 'sort' => $sortBy ?? ''])) }}"
                       class="st-mode-pill {{ ($activeTab ?? 'all') === 'all' ? 'active' : '' }}">
                        All Products ({{ isset($products) ? $products->count() : 0 }})
                    </a>
                    <a href="{{ route('storefront.store', array_filter(['tab' => 'unlocked', 'type' => ($typeFilter ?? 'all') !== 'all' ? $typeFilter : null, 'search' => $search ?? '', 'sort' => $sortBy ?? ''])) }}"
                       class="st-mode-pill {{ ($activeTab ?? 'all') === 'unlocked' ? 'active' : '' }}">
                        My Unlocked ({{ isset($unlockedProducts) ? $unlockedProducts->count() : 0 }})
                    </a>
                </div>
            @else
                <h5 class="font-weight-bold mb-0" style="color: #063D2E; font-family: var(--font-sans);">Browse All Products</h5>
            @endauth

            <form method="GET" action="{{ route('storefront.store') }}" class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <input type="hidden" name="tab" value="{{ $activeTab ?? 'all' }}">
                @if(($typeFilter ?? 'all') !== 'all')
                    <input type="hidden" name="type" value="{{ $typeFilter }}">
                @endif
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Search products..." style="border-radius: 8px; padding: 8px 12px; border: 1.5px solid #D1D5DB; min-width: 190px; height: auto;">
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
                        $ptype = $product->product_type ?: 'document';
                    @endphp
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div class="store-pdf-card">
                            <div class="store-pdf-cover">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div style="font-size: 2.3rem;">
                                        @if($ptype === 'video')
                                            <i class="fas fa-play-circle"></i>
                                        @elseif($ptype === 'image')
                                            <i class="far fa-image"></i>
                                        @elseif($ptype === 'physical_goods')
                                            <i class="fas fa-box-open"></i>
                                        @elseif($ptype === 'text')
                                            <i class="far fa-file-alt"></i>
                                        @elseif($ptype === 'link')
                                            <i class="fas fa-link"></i>
                                        @else
                                            <i class="fas fa-file-pdf"></i>
                                        @endif
                                    </div>
                                @endif
                                <span class="store-cat-chip">{{ $product->category ?: 'Digital Product' }}</span>
                                <span class="store-size-chip">{{ str_replace('_', ' ', $ptype) }}</span>
                            </div>

                            <div class="store-card-body">
                                <div>
                                    @if($product->product_label)
                                        <span class="store-label-ribbon">{{ $product->product_label }}</span>
                                    @endif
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
                                                <span class="badge badge-success px-2 py-1">FREE</span>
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
                                                @if($ptype === 'text')
                                                    <button type="button"
                                                            class="btn btn-sm btn-success font-weight-bold px-2 st-view-text-btn"
                                                            data-title="{{ $product->name }}"
                                                            data-content="{{ $product->text_content }}"
                                                            style="border-radius: 8px; background: #0B6B46;">
                                                        Read Content
                                                    </button>
                                                @elseif($ptype === 'link' && $product->external_url)
                                                    <a href="{{ $product->external_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-success font-weight-bold px-2" style="border-radius: 8px; background: #0B6B46;">
                                                        Open Link ↗
                                                    </a>
                                                @elseif($ptype === 'physical_goods')
                                                    <span class="badge badge-success px-2 py-1">Order Placed ✓</span>
                                                @elseif($ptype === 'video' && $product->external_url && !$product->file_path)
                                                    <a href="{{ $product->external_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-success font-weight-bold px-2" style="border-radius: 8px; background: #0B6B46;">
                                                        Watch Video ↗
                                                    </a>
                                                @else
                                                    <div class="d-flex align-items-center" style="gap: 5px;">
                                                        <a href="{{ route('storefront.store.download', $product->id) }}" target="_blank" class="btn btn-sm btn-success font-weight-bold px-2" style="border-radius: 8px; background: #0B6B46; border-color: #0B6B46;">
                                                            Open
                                                        </a>
                                                        <a href="{{ route('storefront.store.download', [$product->id, 'dl' => 1]) }}" class="btn btn-sm btn-outline-success px-2" style="border-radius: 8px;" title="Download">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            @elseif($coinsBal >= $coinCost)
                                                @if($ptype === 'physical_goods')
                                                    <button type="button"
                                                            class="btn btn-sm font-weight-bold text-white px-3 st-buy-physical-btn"
                                                            data-action="{{ route('storefront.store.buy', $product->id) }}"
                                                            data-name="{{ $product->name }}"
                                                            data-coins="{{ $coinCost }}"
                                                            style="background: #063D2E; border-radius: 8px;">
                                                        Order ({{ $coinCost }} Coins)
                                                    </button>
                                                @else
                                                    <form action="{{ route('storefront.store.buy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Spend {{ $coinCost }} Coins to unlock {{ addslashes($product->name) }}?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm font-weight-bold text-white px-3" style="background: #063D2E; border-radius: 8px;">
                                                            Unlock
                                                        </button>
                                                    </form>
                                                @endif
                                            @else
                                                <a href="{{ route('storefront.zikr_durood') }}" class="btn btn-sm btn-outline-warning text-dark font-weight-bold px-2" style="border-radius: 8px; font-size: 0.76rem;" title="Earn Coins via Tasbeeh & Durood">
                                                    Need {{ $coinCost - $coinsBal }} more
                                                </a>
                                            @endif
                                        @endguest
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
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
                    {{ ($activeTab ?? 'all') === 'unlocked' ? 'No Unlocked Products Yet' : 'No Product' }}
                </h4>
                <p class="text-muted mb-3" style="font-size: 14.5px;">
                    @if(($activeTab ?? 'all') === 'unlocked')
                        Unlock any product in All Products using your Taqwa Coins to access it anytime.
                    @else
                        There is no product to show you right now.
                    @endif
                </p>
            </div>
        @endif
    </div>

    {{-- Protected Text Content Modal --}}
    <div class="modal fade" id="stTextContentModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
                <div class="modal-header" style="background: #063D2E; color: #FFFFFF;">
                    <h6 class="modal-title font-weight-bold mb-0" id="stTextModalTitle">Protected Content</h6>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="stTextModalBody" style="white-space: pre-line; font-size: 0.95rem; line-height: 1.6;"></div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Physical Goods Delivery Address Modal --}}
    <div class="modal fade" id="stPhysicalOrderModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
                <form id="stPhysicalOrderForm" method="POST" action="">
                    @csrf
                    <div class="modal-header" style="background: #063D2E; color: #FFFFFF;">
                        <h6 class="modal-title font-weight-bold mb-0" id="stPhysicalModalTitle">Claim Physical Item</h6>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-left">
                        <p class="small text-muted" id="stPhysicalCoinSummary"></p>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Delivery Address &amp; Phone *</label>
                            <textarea name="shipping_details" rows="3" class="form-control" placeholder="Full Name, Address, City, PIN & Phone..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn font-weight-bold text-white" style="background: #063D2E;">Confirm Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.st-view-text-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('stTextModalTitle').textContent = btn.getAttribute('data-title') || 'Content';
                    document.getElementById('stTextModalBody').textContent = btn.getAttribute('data-content') || '';
                    if (window.jQuery) window.jQuery('#stTextContentModal').modal('show');
                });
            });

            document.querySelectorAll('.st-buy-physical-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('stPhysicalOrderForm').action = btn.getAttribute('data-action');
                    document.getElementById('stPhysicalModalTitle').textContent = 'Order: ' + (btn.getAttribute('data-name') || 'Item');
                    document.getElementById('stPhysicalCoinSummary').textContent = 'Confirm spending ' + (btn.getAttribute('data-coins') || 0) + ' Coins for this physical item.';
                    if (window.jQuery) window.jQuery('#stPhysicalOrderModal').modal('show');
                });
            });
        });
    </script>
@endif

@endsection
