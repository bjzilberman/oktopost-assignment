<?php
declare(strict_types=1);

namespace App\Controllers;

final class AuthController
{
    private \App\Services\AuthService $auth;

    public function __construct(\App\Services\AuthService $auth)
    {
        $this->auth = $auth;
    }

    public function login(): void
    {
        $raw = Flight::request()->getBody() ?? '';
        $data = json_decode($raw, true);
        if (!is_array($data)) $data = [];

        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($email === '' || $password === '') {
            Flight::json(['ok' => false, 'error' => 'Email and password are required'], 400);
            return;
        }

        $token = $this->auth->loginLocal($email, $password);
        if (!$token) {
            Flight::json(['ok' => false, 'error' => 'Invalid credentials'], 401);
            return;
        }

        Flight::json(['ok' => true, 'token' => $token]);
    }
}
