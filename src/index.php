<?php
require 'vendor/autoload.php';

Flight::register('db', \Medoo\Medoo::class, [[
    'database_type' => 'mysql',
    'server'        => $_ENV['DB_HOST'],
    'database_name' => $_ENV['DB_NAME'],
    'username'      => $_ENV['DB_USER'],
    'password'      => $_ENV['DB_PASS'],
    'charset'       => 'utf8mb4',
    'port'          => 3306,
]]);

Flight::route('/', function () {
    
});

Flight::start();