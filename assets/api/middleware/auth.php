<?php
// api/middleware/auth.php – JWT authentication middleware for API endpoints.

header('Content-Type: application/json'); // Ensure JSON responses for auth failures.

require_once __DIR__ . '/../../utils/jwt_helper.php';

// Retrieve Authorization header. Works for Apache/NGINX.
$headers = getallheaders();
if (!isset($headers['Authorization'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Authorization header missing']);
    exit();
}

$authHeader = $headers['Authorization'];
if (!preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Invalid Authorization format']);
    exit();
}

$jwt = trim($matches[1]);
$payload = validateToken($jwt);
if ($payload === false) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired token']);
    exit();
}

// Expose user data to the endpoint script via $authUser variable.
$authUser = $payload;
?>
