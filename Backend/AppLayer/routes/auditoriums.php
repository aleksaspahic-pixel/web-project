<?php

require_once __DIR__ . '/../../Controllers/AuditoriumController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// PUBLIC ROUTES

Flight::route('GET /api/auditoriums/cinema/@cinemaId', function ($cinemaId) {
    (new AuditoriumController())->getByCinemaId((int)$cinemaId);
});

Flight::route('GET /api/auditoriums', function () {
    (new AuditoriumController())->getAll();
});

Flight::route('GET /api/auditoriums/@id', function ($id) {
    (new AuditoriumController())->getById((int)$id);
});

// MANAGER-ONLY ROUTES

Flight::route('POST /api/auditoriums', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new AuditoriumController())->create();
});

Flight::route('PUT /api/auditoriums/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new AuditoriumController())->update((int)$id);
});

Flight::route('DELETE /api/auditoriums/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new AuditoriumController())->delete((int)$id);
});