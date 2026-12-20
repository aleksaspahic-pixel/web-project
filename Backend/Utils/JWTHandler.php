<?php

require_once __DIR__ . '/../config/Config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler
{
    // Generate a JWT token
    public static function generateToken(array $user): string
    {
        $issuedAt = time();
        $expirationTime = $issuedAt + Config::JWT_EXPIRATION;

        $payload = [
            'iss' => 'movie-application',
            'iat' => $issuedAt,
            'exp' => $expirationTime,

            // User information
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        return JWT::encode(
            $payload,
            Config::JWT_SECRET,
            Config::JWT_ALGORITHM
        );
    }

    // Validate and decode a JWT token
    public static function validateToken(string $token): ?object
    {
        try {
            return JWT::decode(
                $token,
                new Key(
                    Config::JWT_SECRET,
                    Config::JWT_ALGORITHM
                )
            );

        } catch (Throwable $e) {
            return null;
        }
    }
}