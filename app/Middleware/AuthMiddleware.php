<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Request;
use Core\Response;
use Core\Session;

class AuthMiddleware
{
    public function handle(Request $request): ?Response
    {
        if (!Session::has('user')) {
            Session::flash('error', 'Please log in to continue.');
            Session::set('url.intended', $request->uri());
            if ($request->isAjax() || $request->isApi()) {
                return Response::json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }
            return Response::redirect(url('/login'));
        }
        return null;
    }
}
