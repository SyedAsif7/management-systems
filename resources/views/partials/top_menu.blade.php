<style>
    .top-main-navbar {
        background: #063D2E !important;
        border-bottom: 2px solid #C9A35A !important;
        min-height: 70px !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.16);
    }
    .top-brand-wrap {
        min-width: 0;
        flex-shrink: 1;
    }
    .top-brand-logo {
        height: 54px;
        width: 54px;
        border-radius: 0;
        margin-right: 11px;
        border: none;
        background: transparent;
        padding: 0;
        object-fit: contain;
        flex-shrink: 0;
    }
    .top-brand-title {
        font-family: 'Playfair Display', Georgia, serif;
        letter-spacing: 0.7px;
        font-size: 1.14rem;
        font-weight: 800;
        line-height: 1.15;
        color: #FFFFFF;
        white-space: nowrap;
    }
    .top-brand-title span {
        color: #C9A35A;
    }
    .top-brand-motto {
        font-size: 0.62rem;
        letter-spacing: 0.14em;
        line-height: 1.1;
        margin-top: 2px;
        color: #BED8CC !important;
        font-weight: 600;
        white-space: nowrap;
    }
    .top-public-link {
        color: #DFBA6B !important;
        font-weight: 600;
        font-size: 0.85rem;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
        gap: 6px;
        padding: 7px 12px !important;
        border-radius: 9999px;
        transition: background 0.18s ease, color 0.18s ease;
    }
    .top-public-link:hover {
        background: rgba(201, 163, 90, 0.14);
        color: #F7E7B4 !important;
    }
    .top-coin-pill {
        background: rgba(201, 163, 90, 0.16);
        border: 1px solid rgba(201, 163, 90, 0.7);
        color: #F7E7B4 !important;
        font-size: 0.82rem;
        font-weight: 700;
        border-radius: 9999px;
        padding: 6px 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        text-decoration: none !important;
        transition: background 0.18s ease;
    }
    .top-coin-pill:hover {
        background: rgba(201, 163, 90, 0.28);
        color: #FFFFFF !important;
    }
    .top-bell-link {
        width: 36px;
        height: 36px;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 9999px;
        color: #DFBA6B !important;
        border: 1px solid rgba(201, 163, 90, 0.45);
        background: rgba(255, 255, 255, 0.04);
        transition: all 0.18s ease;
    }
    .top-bell-link:hover {
        background: rgba(201, 163, 90, 0.18);
        color: #F7E7B4 !important;
    }
    .top-user-trigger {
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
        white-space: nowrap !important;
        gap: 9px;
        padding: 4px 10px !important;
        color: #FFFFFF !important;
        font-weight: 600;
        font-size: 0.86rem;
    }
    .top-user-avatar {
        width: 36px;
        height: 36px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1.5px solid rgba(201, 163, 90, 0.65);
    }
    @media (min-width: 768px) {
        .top-brand-wrap {
            flex-shrink: 0 !important;
            margin-right: 12px !important;
        }
    }
    @media (max-width: 960px) and (min-width: 768px) {
        .top-brand-logo {
            height: 44px;
            width: 44px;
            margin-right: 8px;
        }
        .top-brand-title {
            font-size: 0.96rem;
        }
        .top-brand-motto {
            font-size: 0.54rem;
            letter-spacing: 0.08em;
        }
        .top-public-link {
            font-size: 0.78rem;
            padding: 6px 8px !important;
        }
        .top-coin-pill {
            font-size: 0.76rem;
            padding: 5px 10px;
        }
    }
    @media (max-width: 767.98px) {
        .top-main-navbar {
            min-height: 60px !important;
            padding-top: 8px !important;
            padding-bottom: 8px !important;
            flex-wrap: nowrap !important;
            gap: 6px;
        }
        .top-brand-wrap {
            overflow: hidden;
            margin-right: 4px !important;
        }
        .top-brand-logo {
            height: 40px;
            width: 40px;
            margin-right: 7px;
        }
        .top-brand-title {
            font-size: 0.88rem;
            letter-spacing: 0.25px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .top-brand-motto {
            font-size: 0.50rem;
            letter-spacing: 0.04em;
        }
        .top-mobile-actions {
            gap: 5px !important;
        }
        .top-mobile-bell,
        .top-mobile-toggler {
            width: 32px !important;
            height: 32px !important;
        }
        .top-mobile-coin {
            padding: 4px 8px !important;
            font-size: 0.74rem !important;
            gap: 4px !important;
        }
    }
</style>
<div class="navbar navbar-expand-md navbar-dark px-2 px-md-3 py-2 top-main-navbar">
    <div class="mr-1 mr-md-3 d-flex align-items-center flex-grow-1 flex-md-grow-0 top-brand-wrap">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none" style="min-width: 0; max-width: 100%;">
            <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" class="top-brand-logo">
            <div style="min-width: 0;">
                <h5 class="mb-0 top-brand-title">AL-TAQWA <span>INSTITUTE</span></h5>
                <small class="text-uppercase d-block top-brand-motto">Taleem • Tarbiyah • Tazkiyah</small>
            </div>
        </a>
    </div>

    <div class="d-md-none d-flex align-items-center flex-shrink-0 top-mobile-actions" style="gap: 6px;">
        @if(Auth::check() && Qs::userIsStudent())
        <a href="{{ route('storefront.leaderboard') }}" class="top-coin-pill top-mobile-coin" title="View Coins Leaderboard">
            @include('partials.coin_icon', ['size' => 14]) <span>{{ Auth::user()->coins_balance ?? 0 }}</span>
        </a>
        @endif
        @auth
        <a href="{{ route('notifications.index') }}" class="position-relative text-decoration-none top-bell-link top-mobile-bell" aria-label="Notifications" title="Notifications" style="width: 32px; height: 32px; border-radius: 8px;">
            <i class="icon-bell2"></i>
            <span class="topbar-push-badge badge badge-danger d-none" style="position: absolute; top: -4px; right: -4px; font-size: 0.62rem; border-radius: 999px; padding: 2px 5px; line-height: 1;">0</span>
        </a>
        @endauth
        <button class="navbar-toggler sidebar-mobile-main-toggle top-mobile-toggler" type="button" aria-label="Toggle Sidebar Navigation" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(201,163,90,0.45); border-radius: 8px; color: #DFBA6B;">
            <i class="icon-paragraph-justify3"></i>
        </button>
    </div>

    <div class="collapse navbar-collapse" id="navbar-mobile">
        <ul class="navbar-nav align-items-md-center">
            <li class="nav-item">
                <a href="#" class="navbar-nav-link sidebar-control sidebar-main-toggle d-none d-md-inline-flex align-items-center" style="color: #E2EEE8 !important; white-space: nowrap;">
                    <i class="icon-paragraph-justify3"></i>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" class="navbar-nav-link top-public-link" target="_blank">
                    <i class="icon-earth"></i>
                    <span>Public Website</span>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-md-auto align-items-md-center" style="gap: 8px;">

            @if(Auth::check() && Qs::userIsStudent())
            <li class="nav-item d-flex align-items-center">
                <a href="{{ route('storefront.leaderboard') }}" class="top-coin-pill" title="View Coins Leaderboard">
                    @include('partials.coin_icon', ['size' => 16]) <span>{{ Auth::user()->coins_balance ?? 0 }} Coins</span>
                </a>
            </li>
            @endif

            @auth
            <li class="nav-item d-flex align-items-center">
                <a href="{{ route('notifications.index') }}" class="navbar-nav-link position-relative top-bell-link" title="Notifications">
                    <i class="icon-bell2"></i>
                    <span class="topbar-push-badge badge badge-danger d-none" style="position: absolute; top: -4px; right: -4px; font-size: 0.62rem; border-radius: 999px; padding: 2px 5px; line-height: 1;">0</span>
                </a>
            </li>
            @endauth

            <li class="nav-item dropdown dropdown-user">
                <a href="#" class="navbar-nav-link dropdown-toggle top-user-trigger" data-toggle="dropdown">
                    <img src="{{ Auth::user()->photo }}" onerror="this.src='{{ asset('global_assets/images/user.png') }}'" class="rounded-circle top-user-avatar" alt="photo">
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
