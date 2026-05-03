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

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'brevo' => [
        'use_api' => env('BREVO_USE_API', false),
        'api_key' => env('BREVO_API_KEY'),
        'base_url' => env('BREVO_API_BASE_URL', 'https://api.brevo.com/v3'),
        'timeout' => (int) env('BREVO_API_TIMEOUT', 15),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // 'paypal' => [
    //     'client_id' => env('PAYPAL_CLIENT_ID'),
    //     'secret'    => env('PAYPAL_CLIENT_SECRET'),
    //     'base_url'  => env('PAYPAL_MODE') === 'live'
    //         ? 'https://api-m.paypal.com'
    //         : 'https://api-m.sandbox.paypal.com',
    // ],

    'paypal' => [
        'mode' => env('PAYPAL_MODE', 'sandbox'),
        // Live credentials
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
        'base_url' => env('PAYPAL_BASE_URL', 'https://api-m.paypal.com'),
        'webhook_id'=> env('PAYPAL_WEBHOOK_ID_LIVE'),

        // Sandbox credentials
        'sandbox_client_id' => env('PAYPAL_SANDBOX_CLIENT_ID'),
        'sandbox_secret' => env('PAYPAL_SANDBOX_SECRET'),
        'sandbox_base_url' => env('PAYPAL_SANDBOX_BASE_URL', 'https://api-m.sandbox.paypal.com'),
        'sandbox_webhook_id'=> env('PAYPAL_WEBHOOK_ID_SANDBOX'),
        // Currency
        'currency' => env('PAYPAL_CURRENCY', 'USD'),
    ],


    'razorpay' => [
        // These values will be loaded dynamically from DB, fallback to env for local/dev
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'vimeo' => [
        'client_id' => env('VIMEO_CLIENT_ID'),
        'client_secret' => env('VIMEO_CLIENT_SECRET'),
        'access_token' => env('VIMEO_ACCESS_TOKEN'),
    ],

    'videosdk' => [
        'api_key' => env('VIDEOSDK_API_KEY'),
        'secret' => env('VIDEOSDK_SECRET'),
        'base_url' => env('VIDEOSDK_BASE_URL', 'https://api.videosdk.live'),
        'timeout' => (int) env('VIDEOSDK_TIMEOUT', 15),
    ],

    // 'shared_auth' => [
    //     'cookie_name' => env('SHARED_AUTH_COOKIE', 'shared_api_token'),
    //     'cookie_domain' => env('SESSION_DOMAIN'),
    //     'cookie_path' => env('SESSION_PATH', '/'),
    //     'cookie_secure' => env('SESSION_SECURE_COOKIE', true),
    //     'cookie_same_site' => env('SESSION_SAME_SITE', 'none'),
    //     'cookie_ttl' => (int) env('SHARED_AUTH_COOKIE_TTL', 60 * 24 * 30),
    // ],


    'shared_auth' => [
        'cookie_name' => env('SHARED_AUTH_COOKIE', 'shared_api_token'),
        'cookie_domain' => env('SHARED_AUTH_COOKIE_DOMAIN', env('SESSION_DOMAIN')),
        'cookie_path' => env('SESSION_PATH', '/'),
        'cookie_secure' => env('SHARED_AUTH_COOKIE_SECURE', env('SESSION_SECURE_COOKIE', false)),
        'cookie_same_site' => env('SHARED_AUTH_COOKIE_SAME_SITE', env('SESSION_SAME_SITE', 'lax')),
        'cookie_ttl' => (int) env('SHARED_AUTH_COOKIE_TTL', 60 * 24 * 30),
    ],

    'authkey' => [
        'base_url' => env('AUTHKEY_BASE_URL', 'https://console.authkey.io/restapi/requestjson.php'),
        'token' => env('AUTHKEY_TOKEN'), // e.g. e56fee041ac05725
        'wid' => env('AUTHKEY_WID', '25883'),
        'country_code' => env('AUTHKEY_DEFAULT_COUNTRY_CODE', '91'),
        'type' => env('AUTHKEY_MESSAGE_TYPE', 'text'),
    ],
];
