<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Graceland Tourism'),
    'env' => env('APP_ENV', 'local'),
    'debug' => filter_var(env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN),
    'url' => env('APP_URL', 'http://localhost/graceland/public'),
    'key' => env('APP_KEY', ''),
    'timezone' => 'Africa/Kigali',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'available_locales' => ['en', 'fr', 'rw', 'es', 'de', 'ar'],
];
