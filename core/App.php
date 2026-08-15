<?php

declare(strict_types=1);

namespace Core;

class App
{
    private static ?App $instance = null;
    private Router $router;
    private array $config = [];

    private function __construct()
    {
        $this->loadConfig();
        $this->router = new Router();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function config(string $key, mixed $default = null): mixed
    {
        $keys = explode('.', $key);
        $value = $this->config;
        foreach ($keys as $k) {
            if (!is_array($value) || !array_key_exists($k, $value)) {
                return $default;
            }
            $value = $value[$k];
        }
        return $value;
    }

    public function setConfig(array $config): void
    {
        $this->config = array_merge($this->config, $config);
    }

    private function loadConfig(): void
    {
        $configPath = BASE_PATH . '/config';
        foreach (glob($configPath . '/*.php') as $file) {
            $key = basename($file, '.php');
            $this->config[$key] = require $file;
        }
    }

    public function run(): void
    {
        Session::start();

        date_default_timezone_set($this->config('app.timezone', 'Africa/Kigali'));

        View::share('appName', $this->config('app.name', 'Graceland Tourism'));
        View::share('appUrl', $this->config('app.url', ''));
        View::share('currentUser', Session::get('user'));
        View::share('csrfToken', Session::csrfToken());
        View::share('flashSuccess', Session::getFlash('success'));
        View::share('flashError', Session::getFlash('error'));
        View::share('flashErrors', Session::getFlash('errors'));
        View::share('old', Session::getFlash('old') ?? []);

        $request = Request::capture();

        // Global CSRF for website form posts (API uses JWT)
        if (!$request->isApi() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $token = (string) ($request->input('_csrf_token') ?? $request->header('X-CSRF-TOKEN') ?? '');
            if (!Session::verifyCsrf($token)) {
                if ($request->isAjax()) {
                    Response::json(['success' => false, 'message' => 'Invalid CSRF token.'], 419)->send();
                    return;
                }
                Session::flash('error', 'Session expired. Please try again.');
                Response::back()->send();
                return;
            }
        }

        try {
            $response = $this->router->dispatch($request);
        } catch (ValidationException $e) {
            if ($request->isAjax() || $request->isApi()) {
                $response = Response::json(['success' => false, 'errors' => $e->errors()], 422);
            } else {
                $response = Response::back();
            }
        } catch (AuthException $e) {
            if ($request->isApi()) {
                $response = Response::json(['success' => false, 'message' => 'Unauthenticated'], 401);
            } else {
                $response = Response::redirect(url('/login'));
            }
        } catch (\Throwable $e) {
            if ($this->config('app.debug')) {
                $response = Response::make(
                    '<h1>Error</h1><pre>' . htmlspecialchars($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>',
                    500
                );
            } else {
                error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
                $response = Response::view('errors/500', ['title' => 'Server Error'], 500);
            }
        }

        $response->send();
    }
}
