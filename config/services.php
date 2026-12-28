<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'fonnte' => [
        'api_url' => env('FONNTE_API_URL', 'https://api.fonnte.com/send'),
        'token' => env('FONNTE_TOKEN'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'),
    ],

    'google_analytics' => [
        'measurement_id' => env('GA4_MEASUREMENT_ID', env('GA_MEASUREMENT_ID')),
        'property_id' => env('GA4_PROPERTY_ID', env('GA_PROPERTY_ID')),
        'credentials_path' => env('GA4_CREDENTIALS_PATH', env('GA_CREDENTIALS_PATH', 'storage/app/klik-farmasi-4c16d61d3531.json')),
        'cache_hours' => env('GA4_CACHE_HOURS', env('GA_CACHE_HOURS', 24)),
        'fallback_total_visits' => env('GA_TOTAL_VISITS', 14820),
        'fallback_monthly_visitors' => env('GA_MONTHLY_VISITORS', 1945),
        'fallback_region_count' => env('GA_REGION_COUNT', '18 Kota/Kab'),
    ],

];
