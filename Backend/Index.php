<?php

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/error.log');

error_reporting(E_ALL);

// Composer autoloader.
require_once __DIR__ . '/../vendor/autoload.php';

// Configuration and utilities.
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/Utils/Logger.php';
require_once __DIR__ . '/Utils/JWTHandler.php';
require_once __DIR__ . '/Utils/Response.php';

// Middleware.
require_once __DIR__ . '/middleware/ErrorMiddleware.php';
require_once __DIR__ . '/middleware/LoggingMiddleware.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';

// Register error handling.
ErrorMiddleware::register();
// Register logging middleware.
$loggingMiddleware = new LoggingMiddleware();

$loggingMiddleware->before();

register_shutdown_function(function () use ($loggingMiddleware) {
    $loggingMiddleware->after();
});

// Load API routes.
require_once __DIR__ . '/AppLayer/routes/api.php';

// Configure base URL.
Flight::set('flight.base_url', '/Web-Project-Final/Backend');

// Start FlightPHP.
Flight::start();