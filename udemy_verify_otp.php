<?php
// udemy_verify_otp.php â€“ OTP verification page
session_start();
require_once 'db.php';
require_once 'utils/email_helper.php';
require_once 'init_otp.php';

$error = '';
$success = '';
if (!isset($_SESSION['pending_user_id'])) {
    // No pending user, redirect to login
    header('Location: udemy_auth.php');
    exit();
}
$pending_user_id = $_SESSION['pending_user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_otp = trim($_POST['otp'] ?? '');
    if (empty($submitted_otp)) {
        $error = 'Please enter the OTP.';
    } else {
        // Fetch latest unused OTP for this user
        $stmt = $conn->prepare('SELECT id, otp_hash, expires_at, is_used FROM email_otps WHERE user_id = ? ORDER BY created_at DESC LIMIT 1');
        $stmt->bind_param('i', $pending_user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if ($row['is_used'] == 1) {
                $error = 'This OTP has already been used.';
            } elseif (strtotime($row['expires_at']) < time()) {
                $error = 'OTP has expired. Please request a new one.';
            } elseif (password_verify($submitted_otp, $row['otp_hash'])) {
                // Mark OTP used
                $conn->query("UPDATE email_otps SET is_used = 1 WHERE id = {$row['id']}");
                // Mark user email verified
                $conn->query("UPDATE udemy_users SET email_verified = 1 WHERE id = $pending_user_id");
                // Log the user in
                $userRes = $conn->query("SELECT * FROM udemy_users WHERE id = $pending_user_id");
                $user = $userRes->fetch_assoc();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                // Clear pending flag
                unset($_SESSION['pending_user_id']);
                $success = 'Email verified successfully! Redirecting...';
                header('Location: udemy.php');
                exit();
            } else {
                $error = 'Invalid OTP. Please try again.';
            }
        } else {
            $error = 'No OTP found. Please request a new one.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] flex items-center justify-center min-h-screen text-slate-100">
<div class="bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-8 w-full max-w-md">
    <h2 class="text-2xl font-bold mb-4 text-center">Enter OTP</h2>
    <?php if ($error): ?>
        <div class="bg-red-500/10 border border-red-500/30 text-red-200 p-3 rounded mb-4"><?=$error?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 p-3 rounded mb-4"><?=$success?></div>
    <?php endif; ?>
    <form method="POST" class="space-y-4">
        <input type="text" name="otp" placeholder="6â€‘digit OTP" maxlength="6" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-center text-white">
        <button type="submit" class="w-full bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white py-2 rounded-xl">Verify</button>
    </form>
    <p class="mt-4 text-sm text-center">Didn't receive? <a href="udemy_resend_otp.php" class="text-violet-400 underline">Resend OTP</a></p>
</div>
</body>
</html>

