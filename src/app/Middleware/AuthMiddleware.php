<?php
declare(strict_types=1);

namespace App\Middleware;

final class AuthMiddleware
{
    public static function requireAuth(): void
    {
        $hdr = Flight::request()->getHeader('Authorization') ?? '';
        if (!preg_match('/^Bearer\s+(.+)$/i', $hdr, $m)) {
            Flight::halt(401, json_encode(['ok' => false, 'error' => 'Missing Authorization Bearer token']));
        }

        try {
            $claims = Flight::jwt()->verify($m[1]);
            Flight::set('auth', [
                'user_id' => (int)($claims['sub'] ?? 0),
                'email' => (string)($claims['email'] ?? ''),
            ]);
        } catch (\Throwable $e) {
            Flight::halt(401, json_encode(['ok' => false, 'error' => 'Invalid or expired token']));
        }
    }
}
