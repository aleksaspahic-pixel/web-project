<?php

require_once __DIR__ . '/../../Controllers/AuthController.php';

Flight::route('POST /api/auth/register', function () {
    (new AuthController())->register();
});

Flight::route('POST /api/auth/login', function () {
    (new AuthController())->login();
});
