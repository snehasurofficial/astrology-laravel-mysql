<?php

$defaultStatefulDomains = 'astrorajumaharaj.com,admin.astrorajumaharaj.com,ecommerce.astrorajumaharaj.com,jyotish.astrorajumaharaj.com';

$configuredStateful = env('SANCTUM_STATEFUL_DOMAINS', $defaultStatefulDomains);

$statefulDomains = array_values(array_filter(array_map('trim', explode(',', $configuredStateful))));

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains
    |--------------------------------------------------------------------------
    */

    'stateful' => $statefulDomains,

    /*
    |--------------------------------------------------------------------------
    | Sanctum Guards
    |--------------------------------------------------------------------------
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Expiration Minutes
    |--------------------------------------------------------------------------
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Sanctum Middleware
    |--------------------------------------------------------------------------
    */

    'middleware' => [
        'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
        'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
    ],

];
