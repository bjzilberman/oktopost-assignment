<?php
declare(strict_types=1);

return [
    'db' => [
        'database_type' => 'mysql',
        'server'        => $_ENV['DB_HOST'] ?? 'mysql',
        'database_name' => $_ENV['DB_NAME'] ?? 'app_db',
        'username'      => $_ENV['DB_USER'] ?? 'app_user',
        'password'      => $_ENV['DB_PASS'] ?? 'app_password',
        'charset'       => 'utf8mb4',
        'port'          => 3306,
        'option'        => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ],
    ]
];
