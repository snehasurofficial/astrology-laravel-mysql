<?php

$defaultCorsOrigins = 'https://astrorajumaharaj.com,https://admin.astrorajumaharaj.com,https://ecommerce.astrorajumaharaj.com,https://jyotish.astrorajumaharaj.com,https://astrologer.flexcellents.com,http://localhost,http://localhost:8000,http://127.0.0.1,http://127.0.0.1:8000,http://localhost:5173';

$allowedOrigins = array_values(array_filter(array_map('trim', explode(
    ',',
    env('CORS_ALLOWED_ORIGINS', $defaultCorsOrigins)
))));

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => $allowedOrigins,
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => env('CORS_SUPPORTS_CREDENTIALS', true),
];
