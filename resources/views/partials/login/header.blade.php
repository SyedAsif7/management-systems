<!-- Main 3-Zone Navigation Header -->
<header class="nav-header">
    <div class="container navin">
        <!-- ZONE 1: BRAND IDENTITY -->
        <a class="brand" href="{{ route('home') }}" title="AL-TAQWA Institute of Islamic Studies">
            <div class="brandmark">
                <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Emblem">
            </div>
            <div class="brand-titles">
                <strong class="brand-name">AL-TAQWA</strong>
                <span class="brand-subname">Institute of Islamic Studies</span>
            </div>
        </a>

        <!-- ZONE 2: PRIMARY NAVIGATION LINKS -->
        <nav class="nav-menu" id="loginNavMenu">
            <a href="{{ route('home') }}" class="navlink-item">{{ __('ui.home') }}</a>
            <a href="{{ route('storefront.courses') }}" class="navlink-item">{{ __('ui.courses') }}</a>
            <a href="{{ route('storefront.zikr_durood') }}" class="navlink-item">{{ __('ui.zikr_durood') }}</a>
            <a href="{{ route('storefront.verify_certificate') }}" class="navlink-item">{{ __('ui.verify_sanad') }}&nbsp;↗</a>
            <a href="{{ route('home') }}#teachers" class="navlink-item">{{ __('ui.scholars') }}</a>
            <a href="{{ route('home') }}#about" class="navlink-item">{{ __('ui.about_admissions') }}</a>
        </nav>

        <!-- ZONE 3: ACTIONS & UTILITIES -->
        <div class="nav-actions">
            @include('partials.language_switcher')
            <a href="{{ route('login') }}" class="btn btn-outline-gold nav-btn" style="border-radius: 9999px;">{{ __('ui.login') }}</a>
            <a href="{{ route('register') }}" class="btn btn-gold nav-btn" style="border-radius: 9999px;">{{ __('ui.sign_up') }}</a>

            <!-- Mobile Hamburger Toggle Button -->
            <button class="nav-toggle-btn" id="loginNavToggleBtn" aria-label="Toggle Navigation Menu" aria-expanded="false">
                <span class="toggle-bar"></span>
                <span class="toggle-bar"></span>
                <span class="toggle-bar"></span>
            </button>
        </div>
    </div>

    <!-- RESPONSIVE MOBILE DRAWER (Below 1024px) -->
    <div class="nav-mobile-drawer" id="loginNavMobileDrawer">
        <div class="mobile-drawer-inner">
            <div class="mobile-nav-links">
                <a href="{{ route('home') }}" class="mobile-navlink">
                    <span class="nav-bullet">✦</span> Home
                </a>
                <a href="{{ route('storefront.courses') }}" class="mobile-navlink">
                    <span class="nav-bullet">✦</span> Courses &amp; Programs
                </a>
                <a href="{{ route('storefront.zikr_durood') }}" class="mobile-navlink">
                    <span class="nav-bullet">✦</span> Zikr &amp; Durood Sanctuary
                </a>
                <a href="{{ route('storefront.verify_certificate') }}" class="mobile-navlink">
                    <span class="nav-bullet">✦</span> Verify Sanad Certificate&nbsp;↗
                </a>
                <a href="{{ route('home') }}#teachers" class="mobile-navlink">
                    <span class="nav-bullet">✦</span> Meet Our Scholars
                </a>
                <a href="{{ route('home') }}#about" class="mobile-navlink">
                    <span class="nav-bullet">✦</span> About &amp; Admissions
                </a>
            </div>
            <div class="mobile-drawer-footer">
                <div class="mobile-btn-grid">
                    <a class="btn btn-outline-gold" href="{{ route('login') }}" style="flex: 1; justify-content: center; text-align: center; border-radius: 9999px;">Login</a>
                    <a class="btn btn-gold" href="{{ route('register') }}" style="flex: 1; justify-content: center; text-align: center; border-radius: 9999px;">Sign Up</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleBtn = document.getElementById("loginNavToggleBtn");
        const drawer = document.getElementById("loginNavMobileDrawer");
        if (toggleBtn && drawer) {
            toggleBtn.addEventListener("click", function() {
                const isOpen = drawer.classList.toggle("open");
                toggleBtn.classList.toggle("open", isOpen);
                toggleBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
            });
        }
    });
</script>
