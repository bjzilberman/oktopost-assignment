<?php
declare(strict_types=1);

$config = require __DIR__ . '/Config/config.php';

Flight::register('config', \ArrayObject::class, [$config]);

Flight::register('db', \Medoo\Medoo::class, [[$config['db']]]);

// todo: register classes later (lazy services/controllers)
// jwt service
// auth service
// spots service
// reservation service
// auth controller
// spots controller
// reservation controller