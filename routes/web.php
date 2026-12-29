<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Storefront & Guest Catalog
Route::get('/', 'StorefrontController@index')->name('home');
Route::get('/storefront', 'StorefrontController@index')->name('storefront.home');
Route::get('/courses', 'StorefrontController@courses')->name('storefront.courses');
Route::get('/courses/{slug}', 'StorefrontController@courseDetail')->name('storefront.course_detail');
Route::get('/departments/{slug?}', 'StorefrontController@departments')->name('storefront.departments');
Route::get('/store', 'StorefrontController@store')->name('storefront.store');
Route::get('/test-series', 'StorefrontController@testSeries')->name('storefront.test_series');
Route::get('/verify-certificate/{code?}', 'StorefrontController@verifyCertificate')->name('storefront.verify_certificate');
Route::get('/verify-cert/{code?}', 'StorefrontController@verifyCertificate')->name('storefront.verify_cert');
Route::get('/locale/{locale}', 'LocaleController@switchLocale')->where('locale', 'en|roman')->name('locale.switch');

// Public Navigation Aliases & Anchors
Route::get('/about', function () {
    return redirect()->to(url('/#about'));
})->name('public.about');

Route::get('/admissions', function () {
    return redirect()->to(url('/#about'));
})->name('public.admissions');

Route::get('/contact', function () {
    return redirect()->to(url('/#contact'));
})->name('public.contact');

Route::get('/faq', function () {
    return redirect()->to(url('/#faq'));
})->name('public.faq');

// Public Frontend CRM & Coupon APIs (CSRF-protected & rate-limited)
Route::group(['middleware' => 'throttle:15,1'], function () {
    Route::post('/api/enquiry/submit', 'SupportTeam\CustomerController@submitPublicEnquiry')->name('public.enquiry.submit');
    Route::post('/api/leads/log', 'SupportTeam\CustomerController@logPublicLead')->name('public.leads.log');
    Route::post('/api/coupons/apply', 'SupportTeam\CouponController@applyCheckout')->name('public.coupons.apply');
});

// Simple Zikr & Durood Community Sanctuary
Route::get('/zikr-durood', 'ZikrController@index')->name('storefront.zikr_durood');
Route::post('/zikr-durood/submit', 'ZikrController@submit')->middleware('throttle:30,1')->name('storefront.zikr_submit');

// Taqwa Coins Community Leaderboard
Route::get('/leaderboard', 'CoinLeaderboardController@index')->name('storefront.leaderboard');
Route::get('/coins/leaderboard', 'CoinLeaderboardController@index');

// Public R2 Asset Redirector (covers, community media, profile avatars — excludes paid store_pdfs)
Route::get('/media/r2/{folder}/{filename}', function ($folder, $filename) {
    $r2 = app(\App\Services\R2StorageService::class);
    if (!$r2->isConfigured()) {
        abort(404);
    }
    return redirect()->away($r2->presignedGetUrl("{$folder}/{$filename}", 3600));
})->where([
    'folder' => 'store_covers|community|profiles',
    'filename' => '[A-Za-z0-9._-]+',
])->name('media.r2');

// Smart Mobile & Web Halqa Deep Linking (Authenticated & enrollment-checked below)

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
Route::get('/logout', 'Auth\LoginController@logout');

// Email OTP Authentication Routes (Login, Signup, Forgot Password — rate-limited)
Route::group(['prefix' => 'auth/otp', 'middleware' => 'throttle:10,1'], function () {
    Route::post('/send', 'Auth\OtpAuthController@sendOtp')->name('otp.send');
    Route::post('/verify-login', 'Auth\OtpAuthController@verifyLogin')->name('otp.verify_login');
    Route::post('/verify-signup', 'Auth\OtpAuthController@verifySignup')->name('otp.verify_signup');
    Route::post('/verify-forgot-password', 'Auth\OtpAuthController@verifyForgotPassword')->name('otp.verify_forgot_password');
});
Route::post('/auth/quick-enroll-auth', 'Auth\OtpAuthController@quickEnrollAuth')->middleware('throttle:10,1')->name('auth.quick_enroll');

