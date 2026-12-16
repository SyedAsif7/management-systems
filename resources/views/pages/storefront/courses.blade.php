@extends('layouts.storefront')

@section('title', 'Explore Our Courses — AL-TAQWA Institute of Islamic Studies')

@section('content')

<!-- Top Breadcrumb Bar -->
<div class="breadcrumb-banner py-2 px-3" style="background: linear-gradient(90deg, #03251C 0%, #063D2E 55%, #0B5742 100%); border-bottom: 1.5px solid rgba(201, 163, 90, 0.55); color: #E2EEE8; font-size: 13.5px;">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="text-decoration-none mr-1" style="color: #DFBA6B; font-weight: 600;"><i class="fas fa-home mr-1"></i> Home</a>
        <span class="mx-1" style="color: #8CA99D;">/</span>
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
           class="btn btn-sm px-3 py-1 font-weight-bold {{ empty($categoryCode) ? 'text-white' : 'btn-outline-secondary' }}"
           style="border-radius: 999px; font-size: 12.5px; {{ empty($categoryCode) ? 'background: #063D2E; border-color: #063D2E;' : 'background: #FFFFFF; border-color: #D5DDD9; color: #2D433A;' }}">
            All Courses ({{ count($courses) }})
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('storefront.courses', ['category' => $cat->code]) }}" 
               class="btn btn-sm px-3 py-1 font-weight-bold {{ $categoryCode === $cat->code ? 'text-white' : 'btn-outline-secondary' }}"
               style="border-radius: 999px; font-size: 12.5px; {{ $categoryCode === $cat->code ? 'background: #063D2E; border-color: #063D2E;' : 'background: #FFFFFF; border-color: #D5DDD9; color: #2D433A;' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <!-- Courses Grid (Matching Image 2) -->
    <div class="row" id="coursesGridContainer">
        @forelse($courses as $course)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4 d-flex course-grid-item" data-title="{{ strtolower($course->name) }}">
                @include('partials.course_card', ['course' => $course, 'userEnrolledCourseIds' => $userEnrolledCourseIds ?? []])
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
