@extends('layouts.storefront')

@section('title', 'Explore Our Courses — AL-TAQWA Institute')

@section('content')

<!-- Top Breadcrumb Bar (Matching Image 2) -->
<div class="breadcrumb-banner py-2 px-3" style="background: linear-gradient(90deg, #2E7D32 0%, #43A047 50%, #6A1B9A 100%); color: #FFFFFF; font-size: 13.5px;">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="text-white text-decoration-none mr-1"><i class="fas fa-home mr-1"></i> Home</a>
        <span class="mx-1">/</span>
        <span class="text-white font-weight-bold">Course List</span>
    </div>
</div>

<div class="container py-4" style="min-height: 75vh;">
    <!-- Header with Title & Realtime Search Bar (Matching Image 2) -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2" style="gap: 16px;">
        <div>
            <h2 class="font-weight-bold mb-1" style="color: #2D3748; font-size: 1.85rem; letter-spacing: -0.3px;">Explore Our Courses</h2>
            <p class="text-muted small mb-0">Select an authentic Islamic pathway to begin live learning with certified scholars.</p>
        </div>
        <div class="position-relative" style="width: 100%; max-width: 340px;">
            <input type="text" id="courseSearchInput" class="form-control" placeholder="Search by course name" style="border-radius: 6px; padding: 9px 38px 9px 14px; border: 1.5px solid #D1D5DB; font-size: 13.5px; box-shadow: none;">
            <span class="position-absolute text-muted" style="right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 13px;">
                <i class="fas fa-search"></i>
            </span>
        </div>
    </div>

    <!-- Category Filter Chips -->
    <div class="d-flex flex-wrap mb-4" style="gap: 8px;">
        <a href="{{ route('storefront.courses') }}" 
           class="btn btn-sm px-3 py-1 font-weight-bold {{ empty($categoryCode) ? 'btn-success text-white' : 'btn-outline-secondary' }}"
           style="border-radius: 999px; font-size: 12.5px; {{ empty($categoryCode) ? 'background: #28a745; border-color: #28a745;' : 'border-color: #CBD5E0; color: #4A5568;' }}">
            All Courses ({{ count($courses) }})
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('storefront.courses', ['category' => $cat->code]) }}" 
               class="btn btn-sm px-3 py-1 font-weight-bold {{ $categoryCode === $cat->code ? 'btn-success text-white' : 'btn-outline-secondary' }}"
               style="border-radius: 999px; font-size: 12.5px; {{ $categoryCode === $cat->code ? 'background: #28a745; border-color: #28a745;' : 'border-color: #CBD5E0; color: #4A5568;' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <!-- Courses Grid (Matching Image 2) -->
    <div class="row" id="coursesGridContainer">
        @forelse($courses as $course)
            @php
                $isEnrolled = in_array($course->id, $userEnrolledCourseIds ?? []);
                $sellingPrice = (float) $course->selling_price;
                $effectiveMrp = $course->effective_mrp;
                $discountPct = $course->discount_percentage;
                $thumb = ltrim($course->thumbnail_url ?: 'assets/images/courses/tafseer-ul-quran.jpg', '/');
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4 d-flex course-grid-item" data-title="{{ strtolower($course->name) }}">
                <div class="card w-100 shadow-sm border-0 d-flex flex-column justify-content-between" style="border-radius: 10px; border: 1.5px solid #E5E7EB !important; overflow: hidden; background: #FFFFFF; transition: transform 0.2s, box-shadow 0.2s;">
                    
                    <!-- Thumbnail Graphic -->
                    <div>
                        <div class="position-relative" style="aspect-ratio: 16 / 9; overflow: hidden; background: #063D2E;">
                            <img src="{{ asset($thumb) }}" onerror="this.src='{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}'" alt="{{ $course->name }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            <span class="badge position-absolute text-white font-weight-bold" style="top: 8px; right: 8px; background: rgba(6, 61, 46, 0.85); backdrop-filter: blur(4px); font-size: 10px; padding: 4px 8px; border-radius: 4px; letter-spacing: 0.3px;">
                                {{ $course->category ? $course->category->name : 'Online' }}
                            </span>
                        </div>

                        <!-- Course Title -->
                        <div class="p-3 pb-2">
                            <h5 class="font-weight-bold mb-2 text-truncate" title="{{ $course->name }}" style="font-size: 14.5px; color: #1F2937; line-height: 1.35;">
                                {{ $course->name }}
                            </h5>

                            <!-- Pricing Block (Matching Image 2) -->
                            <div class="mb-1">
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <span class="font-weight-bold" style="font-size: 17px; color: #28a745;">
                                        ₹ {{ $sellingPrice == 0 ? '0' : number_format($sellingPrice, 0) }}
                                    </span>
                                    @if($discountPct > 0)
                                        <span class="badge text-white font-weight-bold" style="background: #28a745; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                            {{ $discountPct }}% OFF
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted small" style="font-size: 12px; text-decoration: line-through; color: #6B7280 !important; margin-top: 1px;">
                                    ₹{{ number_format($effectiveMrp, 0) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons (Matching Image 2: Explore + Buy Now side-by-side) -->
                    <div class="p-3 pt-0">
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <!-- Explore Button -->
                            <a href="{{ route('storefront.course_detail', $course->slug) }}" class="btn btn-outline-dark font-weight-bold flex-fill text-center" style="border: 1.5px solid #4B5563; color: #1F2937; font-size: 13px; border-radius: 6px; padding: 7px 0; transition: all 0.2s;">
                                Explore
                            </a>

                            <!-- Buy Now / Enrolled Button -->
                            @auth
                                @if($isEnrolled)
                                    <a href="{{ route('enrollments.my_courses') }}" class="btn text-white font-weight-bold flex-fill text-center" style="background: #166534; border: 1.5px solid #166534; font-size: 13px; border-radius: 6px; padding: 7px 0;">
                                        Enrolled ✓
                                    </a>
                                @else
                                    <a href="{{ route('enrollments.checkout', $course->slug) }}" class="btn text-white font-weight-bold flex-fill text-center" style="background: #28a745; border: 1.5px solid #28a745; font-size: 13px; border-radius: 6px; padding: 7px 0; transition: all 0.2s;">
                                        Buy Now
                                    </a>
                                @endif
                            @else
                                <button type="button" class="btn text-white font-weight-bold flex-fill text-center" onclick="openQuickAuthModal('{{ $course->slug }}', '{{ addslashes($course->name) }}', '{{ $sellingPrice }}')" style="background: #28a745; border: 1.5px solid #28a745; font-size: 13px; border-radius: 6px; padding: 7px 0; transition: all 0.2s;">
                                    Buy Now
                                </button>
                            @endauth
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076478.png" alt="No Courses" style="width: 70px; opacity: 0.6;" class="mb-3">
                <h4 class="font-weight-bold text-muted">No courses found</h4>
                <p class="text-muted small">Try selecting another category or check back soon.</p>
                <a href="{{ route('storefront.courses') }}" class="btn btn-outline-success font-weight-bold mt-2" style="border-radius: 999px;">View All Programs</a>
            </div>
        @endforelse
    </div>

    <!-- No Search Results Placeholder -->
    <div id="noSearchCourses" class="text-center py-5 d-none">
        <i class="fas fa-search fa-3x mb-3 text-muted" style="opacity: 0.5;"></i>
        <h5 class="font-weight-bold text-dark">No courses match your search</h5>
        <p class="text-muted small">Try typing another keyword (e.g. Tafseer, Tajweed, Arabic, Seerat).</p>
        <button type="button" onclick="clearCourseSearch()" class="btn btn-sm btn-outline-success font-weight-bold" style="border-radius: 999px;">Clear Search</button>
    </div>
</div>

<style>
.course-grid-item .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('courseSearchInput');
        const items = document.querySelectorAll('.course-grid-item');
        const noSearch = document.getElementById('noSearchCourses');

        function applyCourseSearch() {
            if (!searchInput) return;
            const term = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            items.forEach(item => {
                const title = item.getAttribute('data-title') || '';
                const matches = !term || title.includes(term);

                // Toggle both d-none and d-flex because Bootstrap's .d-flex (!important) overrides .d-none
                item.classList.toggle('d-none', !matches);
                item.classList.toggle('d-flex', matches);

                if (matches) {
                    visibleCount++;
                }
            });

            if (noSearch) {
                noSearch.classList.toggle('d-none', !(visibleCount === 0 && items.length > 0));
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyCourseSearch);

            const initialSearch = new URLSearchParams(window.location.search).get('search');
            if (initialSearch) {
                searchInput.value = initialSearch;
                applyCourseSearch();
            }
        }
    });

    function clearCourseSearch() {
        const input = document.getElementById('courseSearchInput');
        if (input) {
            input.value = '';
            input.dispatchEvent(new Event('input'));
        }
    }
</script>

@endsection
