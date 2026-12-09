<style>
    .top-brand-logo {
        height: 52px;
        width: 52px;
        border-radius: 0;
        margin-right: 10px;
        border: none;
        background: transparent;
        padding: 0;
        object-fit: contain;
        flex-shrink: 0;
    }
    .top-brand-title {
        letter-spacing: 0.6px;
        font-size: 1.16rem;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .top-brand-motto {
        font-size: 0.65rem;
        letter-spacing: 0.9px;
        line-height: 1.1;
        margin-top: 2px;
        white-space: nowrap;
    }
    @media (max-width: 767.98px) {
        .top-main-navbar {
            min-height: 62px !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
        .top-brand-logo {
            height: 44px;
            width: 44px;
            margin-right: 8px;
        }
        .top-brand-title {
            font-size: 0.94rem;
            letter-spacing: 0.4px;
        }
        .top-brand-motto {
            font-size: 0.56rem;
            letter-spacing: 0.6px;
        }
    }
</style>
<div class="navbar navbar-expand-md navbar-dark px-2 px-md-3 py-2 top-main-navbar" style="min-height: 68px;">
    <div class="mr-1 mr-md-4 d-flex align-items-center flex-grow-1 flex-md-grow-0" style="min-width: 0; overflow: hidden;">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none" style="min-width: 0; max-width: 100%;">
            <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" class="top-brand-logo">
            <div style="min-width: 0;">
                <h5 class="text-bold text-white mb-0 top-brand-title">AL-TAQWA INSTITUTE</h5>
                <small class="text-warning text-uppercase d-block top-brand-motto">Taleem • Tarbiyah • Tazkiyah</small>
            </div>
        </a>
    </div>

    <div class="d-md-none d-flex align-items-center flex-shrink-0">
        @if(Auth::check() && Qs::userIsStudent())
        <a href="{{ route('storefront.leaderboard') }}" class="badge px-2 py-1 mr-1 text-warning d-inline-flex align-items-center text-decoration-none" title="View Coins Leaderboard" style="background: rgba(201, 163, 90, 0.2); border: 1px solid #C9A35A; font-size: 0.76rem; font-weight: 700; border-radius: 9999px; gap: 5px;">
            @include('partials.coin_icon', ['size' => 15]) <span>{{ Auth::user()->coins_balance ?? 0 }}</span>
        </a>
        @endif
        @auth
        <a href="{{ route('notifications.index') }}" class="position-relative mr-1 text-decoration-none" aria-label="Notifications" title="Notifications" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(201,163,90,0.45); border-radius: 7px; color: #DFBA6B;">
            <i class="icon-bell2"></i>
            <span class="topbar-push-badge badge badge-danger d-none" style="position: absolute; top: -4px; right: -4px; font-size: 0.62rem; border-radius: 999px; padding: 2px 5px; line-height: 1;">0</span>
        </a>
        @endauth
        <button class="navbar-toggler sidebar-mobile-main-toggle" type="button" aria-label="Toggle Sidebar Navigation" style="width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(201,163,90,0.45); border-radius: 7px; color: #DFBA6B;">
            <i class="icon-paragraph-justify3"></i>
        </button>
    </div>

    <div class="collapse navbar-collapse" id="navbar-mobile">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="#" class="navbar-nav-link sidebar-control sidebar-main-toggle d-none d-md-block">
                    <i class="icon-paragraph-justify3"></i>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" class="navbar-nav-link text-warning" target="_blank">
                    <i class="icon-earth mr-1"></i> Public Website
                </a>
            </li>
        </ul>

			<span class="navbar-text ml-md-3 mr-md-auto"></span>

        <ul class="navbar-nav">

            @if(Auth::check() && Qs::userIsStudent())
            <li class="nav-item d-flex align-items-center mr-lg-3">
                <a href="{{ route('storefront.leaderboard') }}" class="badge px-3 py-1 text-warning d-inline-flex align-items-center text-decoration-none" title="View Coins Leaderboard" style="background: rgba(201, 163, 90, 0.2); border: 1px solid #C9A35A; font-size: 0.84rem; font-weight: 700; border-radius: 9999px; gap: 6px;">
                    @include('partials.coin_icon', ['size' => 16]) <span>{{ Auth::user()->coins_balance ?? 0 }} Coins</span>
                </a>
            </li>
            @endif

            @auth
            <li class="nav-item d-flex align-items-center mr-2">
                <a href="{{ route('notifications.index') }}" class="navbar-nav-link position-relative" title="Notifications">
                    <i class="icon-bell2 text-warning"></i>
                    <span class="topbar-push-badge badge badge-danger ml-1 d-none" style="font-size: 0.68rem; border-radius: 999px;">0</span>
                </a>
            </li>
            @endauth

            <li class="nav-item dropdown dropdown-user">
                <a href="#" class="navbar-nav-link dropdown-toggle" data-toggle="dropdown">
                    <img style="width: 38px; height:38px; object-fit: cover;" src="{{ Auth::user()->photo }}" onerror="this.src='{{ asset('global_assets/images/user.png') }}'" class="rounded-circle" alt="photo">
                    <span>{{ Auth::user()->name }}</span>
                </a>

                <div class="dropdown-menu dropdown-menu-right">
                    @php
                        $sr = Qs::userIsStudent() ? Qs::findStudentRecord(Auth::user()->id) : null;
                        $profileUrl = ($sr && isset($sr->id)) ? route('students.show', Qs::hash($sr->id)) : route('users.show', Qs::hash(Auth::user()->id));
                    @endphp
                    <a href="{{ $profileUrl }}" class="dropdown-item"><i class="icon-user-plus"></i> My profile</a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('my_account') }}" class="dropdown-item"><i class="icon-cog5"></i> Account settings</a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault();
          document.getElementById('logout-form').submit();" class="dropdown-item"><i class="icon-switch2"></i> Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</div>
