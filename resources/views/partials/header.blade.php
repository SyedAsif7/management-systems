<style>
    .header-coin-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 100%);
        border: 1.5px solid #C9A35A;
        border-radius: 9999px;
        padding: 6px 15px 6px 10px;
        box-shadow: 0 3px 10px rgba(6, 61, 46, 0.18);
        text-decoration: none !important;
        white-space: nowrap;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .header-coin-pill:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(6, 61, 46, 0.26);
    }
    .header-coin-val {
        color: #FFFFFF;
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: 0.01em;
    }
    .header-coin-lbl {
        color: #DFBA6B;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        line-height: 1;
    }
    @media (min-width: 768px) {
        .header-right-cluster {
            margin-left: auto;
        }
    }
    @media (max-width: 767.98px) {
        #page-header .page-header-content {
            padding-top: 10px;
            padding-bottom: 10px;
        }
        .header-coin-pill {
            padding: 6px 13px 6px 9px;
            gap: 7px;
        }
        .header-coin-val {
            font-size: 1rem;
        }
        .header-session-wrap.has-coin-above {
            flex-basis: 100%;
            justify-content: flex-end;
        }
    }
</style>
<div id="page-header" class="page-header page-header-light">
    <div class="page-header-content d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px 12px; padding-right: 12px;">
        <div class="page-title d-flex align-items-center" style="flex: 1 1 auto; min-width: 0;">
            <h4 class="mb-0 d-flex align-items-center" style="font-size: clamp(0.98rem, 3.6vw, 1.18rem); min-width: 0;"><i class="icon-home4 mr-2 flex-shrink-0" style="color: #0A5C45;"></i> <span class="font-weight-semibold text-truncate">@yield('page_title')</span></h4>
        </div>

        @if(Auth::check() && Qs::userIsStudent())
        <div class="d-flex align-items-center flex-shrink-0 header-right-cluster">
            <a href="{{ route('storefront.leaderboard') }}" class="header-coin-pill" title="View Taqwa Coins Leaderboard">
                @include('partials.coin_icon', ['size' => 24])
                <span class="header-coin-val">{{ number_format(Auth::user()->coins_balance ?? 0) }}</span>
                <span class="header-coin-lbl">Coins</span>
            </a>
        </div>
        @endif

        <div class="d-flex align-items-center header-session-wrap {{ (Auth::check() && Qs::userIsStudent()) ? 'has-coin-above' : 'ml-auto' }}">
            <a href="{{ Qs::userIsSuperAdmin() ? route('settings') : '#' }}" class="badge text-decoration-none d-inline-flex align-items-center" style="background: rgba(6, 61, 46, 0.08); color: #063D2E; border: 1px solid rgba(201, 163, 90, 0.45); border-radius: 9999px; font-size: clamp(0.68rem, 2.5vw, 0.78rem); font-weight: 600; padding: 6px 11px; white-space: nowrap;">
                <i class="icon-calendar2 mr-1" style="color: #C9A35A;"></i> Academic Session: {{ Qs::getSetting('current_session') }}
            </a>
        </div>
    </div>

    {{--Breadcrumbs--}}
    {{--<div class="breadcrumb-line breadcrumb-line-light header-elements-md-inline">
        <div class="d-flex">
            <div class="breadcrumb">
                <a href="index.html" class="breadcrumb-item"><i class="icon-home2 mr-2"></i> Home</a>
                <a href="form_select2.html" class="breadcrumb-item">Forms</a>
                <span class="breadcrumb-item active">Select2 selects</span>
            </div>

            <a href="#" class="header-elements-toggle text-default d-md-none"><i class="icon-more"></i></a>
        </div>

        <div class="header-elements d-none">
            <div class="breadcrumb justify-content-center">
                <a href="#" class="breadcrumb-elements-item">
                    <i class="icon-comment-discussion mr-2"></i>
                    Support
                </a>

                <div class="breadcrumb-elements-item dropdown p-0">
                    <a href="#" class="breadcrumb-elements-item dropdown-toggle" data-toggle="dropdown">
                        <i class="icon-gear mr-2"></i>
                        Settings
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="#" class="dropdown-item"><i class="icon-user-lock"></i> Account security</a>
                        <a href="#" class="dropdown-item"><i class="icon-statistics"></i> Analytics</a>
                        <a href="#" class="dropdown-item"><i class="icon-accessibility"></i> Accessibility</a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item"><i class="icon-gear"></i> All settings</a>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}
</div>
