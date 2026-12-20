<?php

require_once __DIR__ . '/../../Controllers/ExternalMovieController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// PUBLIC ROUTES

Flight::route('GET /api/external/search', function () {
    (new ExternalMovieController())->search();
});

Flight::route('GET /api/external/@imdbId', function ($imdbId) {
    (new ExternalMovieController())->getDetails((string)$imdbId);
});

// MANAGER-ONLY ROUTES

Flight::route('POST /api/external/import', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new ExternalMovieController())->import();
});