<?php
declare(strict_types=1);

$config = require __DIR__ . '/Config/config.php';

Flight::register('config', \ArrayObject::class, [$config]);

Flight::register('db', \Medoo\Medoo::class, [[$config['db']]]); 

Flight::register('jwt', \App\Services\JwtService::class, [$config['jwt']]);

Flight::register('auth', \App\Services\AuthService::class, [
    function () { return Flight::db(); },
    function () { return Flight::jwt(); },
]);

Flight::register('spotEvents', \App\Services\SpotEvents::class, [
]);

Flight::register('reservationSvc', \App\Services\ReservationService::class, [
]);

Flight::register('AuthController', \App\Controllers\AuthController::class, [
    function () { return Flight::auth(); },
]);

Flight::register('SpotsController', \App\Controllers\SpotsController::class, [
]);

Flight::register('ReservationsController', \App\Controllers\ReservationsController::class, [
]);
