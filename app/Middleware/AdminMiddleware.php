<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Request;
use Core\Response;
use Core\Session;

class AdminMiddleware
{
    private array $adminRoles = [1, 2, 3, 4, 5, 6];

    public function handle(Request $request): ?Response
    {
        $user = Session::get('user');
        if (!$user) {
            Session::flash('error', 'Admin access required.');
            return Response::redirect(url('/login'));
        }
        if (!in_array((int) ($user['role_id'] ?? 0), $this->adminRoles, true)) {
            Session::flash('error', 'You do not have permission to access this area.');
            return Response::redirect(url('/'));
        }
        return null;
    }
}
