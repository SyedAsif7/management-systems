{{-- Mobile Floating App Navigation Bar (Only for viewports <= 768px) --}}
@auth
<style>
.mobile-app-bottom-bar {
    position: fixed !important;
    bottom: 0 !important;
    left: 0 !important;
    right: 0 !important;
    height: calc(62px + env(safe-area-inset-bottom, 0px)) !important;
    padding-bottom: env(safe-area-inset-bottom, 0px) !important;
    background: rgba(6, 61, 46, 0.98) !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
    border-top: 1.5px solid #C9A35A !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-around !important;
    z-index: 99999 !important;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.35) !important;
    margin: 0 !important;
    padding-left: 4px !important;
    padding-right: 4px !important;
}

@media (min-width: 769px) {
    .mobile-app-bottom-bar {
        display: none !important;
    }
}

.mobile-app-bottom-bar .mobile-nav-item {
    flex: 1 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    color: #BED8CC !important;
    text-decoration: none !important;
    font-size: 0.7rem !important;
    font-weight: 600 !important;
    padding: 5px 0 !important;
    min-height: 48px !important;
    background: transparent !important;
    border: none !important;
    cursor: pointer !important;
    -webkit-tap-highlight-color: transparent !important;
    touch-action: manipulation !important;
    transition: all 0.2s ease !important;
    line-height: 1.15 !important;
}

.mobile-app-bottom-bar .mobile-nav-item:active {
    transform: scale(0.92) !important;
}

.mobile-app-bottom-bar .mobile-nav-item .nav-icon-wrap {
    width: 26px !important;
    height: 26px !important;
    margin-bottom: 3px !important;
    transition: all 0.2s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: inherit !important;
}

.mobile-app-bottom-bar .mobile-nav-item .nav-svg {
    width: 20px !important;
    height: 20px !important;
    display: block !important;
    stroke: currentColor !important;
    fill: none !important;
    stroke-width: 1.9 !important;
    stroke-linecap: round !important;
    stroke-linejoin: round !important;
}

.mobile-app-bottom-bar .mobile-nav-item.active {
    color: #DFBA6B !important;
    font-weight: 700 !important;
}

.mobile-app-bottom-bar .mobile-nav-item.active .nav-icon-wrap {
    color: #C9A35A !important;
    transform: translateY(-2px) !important;
}

.mobile-app-bottom-bar .mobile-nav-item .zikr-special {
    background: rgba(201, 163, 90, 0.22) !important;
    border: 1px solid rgba(201, 163, 90, 0.45) !important;
    border-radius: 50% !important;
    width: 28px !important;
    height: 28px !important;
    margin-bottom: 2px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

@media (max-width: 768px) {
    body {
        padding-bottom: calc(64px + env(safe-area-inset-bottom, 0px)) !important;
    }
    body.has-mobile-bottom-nav .content-wrapper,
    body.has-mobile-bottom-nav footer.footer {
        padding-bottom: calc(74px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>
<nav class="mobile-app-bottom-bar d-md-none" aria-label="Mobile Bottom Navigation">
    <a href="{{ route('dashboard') }}" class="mobile-nav-item {{ Route::is('dashboard') ? 'active' : '' }}">
        <div class="nav-icon-wrap" aria-hidden="true">
            <svg class="nav-svg" viewBox="0 0 24 24">
                <path d="M3 10.5L12 3l9 7.5"></path>
                <path d="M5 9.5V20a1 1 0 0 0 1 1h4.5v-6h3v6H18a1 1 0 0 0 1-1V9.5"></path>
            </svg>
        </div>
        <span>Home</span>
    </a>

    @if(Qs::userIsStudent())
        <a href="{{ route('storefront.courses') }}" class="mobile-nav-item {{ Route::is('storefront.courses*') ? 'active' : '' }}">
            <div class="nav-icon-wrap" aria-hidden="true">
                <svg class="nav-svg" viewBox="0 0 24 24">
                    <path d="M2 10l10-5 10 5-10 5-10-5z"></path>
                    <path d="M6 12v5c3 2.2 9 2.2 12 0v-5"></path>
                </svg>
            </div>
            <span>Courses</span>
        </a>
    @elseif(Qs::userIsTeacher())
        <a href="{{ route('live_sessions.index') }}" class="mobile-nav-item {{ Route::is('live_sessions.*') ? 'active' : '' }}">
            <div class="nav-icon-wrap" aria-hidden="true">
                <svg class="nav-svg" viewBox="0 0 24 24">
                    <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                    <polygon points="16 10 22 7 22 17 16 14 16 10"></polygon>
                </svg>
            </div>
            <span>Halqas</span>
        </a>
    @else
        <a href="{{ route('classes.index') }}" class="mobile-nav-item {{ Route::is('classes.*') ? 'active' : '' }}">
            <div class="nav-icon-wrap" aria-hidden="true">
                <svg class="nav-svg" viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <span>Classes</span>
        </a>
    @endif

    <a href="{{ route('storefront.zikr_durood') }}" class="mobile-nav-item {{ Route::is('storefront.zikr_durood') ? 'active' : '' }}">
        <div class="nav-icon-wrap zikr-special">
            <span style="font-size: 1.05rem; line-height: 1;">📿</span>
        </div>
        <span>Tasbeeh</span>
    </a>

    @if(Qs::userIsTeacher())
        <a href="{{ route('hifz.index') }}" class="mobile-nav-item {{ Route::is('hifz.*') ? 'active' : '' }}">
            <div class="nav-icon-wrap" aria-hidden="true">
                <svg class="nav-svg" viewBox="0 0 24 24">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                </svg>
            </div>
            <span>Sabaq</span>
        </a>
    @elseif(Qs::userIsStudent())
        <a href="{{ route('live_sessions.index') }}" class="mobile-nav-item {{ Route::is('live_sessions.*') ? 'active' : '' }}">
            <div class="nav-icon-wrap" aria-hidden="true">
                <svg class="nav-svg" viewBox="0 0 24 24">
                    <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                    <polygon points="16 10 22 7 22 17 16 14 16 10"></polygon>
                </svg>
            </div>
            <span>Live</span>
        </a>
    @else
        <a href="{{ route('storefront.verify_certificate') }}" target="_blank" class="mobile-nav-item {{ Route::is('storefront.verify_certificate') ? 'active' : '' }}">
            <div class="nav-icon-wrap" aria-hidden="true">
                <svg class="nav-svg" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="5"></circle>
                    <path d="M8.5 13.5L7 21l5-2.5L17 21l-1.5-7.5"></path>
                </svg>
            </div>
            <span>Sanads</span>
        </a>
    @endif

    <button type="button" class="mobile-nav-item sidebar-mobile-main-toggle" id="mobileBottomMenuBtn" aria-label="Open Navigation Menu">
        <div class="nav-icon-wrap" aria-hidden="true">
            <svg class="nav-svg" viewBox="0 0 24 24">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </div>
        <span>Menu</span>
    </button>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var menuBtn = document.getElementById('mobileBottomMenuBtn');
    if (!menuBtn) return;
    menuBtn.addEventListener('click', function (e) {
        if (document.querySelector('.sidebar-main')) {
            return;
        }
        var navToggle = document.getElementById('navToggleBtn');
        var navDrawer = document.getElementById('navMobileDrawer');
        if (navToggle) {
            navToggle.click();
        } else if (navDrawer) {
            navDrawer.classList.toggle('open');
        } else {
            window.location.href = "{{ route('my_account') }}";
        }
        e.preventDefault();
    });
});
</script>
@endauth
