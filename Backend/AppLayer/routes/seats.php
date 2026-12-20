<?php

require_once __DIR__ . '/../../Controllers/SeatController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// PUBLIC ROUTES

Flight::route('GET /api/seats/auditorium/@auditoriumId', function ($auditoriumId) {
    (new SeatController())->getByAuditoriumId((int)$auditoriumId);
});

Flight::route('GET /api/seats/premium/@auditoriumId', function ($auditoriumId) {
    (new SeatController())->getPremiumSeats((int)$auditoriumId);
});

Flight::route('GET /api/seats', function () {
    (new SeatController())->getAll();
});

Flight::route('GET /api/seats/@id', function ($id) {
    (new SeatController())->getById((int)$id);
});

// MANAGER-ONLY ROUTES

Flight::route('POST /api/seats', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new SeatController())->create();
});

Flight::route('PUT /api/seats/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new SeatController())->update((int)$id);
});

Flight::route('DELETE /api/seats/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new SeatController())->delete((int)$id);
});