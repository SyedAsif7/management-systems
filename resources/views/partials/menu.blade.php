<div class="sidebar sidebar-dark sidebar-main sidebar-expand-md">

    <!-- Sidebar mobile toggler -->
    <div class="sidebar-mobile-toggler text-center">
        <a href="#" class="sidebar-mobile-main-toggle">
            <i class="icon-arrow-left8"></i>
        </a>
        Navigation
        <a href="#" class="sidebar-mobile-expand">
            <i class="icon-screen-full"></i>
            <i class="icon-screen-normal"></i>
        </a>
    </div>
    <!-- /sidebar mobile toggler -->

    <!-- Sidebar content -->
    <div class="sidebar-content">

        <!-- Academy Brand Header in Sidebar -->
        <div class="text-center py-3 border-bottom" style="border-color: rgba(212, 175, 55, 0.25) !important; background: rgba(0,0,0,0.15);">
            <a href="{{ route('dashboard') }}" class="d-inline-block text-decoration-none">
                <img src="{{ asset('assets/images/altaqwa-logo.png') }}" onerror="this.src='{{ asset('global_assets/images/altaqwa_emblem.jpg') }}'" alt="AL-Taqwa Logo" style="height: 52px; width: 52px; border-radius: 10px; border: 2px solid #D4AF37; box-shadow: 0 4px 10px rgba(0,0,0,0.3); background: #000000; object-fit: cover;">
                <div class="mt-2 text-white font-weight-bold" style="letter-spacing: 1px; font-size: 0.95rem;">AL-TAQWA INSTITUTE</div>
                <div class="text-warning small text-uppercase" style="font-size: 0.65rem; letter-spacing: 1.5px;">Taleem &bull; Tarbiyah &bull; Tazkiyah</div>
            </a>
        </div>

        <!-- User menu -->
        <div class="sidebar-user">
            <div class="card-body">
                <div class="media">
                    <div class="mr-3">
                        <a href="{{ route('my_account') }}"><img src="{{ Auth::user()->photo }}" width="38" height="38" class="rounded-circle" alt="photo"></a>
                    </div>

                    <div class="media-body">
                        <div class="media-title font-weight-semibold">{{ Auth::user()->name }}</div>
                        <div class="font-size-xs opacity-75 d-flex align-items-center justify-content-between">
                            <span><i class="icon-user font-size-sm"></i> {{ ucwords(str_replace('_', ' ', Auth::user()->user_type)) }}</span>
                            @if(Qs::userIsStudent())
                            <span class="badge" style="background: rgba(201,163,90,0.2); color: #DFBA6B; border: 1px solid #C9A35A; font-weight: 700; padding: 2px 6px;">🪙 {{ Auth::user()->coins_balance ?? 0 }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="ml-3 align-self-center">
                        <a href="{{ route('my_account') }}" class="text-white"><i class="icon-cog3"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- /user menu -->

        <!-- Main navigation -->
        <div class="card card-sidebar-mobile">
            <ul class="nav nav-sidebar" data-nav-type="accordion">

                <!-- Main -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ (Route::is('dashboard')) ? 'active' : '' }}">
                        <i class="icon-home4"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- Live Classroom Hub --}}
                <li class="nav-item">
                    <a href="{{ route('live_sessions.index') }}" class="nav-link {{ (Route::is('live_sessions.*')) ? 'active' : '' }}">
                        <i class="icon-video-camera"></i>
                        <span>Live Classes & Hub</span>
                    </a>
                </li>

                {{-- Hifz Memorization Tracker --}}
                @if(Qs::userIsTeamSAT())
                <li class="nav-item">
                    <a href="{{ route('hifz.index') }}" class="nav-link {{ (Route::is('hifz.*')) ? 'active' : '' }}">
                        <i class="icon-book"></i>
                        <span>Hifz Daily Tracker</span>
                    </a>
                </li>
                @endif

                {{-- Enrollments & Refunds --}}
                @if(Qs::userIsTeamSA())
                <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['enrollments.index', 'enrollments.refund_queue']) ? 'nav-item-expanded nav-item-open' : '' }}">
                    <a href="#" class="nav-link"><i class="icon-cash"></i> <span>Enrollments & Refunds</span></a>
                    <ul class="nav nav-group-sub">
                        <li class="nav-item"><a href="{{ route('enrollments.index') }}" class="nav-link {{ Route::is('enrollments.index') ? 'active' : '' }}">All Enrollments</a></li>
                        <li class="nav-item"><a href="{{ route('enrollments.refund_queue') }}" class="nav-link {{ Route::is('enrollments.refund_queue') ? 'active' : '' }}">Refund Queue</a></li>
                    </ul>
                </li>

                {{-- Customers CRM (Enquiries & AI Leads) --}}
                <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['admin.customers.enquiries', 'admin.customers.ai_leads']) ? 'nav-item-expanded nav-item-open' : '' }}">
                    <a href="#" class="nav-link"><i class="icon-user-tie"></i> <span>Customers</span></a>
                    <ul class="nav nav-group-sub">
                        <li class="nav-item"><a href="{{ route('admin.customers.enquiries') }}" class="nav-link {{ Route::is('admin.customers.enquiries') ? 'active' : '' }}">Enquiry</a></li>
                        <li class="nav-item"><a href="{{ route('admin.customers.ai_leads') }}" class="nav-link {{ Route::is('admin.customers.ai_leads') ? 'active' : '' }}">AI Lead</a></li>
                    </ul>
                </li>

                {{-- Learner Records Directory & 360 Profile --}}
                <li class="nav-item">
                    <a href="{{ route('admin.learners.index') }}" class="nav-link {{ Route::is('admin.learners.*') ? 'active' : '' }}">
                        <i class="icon-users4"></i>
                        <span>Learners</span>
                    </a>
                </li>

                {{-- Email Campaigns Module --}}
                <li class="nav-item">
                    <a href="{{ route('admin.campaigns.index') }}" class="nav-link {{ Route::is('admin.campaigns.*') ? 'active' : '' }}">
                        <i class="icon-envelop5"></i>
                        <span>Email Campaigns</span>
                    </a>
                </li>

                {{-- Community & Batch Chat Hub --}}
                <li class="nav-item">
                    <a href="{{ route('admin.community.index') }}" class="nav-link {{ Route::is('admin.community.*') ? 'active' : '' }}">
                        <i class="icon-bubbles4"></i>
                        <span>Community</span>
                    </a>
                </li>

                {{-- Coupons Records Module --}}
                <li class="nav-item">
                    <a href="{{ route('admin.coupons.index') }}" class="nav-link {{ Route::is('admin.coupons.*') ? 'active' : '' }}">
                        <i class="icon-ticket"></i>
                        <span>Coupons</span>
                    </a>
                </li>

                {{-- Analytics Module (Matching Images 6, 7, 8 & 10) --}}
                <li class="nav-item">
                    <a href="{{ route('admin.analytics.signup_users') }}" class="nav-link {{ Route::is('admin.analytics.*') ? 'active' : '' }}">
                        <i class="icon-stats-growth"></i>
                        <span>Analytics</span>
                    </a>
                </li>

                {{-- Certificate Templates & Sanad Management (Matching Images 9 & 10) --}}
                <li class="nav-item">
                    <a href="{{ route('admin.certificates.index') }}" class="nav-link {{ Route::is('admin.certificates.*') ? 'active' : '' }}">
                        <i class="icon-certificate"></i>
                        <span>Certificate</span>
                    </a>
                </li>

                {{-- Products Dropdown (Matching Image 10: Courses, Test Series, Digital Product) --}}
                <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['admin.products.courses', 'admin.products.test_series', 'admin.products.digital_products']) ? 'nav-item-expanded nav-item-open' : '' }}">
                    <a href="#" class="nav-link"><i class="icon-grid"></i> <span>Products</span></a>
                    <ul class="nav nav-group-sub">
                        <li class="nav-item"><a href="{{ route('admin.products.courses') }}" class="nav-link {{ Route::is('admin.products.courses') ? 'active' : '' }}"><span class="mr-1">&mdash;</span> Courses</a></li>
                        <li class="nav-item"><a href="{{ route('admin.products.test_series') }}" class="nav-link {{ Route::is('admin.products.test_series') ? 'active' : '' }}"><span class="mr-1">&mdash;</span> Test Series</a></li>
                        <li class="nav-item"><a href="{{ route('admin.products.digital_products') }}" class="nav-link {{ Route::is('admin.products.digital_products') ? 'active' : '' }}"><span class="mr-1">&mdash;</span> Digital Product</a></li>
                    </ul>
                </li>

                {{-- Faculty & Scholars Management --}}
                @if(Qs::userIsTeamSA())
                <li class="nav-item">
                    <a href="{{ route('admin.faculty.index') }}" class="nav-link {{ Route::is('admin.faculty.*') ? 'active' : '' }}">
                        <i class="icon-user-check"></i>
                        <span>Faculty &amp; Scholars</span>
                    </a>
                </li>
                @endif

                {{-- Dynamic Announcement Banners --}}
                <li class="nav-item">
                    <a href="{{ route('announcements.index') }}" class="nav-link {{ Route::is('announcements.*') ? 'active' : '' }}">
                        <i class="icon-megaphone"></i>
                        <span>Announcement Banners</span>
                    </a>
                </li>

                {{-- Taqwa Coins Management & Award --}}
                <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['coins.admin_index', 'coins.admin_history']) ? 'nav-item-expanded nav-item-open' : '' }}">
                    <a href="#" class="nav-link"><i class="icon-coins" style="color: #DFBA6B;"></i> <span>Taqwa Coins &amp; Tasks</span></a>
                    <ul class="nav nav-group-sub">
                        <li class="nav-item"><a href="{{ route('coins.admin_index') }}" class="nav-link {{ Route::is('coins.admin_index') ? 'active' : '' }}">Manage &amp; Award Coins</a></li>
                        <li class="nav-item"><a href="{{ route('coins.admin_history') }}" class="nav-link {{ Route::is('coins.admin_history') ? 'active' : '' }}">Transaction Ledger</a></li>
                        <li class="nav-item"><a href="{{ route('storefront.leaderboard') }}" target="_blank" class="nav-link">Live Leaderboard ↗</a></li>
                    </ul>
                </li>
                @endif

                {{-- Taqwa Coins Leaderboard for Students Only --}}
                @if(Qs::userIsStudent())
                <li class="nav-item">
                    <a href="{{ route('storefront.leaderboard') }}" class="nav-link">
                        <i class="icon-trophy3" style="color: #DFBA6B;"></i>
                        <span>Coins Leaderboard</span>
                        <span class="badge ml-auto" style="background: rgba(201,163,90,0.25); color: #DFBA6B; border: 1px solid #C9A35A;">🪙 {{ Auth::user()->coins_balance ?? 0 }}</span>
                    </a>
                </li>
                @endif



                {{--Tuition & Invoices--}}
                @if(Qs::userIsAdministrative() && Qs::userIsTeamSA())
                    <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['payments.index', 'payments.create', 'payments.invoice', 'payments.receipts', 'payments.edit', 'payments.manage', 'payments.show',]) ? 'nav-item-expanded nav-item-open' : '' }} ">
                        <a href="#" class="nav-link"><i class="icon-file-text2"></i> <span> Tuition &amp; Invoices</span></a>

                        <ul class="nav nav-group-sub" data-submenu-title="Tuition &amp; Invoices">
                            <li class="nav-item"><a href="{{ route('payments.create') }}" class="nav-link {{ Route::is('payments.create') ? 'active' : '' }}">Create Invoice / Fee</a></li>
                            <li class="nav-item"><a href="{{ route('payments.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['payments.index', 'payments.edit', 'payments.show']) ? 'active' : '' }}">Manage Tuition Records</a></li>
                            <li class="nav-item"><a href="{{ route('payments.manage') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['payments.manage', 'payments.invoice', 'payments.receipts']) ? 'active' : '' }}">Student Receipts</a></li>
                        </ul>
                    </li>
                @endif

                {{--Manage Students--}}
                @if(Qs::userIsTeamSAT())
                    <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['students.create', 'students.list', 'students.edit', 'students.show', 'students.graduated']) ? 'nav-item-expanded nav-item-open' : '' }} ">
                        <a href="#" class="nav-link"><i class="icon-users"></i> <span> Students</span></a>

                        <ul class="nav nav-group-sub" data-submenu-title="Manage Students">
                            {{--Admit Student--}}
                            @if(Qs::userIsTeamSA())
                                <li class="nav-item">
                                    <a href="{{ route('students.create') }}"
                                       class="nav-link {{ (Route::is('students.create')) ? 'active' : '' }}">Admit Student</a>
                                </li>
                            @endif

                            {{--Student Information--}}
                            <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['students.list', 'students.edit', 'students.show']) ? 'nav-item-expanded' : '' }}">
                                <a href="#" class="nav-link {{ in_array(Route::currentRouteName(), ['students.list', 'students.edit', 'students.show']) ? 'active' : '' }}">Student Information</a>
                                <ul class="nav nav-group-sub">
                                    @foreach(Qs::getMyClasses() as $c)
                                        <li class="nav-item"><a href="{{ route('students.list', $c->id) }}" class="nav-link ">{{ $c->name }}</a></li>
                                    @endforeach
                                </ul>
                            </li>

                            @if(Qs::userIsTeamSA())
                            {{--Student Graduated--}}
                            <li class="nav-item"><a href="{{ route('students.graduated') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['students.graduated' ]) ? 'active' : '' }}">Students Graduated</a></li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if(Qs::userIsTeamSA())
                    {{--Courses & Programs--}}
                    <li class="nav-item">
                        <a href="{{ route('classes.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['classes.index','classes.edit']) ? 'active' : '' }}"><i class="icon-books"></i> <span> Courses & Programs</span></a>
                    </li>

                    {{--Cohorts & Batches--}}
                    <li class="nav-item">
                        <a href="{{ route('sections.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['sections.index','sections.edit',]) ? 'active' : '' }}"><i class="icon-users4"></i> <span> Cohorts & Batches</span></a>
                    </li>

                    {{--Faculty & Users--}}
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['users.index', 'users.show', 'users.edit']) ? 'active' : '' }}"><i class="icon-graduation2"></i> <span> Faculty & Users</span></a>
                    </li>

                    {{--Subjects & Modules--}}
                    <li class="nav-item">
                        <a href="{{ route('subjects.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['subjects.index','subjects.edit',]) ? 'active' : '' }}"><i class="icon-pin"></i> <span>Subjects & Modules</span></a>
                    </li>
                @endif

                {{--Exam--}}
                @if(Qs::userIsTeamSAT())
                <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['exams.index', 'exams.edit', 'grades.index', 'grades.edit', 'marks.index', 'marks.manage', 'marks.bulk', 'marks.tabulation', 'marks.show', 'marks.batch_fix',]) ? 'nav-item-expanded nav-item-open' : '' }} ">
                    <a href="#" class="nav-link"><i class="icon-books"></i> <span> Exams</span></a>

                    <ul class="nav nav-group-sub" data-submenu-title="Manage Exams">
                        @if(Qs::userIsTeamSA())

                        {{--Exam list--}}
                            <li class="nav-item">
                                <a href="{{ route('exams.index') }}"
                                   class="nav-link {{ (Route::is('exams.index')) ? 'active' : '' }}">Exam List</a>
                            </li>

                            {{--Grades list--}}
                            <li class="nav-item">
                                    <a href="{{ route('grades.index') }}"
                                       class="nav-link {{ in_array(Route::currentRouteName(), ['grades.index', 'grades.edit']) ? 'active' : '' }}">Grades</a>
                            </li>

                            {{--Tabulation Sheet--}}
                            <li class="nav-item">
                                <a href="{{ route('marks.tabulation') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['marks.tabulation']) ? 'active' : '' }}">Tabulation Sheet</a>
                            </li>

                            {{--Marks Batch Fix--}}
                            <li class="nav-item">
                                <a href="{{ route('marks.batch_fix') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['marks.batch_fix']) ? 'active' : '' }}">Batch Fix</a>
                            </li>
                        @endif

                        @if(Qs::userIsTeamSAT())
                            {{--Marks Manage--}}
                            <li class="nav-item">
                                <a href="{{ route('marks.index') }}"
                                   class="nav-link {{ in_array(Route::currentRouteName(), ['marks.index']) ? 'active' : '' }}">Marks</a>
                            </li>

                            {{--Marksheet--}}
                            <li class="nav-item">
                                <a href="{{ route('marks.bulk') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['marks.bulk', 'marks.show']) ? 'active' : '' }}">Marksheet</a>
                            </li>

                            @endif

                    </ul>
                </li>
                @endif


                {{--End Exam--}}

                @include('pages.'.Qs::getUserType().'.menu')

                {{--Manage Account--}}
                <li class="nav-item">
                    <a href="{{ route('my_account') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['my_account']) ? 'active' : '' }}"><i class="icon-user"></i> <span>My Account</span></a>
                </li>

                </ul>
            </div>
        </div>
</div>
