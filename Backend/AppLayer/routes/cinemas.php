<?php

require_once __DIR__ . '/../../Controllers/CinemaController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// PUBLIC ROUTES

Flight::route('GET /api/cinemas/city', function () {
    (new CinemaController())->getByCity();
});

Flight::route('GET /api/cinemas', function () {
    (new CinemaController())->getAll();
});

Flight::route('GET /api/cinemas/@id', function ($id) {
    (new CinemaController())->getById((int)$id);
});

// MANAGER-ONLY ROUTES

Flight::route('POST /api/cinemas', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new CinemaController())->create();
});

Flight::route('PUT /api/cinemas/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new CinemaController())->update((int)$id);
});

Flight::route('DELETE /api/cinemas/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new CinemaController())->delete((int)$id);
});