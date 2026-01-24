<?php
declare(strict_types=1);

namespace App\Services;

final class AuthService
{
    private \Medoo\Medoo $db;
    private JwtService $jwt;

    public function __construct(\Medoo\Medoo $db, JwtService $jwt)
    {
        $this->db = $db;
        $this->jwt = $jwt;
    }

    public function loginLocal(string $email, string $password): ?string
    {
        $user = $this->db->get('users', '*', [
            'email' => $email,
            'auth_provider' => 'local',
        ]);

        if (!$user || empty($user['password_hash'])) return null;
        if (!password_verify($password, (string)$user['password_hash'])) return null;

        return $this->jwt->mint((int)$user['id'], (string)$user['email']);
    }
}
