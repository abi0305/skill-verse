<?php
/**
 * JWT Helper functions
 *
 * Provides generateToken() and validateToken() using the firebase/php-jwt library.
 */
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Generate a JWT for a given user.
 *
 * @param array $user User data from the database (must contain id, name, email, role).
 * @return string Generated JWT.
 */
function generateToken(array $user): string
{
    $config = require __DIR__ . '/../config/jwt.php';
    $now    = time();

    $payload = [
        'iss'  => $config['issuer'],
        'aud'  => $config['audience'],
        'iat'  => $now,
        'exp'  => $now + $config['expire'],
        // Custom claims
        'sub'  => $user['id'],
        'id'   => $user['id'],
        'name' => $user['name'],
        'email'=> $user['email'],
        'role' => $user['role'],
    ];

    return JWT::encode($payload, $config['secret'], 'HS256');
}

/**
 * Validate a JWT and return the decoded payload.
 *
 * @param string $jwt The token sent by the client.
 * @return array|false Decoded payload as associative array, or false on failure.
 */
function validateToken(string $jwt)
{
    $config = require __DIR__ . '/../config/jwt.php';
    try {
        $decoded = JWT::decode($jwt, new Key($config['secret'], 'HS256'));
        $payload = (array) $decoded;
        // Verify issuer and audience for extra safety
        if ($payload['iss'] !== $config['issuer'] || $payload['aud'] !== $config['audience']) {
            return false;
        }
        return $payload;
    } catch (Exception $e) {
        // Token is invalid or expired
        return false;
    }
}
?>
