<?php

class ErrorMiddleware
{
    public static function register(): void
    {
        Flight::map('error', function (Throwable $exception) {

            $statusCode = 500;
            $message = 'An internal server error occurred.';

            if ($exception instanceof InvalidArgumentException) {
                $statusCode = 400;
                $message = $exception->getMessage();
            }

            if (
                $exception instanceof RuntimeException &&
                in_array($exception->getCode(), [401, 409], true)
            ) {
                $statusCode = $exception->getCode();
                $message = $exception->getMessage();
            }

            error_log(
                date('Y-m-d H:i:s') . ' - ' .
                $exception->getMessage() . ' in ' .
                $exception->getFile() . ':' .
                $exception->getLine() . PHP_EOL,
                3,
                __DIR__ . '/../logs/error.log'
            );

            http_response_code($statusCode);

            header('Content-Type: application/json');

            echo json_encode([
                'success' => false,
                'message' => $message
            ]);

            exit;
        });

        Flight::map('notFound', function () {

            http_response_code(404);

            header('Content-Type: application/json');

            echo json_encode([
                'success' => false,
                'message' => 'API endpoint not found.'
            ]);

            exit;
        });
    }
}