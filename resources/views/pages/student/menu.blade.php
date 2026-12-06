{{--My Enrolled Courses--}}
<li class="nav-item">
    <a href="{{ route('enrollments.my_courses') }}" class="nav-link {{ Route::is('enrollments.my_courses') ? 'active' : '' }}">
        <i class="icon-graduation2"></i> <span>My Enrolled Courses</span>
    </a>
</li>

{{--Hifz Tracker--}}
@if(Qs::isHifzProgressEnabled())
<li class="nav-item">
    <a href="{{ route('hifz.index') }}" class="nav-link {{ Route::is('hifz.index') ? 'active' : '' }}">
        <i class="icon-book"></i> <span>Hifz Memorization Log</span>
    </a>
</li>
@endif

{{--Test Series & Assessments--}}
<li class="nav-item">
    <a href="{{ route('storefront.test_series') }}" class="nav-link {{ Route::is('storefront.test_series*') ? 'active' : '' }}">
        <i class="icon-clipboard2"></i> <span>Test Series</span>
    </a>
</li>

{{--Marksheet & Certificates--}}
<li class="nav-item">
    <a href="{{ route('marks.year_select', Qs::hash(Auth::user()->id)) }}" class="nav-link {{ in_array(Route::currentRouteName(), ['marks.show', 'marks.year_selector']) ? 'active' : '' }}">
        <i class="icon-certificate"></i> <span>Grades & Transcript</span>
    </a>
</li>

{{--Personalized Notifications Inbox--}}
<li class="nav-item">
    <a href="{{ route('notifications.index') }}" class="nav-link {{ Route::is('notifications.*') ? 'active' : '' }}">
        <i class="icon-bell2"></i> <span>Notifications</span>
    </a>
</li>
