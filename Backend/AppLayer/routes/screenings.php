<?php

require_once __DIR__ . '/../../Controllers/ScreeningController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// PUBLIC ROUTES

Flight::route('GET /api/screenings/movie/@movieId', function ($movieId) {
    (new ScreeningController())->getByMovieId((int)$movieId);
});

Flight::route('GET /api/screenings/auditorium/@auditoriumId', function ($auditoriumId) {
    (new ScreeningController())->getByAuditoriumId((int)$auditoriumId);
});

Flight::route('GET /api/screenings/date', function () {
    (new ScreeningController())->getByDate();
});

Flight::route('GET /api/screenings', function () {
    (new ScreeningController())->getAll();
});

Flight::route('GET /api/screenings/@id', function ($id) {
    (new ScreeningController())->getById((int)$id);
});

// MANAGER-ONLY ROUTES

Flight::route('POST /api/screenings', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new ScreeningController())->create();
});

Flight::route('PUT /api/screenings/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new ScreeningController())->update((int)$id);
});

Flight::route('DELETE /api/screenings/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new ScreeningController())->delete((int)$id);
});