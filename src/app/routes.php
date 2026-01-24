<?php
declare(strict_types=1);

Flight::route('POST /login', function () {
    Flight::AuthController()->login();
});

Flight::route('GET /spots', function () {
});

Flight::route('POST /reservations', function () {
});

Flight::route('PUT /reservations/@id/complete', function ($id) {
});
