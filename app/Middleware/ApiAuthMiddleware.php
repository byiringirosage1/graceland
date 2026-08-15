<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Request;
use Core\Response;
use App\Services\JwtService;

class ApiAuthMiddleware
{
    public function handle(Request $request): ?Response
    {
        $token = $request->bearerToken();
        if (!$token) {
            return Response::json(['success' => false, 'message' => 'Bearer token required'], 401);
        }

        $payload = JwtService::decode($token);
        if (!$payload) {
            return Response::json(['success' => false, 'message' => 'Invalid or expired token'], 401);
        }

        $request->setAttribute('api_user_id', $payload['sub'] ?? null);
        $request->setAttribute('api_user', $payload);
        return null;
    }
}
