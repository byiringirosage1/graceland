<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Request;
use Core\Response;
use Core\Session;

class GuestMiddleware
{
    public function handle(Request $request): ?Response
    {
        if (Session::has('user')) {
            $user = Session::get('user');
            if (in_array((int) ($user['role_id'] ?? 0), [1, 2, 3, 4, 6], true)) {
                return Response::redirect(url('/admin'));
            }
            return Response::redirect(url('/dashboard'));
        }
        return null;
    }
}
