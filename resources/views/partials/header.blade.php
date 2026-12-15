<style>
    #page-header .page-header-content {
        padding-top: 10px;
        padding-bottom: 10px;
        padding-right: 16px;
        flex-wrap: nowrap;
        gap: 12px;
    }
    #page-header .page-title {
        padding: 2px 0 !important;
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    .header-session-mini {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 4px;
        margin-left: 24px;
        background: rgba(6, 61, 46, 0.06);
        color: #2D433A !important;
        border: 1px solid rgba(201, 163, 90, 0.42);
        border-radius: 9999px;
        font-size: 0.70rem;
        font-weight: 600;
        line-height: 1.2;
        padding: 3px 9px;
        white-space: nowrap;
        max-width: calc(100% - 24px);
    }
    .header-session-mini i {
        color: #C9A35A;
        font-size: 0.72rem;
        line-height: 1;
    }
    .header-session-mini:hover {
        background: rgba(6, 61, 46, 0.11);
        color: #063D2E !important;
    }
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
    @media (max-width: 767.98px) {
        #page-header .page-header-content {
            padding-top: 9px;
            padding-bottom: 9px;
            padding-right: 12px;
            gap: 8px;
        }
        .header-session-mini {
            margin-top: 3px;
            margin-left: 22px;
            font-size: 0.65rem;
            padding: 2px 8px;
            max-width: calc(100% - 22px);
        }
        .header-coin-pill {
            padding: 6px 13px 6px 9px;
            gap: 7px;
        }
        .header-coin-val {
            font-size: 1rem;
        }
    }
</style>
<div id="page-header" class="page-header page-header-light">
    <div class="page-header-content d-flex align-items-center justify-content-between">
        <div class="page-title">
            <h4 class="mb-0 d-flex align-items-center" style="font-size: clamp(0.98rem, 3.6vw, 1.18rem); min-width: 0; max-width: 100%;"><i class="icon-home4 mr-2 flex-shrink-0" style="color: #0A5C45;"></i> <span class="font-weight-semibold text-truncate">@yield('page_title')</span></h4>
            <a href="{{ Qs::userIsSuperAdmin() ? route('settings') : '#' }}" class="header-session-mini text-decoration-none">
                <i class="icon-calendar2"></i>
                <span>Academic Session: {{ Qs::getSetting('current_session') }}</span>
            </a>
        </div>

        @if(Auth::check() && Qs::userIsStudent())
        <div class="d-flex align-items-center flex-shrink-0 ml-auto header-right-cluster">
            <a href="{{ route('storefront.leaderboard') }}" class="header-coin-pill" title="View Taqwa Coins Leaderboard">
                @include('partials.coin_icon', ['size' => 24])
                <span class="header-coin-val">{{ number_format(Auth::user()->coins_balance ?? 0) }}</span>
                <span class="header-coin-lbl">Coins</span>
            </a>
        </div>
        @endif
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
