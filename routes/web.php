<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Storefront & Guest Catalog
Route::get('/', 'StorefrontController@index')->name('home');
Route::get('/storefront', 'StorefrontController@index')->name('storefront.home');
Route::get('/courses', 'StorefrontController@courses')->name('storefront.courses');
Route::get('/courses/{slug}', 'StorefrontController@courseDetail')->name('storefront.course_detail');
Route::get('/store', 'StorefrontController@store')->name('storefront.store');
Route::get('/test-series', 'StorefrontController@testSeries')->name('storefront.test_series');
Route::get('/verify-certificate/{code?}', 'StorefrontController@verifyCertificate')->name('storefront.verify_certificate');
Route::get('/verify-cert/{code?}', 'StorefrontController@verifyCertificate')->name('storefront.verify_cert');

// Public Navigation Aliases & Anchors
Route::get('/about', function () {
    return redirect()->to(url('/#about'));
})->name('public.about');

Route::get('/contact', function () {
    return redirect()->to(url('/#contact'));
})->name('public.contact');

Route::get('/faq', function () {
    return redirect()->to(url('/#faq'));
})->name('public.faq');

// Public Frontend CRM & Coupon APIs
Route::post('/api/enquiry/submit', 'SupportTeam\CustomerController@submitPublicEnquiry')->name('public.enquiry.submit');
Route::post('/api/leads/log', 'SupportTeam\CustomerController@logPublicLead')->name('public.leads.log');
Route::post('/api/coupons/apply', 'SupportTeam\CouponController@applyCheckout')->name('public.coupons.apply');

// Emergency Secure Production Database Maintenance Endpoint (For Serverless Environments)
Route::get('/system/migrate-db', function (\Illuminate\Http\Request $request) {
    $secret = $request->query('key');
    $validKey = env('SYSTEM_MIGRATION_KEY', 'altaqwa_migrate_prod_2026');
    if ($secret !== $validKey) {
        return response()->json(['error' => 'Unauthorized: Invalid migration key.'], 403);
    }

    $action = $request->query('action', 'migrate');
    $results = [];

    if ($action === 'diagnostics') {
        $candStatus = [];
        $candidates = [
            __DIR__ . '/../database/production.db',
            base_path('database/production.db'),
            '/var/task/database/production.db',
            '/var/task/user/database/production.db',
        ];
        foreach ($candidates as $c) {
            $candStatus[$c] = file_exists($c) ? filesize($c) : 'not_found';
        }

        return response()->json([
            'php_version' => PHP_VERSION,
            'pdo_sqlite' => extension_loaded('pdo_sqlite'),
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'sqlite3' => extension_loaded('sqlite3'),
            'db_connection' => config('database.default'),
            'db_database' => config('database.connections.sqlite.database'),
            'tmp_db_exists' => file_exists('/tmp/database.sqlite'),
            'tmp_db_size' => file_exists('/tmp/database.sqlite') ? filesize('/tmp/database.sqlite') : 0,
            'candidates' => $candStatus,
            'is_tmp_writable' => is_writable('/tmp'),
        ]);
    }

    try {
        if ($action === 'cache-clear' || $action === 'all') {
            \Illuminate\Support\Facades\Artisan::call('view:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            $results['cache_cleared'] = true;
        }

        if ($action === 'migrate' || $action === 'all') {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $results['artisan_output'] = \Illuminate\Support\Facades\Artisan::output();

            // Seed initial announcements if empty
            if (\Illuminate\Support\Facades\Schema::hasTable('announcements')) {
                if (\App\Models\Announcement::count() === 0) {
                    \App\Models\Announcement::create([
                        'title' => 'Spring 1448 / 2026 Admissions Open — Join 12 Classical Halqas',
                        'subtitle' => 'Live interactive classes with certified scholars, 1-on-1 recitation correction & authentic sanad certification.',
                        'badge_text' => 'ADMISSIONS OPEN',
                        'cta_text' => 'Explore 12 Programs ↗',
                        'cta_link' => '/courses',
                        'sort_order' => 1,
                        'is_active' => true,
                    ]);

                    \App\Models\Announcement::create([
                        'title' => 'Community Durood & Zikr Sanctuary is Now Live',
                        'subtitle' => 'Contribute your daily Durood Sharif with our real-time interactive digital tasbeeh counter and earn Taqwa blessings.',
                        'badge_text' => 'ZIKR SANCTUARY',
                        'cta_text' => 'Join Tasbeeh ↗',
                        'cta_link' => '/zikr-durood',
                        'sort_order' => 2,
                        'is_active' => true,
                    ]);

                    \App\Models\Announcement::create([
                        'title' => 'Taqwa Coins Rewards & Global Leaderboard Activated',
                        'subtitle' => 'Earn coins through daily attendance, Hifz consistency, and academic excellence. Climb the ranks to Murabit & Siddiq!',
                        'badge_text' => 'TAQWA COINS',
                        'cta_text' => 'View Leaderboard ↗',
                        'cta_link' => '/leaderboard',
                        'sort_order' => 3,
                        'is_active' => true,
                    ]);
                    $results['announcements_seeded'] = 3;
                }
            }
        }

        $results['status'] = 'success';
        $results['schema_status'] = [
            'announcements' => \Illuminate\Support\Facades\Schema::hasTable('announcements'),
            'coin_transactions' => \Illuminate\Support\Facades\Schema::hasTable('coin_transactions'),
            'zikr_logs' => \Illuminate\Support\Facades\Schema::hasTable('zikr_logs'),
            'users_coins_balance' => \Illuminate\Support\Facades\Schema::hasColumn('users', 'coins_balance'),
        ];

        return response()->json($results);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'file' => $e->getFile() . ':' . $e->getLine(),
        ], 500);
    }
});

