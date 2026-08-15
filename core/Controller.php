<?php

declare(strict_types=1);

namespace Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/main'): Response
    {
        if ($layout) {
            $data['content'] = View::render($view, $data);
            return Response::view($layout, $data);
        }
        return Response::view($view, $data);
    }

    protected function adminView(string $view, array $data = []): Response
    {
        return $this->view($view, $data, 'layouts/admin');
    }

    protected function customerView(string $view, array $data = []): Response
    {
        return $this->view($view, $data, 'layouts/customer');
    }

    protected function json(mixed $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $url): Response
    {
        return Response::redirect($url);
    }

    protected function back(): Response
    {
        return Response::back();
    }

    protected function validate(Request $request, array $rules): array
    {
        $validator = new Validator($request->all(), $rules);
        if (!$validator->passes()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', $request->all());
            throw new ValidationException($validator->errors());
        }
        return $validator->validated();
    }

    protected function auth(): ?array
    {
        return Session::get('user');
    }

    protected function userId(): ?int
    {
        $user = $this->auth();
        return $user['id'] ?? null;
    }

    protected function requireAuth(): array
    {
        $user = $this->auth();
        if (!$user) {
            Session::flash('error', 'Please log in to continue.');
            throw new AuthException('Unauthenticated');
        }
        return $user;
    }
}
