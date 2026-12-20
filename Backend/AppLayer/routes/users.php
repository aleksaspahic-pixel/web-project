<?php

require_once __DIR__ . '/../../Controllers/UserController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';
require_once __DIR__ . '/../../middleware/OwnershipMiddleware.php';

// Managers only
Flight::route('GET /api/users', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new UserController())->getAll();
});

// Account owner or manager
Flight::route('GET /api/users/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new OwnershipMiddleware())->before((int)$id, true);

    (new UserController())->getById((int)$id);
});

// Account owner only
Flight::route('PUT /api/users/@id/profile', function ($id) {
    (new AuthMiddleware())->before();
    (new OwnershipMiddleware())->before((int)$id);

    (new UserController())->updateProfile((int)$id);
});

// Account owner only
Flight::route('PUT /api/users/@id/password', function ($id) {
    (new AuthMiddleware())->before();
    (new OwnershipMiddleware())->before((int)$id);

    (new UserController())->updatePassword((int)$id);
});

// Account owner only
Flight::route('DELETE /api/users/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new OwnershipMiddleware())->before((int)$id);

    (new UserController())->delete((int)$id);
});