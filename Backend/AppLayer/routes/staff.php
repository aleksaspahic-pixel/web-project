<?php

require_once __DIR__ . '/../../Controllers/StaffController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// Get staff by cinema
Flight::route('GET /api/staff/cinema/@cinemaId', function ($cinemaId) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->getByCinemaId((int)$cinemaId);
});

// Get all staff
Flight::route('GET /api/staff', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->getAll();
});

// Get staff by ID
Flight::route('GET /api/staff/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->getById((int)$id);
});

// Create staff
Flight::route('POST /api/staff', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->create();
});

// Update staff password
Flight::route('PUT /api/staff/@id/password', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->updatePassword((int)$id);
});

// Update staff
Flight::route('PUT /api/staff/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->update((int)$id);
});

// Delete staff
Flight::route('DELETE /api/staff/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new StaffController())->delete((int)$id);
});