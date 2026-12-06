<div id="page-header" class="page-header page-header-light">
    <div class="page-header-content d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px; padding-right: 12px;">
        <div class="page-title d-flex align-items-center">
            <h4 class="mb-0" style="font-size: clamp(0.98rem, 3.6vw, 1.18rem);"><i class="icon-home4 mr-2" style="color: #0A5C45;"></i> <span class="font-weight-semibold">@yield('page_title')</span></h4>
        </div>

        <div class="d-flex align-items-center ml-auto">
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
