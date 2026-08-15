<?php

declare(strict_types=1);

return [
    'stripe' => [
        'key' => env('STRIPE_KEY', ''),
        'secret' => env('STRIPE_SECRET', ''),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
    ],
    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID', ''),
        'secret' => env('PAYPAL_SECRET', ''),
        'mode' => env('PAYPAL_MODE', 'sandbox'),
    ],
    'mtn_momo' => [
        'api_key' => env('MTN_MOMO_API_KEY', ''),
        'user_id' => env('MTN_MOMO_USER_ID', ''),
        'subscription_key' => env('MTN_MOMO_SUBSCRIPTION_KEY', ''),
    ],
    'airtel_money' => [
        'client_id' => env('AIRTEL_MONEY_CLIENT_ID', ''),
        'secret' => env('AIRTEL_MONEY_SECRET', ''),
    ],
];
