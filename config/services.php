<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID', env('SES_KEY')),
        'secret' => env('AWS_SECRET_ACCESS_KEY', env('SES_SECRET')),
        'region' => env('AWS_DEFAULT_REGION', env('SES_REGION', 'ap-south-1')),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'razorpay' => [
        'key' => env('RAZORPAY_KEY') ?: env('RAZORPAY_KEY_ID'),
        'secret' => env('RAZORPAY_SECRET') ?: env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
        'currency' => env('RAZORPAY_CURRENCY', 'INR'),
    ],

    'api' => [
        'access_key' => env('API_ACCESS_KEY'),
    ],

    'youtube' => [
        'client_id' => env('YOUTUBE_CLIENT_ID'),
        'client_secret' => env('YOUTUBE_CLIENT_SECRET'),
        'redirect_uri' => env('YOUTUBE_REDIRECT_URI', 'https://www.altaqwainstitute.in/admin/youtube/callback'),
        'refresh_token' => env('YOUTUBE_REFRESH_TOKEN'),
    ],

];
