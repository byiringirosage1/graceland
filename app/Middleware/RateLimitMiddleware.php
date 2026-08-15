<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Database;
use Core\Request;
use Core\Response;

class RateLimitMiddleware
{
    public function handle(Request $request): ?Response
    {
        $key = 'rl:' . $request->ip() . ':' . $request->uri();
        $max = (int) env('RATE_LIMIT_ATTEMPTS', 60);
        $decay = (int) env('RATE_LIMIT_DECAY', 60);

        try {
            $db = Database::getInstance();
            $db->query('DELETE FROM rate_limits WHERE expires_at < NOW()');
            $row = $db->fetch('SELECT * FROM rate_limits WHERE `key` = ?', [$key]);

            if (!$row) {
                $db->insert('rate_limits', [
                    'key' => $key,
                    'hits' => 1,
                    'expires_at' => date('Y-m-d H:i:s', time() + $decay),
                ]);
                return null;
            }

            if ((int) $row['hits'] >= $max) {
                return Response::json([
                    'success' => false,
                    'message' => 'Too many requests. Please try again later.',
                ], 429);
            }

            $db->update('rate_limits', ['hits' => (int) $row['hits'] + 1], '`key` = ?', [$key]);
        } catch (\Throwable $e) {
            // Fail open if rate_limits table missing
        }

        return null;
    }
}
