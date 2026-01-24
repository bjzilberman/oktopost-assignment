<?php
declare(strict_types=1);

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class JwtService
{
    private string $secret;
    private string $issuer;
    private int $ttl;

    public function __construct(array $cfg)
    {
        $this->secret = (string)$cfg['secret'];
        $this->issuer = (string)$cfg['issuer'];
        $this->ttl    = (int)$cfg['ttl_seconds'];
    }

    public function mint(int $userId, string $email): string
    {
        $now = time();
        $payload = [
            'iss' => $this->issuer,
            'iat' => $now,
            'exp' => $now + $this->ttl,
            'sub' => (string)$userId,
            'email' => $email,
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function verify(string $jwt): array
    {
        $decoded = JWT::decode($jwt, new Key($this->secret, 'HS256'));
        return (array)$decoded;
    }
}