// Teacher & Admin Two-Factor Authentication (2FA) Challenge Routes
Route::get('/two-factor-challenge', 'Auth\TwoFactorController@showChallenge')->name('2fa.challenge');
Route::post('/two-factor-challenge', 'Auth\TwoFactorController@verifyChallenge')->middleware('throttle:10,1')->name('2fa.verify');
Route::post('/two-factor-resend', 'Auth\TwoFactorController@resendEmailOtp')->middleware('throttle:5,1')->name('2fa.resend');
Route::post('/two-factor-cancel', 'Auth\TwoFactorController@cancelChallenge')->name('2fa.cancel');
Route::get('/two-factor-setup', 'Auth\TwoFactorController@showSetup')->name('2fa.setup');
Route::post('/two-factor-setup', 'Auth\TwoFactorController@completeSetup')->middleware('throttle:10,1')->name('2fa.setup.store');

Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home.redirect');

// Authenticated Learning Platform
Route::group(['middleware' => 'auth'], function () {

    Route::get('/join/{room_id}', 'SupportTeam\LiveSessionController@smartJoin')->name('live_sessions.smart_join');

    Route::get('/dashboard', 'HomeController@dashboard')->name('dashboard');

    Route::group(['prefix' => 'my_account'], function() {
        Route::get('/', 'MyAccountController@edit_profile')->name('my_account');
        Route::put('/', 'MyAccountController@update_profile')->name('my_account.update');
        Route::put('/change_password', 'MyAccountController@change_pass')->name('my_account.change_pass');
        Route::post('/two-factor/authenticator/prepare', 'Auth\TwoFactorController@prepareAuthenticator')->name('my_account.2fa.auth_prepare');
        Route::post('/two-factor/authenticator/confirm', 'Auth\TwoFactorController@confirmAuthenticator')->name('my_account.2fa.auth_confirm');
        Route::post('/two-factor/email/send', 'Auth\TwoFactorController@sendEmailSetupOtp')->middleware('throttle:5,1')->name('my_account.2fa.email_send');
        Route::post('/two-factor/email/enable', 'Auth\TwoFactorController@enableEmail2fa')->name('my_account.2fa.email_enable');
        Route::post('/two-factor/recovery-codes', 'Auth\TwoFactorController@regenerateRecoveryCodes')->name('my_account.2fa.recovery_codes');
        Route::post('/two-factor/disable', 'Auth\TwoFactorController@disable')->name('my_account.2fa.disable');
    });

    Route::post('/admin/security/two-factor-policy', 'Auth\TwoFactorController@updatePolicy')->name('admin.2fa.policy');
    Route::post('/users/{id}/two-factor/reset', 'Auth\TwoFactorController@adminResetUser2fa')->name('users.2fa_reset');

    /*************** Support Team *****************/
    Route::group(['namespace' => 'SupportTeam'], function(){

        /*************** Enrollments & Razorpay *****************/
        Route::group(['prefix' => 'enrollments'], function(){
            Route::get('/', 'EnrollmentController@index')->name('enrollments.index');
            Route::get('my_courses', 'EnrollmentController@index')->name('enrollments.my_courses');
            Route::get('checkout/{slug}', 'EnrollmentController@checkout')->name('enrollments.checkout');
            Route::post('create_order', 'EnrollmentController@createOrder')->middleware('throttle:20,1')->name('enrollments.create_order');
            Route::post('capture_razorpay', 'EnrollmentController@captureRazorpay')->middleware('throttle:20,1')->name('enrollments.capture_razorpay');
            Route::post('{enrollment_id}/marksheet', 'EnrollmentController@saveMarksheet')->name('enrollments.save_marksheet')->middleware('teamSAT');
            Route::get('refund_queue', 'EnrollmentController@refundQueue')->name('enrollments.refund_queue')->middleware('teamAccount');
            Route::post('process_refund/{enrollment_id}', 'EnrollmentController@processRefund')->name('enrollments.process_refund')->middleware('teamAccount');
        });

        /*************** Live Sessions & Recordings *****************/
        Route::group(['prefix' => 'live_sessions'], function(){
            Route::get('/', 'LiveSessionController@index')->name('live_sessions.index');
            Route::post('/', 'LiveSessionController@store')->name('live_sessions.store')->middleware('teamSAT');
            Route::get('join/{session_id}', 'LiveSessionController@join')->name('live_sessions.join');
            Route::get('test/{key}', 'LiveSessionController@classTest')->name('live_sessions.test');
            Route::post('test/{key}/submit', 'LiveSessionController@submitClassTest')->name('live_sessions.test_submit');
            Route::patch('{session_id}/status', 'LiveSessionController@updateStatus')->name('live_sessions.update_status')->middleware('teamSAT');
            Route::patch('{session_id}/toggles', 'LiveSessionController@updateToggles')->name('live_sessions.update_toggles')->middleware('teamSAT');
            Route::put('recording/{session_id}', 'LiveSessionController@updateRecording')->name('live_sessions.update_recording')->middleware('teamSAT');
            Route::delete('{session_id}', 'LiveSessionController@destroy')->name('live_sessions.destroy')->middleware('teamSAT');
        });

        /*************** YouTube Channel OAuth (Admin) & Direct Resumable Upload (Admin + Teacher) *****************/
        Route::group(['prefix' => 'admin/youtube', 'middleware' => 'teamSA'], function () {
            Route::get('connect', 'YouTubeController@connect')->name('admin.youtube.connect');
            Route::get('callback', 'YouTubeController@callback')->name('admin.youtube.callback');
        });

        Route::group(['prefix' => 'recordings/youtube', 'middleware' => 'teamSAT'], function () {
            Route::post('init', 'YouTubeController@initUpload')->name('recordings.youtube.init');
            Route::post('complete', 'YouTubeController@completeUpload')->name('recordings.youtube.complete');
        });

        /*************** Main Store Upload, Toggle, Coin Purchase & Access *****************/
        Route::group(['prefix' => 'store'], function () {
            Route::post('/', 'CoinStoreController@store')->name('storefront.store.upload')->middleware('teamSAT');
            Route::put('{product_id}', 'CoinStoreController@update')->name('storefront.store.update')->middleware('teamSAT');
            Route::patch('{product_id}/toggle-status', 'CoinStoreController@toggleStatus')->name('storefront.store.toggle_status')->middleware('teamSAT');
            Route::post('{product_id}/buy', 'CoinStoreController@buy')->name('storefront.store.buy');
            Route::get('{product_id}/download', 'CoinStoreController@download')->name('storefront.store.download');
            Route::delete('{product_id}', 'CoinStoreController@destroy')->name('storefront.store.destroy')->middleware('teamSAT');
        });

        /*************** Hifz-ul-Qur'an Daily Tracker *****************/
        Route::group(['prefix' => 'hifz'], function(){
            Route::get('/', 'HifzLogController@index')->name('hifz.index');
            Route::post('/', 'HifzLogController@store')->name('hifz.store')->middleware('teamSAT');
            Route::post('toggle-feature', 'HifzLogController@toggleFeature')->name('hifz.toggle_feature')->middleware('teamSA');
            Route::delete('{hifz_id}', 'HifzLogController@destroy')->name('hifz.destroy')->middleware('teamSAT');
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

        Route::resource('students', 'StudentRecordController')->except(['index']);
        Route::resource('users', 'UserController')->except(['create']);
        Route::resource('classes', 'MyClassController')->except(['create', 'show']);
        Route::resource('sections', 'SectionController')->except(['create', 'show']);
        Route::resource('subjects', 'SubjectController')->except(['create', 'show']);
        Route::resource('grades', 'GradeController')->except(['create', 'show']);
        Route::resource('exams', 'ExamController')->except(['create', 'show']);
        Route::resource('payments', 'PaymentController');
        Route::resource('announcements', 'AnnouncementController')->only(['index', 'store', 'update', 'destroy'])->middleware('teamSA');
        Route::post('announcements/toggle/{announcement_id}', 'AnnouncementController@toggle')->name('announcements.toggle')->middleware('teamSA');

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
            Route::post('enquiries/{enquiry_id}/status', 'CustomerController@updateEnquiryStatus')->name('admin.customers.enquiries.status');
            Route::delete('enquiries/{enquiry_id}', 'CustomerController@deleteEnquiry')->name('admin.customers.enquiries.destroy');

            Route::get('ai-leads', 'CustomerController@aiLeads')->name('admin.customers.ai_leads');
            Route::post('ai-leads/{lead_id}/status', 'CustomerController@updateLeadStatus')->name('admin.customers.ai_leads.status');
            Route::post('ai-leads/{lead_id}/convert', 'CustomerController@convertLeadToLearner')->name('admin.customers.ai_leads.convert');
            Route::delete('ai-leads/{lead_id}', 'CustomerController@deleteLead')->name('admin.customers.ai_leads.destroy');
        });

        /*************** Website Traffic & Google Analytics *****************/
        Route::group(['prefix' => 'admin/traffic', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'TrafficController@index')->name('admin.traffic.index');
            Route::post('ga-settings', 'TrafficController@saveGaSettings')->name('admin.traffic.ga_settings');
        });

        /*************** Email Campaigns *****************/
        Route::group(['prefix' => 'admin/email-campaigns', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'EmailCampaignController@index')->name('admin.campaigns.index');
            Route::post('/', 'EmailCampaignController@store')->name('admin.campaigns.store');
            Route::get('{campaign_id}', 'EmailCampaignController@show')->name('admin.campaigns.show');
            Route::post('{campaign_id}/duplicate', 'EmailCampaignController@duplicate')->name('admin.campaigns.duplicate');
            Route::delete('{campaign_id}', 'EmailCampaignController@destroy')->name('admin.campaigns.destroy');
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

        /*************** Unified Community & Batch Chat Panel (All Roles) *****************/
        Route::group(['prefix' => 'chat'], function(){
            Route::get('/', 'CommunityController@index')->name('chat.index');
            Route::post('channel', 'CommunityController@storeCommunity')->name('chat.store_channel');
            Route::get('{community_id}/messages', 'CommunityController@getMessages')->name('chat.messages');
            Route::post('{community_id}/send', 'CommunityController@sendMessage')->name('chat.send');
            Route::post('{community_id}/toggle-announcement', 'CommunityController@toggleAnnouncementOnly')->name('chat.toggle_announcement');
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

        /*************** Admin Personalized Push Notifications *****************/
        Route::group(['prefix' => 'admin/push-notifications', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'PushNotificationController@index')->name('admin.push_notifications.index');
            Route::post('/', 'PushNotificationController@store')->name('admin.push_notifications.store');
            Route::delete('{notification_id}', 'PushNotificationController@destroy')->name('admin.push_notifications.destroy');
        });

        /*************** User Notifications Inbox & Live Polling *****************/
        Route::group(['prefix' => 'notifications'], function(){
            Route::get('/', 'PushNotificationController@studentInbox')->name('notifications.index');
            Route::get('poll', 'PushNotificationController@poll')->name('notifications.poll');
            Route::post('{recipient_id}/read', 'PushNotificationController@markRead')->name('notifications.read');
            Route::post('read-all', 'PushNotificationController@markAllRead')->name('notifications.read_all');
        });

        Route::group(['prefix' => 'admin/faculty', 'middleware' => 'teamSA'], function(){
            Route::get('/', 'FacultyController@index')->name('admin.faculty.index');
            Route::post('/', 'FacultyController@store')->name('admin.faculty.store');
            Route::get('{faculty_id}', 'FacultyController@show')->name('admin.faculty.show');
            Route::put('{faculty_id}', 'FacultyController@update')->name('admin.faculty.update');
            Route::delete('{faculty_id}', 'FacultyController@destroy')->name('admin.faculty.destroy');
            Route::post('{faculty_id}/toggle-status', 'FacultyController@toggleStatus')->name('admin.faculty.toggle_status');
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
