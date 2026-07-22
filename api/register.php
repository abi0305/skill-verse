<?php
// api/register.php – API endpoint to register a new user and send OTP.
// Accepts JSON: {"name":"...","email":"...","password":"...","role":"..."}

header('Content-Type: application/json');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../utils/email_helper.php';

// Read raw POST body
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON payload']);
    exit();
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$role = trim($input['role'] ?? 'student');

// Basic validation
if (empty($name) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Name, email and password are required']);
    exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
    exit();
}

// Check for existing email
$stmt = $conn->prepare('SELECT id FROM udemy_users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    http_response_code(409);
    echo json_encode(['status' => 'error', 'message' => 'Email already registered']);
    exit();
}
$stmt->close();

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert user (email_verified defaults to 0)
$insert = $conn->prepare('INSERT INTO udemy_users (name, email, password, role) VALUES (?, ?, ?, ?)');
$insert->bind_param('ssss', $name, $email, $hashedPassword, $role);
if (!$insert->execute()) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to create user']);
    exit();
}
$userId = $insert->insert_id;
$insert->close();

// Generate OTP and store it
$otp = random_int(100000, 999999);
$otpHash = password_hash((string) $otp, PASSWORD_DEFAULT);
$expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

$stmt = $conn->prepare('INSERT INTO email_otps (user_id, email, otp_hash, expires_at, is_used) VALUES (?, ?, ?, ?, 0)');
$stmt->bind_param('isss', $userId, $email, $otpHash, $expiresAt);
$stmt->execute();
$stmt->close();

// Send OTP email (the helper returns the OTP it actually sent)
$emailResult = sendOtpEmail($email, $otp);
if (!$emailResult['success']) {
    // Log but continue – client can request resend.
    error_log('OTP email failed: ' . $emailResult['error']);
}

http_response_code(201);
echo json_encode([
    'status'  => 'success',
    'message' => 'User registered. OTP sent to email.',
    'user_id' => $userId
]);
?>
