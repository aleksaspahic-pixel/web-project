<?php

require_once __DIR__ . '/../Utils/JWTHandler.php';

class AuthMiddleware
{
    public function before(): void
    {
        $authorization = Flight::request()
            ->getHeader('Authorization');

$matches = [];

if (!$authorization ||
    !preg_match('/^Bearer\s+(\S+)$/i', $authorization, $matches)) {

    $this->unauthorized('Authorization token is missing.');
    return;
}

$token = $matches[1];

        $decoded = JWTHandler::validateToken($token);

        if ($decoded === null) {
            $this->unauthorized('Invalid or expired token.');
        }

        Flight::set('currentUser', $decoded);
    }

    private function unauthorized(string $message): never
    {
        http_response_code(401);
        header('Content-Type: application/json');

        echo json_encode([
            'success' => false,
            'message' => $message
        ]);

        exit;
    }

    public function after(): void
    {
        // Nothing required.
    }
}