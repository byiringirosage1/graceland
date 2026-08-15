<?php

declare(strict_types=1);

namespace Core;

class Router
{
    private array $routes = [];
    private array $groupStack = [];
    private array $namedRoutes = [];

    public function get(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('GET', $uri, $action, $name);
    }

    public function post(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('POST', $uri, $action, $name);
    }

    public function put(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('PUT', $uri, $action, $name);
    }

    public function patch(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('PATCH', $uri, $action, $name);
    }

    public function delete(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('DELETE', $uri, $action, $name);
    }

    public function group(array $attributes, callable $callback): void
    {
        $this->groupStack[] = $attributes;
        $callback($this);
        array_pop($this->groupStack);
    }

    private function addRoute(string $method, string $uri, array|callable $action, ?string $name = null): self
    {
        $prefix = '';
        $middleware = [];
        $namespace = '';

        foreach ($this->groupStack as $group) {
            $prefix .= $group['prefix'] ?? '';
            $middleware = array_merge($middleware, $group['middleware'] ?? []);
            $namespace = $group['namespace'] ?? $namespace;
        }

        $uri = '/' . trim($prefix . '/' . trim($uri, '/'), '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        if (is_array($action) && is_string($action[0]) && $namespace) {
            $action[0] = $namespace . '\\' . ltrim($action[0], '\\');
        }

        $route = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
            'middleware' => $middleware,
            'name' => $name,
        ];

        $this->routes[] = $route;

        if ($name) {
            $this->namedRoutes[$name] = $uri;
        }

        return $this;
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        $uri = $request->uri();

        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['uri']);

            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                foreach ($route['middleware'] as $mw) {
                    $middlewareClass = $this->resolveMiddleware($mw);
                    $result = (new $middlewareClass())->handle($request);
                    if ($result instanceof Response) {
                        return $result;
                    }
                }

                return $this->runAction($route['action'], $params, $request);
            }
        }

        return Response::view('errors/404', ['title' => 'Page Not Found'], 404);
    }

    private function convertToRegex(string $uri): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }

    private function runAction(array|callable $action, array $params, Request $request): Response
    {
        if (is_callable($action) && !is_array($action)) {
            $result = $action($request, ...array_values($params));
            return $result instanceof Response ? $result : Response::make((string) $result);
        }

        [$controller, $method] = $action;

        if (!class_exists($controller)) {
            throw new \RuntimeException("Controller {$controller} not found.");
        }

        $instance = new $controller();

        if (!method_exists($instance, $method)) {
            throw new \RuntimeException("Method {$method} not found on {$controller}.");
        }

        $result = $instance->$method($request, ...array_values($params));
        return $result instanceof Response ? $result : Response::make((string) $result);
    }

    private function resolveMiddleware(string $name): string
    {
        $map = [
            'auth' => \App\Middleware\AuthMiddleware::class,
            'guest' => \App\Middleware\GuestMiddleware::class,
            'admin' => \App\Middleware\AdminMiddleware::class,
            'csrf' => \App\Middleware\CsrfMiddleware::class,
            'api.auth' => \App\Middleware\ApiAuthMiddleware::class,
            'rate.limit' => \App\Middleware\RateLimitMiddleware::class,
        ];

        return $map[$name] ?? $name;
    }

    public function route(string $name, array $params = []): string
    {
        $uri = $this->namedRoutes[$name] ?? '#';
        foreach ($params as $key => $value) {
            $uri = str_replace('{' . $key . '}', (string) $value, $uri);
        }
        return url($uri);
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
