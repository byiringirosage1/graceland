<?php

declare(strict_types=1);

return [
    'secret' => env('JWT_SECRET', 'change_me'),
    'expiry' => (int) env('JWT_EXPIRY', 86400),
    'issuer' => 'graceland-tourism',
    'algo' => 'HS256',
];
