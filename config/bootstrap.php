<?php

declare(strict_types=1);

/**
 * Graceland Tourism - Application Bootstrap
 */

define('BASE_PATH', dirname(__DIR__));
define('START_TIME', microtime(true));

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Autoload
$autoload = BASE_PATH . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require $autoload;
} else {
    // Fallback PSR-4 autoloader when Composer not yet installed
    spl_autoload_register(function (string $class): void {
        $prefixes = [
            'App\\' => BASE_PATH . '/app/',
            'Core\\' => BASE_PATH . '/core/',
        ];
        foreach ($prefixes as $prefix => $baseDir) {
            if (str_starts_with($class, $prefix)) {
                $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
                $file = $baseDir . $relative . '.php';
                if (file_exists($file)) {
                    require $file;
                    return;
                }
            }
        }
    });
    require BASE_PATH . '/app/Helpers/functions.php';
    // Multi-class model file (PSR-4 single-class exception)
    require_once BASE_PATH . '/app/Models/Support.php';
}

// Ensure Support models are loaded when Composer is used
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/app/Models/Support.php';
}

// Load .env
$envFile = BASE_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\"'");
        $_ENV[$name] = $value;
        putenv("{$name}={$value}");
    }
} elseif (file_exists(BASE_PATH . '/.env.example')) {
    // Copy example for local use if .env missing
    copy(BASE_PATH . '/.env.example', $envFile);
    // Re-read
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\"'");
        $_ENV[$name] = $value;
        putenv("{$name}={$value}");
    }
}

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
