@php
    $mode = $mode ?? 'directory';
    $activeSlug = $activeSlug ?? '';
@endphp

<style>
    .atq-dept-list-shell {
        background: #fcfbf7;
        border: 1px solid #e6e8e2;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 24px rgba(4, 42, 32, 0.05);
    }

    .atq-dept-row {
        display: flex;
        align-items: flex-start;
        gap: 22px;
        padding: 24px 26px;
        border-top: 1px solid #e6e8e2;
        background: #fcfbf7;
        transition: background-color 0.2s ease, border-left-color 0.2s ease;
        border-left: 4px solid transparent;
        scroll-margin-top: 90px;
    }

    .atq-dept-row:first-child {
        border-top: none;
    }

    .atq-dept-row:hover,
    .atq-dept-row.is-selected {
        background: #ffffff;
        border-left-color: #c9a24b;
    }

    .atq-dept-row-thumb-wrap {
        flex-shrink: 0;
        width: 112px;
        height: 112px;
        border-radius: 12px;
        overflow: hidden;
        border: 1.5px solid #e6e8e2;
        background: #eaf4ef;
        box-shadow: 0 4px 12px rgba(4, 42, 32, 0.08);
    }

    .atq-dept-row:hover .atq-dept-row-thumb-wrap,
    .atq-dept-row.is-selected .atq-dept-row-thumb-wrap {
        border-color: #c9a24b;
    }

    .atq-dept-row-thumb {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .atq-dept-row-body {
        flex: 1;
        min-width: 0;
    }

    .atq-dept-row-title {
        font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
        font-size: 1.18rem;
        font-weight: 700;
        color: #042a20;
        margin: 0 0 6px;
        line-height: 1.3;
    }

    .atq-dept-coming-pill {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        color: #7a5a10;
        background: #f6ecd0;
        border: 1px solid #c9a24b;
        border-radius: 999px;
        padding: 2px 12px;
        margin: 0 0 10px;
    }

    .atq-dept-bullets {
        margin: 6px 0 12px;
        padding-left: 18px;
        list-style-type: disc;
        color: #2d433a;
        font-size: 13.8px;
        line-height: 1.6;
    }

    .atq-dept-bullets li {
        margin-bottom: 2px;
    }

    .atq-dept-row-links {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .atq-dept-view-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13.5px;
        font-weight: 700;
        color: #9F7E3A !important;
        text-decoration: none !important;
        transition: color 0.18s ease, transform 0.18s ease;
    }

    .atq-dept-view-link:hover {
        color: #042a20 !important;
        transform: translateX(2px);
    }

    .atq-dept-course-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px;
        font-weight: 700;
        color: #0b5a3f !important;
        background: #eaf4ef;
        padding: 3px 11px;
        border-radius: 999px;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }

    .atq-dept-course-link:hover {
        background: #063D2E;
        color: #FFFFFF !important;
    }

    @media (max-width: 639.98px) {
        .atq-dept-row {
            gap: 14px;
            padding: 18px 16px;
        }
        .atq-dept-row-thumb-wrap {
            width: 82px;
            height: 82px;
            border-radius: 10px;
        }
        .atq-dept-row-title {
            font-size: 1.03rem;
        }
        .atq-dept-bullets {
            font-size: 13px;
            padding-left: 16px;
        }
    }
</style>

<div class="atq-dept-list-shell">
    @foreach($departments as $dept)
        @php
            $progCount = count($dept['programs']);
            $bullets = $dept['preview_bullets'] ?? array_slice($dept['programs'], 0, 3);
            $liveCourseCount = isset($coursesByDepartment[$dept['slug']]) ? count($coursesByDepartment[$dept['slug']]) : null;
        @endphp
        <article id="{{ $dept['anchor'] }}"
                 class="atq-dept-row dept-card {{ $activeSlug === $dept['slug'] ? 'is-selected' : '' }}"
                 data-dept-slug="{{ $dept['slug'] }}">
            <div class="atq-dept-row-thumb-wrap">
                <img src="{{ asset(ltrim($dept['image'], '/')) }}"
                     alt="{{ $dept['name'] }}"
                     class="atq-dept-row-thumb"
                     loading="lazy">
            </div>

            <div class="atq-dept-row-body">
                <h3 class="atq-dept-row-title">{{ $dept['number'] }}. {{ $dept['name'] }}</h3>

                @if(!empty($dept['coming_soon']))
                    <span class="atq-dept-coming-pill">Coming soon</span>
                @endif

                <ul class="atq-dept-bullets">
                    @foreach($bullets as $b)
                        <li>{{ $b }}</li>
                    @endforeach
                </ul>

                <div class="atq-dept-row-links">
                    @if($mode === 'home')
                        <a href="{{ route('storefront.departments') }}#{{ $dept['anchor'] }}"
                           class="atq-dept-view-link">
                            View Programs ({{ $progCount }}) &rarr;
                        </a>
                    @else
                        <a href="#departmentDetailPanel"
                           class="atq-dept-view-link"
                           onclick="selectDepartment('{{ $dept['slug'] }}', '#departmentDetailPanel'); return false;">
                            View Programs ({{ $progCount }}) &rarr;
                        </a>
                    @endif

                    <a href="{{ route('storefront.courses', ['department' => $dept['slug']]) }}"
                       class="atq-dept-course-link">
                        @if($liveCourseCount !== null && $liveCourseCount > 0)
                            Browse {{ $liveCourseCount }} Live {{ $liveCourseCount === 1 ? 'Course' : 'Courses' }} &rarr;
                        @else
                            Browse Courses &rarr;
                        @endif
                    </a>
                </div>
            </div>
        </article>
    @endforeach
</div>
