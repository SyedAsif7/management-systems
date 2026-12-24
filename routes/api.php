<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — AL-TAQWA Locked Gateway & Razorpay Webhook
|--------------------------------------------------------------------------
*/

// Razorpay Server-to-Server Webhook (Authenticated strictly via X-Razorpay-Signature HMAC-SHA256)
Route::get('/webhooks/razorpay', function () {
    return response()->json([
        'status' => 'active',
        'endpoint' => 'razorpay_webhook',
        'method' => 'POST',
    ], 200);
})->name('webhooks.razorpay.status');

Route::post('/webhooks/razorpay', 'SupportTeam\EnrollmentController@handleRazorpayWebhook')
    ->middleware('throttle:60,1')
    ->name('webhooks.razorpay');

// All internal & mobile v1 APIs are locked behind API_ACCESS_KEY or authenticated session
Route::group(['middleware' => ['api.lock', 'throttle:30,1']], function () {
    Route::get('/user', function (Request $request) {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Authenticated user required.'], 401);
        }
        return $user;
    });

    Route::group(['prefix' => 'v1'], function () {
        // Announcements API
        Route::get('/announcements', 'Api\AnnouncementApiController@index')->name('api.announcements');

        // Live Halqas & Batches API
        Route::get('/batches/{room_id}/live', 'Api\LiveClassApiController@batchLive')->name('api.batch_live');
        Route::get('/student/halqas', 'Api\LiveClassApiController@studentHalqas')->name('api.student_halqas');

        // Zikr & Durood Community Stats API
        Route::get('/zikr/stats', 'ZikrController@stats')->name('api.zikr_stats');
    });
});
