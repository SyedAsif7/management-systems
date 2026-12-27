@extends('layouts.storefront')

@section('title', 'Explore Our Courses — AL-TAQWA Institute of Islamic Studies')

@section('styles')
<style>
    :root {
        --cx-emerald-deep: #042a20;
        --cx-emerald: #063D2E;
        --cx-accent: #0b5a3f;
        --cx-accent-2: #0f6e4c;
        --cx-tint: #eaf4ef;
        --cx-gold: #c9a24b;
        --cx-gold-soft: #f6ecd0;
        --cx-gold-ink: #7a5a10;
        --cx-bg: #f6f5f0;
        --cx-card: #fcfbf7;
        --cx-border: #e6e8e2;
    }

    body {
        background-color: var(--cx-bg);
    }

    .courses-hero {
        background: linear-gradient(135deg, #042a20 0%, #063D2E 58%, #0b5a3f 100%);
        border-bottom: 3px solid var(--cx-gold);
        color: #FFFFFF;
        padding: 30px 0 34px;
        position: relative;
        overflow: hidden;
    }

    .courses-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(201, 162, 75, 0.14) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .courses-hero-inner {
        position: relative;
        z-index: 1;
    }

    .courses-breadcrumb {
        font-size: 13px;
        color: #d0e5db;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .courses-breadcrumb a {
        color: #f6ecd0;
        font-weight: 600;
        text-decoration: none;
    }

    .courses-hero h1 {
        font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 6px;
    }

    .courses-hero-sub {
        color: #d7e8df;
        font-size: 0.95rem;
        margin-bottom: 0;
        max-width: 660px;
    }

    .dept-shortcut-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(246, 236, 208, 0.15);
        border: 1px solid rgba(201, 162, 75, 0.65);
        color: #f6ecd0 !important;
        padding: 9px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .dept-shortcut-btn:hover {
        background: var(--cx-gold);
        color: var(--cx-emerald-deep) !important;
    }

    /* Filter Widget Panel */
    .filter-shell {
        background: var(--cx-card);
        border: 1px solid var(--cx-border);
        border-top: 3px solid var(--cx-gold);
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 8px 28px rgba(4, 42, 32, 0.06);
        margin-bottom: 24px;
    }

    .filter-shell-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-shell-title {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-shell-title h2 {
        font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--cx-emerald-deep);
        margin: 0;
    }

    .results-count-pill {
        display: inline-flex;
        align-items: center;
        background: var(--cx-tint);
        color: var(--cx-accent);
        font-size: 12px;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 999px;
    }

    .filter-collapse-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #FFFFFF;
        border: 1px solid var(--cx-border);
        color: var(--cx-emerald-deep);
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .filter-collapse-btn:hover {
        border-color: var(--cx-gold);
        background: var(--cx-gold-soft);
        color: var(--cx-gold-ink);
    }

    .filter-controls-body {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--cx-border);
    }

    .filter-controls-body.is-collapsed {
        display: none;
    }

    .filter-grid-3 {
        display: grid;
        grid-template-columns: 1.15fr 1fr 1fr;
        gap: 14px;
        align-items: start;
    }

    @media (max-width: 991.98px) {
        .filter-grid-3 {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }

    .filter-field-label {
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--cx-accent);
        margin-bottom: 6px;
    }

    /* Search Input */
    .search-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-input-icon {
        position: absolute;
        left: 13px;
        color: var(--cx-accent);
        font-size: 13.5px;
        pointer-events: none;
    }

    .cx-search-input {
        width: 100%;
        height: 44px;
        background: #FFFFFF;
        border: 1.5px solid var(--cx-border);
        border-radius: 10px;
        padding: 8px 38px 8px 38px;
        font-size: 13.5px;
        color: var(--cx-emerald-deep);
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .cx-search-input:focus {
        border-color: var(--cx-accent);
        box-shadow: 0 0 0 3px rgba(11, 90, 63, 0.12);
    }

    .search-clear-btn {
        position: absolute;
        right: 10px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background: var(--cx-tint);
        color: var(--cx-emerald-deep);
        font-size: 13px;
        font-weight: 700;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .search-clear-btn.visible {
        display: inline-flex;
    }

    /* Custom Pill-Grid Dropdown */
    .pill-dropdown {
        position: relative;
    }

    .pill-dropdown-trigger {
        width: 100%;
        min-height: 44px;
        background: #FFFFFF;
        border: 1.5px solid var(--cx-border);
        border-radius: 10px;
        padding: 8px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--cx-emerald-deep);
        cursor: pointer;
        text-align: left;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .pill-dropdown-trigger:hover,
    .pill-dropdown.open .pill-dropdown-trigger {
        border-color: var(--cx-accent);
        box-shadow: 0 0 0 3px rgba(11, 90, 63, 0.1);
    }

    .pill-dropdown-trigger.has-value {
        background: var(--cx-tint);
        border-color: var(--cx-accent);
        color: var(--cx-emerald-deep);
    }

    .pill-dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        min-width: 310px;
        background: #FFFFFF;
        border: 1.5px solid var(--cx-border);
        border-top: 3px solid var(--cx-gold);
        border-radius: 14px;
        padding: 14px;
        box-shadow: 0 18px 40px rgba(4, 42, 32, 0.16);
        z-index: 40;
    }

    @media (max-width: 575.98px) {
        .pill-dropdown-menu {
            min-width: 0;
            width: 100%;
        }
    }

    .pill-dropdown.open .pill-dropdown-menu {
        display: block;
    }

    .pill-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .filter-pill-opt {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 999px;
        border: 1px solid var(--cx-border);
        background: var(--cx-card);
        color: var(--cx-emerald-deep);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
        text-align: left;
    }

    .filter-pill-opt:hover {
        border-color: var(--cx-accent);
        background: var(--cx-tint);
    }

    .filter-pill-opt.active {
        background: var(--cx-emerald);
        border-color: var(--cx-emerald);
        color: #FFFFFF;
    }

    .pill-coming-tag {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 999px;
        background: var(--cx-gold-soft);
        color: var(--cx-gold-ink);
        border: 1px solid var(--cx-gold);
    }

    .pill-group-label {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--cx-gold-ink);
        margin: 12px 0 7px;
        padding-top: 10px;
        border-top: 1px dashed var(--cx-border);
    }

    /* Quick Category Chips & Reset Bar */
    .filter-footer-bar {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed var(--cx-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cat-chip-btn {
        display: inline-flex;
        align-items: center;
        padding: 5px 13px;
        border-radius: 999px;
        border: 1px solid var(--cx-border);
        background: #FFFFFF;
        color: #2d433a;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .cat-chip-btn:hover {
        border-color: var(--cx-accent);
        color: var(--cx-accent);
    }

    .cat-chip-btn.active {
        background: var(--cx-emerald);
        border-color: var(--cx-emerald);
        color: #FFFFFF;
    }

    .reset-filters-btn {
        background: var(--cx-gold-soft);
        color: var(--cx-gold-ink);
        border: 1px solid var(--cx-gold);
        border-radius: 999px;
        padding: 5px 13px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .reset-filters-btn:hover {
        background: var(--cx-gold);
        color: var(--cx-emerald-deep);
    }

    .course-grid-item .unified-course-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(4, 42, 32, 0.1) !important;
        border-color: var(--cx-gold) !important;
    }
</style>
@endsection

@section('content')
@php
    $totalCourses = count($courses);
    $initialVisibleCount = count($initialMatchIds ?? []);
    $hasInitialFilter = ($activeDepartment !== '' || $activeType !== '' || $activeSearch !== '' || $categoryCode !== '');

    $activeDeptLabel = 'All Departments';
    foreach ($departments as $d) {
        if ($d['slug'] === $activeDepartment) {
            $activeDeptLabel = $d['name'];
            break;
        }
    }

    $allTypeLabels = [];
    foreach ($programTypes['primary'] as $pt) {
        $allTypeLabels[$pt['slug']] = $pt['label'];
    }
    foreach ($programTypes['specialized'] as $pt) {
        $allTypeLabels[$pt['slug']] = $pt['label'];
    }
    $activeTypeLabel = $allTypeLabels[$activeType] ?? 'All Program Types';
@endphp

<!-- Unified Emerald & Gold Hero -->
<section class="courses-hero">
    <div class="container courses-hero-inner">
        <div class="courses-breadcrumb">
            <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
            <span>/</span>
            <span class="text-white font-weight-bold">Explore Our Courses</span>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center" style="gap: 16px;">
            <div>
                <h1>Explore Our Courses</h1>
                <p class="courses-hero-sub">
                    Select an authentic Islamic pathway by department, program format, or keyword to begin live learning with certified scholars.
                </p>
            </div>
            <div>
                <a href="{{ route('storefront.departments') }}" class="dept-shortcut-btn">
                    <i class="fas fa-layer-group"></i>
                    <span>Browse 7 Academic Departments &rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4" style="min-height: 70vh;">
    <!-- Collapsible "Find Your Course" Filter Widget -->
    <section class="filter-shell" aria-label="Course Filter">
        <div class="filter-shell-head">
            <div class="filter-shell-title">
                <h2>Find Your Course</h2>
                <span class="results-count-pill" id="visibleCourseCountBadge">
                    Showing {{ $initialVisibleCount }} of {{ $totalCourses }} courses
                </span>
            </div>

            <button type="button"
                    class="filter-collapse-btn"
                    id="toggleFilterPanelBtn"
                    aria-expanded="true"
                    aria-controls="findCourseBody">
                <i class="fas fa-sliders-h"></i>
                <span id="toggleFilterLabel">Hide Filters</span>
            </button>
        </div>

        <div class="filter-controls-body" id="findCourseBody">
            <div class="filter-grid-3">
                <!-- 1. Search Input (#q + clear button) -->
                <div>
                    <label for="q" class="filter-field-label">Search Courses</label>
                    <div class="search-input-wrap">
                        <i class="fas fa-search search-input-icon" aria-hidden="true"></i>
                        <input type="text"
                               id="q"
                               name="q"
                               class="cx-search-input"
                               placeholder="Search Tafseer, Tajweed, Arabic..."
                               value="{{ $activeSearch }}"
                               autocomplete="off">
                        <button type="button"
                                id="clearQBtn"
                                class="search-clear-btn {{ $activeSearch !== '' ? 'visible' : '' }}"
                                aria-label="Clear search"
                                title="Clear search">&times;</button>
                    </div>
                </div>

                <!-- 2. Browse by Department Pill-Grid Dropdown -->
                <div class="pill-dropdown" id="deptDropdown">
                    <span class="filter-field-label">Browse by Department</span>
                    <button type="button"
                            class="pill-dropdown-trigger {{ $activeDepartment !== '' ? 'has-value' : '' }}"
                            id="deptDropdownBtn"
                            aria-haspopup="true"
                            aria-expanded="false">
                        <span id="deptTriggerLabel" class="text-truncate">{{ $activeDeptLabel }}</span>
                        <i class="fas fa-chevron-down small" style="color: #0b5a3f;"></i>
                    </button>

                    <div class="pill-dropdown-menu" id="deptDropdownPanel" role="menu">
                        <div class="pill-grid">
                            <button type="button"
                                    class="filter-pill-opt {{ $activeDepartment === '' ? 'active' : '' }}"
                                    data-dept-opt="">
                                All Departments
                            </button>
                            @foreach($departments as $dept)
                                <button type="button"
                                        class="filter-pill-opt {{ $activeDepartment === $dept['slug'] ? 'active' : '' }}"
                                        data-dept-opt="{{ $dept['slug'] }}"
                                        data-dept-name="{{ $dept['name'] }}">
                                    <span>{{ $dept['number'] }}. {{ $dept['short_name'] }}</span>
                                    @if(!empty($dept['coming_soon']))
                                        <span class="pill-coming-tag">Coming soon</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 3. Program Type Pill-Grid Dropdown -->
                <div class="pill-dropdown" id="typeDropdown">
                    <span class="filter-field-label">Program Type</span>
                    <button type="button"
                            class="pill-dropdown-trigger {{ $activeType !== '' ? 'has-value' : '' }}"
                            id="typeDropdownBtn"
                            aria-haspopup="true"
                            aria-expanded="false">
                        <span id="typeTriggerLabel" class="text-truncate">{{ $activeTypeLabel }}</span>
                        <i class="fas fa-chevron-down small" style="color: #0b5a3f;"></i>
                    </button>

                    <div class="pill-dropdown-menu" id="typeDropdownPanel" role="menu">
                        <div class="pill-grid">
                            <button type="button"
                                    class="filter-pill-opt {{ $activeType === '' ? 'active' : '' }}"
                                    data-type-opt=""
                                    data-type-label="All Program Types">
                                All Program Types
                            </button>
                            @foreach($programTypes['primary'] as $pt)
                                <button type="button"
                                        class="filter-pill-opt {{ $activeType === $pt['slug'] ? 'active' : '' }}"
                                        data-type-opt="{{ $pt['slug'] }}"
                                        data-type-label="{{ $pt['label'] }}">
                                    {{ $pt['label'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="pill-group-label">Specialized</div>
                        <div class="pill-grid">
                            @foreach($programTypes['specialized'] as $pt)
                                <button type="button"
                                        class="filter-pill-opt {{ $activeType === $pt['slug'] ? 'active' : '' }}"
                                        data-type-opt="{{ $pt['slug'] }}"
                                        data-type-label="{{ $pt['label'] }}">
                                    {{ $pt['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Quick Chips & Reset Bar -->
            <div class="filter-footer-bar">
                <div class="d-flex flex-wrap align-items-center" style="gap: 7px;">
                    <span class="small font-weight-bold mr-1" style="color: #5F7369;">Pathways:</span>
                    <button type="button"
                            class="cat-chip-btn {{ empty($categoryCode) ? 'active' : '' }}"
                            data-cat-opt="">
                        All ({{ $totalCourses }})
                    </button>
                    @foreach($categories as $cat)
                        <button type="button"
                                class="cat-chip-btn {{ strtoupper((string) $categoryCode) === strtoupper((string) $cat->code) ? 'active' : '' }}"
                                data-cat-opt="{{ $cat->code }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>

                <button type="button"
                        id="resetCourseFiltersBtn"
                        class="reset-filters-btn {{ $hasInitialFilter ? '' : 'd-none' }}">
                    <i class="fas fa-undo-alt mr-1"></i> Reset All Filters
                </button>
            </div>
        </div>
    </section>

    <!-- Courses Grid -->
    <div class="row" id="coursesGridContainer">
        @forelse($courses as $course)
            @php
                $meta = $courseFilterMeta[$course->id] ?? ['departments' => [], 'program_types' => []];
                $catUpper = $course->category ? strtoupper((string) $course->category->code) : '';
                $isInitialMatch = in_array($course->id, $initialMatchIds ?? [], true);
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4 course-grid-item {{ $isInitialMatch ? 'd-flex' : 'd-none' }}"
                 data-title="{{ strtolower($course->name . ' ' . ($course->subtitle ?? '') . ' ' . ($course->overview ?? '')) }}"
                 data-departments="{{ implode(',', $meta['departments']) }}"
                 data-types="{{ implode(',', $meta['program_types']) }}"
                 data-category="{{ $catUpper }}">
                @include('partials.course_card', ['course' => $course, 'userEnrolledCourseIds' => $userEnrolledCourseIds ?? []])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="font-weight-bold text-muted">No courses published yet</h4>
                <p class="text-muted small">Please check back soon or explore our 7 Academic Departments.</p>
                <a href="{{ route('storefront.departments') }}" class="btn btn-green font-weight-bold mt-2" style="border-radius: 999px;">View Academic Departments</a>
            </div>
        @endforelse
    </div>

    <!-- Hadith Coming Soon / Empty Filter State -->
    <div id="hadithComingSoonState" class="text-center py-5 {{ ($activeDepartment === 'hadith' && $initialVisibleCount === 0 && $totalCourses > 0) ? '' : 'd-none' }}"
         style="background: #fcfbf7; border: 1.5px solid #c9a24b; border-radius: 16px; padding: 36px 20px;">
        <span style="display: inline-block; background: #f6ecd0; color: #7a5a10; border: 1px solid #c9a24b; padding: 4px 14px; border-radius: 999px; font-size: 12px; font-weight: 800; margin-bottom: 12px;">
            COMING SOON
        </span>
        <h4 style="font-family: var(--font-serif); color: #042a20; font-weight: 700;">Department of Hadith &amp; Sunnah Studies</h4>
        <p class="text-muted small mx-auto" style="max-width: 540px;">
            Dedicated cohorts for Forty Hadith (Arbaeen Nawawi), Riyad-us-Saliheen, and Sahih Bukhari &amp; Muslim are preparing to launch. Preview all 8 planned programs in the Departments directory.
        </p>
        <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
            <a href="{{ route('storefront.departments') }}#dept-2" class="btn btn-gold font-weight-bold px-4" style="border-radius: 999px;">
                Preview 8 Hadith Programs &rarr;
            </a>
            <button type="button" onclick="resetCourseFilters()" class="btn btn-outline-success font-weight-bold px-4" style="border-radius: 999px;">
                Show All Courses
            </button>
        </div>
    </div>

    <!-- Generic No Results State -->
    <div id="noSearchCourses" class="text-center py-5 {{ ($activeDepartment !== 'hadith' && $initialVisibleCount === 0 && $totalCourses > 0) ? '' : 'd-none' }}"
         style="background: #fcfbf7; border: 1px solid #e6e8e2; border-radius: 16px;">
        <i class="fas fa-search fa-2x mb-3" style="color: #0b5a3f; opacity: 0.65;"></i>
        <h5 class="font-weight-bold" style="color: #042a20;">No courses match your selected filters</h5>
        <p class="text-muted small">Try clearing one of the filters or typing a broader keyword (e.g. Tafseer, Tajweed, Arabic, Seerat).</p>
        <button type="button" onclick="resetCourseFilters()" class="btn btn-sm font-weight-bold px-4" style="background: #063D2E; color: #fff; border-radius: 999px;">
            Reset All Filters
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function() {
        const filterState = {
            q: @json($activeSearch),
            department: @json($activeDepartment),
            type: @json($activeType),
            category: @json(strtoupper((string) $categoryCode)),
        };

        const qInput = document.getElementById('q');
        const clearQBtn = document.getElementById('clearQBtn');
        const deptDropdown = document.getElementById('deptDropdown');
        const deptBtn = document.getElementById('deptDropdownBtn');
        const deptLabel = document.getElementById('deptTriggerLabel');
        const typeDropdown = document.getElementById('typeDropdown');
        const typeBtn = document.getElementById('typeDropdownBtn');
        const typeLabel = document.getElementById('typeTriggerLabel');
        const resetBtn = document.getElementById('resetCourseFiltersBtn');
        const countBadge = document.getElementById('visibleCourseCountBadge');
        const noSearch = document.getElementById('noSearchCourses');
        const hadithState = document.getElementById('hadithComingSoonState');
        const items = document.querySelectorAll('.course-grid-item');
        const totalItems = items.length;

        // Collapsible panel toggle
        const togglePanelBtn = document.getElementById('toggleFilterPanelBtn');
        const toggleFilterLabel = document.getElementById('toggleFilterLabel');
        const findCourseBody = document.getElementById('findCourseBody');
        if (togglePanelBtn && findCourseBody) {
            togglePanelBtn.addEventListener('click', function() {
                const collapsed = findCourseBody.classList.toggle('is-collapsed');
                togglePanelBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                if (toggleFilterLabel) {
                    toggleFilterLabel.textContent = collapsed ? 'Show Filters' : 'Hide Filters';
                }
            });
        }

        function closeAllDropdowns() {
            [deptDropdown, typeDropdown].forEach(dd => {
                if (dd) {
                    dd.classList.remove('open');
                    const btn = dd.querySelector('.pill-dropdown-trigger');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        function wireDropdown(dd, btn) {
            if (!dd || !btn) return;
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const willOpen = !dd.classList.contains('open');
                closeAllDropdowns();
                if (willOpen) {
                    dd.classList.add('open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        }

        wireDropdown(deptDropdown, deptBtn);
        wireDropdown(typeDropdown, typeBtn);

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.pill-dropdown')) {
                closeAllDropdowns();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        function dispatchCourseFilter() {
            const detail = {
                q: filterState.q,
                department: filterState.department,
                type: filterState.type,
                category: filterState.category,
            };
            document.dispatchEvent(new CustomEvent('coursefilter', { detail }));
        }

        function syncUrlParams() {
            if (!window.history || !window.history.replaceState) return;
            const params = new URLSearchParams();
            if (filterState.q) params.set('search', filterState.q);
            if (filterState.department) params.set('department', filterState.department);
            if (filterState.type) params.set('type', filterState.type);
            if (filterState.category) params.set('category', filterState.category);
            const qs = params.toString();
            window.history.replaceState(null, '', window.location.pathname + (qs ? '?' + qs : ''));
        }

        // Core coursefilter listener
        document.addEventListener('coursefilter', function(ev) {
            const d = ev.detail || filterState;
            const term = (d.q || '').trim().toLowerCase();
            const dept = d.department || '';
            const ptype = d.type || '';
            const cat = (d.category || '').toUpperCase();

            let visibleCount = 0;

            items.forEach(item => {
                const title = item.getAttribute('data-title') || '';
                const depts = (item.getAttribute('data-departments') || '').split(',').filter(Boolean);
                const types = (item.getAttribute('data-types') || '').split(',').filter(Boolean);
                const itemCat = (item.getAttribute('data-category') || '').toUpperCase();

                const matchesSearch = !term || title.includes(term);
                const matchesDept = !dept || depts.includes(dept);
                const matchesType = !ptype || types.includes(ptype);
                const matchesCat = !cat || itemCat === cat;

                const visible = matchesSearch && matchesDept && matchesType && matchesCat;
                item.classList.toggle('d-none', !visible);
                item.classList.toggle('d-flex', visible);
                if (visible) visibleCount++;
            });

            if (countBadge) {
                countBadge.textContent = 'Showing ' + visibleCount + ' of ' + totalItems + ' courses';
            }

            if (clearQBtn) {
                clearQBtn.classList.toggle('visible', term.length > 0);
            }

            const anyActive = Boolean(term || dept || ptype || cat);
            if (resetBtn) {
                resetBtn.classList.toggle('d-none', !anyActive);
            }

            if (hadithState && noSearch) {
                const showHadith = (totalItems > 0 && visibleCount === 0 && dept === 'hadith' && !term && !ptype);
                hadithState.classList.toggle('d-none', !showHadith);
                noSearch.classList.toggle('d-none', !(totalItems > 0 && visibleCount === 0 && !showHadith));
            }

            syncUrlParams();
        });

        // Search input + Clear button
        if (qInput) {
            qInput.addEventListener('input', function() {
                filterState.q = this.value;
                dispatchCourseFilter();
            });
        }
        if (clearQBtn) {
            clearQBtn.addEventListener('click', function() {
                if (qInput) {
                    qInput.value = '';
                    qInput.focus();
                }
                filterState.q = '';
                dispatchCourseFilter();
            });
        }

        // Department pill selection
        document.querySelectorAll('[data-dept-opt]').forEach(btn => {
            btn.addEventListener('click', function() {
                const val = this.getAttribute('data-dept-opt') || '';
                const name = this.getAttribute('data-dept-name') || 'All Departments';
                filterState.department = val;

                document.querySelectorAll('[data-dept-opt]').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                if (deptLabel) deptLabel.textContent = val ? name : 'All Departments';
                if (deptBtn) deptBtn.classList.toggle('has-value', Boolean(val));

                closeAllDropdowns();
                dispatchCourseFilter();
            });
        });

        // Program Type pill selection
        document.querySelectorAll('[data-type-opt]').forEach(btn => {
            btn.addEventListener('click', function() {
                const val = this.getAttribute('data-type-opt') || '';
                const label = this.getAttribute('data-type-label') || 'All Program Types';
                filterState.type = val;

                document.querySelectorAll('[data-type-opt]').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                if (typeLabel) typeLabel.textContent = label;
                if (typeBtn) typeBtn.classList.toggle('has-value', Boolean(val));

                closeAllDropdowns();
                dispatchCourseFilter();
            });
        });

        // Quick Pathway Category chips
        document.querySelectorAll('[data-cat-opt]').forEach(btn => {
            btn.addEventListener('click', function() {
                const catVal = (this.getAttribute('data-cat-opt') || '').toUpperCase();
                filterState.category = catVal;

                document.querySelectorAll('[data-cat-opt]').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                dispatchCourseFilter();
            });
        });

        // Global reset helper
        window.resetCourseFilters = function() {
            filterState.q = '';
            filterState.department = '';
            filterState.type = '';
            filterState.category = '';

            if (qInput) qInput.value = '';
            document.querySelectorAll('[data-dept-opt]').forEach(b => b.classList.toggle('active', b.getAttribute('data-dept-opt') === ''));
            document.querySelectorAll('[data-type-opt]').forEach(b => b.classList.toggle('active', b.getAttribute('data-type-opt') === ''));
            document.querySelectorAll('[data-cat-opt]').forEach(b => b.classList.toggle('active', b.getAttribute('data-cat-opt') === ''));

            if (deptLabel) deptLabel.textContent = 'All Departments';
            if (deptBtn) deptBtn.classList.remove('has-value');
            if (typeLabel) typeLabel.textContent = 'All Program Types';
            if (typeBtn) typeBtn.classList.remove('has-value');

            dispatchCourseFilter();
        };

        if (resetBtn) {
            resetBtn.addEventListener('click', window.resetCourseFilters);
        }
    })();
</script>
@endsection