// Simple Zikr & Durood Community Sanctuary
Route::get('/zikr-durood', 'ZikrController@index')->name('storefront.zikr_durood');
Route::post('/zikr-durood/submit', 'ZikrController@submit')->name('storefront.zikr_submit');

// Taqwa Coins Community Leaderboard
Route::get('/leaderboard', 'CoinLeaderboardController@index')->name('storefront.leaderboard');
Route::get('/coins/leaderboard', 'CoinLeaderboardController@index');

// Smart Mobile & Web Halqa Deep Linking
Route::get('/join/{room_id}', 'SupportTeam\LiveSessionController@smartJoin')->name('live_sessions.smart_join');

// Progressive Web App (PWA) Manifest & Service Worker
Route::get('/manifest.json', function () {
    return response()->file(public_path('manifest.json'), [
        'Content-Type' => 'application/manifest+json; charset=utf-8',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('pwa.manifest');

Route::get('/sw.js', function () {
    return response()->file(public_path('sw.js'), [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'Service-Worker-Allowed' => '/',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
    ]);
})->name('pwa.sw');

Route::get('/privacy-policy', 'HomeController@privacy_policy')->name('privacy_policy');
Route::get('/terms-of-use', 'HomeController@terms_of_use')->name('terms_of_use');

// Authentication Routes
Auth::routes();
Route::match(['get', 'post'], '/logout', 'Auth\LoginController@logout')->name('logout');

// Email OTP Authentication Routes (Login, Signup, Forgot Password)
Route::group(['prefix' => 'auth/otp'], function () {
    Route::post('/send', 'Auth\OtpAuthController@sendOtp')->name('otp.send');
    Route::post('/verify-login', 'Auth\OtpAuthController@verifyLogin')->name('otp.verify_login');
    Route::post('/verify-signup', 'Auth\OtpAuthController@verifySignup')->name('otp.verify_signup');
    Route::post('/verify-forgot-password', 'Auth\OtpAuthController@verifyForgotPassword')->name('otp.verify_forgot_password');
});
Route::post('/auth/quick-enroll-auth', 'Auth\OtpAuthController@quickEnrollAuth')->name('auth.quick_enroll');
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home.redirect');

// Authenticated Learning Platform
Route::group(['middleware' => 'auth'], function () {

    Route::get('/dashboard', 'HomeController@dashboard')->name('dashboard');

    Route::group(['prefix' => 'my_account'], function() {
        Route::get('/', 'MyAccountController@edit_profile')->name('my_account');
        Route::put('/', 'MyAccountController@update_profile')->name('my_account.update');
        Route::put('/change_password', 'MyAccountController@change_pass')->name('my_account.change_pass');
    });

    /*************** Support Team *****************/
    Route::group(['namespace' => 'SupportTeam'], function(){

        /*************** Enrollments & Razorpay *****************/
        Route::group(['prefix' => 'enrollments'], function(){
            Route::get('/', 'EnrollmentController@index')->name('enrollments.index');
            Route::get('my_courses', 'EnrollmentController@index')->name('enrollments.my_courses');
            Route::get('checkout/{slug}', 'EnrollmentController@checkout')->name('enrollments.checkout');
            Route::post('capture_razorpay', 'EnrollmentController@captureRazorpay')->name('enrollments.capture_razorpay');
            Route::get('refund_queue', 'EnrollmentController@refundQueue')->name('enrollments.refund_queue')->middleware('teamAccount');
            Route::post('process_refund/{id}', 'EnrollmentController@processRefund')->name('enrollments.process_refund')->middleware('teamAccount');
        });

        /*************** Live Sessions & Recordings *****************/
        Route::group(['prefix' => 'live_sessions'], function(){
            Route::get('/', 'LiveSessionController@index')->name('live_sessions.index');
            Route::post('/', 'LiveSessionController@store')->name('live_sessions.store')->middleware('teamSAT');
            Route::get('join/{id}', 'LiveSessionController@join')->name('live_sessions.join');
            Route::put('recording/{id}', 'LiveSessionController@updateRecording')->name('live_sessions.update_recording')->middleware('teamSAT');
            Route::delete('{id}', 'LiveSessionController@destroy')->name('live_sessions.destroy')->middleware('teamSAT');
        });

        /*************** Hifz-ul-Qur'an Daily Tracker *****************/
        Route::group(['prefix' => 'hifz'], function(){
            Route::get('/', 'HifzLogController@index')->name('hifz.index');
            Route::post('/', 'HifzLogController@store')->name('hifz.store')->middleware('teamSAT');
            Route::post('toggle-feature', 'HifzLogController@toggleFeature')->name('hifz.toggle_feature')->middleware('teamSA');
            Route::delete('{id}', 'HifzLogController@destroy')->name('hifz.destroy')->middleware('teamSAT');
        });

        /*************** Students *****************/
        Route::group(['prefix' => 'students'], function(){
            Route::get('reset_pass/{st_id}', 'StudentRecordController@reset_pass')->name('st.reset_pass');
            Route::get('graduated', 'StudentRecordController@graduated')->name('students.graduated');
            Route::put('not_graduated/{id}', 'StudentRecordController@not_graduated')->name('st.not_graduated');
            Route::get('list/{class_id}', 'StudentRecordController@listByClass')->name('students.list')->middleware('teamSAT');
        });

        /*************** Users *****************/
        Route::group(['prefix' => 'users'], function(){
            Route::get('reset_pass/{id}', 'UserController@reset_pass')->name('users.reset_pass');
        });

        /*************** TimeTables (Removed) *****************/
        Route::any('timetables/{any?}', function(){
            return redirect()->route('dashboard');
        })->where('any', '.*')->name('tt.index');

        /*************** Payments *****************/
        Route::group(['prefix' => 'payments'], function(){
            Route::get('manage/{class_id?}', 'PaymentController@manage')->name('payments.manage');
            Route::get('invoice/{id}/{year?}', 'PaymentController@invoice')->name('payments.invoice');
            Route::get('receipts/{id}', 'PaymentController@receipts')->name('payments.receipts');
            Route::get('pdf_receipts/{id}', 'PaymentController@pdf_receipts')->name('payments.pdf_receipts');
            Route::post('select_year', 'PaymentController@select_year')->name('payments.select_year');
            Route::post('select_class', 'PaymentController@select_class')->name('payments.select_class');
            Route::delete('reset_record/{id}', 'PaymentController@reset_record')->name('payments.reset_record');
            Route::post('pay_now/{id}', 'PaymentController@pay_now')->name('payments.pay_now');
        });

        /*************** Marks *****************/
        Route::group(['prefix' => 'marks'], function(){
            Route::group(['middleware' => 'teamSA'], function(){
                Route::get('batch_fix', 'MarkController@batch_fix')->name('marks.batch_fix');
                Route::put('batch_update', 'MarkController@batch_update')->name('marks.batch_update');
                Route::get('tabulation/{exam?}/{class?}/{sec_id?}', 'MarkController@tabulation')->name('marks.tabulation');
                Route::post('tabulation', 'MarkController@tabulation_select')->name('marks.tabulation_select');
                Route::get('tabulation/print/{exam}/{class}/{sec_id}', 'MarkController@print_tabulation')->name('marks.print_tabulation');
            });

            Route::group(['middleware' => 'teamSAT'], function(){
                Route::get('/', 'MarkController@index')->name('marks.index');
                Route::get('manage/{exam}/{class}/{section}/{subject}', 'MarkController@manage')->name('marks.manage');
                Route::put('update/{exam}/{class}/{section}/{subject}', 'MarkController@update')->name('marks.update');
                Route::put('comment_update/{exr_id}', 'MarkController@comment_update')->name('marks.comment_update');
                Route::put('skills_update/{skill}/{exr_id}', 'MarkController@skills_update')->name('marks.skills_update');
                Route::post('selector', 'MarkController@selector')->name('marks.selector');
                Route::get('bulk/{class?}/{section?}', 'MarkController@bulk')->name('marks.bulk');
                Route::post('bulk', 'MarkController@bulk_select')->name('marks.bulk_select');
            });

            Route::get('select_year/{id}', 'MarkController@year_selector')->name('marks.year_selector');
            Route::post('select_year/{id}', 'MarkController@year_selected')->name('marks.year_select');
            Route::get('show/{id}/{year}', 'MarkController@show')->name('marks.show');
            Route::get('print/{id}/{exam_id}/{year}', 'MarkController@print_view')->name('marks.print');
        });

        Route::resource('students', 'StudentRecordController');
        Route::resource('users', 'UserController');
        Route::resource('classes', 'MyClassController');
        Route::resource('sections', 'SectionController');
        Route::resource('subjects', 'SubjectController');
        Route::resource('grades', 'GradeController');
        Route::resource('exams', 'ExamController');
        Route::resource('payments', 'PaymentController');
        Route::resource('announcements', 'AnnouncementController');
        Route::post('announcements/toggle/{id}', 'AnnouncementController@toggle')->name('announcements.toggle');

        /*************** Taqwa Coins Admin Oversight & Management *****************/
        Route::group(['prefix' => 'coins', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'CoinAdminController@index')->name('coins.admin_index');
            Route::post('adjust', 'CoinAdminController@adjust')->name('coins.admin_adjust');
            Route::post('settings', 'CoinAdminController@updateSettings')->name('coins.admin_settings');
            Route::get('history/{user_id?}', 'CoinAdminController@history')->name('coins.admin_history');
        });

        /*************** Customers CRM (Enquiries & AI Leads) *****************/
        Route::group(['prefix' => 'admin/customers', 'middleware' => 'teamSA'], function(){
            Route::get('enquiries', 'CustomerController@enquiries')->name('admin.customers.enquiries');
            Route::post('enquiries/{id}/status', 'CustomerController@updateEnquiryStatus')->name('admin.customers.enquiries.status');
            Route::delete('enquiries/{id}', 'CustomerController@deleteEnquiry')->name('admin.customers.enquiries.destroy');

            Route::get('ai-leads', 'CustomerController@aiLeads')->name('admin.customers.ai_leads');
            Route::post('ai-leads/{id}/status', 'CustomerController@updateLeadStatus')->name('admin.customers.ai_leads.status');
            Route::post('ai-leads/{id}/convert', 'CustomerController@convertLeadToLearner')->name('admin.customers.ai_leads.convert');
            Route::delete('ai-leads/{id}', 'CustomerController@deleteLead')->name('admin.customers.ai_leads.destroy');
        });

        /*************** Email Campaigns *****************/
        Route::group(['prefix' => 'admin/email-campaigns', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'EmailCampaignController@index')->name('admin.campaigns.index');
            Route::post('/', 'EmailCampaignController@store')->name('admin.campaigns.store');
            Route::get('{id}', 'EmailCampaignController@show')->name('admin.campaigns.show');
            Route::post('{id}/duplicate', 'EmailCampaignController@duplicate')->name('admin.campaigns.duplicate');
            Route::delete('{id}', 'EmailCampaignController@destroy')->name('admin.campaigns.destroy');
        });

        /*************** Learner Records & 360° Profile *****************/
        Route::group(['prefix' => 'admin/learners', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'LearnerController@index')->name('admin.learners.index');
            Route::post('/', 'LearnerController@store')->name('admin.learners.store');
            Route::post('import', 'LearnerController@import')->name('admin.learners.import');
            Route::get('export', 'LearnerController@export')->name('admin.learners.export');
            Route::get('sample-csv', 'LearnerController@sampleCsv')->name('admin.learners.sample_csv');
            Route::get('{learner_id}', 'LearnerController@show')->name('admin.learners.show');
            Route::put('{learner_id}', 'LearnerController@update')->name('admin.learners.update');
            Route::post('{learner_id}/toggle-status', 'LearnerController@toggleStatus')->name('admin.learners.toggle_status');
            Route::post('{learner_id}/change-password', 'LearnerController@changePassword')->name('admin.learners.change_password');
            Route::post('{learner_id}/assign-course', 'LearnerController@assignCourse')->name('admin.learners.assign_course');
            Route::delete('{learner_id}', 'LearnerController@destroy')->name('admin.learners.destroy');
        });

        /*************** Community & Batch Messaging Hub *****************/
        Route::group(['prefix' => 'admin/community', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'CommunityController@index')->name('admin.community.index');
            Route::post('channel', 'CommunityController@storeCommunity')->name('admin.community.store_channel');
            Route::get('{community_id}/messages', 'CommunityController@getMessages')->name('admin.community.messages');
            Route::post('{community_id}/send', 'CommunityController@sendMessage')->name('admin.community.send');
            Route::post('{community_id}/toggle-announcement', 'CommunityController@toggleAnnouncementOnly')->name('admin.community.toggle_announcement');
        });

        /*************** Coupons Records *****************/
        Route::group(['prefix' => 'admin/coupons', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'CouponController@index')->name('admin.coupons.index');
            Route::post('/', 'CouponController@store')->name('admin.coupons.store');
            Route::put('{coupon_id}', 'CouponController@update')->name('admin.coupons.update');
            Route::post('{coupon_id}/toggle', 'CouponController@toggleStatus')->name('admin.coupons.toggle');
            Route::delete('{coupon_id}', 'CouponController@destroy')->name('admin.coupons.destroy');
        });

        /*************** Analytics Suite (Matching Images 6, 7, 8) *****************/
        Route::group(['prefix' => 'admin/analytics', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'AnalyticsController@signupUsers')->name('admin.analytics.index');
            Route::get('signup-users', 'AnalyticsController@signupUsers')->name('admin.analytics.signup_users');
            Route::get('active-users', 'AnalyticsController@activeUsers')->name('admin.analytics.active_users');
            Route::get('enrollments', 'AnalyticsController@enrollments')->name('admin.analytics.enrollments');
            Route::get('revenue', 'AnalyticsController@revenue')->name('admin.analytics.revenue');
            Route::get('digital-products', 'AnalyticsController@digitalProducts')->name('admin.analytics.digital_products');
            Route::get('transactions', 'AnalyticsController@transactions')->name('admin.analytics.transactions');
            Route::get('reports-download', 'AnalyticsController@reportsDownload')->name('admin.analytics.reports_download');
            Route::get('affiliate', 'AnalyticsController@affiliate')->name('admin.analytics.affiliate');
        });

        /*************** Certificate Management & Templates (Matching Image 9) *****************/
        Route::group(['prefix' => 'admin/certificates', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'CertificateController@index')->name('admin.certificates.index');
            Route::post('set-default/{template_id}', 'CertificateController@setDefault')->name('admin.certificates.set_default');
            Route::get('preview/{code}', 'CertificateController@preview')->name('admin.certificates.preview');
        });

        /*************** Products Management (Matching Image 10) *****************/
        Route::group(['prefix' => 'admin/products', 'middleware' => 'teamSA'], function(){
            Route::get('courses', 'ProductController@courses')->name('admin.products.courses');
            Route::get('test-series', 'ProductController@testSeries')->name('admin.products.test_series');
            Route::post('test-series', 'ProductController@storeTestSeries')->name('admin.products.test_series.store');
            Route::get('digital-products', 'ProductController@digitalProducts')->name('admin.products.digital_products');
            Route::post('digital-products', 'ProductController@storeDigitalProduct')->name('admin.products.digital_products.store');
        });

        Route::group(['prefix' => 'admin/faculty', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'FacultyController@index')->name('admin.faculty.index');
            Route::post('/', 'FacultyController@store')->name('admin.faculty.store');
            Route::get('{id}', 'FacultyController@show')->name('admin.faculty.show');
            Route::put('{id}', 'FacultyController@update')->name('admin.faculty.update');
            Route::delete('{id}', 'FacultyController@destroy')->name('admin.faculty.destroy');
            Route::post('{id}/toggle-status', 'FacultyController@toggleStatus')->name('admin.faculty.toggle_status');
        });
    });

    /************************ AJAX ****************************/
    Route::group(['prefix' => 'ajax'], function() {
        Route::get('get_lga/{state_id}', 'AjaxController@get_lga')->name('get_lga');
        Route::get('get_class_sections/{class_id}', 'AjaxController@get_class_sections')->name('get_class_sections');
        Route::get('get_class_subjects/{class_id}', 'AjaxController@get_class_subjects')->name('get_class_subjects');
    });

});

/************************ SUPER ADMIN ****************************/
Route::group(['namespace' => 'SuperAdmin','middleware' => 'super_admin', 'prefix' => 'super_admin'], function(){
    Route::get('/settings', 'SettingController@index')->name('settings');
    Route::put('/settings', 'SettingController@update')->name('settings.update');
});

/************************ PARENT ****************************/
Route::group(['namespace' => 'MyParent','middleware' => 'my_parent'], function(){
    Route::get('/my_children', 'MyController@children')->name('my_children');
});
