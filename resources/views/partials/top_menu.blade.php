<style>
    .top-main-navbar {
        background: #063D2E !important;
        border-bottom: 2px solid #C9A35A !important;
        height: 74px !important;
        min-height: 74px !important;
        max-height: 74px !important;
        padding: 0 20px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.22);
        box-sizing: border-box !important;
        position: sticky;
        top: 0;
        z-index: 1020;
    }
    .top-brand-wrap {
        min-width: 0;
        flex-shrink: 1;
    }
    .top-brand-link {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        min-width: 0;
        max-width: 100%;
    }
    .top-brand-logo {
        height: 60px !important;
        width: 60px !important;
        border-radius: 0 !important;
        margin-right: 0 !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
        padding: 0 !important;
        object-fit: contain !important;
        flex-shrink: 0 !important;
    }
    .top-brand-title {
        font-family: 'Playfair Display', Georgia, serif !important;
        letter-spacing: 0.05em !important;
        font-size: 1.06rem !important;
        font-weight: 800 !important;
        line-height: 1.08 !important;
        color: #FFFFFF !important;
        white-space: nowrap !important;
    }
    .top-brand-title span {
        color: #C9A35A !important;
    }
    .top-brand-subname {
        display: block !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        font-size: 0.66rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.12em !important;
        text-transform: uppercase !important;
        color: #DFBA6B !important;
        line-height: 1.1 !important;
        margin-top: 1px !important;
        white-space: nowrap !important;
    }
    .top-brand-motto {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        font-size: 0.54rem !important;
        letter-spacing: 0.12em !important;
        line-height: 1.1 !important;
        margin-top: 2px !important;
        color: #BED8CC !important;
        font-weight: 600 !important;
        white-space: nowrap !important;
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
    .top-bell-link {
        width: 38px;
        height: 38px;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 9999px;
        color: #DFBA6B !important;
        border: 1.5px solid rgba(201, 163, 90, 0.55);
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
        .top-public-link {
            font-size: 0.78rem;
            padding: 6px 8px !important;
        }
    }
    @media (max-width: 767.98px) {
        .top-main-navbar {
            padding: 0 16px !important;
            flex-wrap: nowrap !important;
            gap: 8px;
        }
        .top-brand-wrap {
            overflow: hidden;
            margin-right: 4px !important;
        }
        .top-mobile-actions {
            gap: 8px !important;
        }
        .top-mobile-bell,
        .top-mobile-toggler {
            width: 40px !important;
            height: 40px !important;
            border-radius: 8px !important;
            border: 1.5px solid #C9A35A !important;
            background: rgba(201, 163, 90, 0.1) !important;
            color: #DFBA6B !important;
        }
    }
    @media (max-width: 480px) {
        .top-main-navbar {
            height: 72px !important;
            min-height: 72px !important;
            max-height: 72px !important;
            padding: 0 14px !important;
        }
        .top-brand-link {
            gap: 10px !important;
        }
        .top-brand-logo {
            height: 48px !important;
            width: 48px !important;
        }
        .top-brand-title {
            font-size: 0.86rem !important;
            letter-spacing: 0.04em !important;
        }
        .top-brand-subname {
            font-size: 0.54rem !important;
            letter-spacing: 0.07em !important;
        }
        .top-brand-motto {
            font-size: 0.47rem !important;
            letter-spacing: 0.07em !important;
        }
    }
</style>
<div class="navbar navbar-expand-md navbar-dark top-main-navbar">
    <div class="mr-1 mr-md-3 d-flex align-items-center flex-grow-1 flex-md-grow-0 top-brand-wrap">
        <a href="{{ route('dashboard') }}" class="text-decoration-none top-brand-link">
            <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Logo" class="top-brand-logo">
            <div style="min-width: 0;">
                <h5 class="mb-0 top-brand-title">AL-TAQWA <span>INSTITUTE</span></h5>
                <span class="top-brand-subname">Of Islamic Studies</span>
                <small class="text-uppercase d-block top-brand-motto">Taleem • Tarbiyah • Tazkiyah</small>
            </div>
        </a>
    </div>

    <div class="d-md-none d-flex align-items-center flex-shrink-0 top-mobile-actions">
        @auth
        <a href="{{ route('notifications.index') }}" class="position-relative text-decoration-none top-bell-link top-mobile-bell" aria-label="Notifications" title="Notifications">
            <i class="icon-bell2"></i>
            <span class="topbar-push-badge badge badge-danger d-none" style="position: absolute; top: -4px; right: -4px; font-size: 0.62rem; border-radius: 999px; padding: 2px 5px; line-height: 1;">0</span>
        </a>
        @endauth
        <button class="navbar-toggler sidebar-mobile-main-toggle top-mobile-toggler" type="button" aria-label="Toggle Sidebar Navigation" style="padding: 0; display: inline-flex; align-items: center; justify-content: center;">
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
                        $profileUrl = ($sr && isset($sr->id))
                            ? route('students.show', Qs::hash($sr->id))
                            : (Qs::userIsStudent() ? route('my_account') : route('users.show', Qs::hash(Auth::user()->id)));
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
