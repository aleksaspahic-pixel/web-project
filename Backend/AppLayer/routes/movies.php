<?php

require_once __DIR__ . '/../../Controllers/MovieController.php';
require_once __DIR__ . '/../../Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../Middleware/RoleMiddleware.php';

// PUBLIC ROUTES

Flight::route('GET /api/movies/title', function () {
    (new MovieController())->getByTitle();
});

Flight::route('GET /api/movies/genre', function () {
    (new MovieController())->getByGenre();
});

Flight::route('GET /api/movies', function () {
    (new MovieController())->getAll();
});

Flight::route('GET /api/movies/@id', function ($id) {
    (new MovieController())->getById((int)$id);
});


// MANAGER-ONLY ROUTES

Flight::route('POST /api/movies', function () {

    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new MovieController())->create();
});

Flight::route('PUT /api/movies/@id', function ($id) {

    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new MovieController())->update((int)$id);
});

Flight::route('DELETE /api/movies/@id', function ($id) {

    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new MovieController())->delete((int)$id);
});