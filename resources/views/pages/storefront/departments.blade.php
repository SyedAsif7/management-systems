@extends('layouts.storefront')

@section('title', 'Academic Departments — AL-TAQWA Institute of Islamic Studies')

@section('styles')
<style>
    :root {
        --dept-emerald-deep: #042a20;
        --dept-emerald: #063D2E;
        --dept-accent: #0b5a3f;
        --dept-accent-light: #0f6e4c;
        --dept-tint: #eaf4ef;
        --dept-gold: #c9a24b;
        --dept-gold-soft: #f6ecd0;
        --dept-gold-ink: #7a5a10;
        --dept-bg: #f6f5f0;
        --dept-card: #fcfbf7;
        --dept-border: #e6e8e2;
    }

    body {
        background-color: var(--dept-bg);
    }

    .dept-hero {
        background: linear-gradient(135deg, #042a20 0%, #063D2E 58%, #0b5a3f 100%);
        color: #FFFFFF;
        border-bottom: 3px solid var(--dept-gold);
        padding: 36px 0 38px;
        position: relative;
        overflow: hidden;
    }

    .dept-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(201, 162, 75, 0.14) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .dept-hero-inner {
        position: relative;
        z-index: 1;
    }

    .dept-breadcrumb {
        font-size: 13px;
        color: #cfe3d9;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .dept-breadcrumb a {
        color: #f6ecd0;
        font-weight: 600;
        text-decoration: none;
    }

    .dept-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(246, 236, 208, 0.14);
        border: 1px solid rgba(201, 162, 75, 0.55);
        color: #f6ecd0;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 5px 13px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .dept-hero h1 {
        font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
        font-size: clamp(1.75rem, 3.2vw, 2.55rem);
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 10px;
    }

    .dept-hero-sub {
        color: #d7e8df;
        font-size: 0.98rem;
        max-width: 720px;
        margin-bottom: 20px;
    }

    .dept-jump-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .dept-jump-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(201, 162, 75, 0.4);
        color: #FFFFFF !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .dept-jump-pill:hover,
    .dept-jump-pill.active {
        background: var(--dept-gold);
        border-color: var(--dept-gold);
        color: var(--dept-emerald-deep) !important;
    }

    .dept-jump-num {
        font-weight: 800;
        color: var(--dept-gold-soft);
    }

    .dept-jump-pill:hover .dept-jump-num,
    .dept-jump-pill.active .dept-jump-num {
        color: var(--dept-emerald-deep);
    }

    /* Department Cards Grid */
    .dept-section {
        padding: 40px 0 56px;
        background: var(--dept-bg);
    }

    .dept-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    @media (max-width: 991.98px) {
        .dept-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 639.98px) {
        .dept-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    .dept-card {
        background: var(--dept-card);
        border: 1px solid var(--dept-border);
        border-top: 4px solid var(--dept-emerald);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 16px rgba(4, 42, 32, 0.05);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-top-color 0.22s ease;
        scroll-margin-top: 90px;
    }

    .dept-card:hover,
    .dept-card.is-selected {
        transform: translateY(-4px);
        border-top-color: var(--dept-gold);
        box-shadow: 0 14px 32px rgba(4, 42, 32, 0.11);
        background: #FFFFFF;
    }

    .dept-card-head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 14px;
    }

    .dept-thumb {
        width: 72px;
        height: 72px;
        border-radius: 12px;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid var(--dept-gold-soft);
        background: var(--dept-tint);
    }

    .dept-num-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 4px;
    }

    .dept-num-badge {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: var(--dept-accent);
        background: var(--dept-tint);
        padding: 2px 8px;
        border-radius: 999px;
    }

    .dept-coming-badge {
        font-size: 11px;
        font-weight: 700;
        color: var(--dept-gold-ink);
        background: var(--dept-gold-soft);
        border: 1px solid var(--dept-gold);
        padding: 2px 9px;
        border-radius: 999px;
    }

    .dept-card-title {
        font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--dept-emerald-deep);
        line-height: 1.3;
        margin: 0;
    }

    .dept-card-desc {
        font-size: 13.5px;
        color: #465a51;
        line-height: 1.55;
        margin-bottom: 14px;
    }

    .dept-preview-list {
        list-style: none;
        padding: 0;
        margin: 0 0 16px;
        display: grid;
        gap: 6px;
    }

    .dept-preview-list li {
        font-size: 13px;
        color: #1f332a;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.4;
    }

    .dept-bullet-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--dept-gold);
        margin-top: 6px;
        flex-shrink: 0;
    }

    .dept-more-pill {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--dept-accent);
        background: var(--dept-tint);
        padding: 3px 10px;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    .dept-card-actions {
        border-top: 1px solid var(--dept-border);
        padding-top: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .dept-view-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--dept-accent) !important;
        background: var(--dept-tint);
        border: 1px solid rgba(11, 90, 63, 0.22);
        border-radius: 999px;
        padding: 7px 14px;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dept-view-btn:hover {
        background: var(--dept-emerald);
        color: #FFFFFF !important;
        border-color: var(--dept-emerald);
    }

    .dept-filter-link {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--dept-gold-ink) !important;
        text-decoration: none !important;
    }

    .dept-filter-link:hover {
        color: var(--dept-emerald-deep) !important;
        text-decoration: underline !important;
    }

    /* Expanded Department Curriculum Detail Showcase */
    .dept-detail-box {
        background: #FFFFFF;
        border: 1.5px solid var(--dept-border);
        border-top: 4px solid var(--dept-gold);
        border-radius: 18px;
        padding: 26px;
        margin-top: 34px;
        box-shadow: 0 10px 30px rgba(4, 42, 32, 0.08);
    }

    @media (max-width: 575.98px) {
        .dept-detail-box {
            padding: 18px 16px;
        }
    }

    .dept-program-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin: 18px 0 22px;
    }

    @media (max-width: 639.98px) {
        .dept-program-grid {
            grid-template-columns: 1fr;
        }
    }

    .dept-program-item {
        background: var(--dept-card);
        border: 1px solid var(--dept-border);
        border-radius: 10px;
        padding: 11px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--dept-emerald-deep);
    }

    .dept-program-index {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: var(--dept-tint);
        color: var(--dept-accent);
        font-size: 11.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
@php
    $activeDeptObj = null;
    foreach ($departments as $d) {
        if ($selectedSlug && $d['slug'] === $selectedSlug) {
            $activeDeptObj = $d;
            break;
        }
    }
    if (!$activeDeptObj) {
        $activeDeptObj = $departments[0];
    }
@endphp

<!-- Top Hero Banner -->
<section class="dept-hero">
    <div class="container dept-hero-inner">
        <div class="dept-breadcrumb">
            <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
            <span>/</span>
            <a href="{{ route('storefront.courses') }}">Courses</a>
            <span>/</span>
            <span class="text-white font-weight-bold">Academic Departments</span>
        </div>

        <span class="dept-eyebrow">&#9670; 7 Specialized Faculties &bull; 57 Structured Programs</span>
        <h1>Academic Departments</h1>
        <p class="dept-hero-sub">
            Explore AL-TAQWA Institute’s seven classical and contemporary faculties — spanning Qur’anic Sciences, Hadith &amp; Sunnah, Fiqh, Aqeedah, Islamic History, Arabic &amp; Urdu, and Community Tarbiyah.
        </p>

        <div class="dept-jump-strip" role="navigation" aria-label="Jump to Department">
            @foreach($departments as $dept)
                <a href="#{{ $dept['anchor'] }}"
                   class="dept-jump-pill {{ $activeDeptObj['slug'] === $dept['slug'] ? 'active' : '' }}"
                   data-jump-dept="{{ $dept['slug'] }}"
                   onclick="selectDepartment('{{ $dept['slug'] }}', '#{{ $dept['anchor'] }}')">
                    <span class="dept-jump-num">{{ $dept['number'] }}</span>
                    <span>{{ $dept['short_name'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 7 Academic Departments Cards -->
<section class="dept-section">
    <div class="container">
        <div class="dept-grid">
            @foreach($departments as $dept)
                @php
                    $progCount = count($dept['programs']);
                    $previewPrograms = array_slice($dept['programs'], 0, 4);
                    $remainingCount = max(0, $progCount - 4);
                    $liveCourseCount = count($coursesByDepartment[$dept['slug']] ?? []);
                @endphp
                <article id="{{ $dept['anchor'] }}"
                         class="dept-card {{ $activeDeptObj['slug'] === $dept['slug'] ? 'is-selected' : '' }}"
                         data-dept-slug="{{ $dept['slug'] }}">
                    <div>
                        <div class="dept-card-head">
                            <img src="{{ asset(ltrim($dept['image'], '/')) }}"
                                 alt="{{ $dept['name'] }}"
                                 class="dept-thumb"
                                 loading="lazy">
                            <div style="min-width: 0;">
                                <div class="dept-num-row">
                                    <span class="dept-num-badge">Department {{ $dept['number'] }}</span>
                                    @if(!empty($dept['coming_soon']))
                                        <span class="dept-coming-badge">Coming soon</span>
                                    @endif
                                </div>
                                <h2 class="dept-card-title">{{ $dept['name'] }}</h2>
                            </div>
                        </div>

                        <p class="dept-card-desc">{{ $dept['description'] }}</p>

                        <ul class="dept-preview-list">
                            @foreach($previewPrograms as $programTitle)
                                <li>
                                    <span class="dept-bullet-dot" aria-hidden="true"></span>
                                    <span>{{ $programTitle }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if($remainingCount > 0)
                            <span class="dept-more-pill">+ {{ $remainingCount }} more subjects in curriculum</span>
                        @endif
                    </div>

                    <div class="dept-card-actions">
                        <a href="#departmentDetailPanel"
                           class="dept-view-btn"
                           onclick="selectDepartment('{{ $dept['slug'] }}', '#departmentDetailPanel'); return false;">
                            <span>View Programs ({{ $progCount }}) &rarr;</span>
                        </a>
                        <a href="{{ route('storefront.courses', ['department' => $dept['slug']]) }}"
                           class="dept-filter-link">
                            {{ $liveCourseCount > 0 ? "Enroll ({$liveCourseCount} Live)" : 'Filter Courses' }} &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Selected Department Full Breakdown & Direct /courses?department= Link -->
        <div id="departmentDetailPanel" class="dept-detail-box" aria-live="polite">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-3" style="border-bottom: 1px solid #e6e8e2; gap: 16px;">
                <div class="d-flex align-items-center" style="gap: 16px;">
                    <img id="detailDeptImg"
                         src="{{ asset(ltrim($activeDeptObj['image'], '/')) }}"
                         alt="{{ $activeDeptObj['name'] }}"
                         class="dept-thumb"
                         style="width: 78px; height: 78px;">
                    <div>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px; margin-bottom: 4px;">
                            <span id="detailDeptNumber" class="dept-num-badge">Department {{ $activeDeptObj['number'] }}</span>
                            <span id="detailComingSoon" class="dept-coming-badge {{ !empty($activeDeptObj['coming_soon']) ? '' : 'd-none' }}">Coming soon</span>
                            <span id="detailProgCount" class="badge badge-light border" style="color: #063D2E; font-size: 11.5px;">
                                {{ count($activeDeptObj['programs']) }} Programs
                            </span>
                        </div>
                        <h3 id="detailDeptName" style="font-family: var(--font-serif); font-size: 1.45rem; font-weight: 700; color: #042a20; margin: 0;">
                            {{ $activeDeptObj['name'] }}
                        </h3>
                        <p id="detailDeptTagline" class="text-muted small mb-0 mt-1">{{ $activeDeptObj['tagline'] }}</p>
                    </div>
                </div>

                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a id="detailCoursesBtn"
                       href="{{ route('storefront.courses', ['department' => $activeDeptObj['slug']]) }}"
                       class="btn btn-green font-weight-bold px-4"
                       style="background: #063D2E; color: #fff; border-radius: 999px; font-size: 13.5px;">
                        Explore Courses in This Department &rarr;
                    </a>
                </div>
            </div>

            <p id="detailDeptDescription" style="font-size: 14.5px; color: #31473d; margin-bottom: 8px;">
                {{ $activeDeptObj['description'] }}
            </p>

            <h4 style="font-size: 0.95rem; font-weight: 800; color: #0b5a3f; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 16px;">
                Complete Syllabus Tracks
            </h4>

            <div id="detailProgramsGrid" class="dept-program-grid">
                @foreach($activeDeptObj['programs'] as $pIndex => $pName)
                    <div class="dept-program-item">
                        <span class="dept-program-index">{{ str_pad((string) ($pIndex + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $pName }}</span>
                    </div>
                @endforeach
            </div>

            <div id="detailLiveCoursesWrap" class="pt-3" style="border-top: 1px dashed #d5dcd6;">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 8px;">
                    <strong style="color: #042a20; font-size: 0.95rem;">
                        Live Enrollable Batches Mapped to This Department
                    </strong>
                    <a id="detailCoursesSubLink"
                       href="{{ route('storefront.courses', ['department' => $activeDeptObj['slug']]) }}"
                       style="font-size: 13px; font-weight: 700; color: #0b5a3f;">
                        Open Filtered Catalog &rarr;
                    </a>
                </div>
                <div id="detailLiveCoursesList" class="d-flex flex-wrap" style="gap: 10px;">
                    @forelse($coursesByDepartment[$activeDeptObj['slug']] ?? [] as $liveCourse)
                        <a href="{{ route('storefront.course_detail', $liveCourse->slug) }}"
                           class="btn btn-sm font-weight-bold"
                           style="background: #eaf4ef; color: #063D2E; border: 1px solid #b9dac9; border-radius: 10px; padding: 8px 14px;">
                            <i class="fas fa-book-open mr-1" style="color: #c9a24b;"></i> {{ $liveCourse->name }}
                        </a>
                    @empty
                        <div class="small" style="color: #7a5a10; background: #f6ecd0; border: 1px solid #c9a24b; border-radius: 10px; padding: 10px 14px;">
                            Standalone cohorts for this faculty are opening soon. <a href="{{ route('home') }}#contact" class="font-weight-bold" style="color: #042a20; text-decoration: underline;">Request early admissions notification</a> or browse all live courses.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
@php
    $deptJsonData = [];
    foreach ($departments as $d) {
        $liveList = [];
        foreach ($coursesByDepartment[$d['slug']] ?? [] as $lc) {
            $liveList[] = [
                'name' => $lc->name,
                'url' => route('storefront.course_detail', $lc->slug),
            ];
        }
        $deptJsonData[$d['slug']] = [
            'number' => $d['number'],
            'anchor' => $d['anchor'],
            'slug' => $d['slug'],
            'name' => $d['name'],
            'tagline' => $d['tagline'],
            'description' => $d['description'],
            'image' => asset(ltrim($d['image'], '/')),
            'coming_soon' => !empty($d['coming_soon']),
            'programs' => $d['programs'],
            'courses_url' => route('storefront.courses', ['department' => $d['slug']]),
            'live_courses' => $liveList,
        ];
    }
@endphp
<script>
    const departmentsCatalog = @json($deptJsonData);
    const homeContactUrl = "{{ route('home') }}#contact";

    function selectDepartment(slug, scrollTarget) {
        const dept = departmentsCatalog[slug];
        if (!dept) return;

        document.querySelectorAll('.dept-card').forEach(card => {
            card.classList.toggle('is-selected', card.getAttribute('data-dept-slug') === slug);
        });
        document.querySelectorAll('.dept-jump-pill').forEach(pill => {
            pill.classList.toggle('active', pill.getAttribute('data-jump-dept') === slug);
        });

        document.getElementById('detailDeptImg').src = dept.image;
        document.getElementById('detailDeptImg').alt = dept.name;
        document.getElementById('detailDeptNumber').textContent = 'Department ' + dept.number;
        document.getElementById('detailComingSoon').classList.toggle('d-none', !dept.coming_soon);
        document.getElementById('detailProgCount').textContent = dept.programs.length + ' Programs';
        document.getElementById('detailDeptName').textContent = dept.name;
        document.getElementById('detailDeptTagline').textContent = dept.tagline;
        document.getElementById('detailDeptDescription').textContent = dept.description;
        document.getElementById('detailCoursesBtn').href = dept.courses_url;
        document.getElementById('detailCoursesSubLink').href = dept.courses_url;

        const grid = document.getElementById('detailProgramsGrid');
        grid.innerHTML = '';
        dept.programs.forEach((prog, idx) => {
            const item = document.createElement('div');
            item.className = 'dept-program-item';
            const badge = document.createElement('span');
            badge.className = 'dept-program-index';
            badge.textContent = String(idx + 1).padStart(2, '0');
            const label = document.createElement('span');
            label.textContent = prog;
            item.appendChild(badge);
            item.appendChild(label);
            grid.appendChild(item);
        });

        const liveWrap = document.getElementById('detailLiveCoursesList');
        liveWrap.innerHTML = '';
        if (dept.live_courses && dept.live_courses.length > 0) {
            dept.live_courses.forEach(c => {
                const a = document.createElement('a');
                a.href = c.url;
                a.className = 'btn btn-sm font-weight-bold';
                a.style.cssText = 'background: #eaf4ef; color: #063D2E; border: 1px solid #b9dac9; border-radius: 10px; padding: 8px 14px;';
                a.innerHTML = '<i class="fas fa-book-open mr-1" style="color: #c9a24b;"></i> ';
                a.appendChild(document.createTextNode(c.name));
                liveWrap.appendChild(a);
            });
        } else {
            const emptyMsg = document.createElement('div');
            emptyMsg.className = 'small';
            emptyMsg.style.cssText = 'color: #7a5a10; background: #f6ecd0; border: 1px solid #c9a24b; border-radius: 10px; padding: 10px 14px;';
            emptyMsg.innerHTML = 'Standalone cohorts for this faculty are opening soon. <a href="' + homeContactUrl + '" class="font-weight-bold" style="color: #042a20; text-decoration: underline;">Request early admissions notification</a> or browse all live courses.';
            liveWrap.appendChild(emptyMsg);
        }

        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', '#' + dept.anchor);
        }

        if (scrollTarget) {
            const targetEl = document.querySelector(scrollTarget);
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const hash = window.location.hash;
        if (hash && /^#dept-[1-7]$/.test(hash)) {
            const targetCard = document.querySelector(hash);
            if (targetCard) {
                const slug = targetCard.getAttribute('data-dept-slug');
                if (slug) {
                    selectDepartment(slug, null);
                }
            }
        }
    });
</script>
@endsection
