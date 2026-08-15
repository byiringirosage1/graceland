<?php

declare(strict_types=1);

namespace Core;

class View
{
    private static array $shared = [];

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    public static function render(string $view, array $data = []): string
    {
        $path = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($path)) {
            throw new \RuntimeException("View [{$view}] not found at {$path}");
        }

        $data = array_merge(self::$shared, $data);
        extract($data, EXTR_SKIP);

        ob_start();
        include $path;
        return ob_get_clean() ?: '';
    }

    public static function renderLayout(string $view, array $data = [], string $layout = 'layouts/main'): string
    {
        $data['content'] = self::render($view, $data);
        return self::render($layout, $data);
    }

    public static function partial(string $partial, array $data = []): string
    {
        return self::render('partials/' . $partial, $data);
    }

    public static function exists(string $view): bool
    {
        return file_exists(BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php');
    }
}
