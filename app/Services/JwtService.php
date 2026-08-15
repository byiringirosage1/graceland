<?php

declare(strict_types=1);

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    public static function encode(array $payload): string
    {
        $now = time();
        $claims = array_merge([
            'iss' => config('jwt.issuer'),
            'iat' => $now,
            'exp' => $now + config('jwt.expiry', 86400),
        ], $payload);

        if (class_exists(JWT::class)) {
            return JWT::encode($claims, config('jwt.secret'), config('jwt.algo', 'HS256'));
        }

        // Fallback HMAC JWT without library
        return self::encodeFallback($claims);
    }

    public static function decode(string $token): ?array
    {
        try {
            if (class_exists(JWT::class)) {
                $decoded = JWT::decode($token, new Key(config('jwt.secret'), config('jwt.algo', 'HS256')));
                return (array) $decoded;
            }
            return self::decodeFallback($token);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private static function encodeFallback(array $payload): string
    {
        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $body = self::base64UrlEncode(json_encode($payload));
        $sig = self::base64UrlEncode(hash_hmac('sha256', "{$header}.{$body}", config('jwt.secret'), true));
        return "{$header}.{$body}.{$sig}";
    }

    private static function decodeFallback(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        [$header, $body, $sig] = $parts;
        $expected = self::base64UrlEncode(hash_hmac('sha256', "{$header}.{$body}", config('jwt.secret'), true));
        if (!hash_equals($expected, $sig)) {
            return null;
        }
        $payload = json_decode(self::base64UrlDecode($body), true);
        if (!$payload || ($payload['exp'] ?? 0) < time()) {
            return null;
        }
        return $payload;
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }
}
