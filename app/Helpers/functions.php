<?php

declare(strict_types=1);

/**
 * Global helper functions for Graceland Tourism
 */

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }
        return match (strtolower((string) $value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            'empty', '(empty)' => '',
            default => $value,
        };
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return \Core\App::getInstance()->config($key, $default);
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = rtrim(config('app.url', ''), '/');
        if ($path === '' || $path === '/') {
            return $base . '/';
        }
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        $old = \Core\Session::getFlash('old') ?? [];
        // Re-read from shared view data if already consumed
        if (empty($old) && isset($GLOBALS['__old_input'])) {
            $old = $GLOBALS['__old_input'];
        }
        return $old[$key] ?? $default;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $token = \Core\Session::csrfToken();
        return '<input type="hidden" name="_csrf_token" value="' . e($token) . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \Core\Session::csrfToken();
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return \Core\Session::get('user');
    }
}

if (!function_exists('is_auth')) {
    function is_auth(): bool
    {
        return \Core\Session::has('user');
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        $user = auth_user();
        return $user && in_array((int) ($user['role_id'] ?? 0), [1, 2, 3, 4, 6], true);
    }
}

if (!function_exists('money')) {
    function money(float|int|string $amount, string $currency = 'USD'): string
    {
        $symbols = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'RWF' => 'FRw ', 'KES' => 'KSh '];
        $symbol = $symbols[$currency] ?? $currency . ' ';
        return $symbol . number_format((float) $amount, 2);
    }
}

if (!function_exists('str_limit')) {
    function str_limit(string $text, int $limit = 100, string $end = '...'): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return mb_substr($text, 0, $limit) . $end;
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text) ?? '';
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text) ?: $text;
        $text = preg_replace('~[^-\w]+~', '', $text) ?? '';
        $text = trim($text, '-');
        $text = strtolower($text);
        return $text ?: 'n-a';
    }
}

if (!function_exists('uuid')) {
    function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        return \Core\App::getInstance()->router()->route($name, $params);
    }
}

if (!function_exists('redirect_to')) {
    function redirect_to(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('storage_path')) {
    function storage_path(string $path = ''): string
    {
        return BASE_PATH . '/storage' . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return BASE_PATH . '/public' . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('now')) {
    function now(string $format = 'Y-m-d H:i:s'): string
    {
        return date($format);
    }
}

if (!function_exists('active_class')) {
    function active_class(string $path, string $class = 'active'): string
    {
        $current = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
        $check = rtrim(parse_url(url($path), PHP_URL_PATH) ?: $path, '/') ?: '/';
        $base = rtrim(parse_url(url('/'), PHP_URL_PATH) ?: '', '/') ?: '';

        if ($check === $base || $check === '/') {
            return ($current === $base || $current === $base . '/index.php' || $current === '/') ? $class : '';
        }

        return ($current === $check || str_starts_with($current, $check . '/')) ? $class : '';
    }
}

if (!function_exists('stars')) {
    function stars(float $rating): string
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($rating >= $i) {
                $html .= '<i class="fas fa-star"></i>';
            } elseif ($rating >= $i - 0.5) {
                $html .= '<i class="fas fa-star-half-alt"></i>';
            } else {
                $html .= '<i class="far fa-star"></i>';
            }
        }
        return $html;
    }
}

if (!function_exists('booking_number')) {
    function booking_number(): string
    {
        return 'GLT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}

if (!function_exists('invoice_number')) {
    function invoice_number(): string
    {
        return 'INV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
