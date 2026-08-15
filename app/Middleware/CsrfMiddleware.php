<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Request;
use Core\Response;
use Core\Session;

class CsrfMiddleware
{
    public function handle(Request $request): ?Response
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            if ($request->isApi()) {
                return null; // API uses JWT
            }
            $token = $request->input('_csrf_token')
                ?? $request->header('X-CSRF-TOKEN')
                ?? '';
            if (!Session::verifyCsrf((string) $token)) {
                if ($request->isAjax()) {
                    return Response::json(['success' => false, 'message' => 'Invalid CSRF token.'], 419);
                }
                Session::flash('error', 'Session expired. Please try again.');
                return Response::back();
            }
        }
        return null;
    }
}
