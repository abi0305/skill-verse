<?php
// udemy_verify_otp.php – OTP verification page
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
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Outfit', sans-serif; 
        }
        /* Custom input styling for spaced OTP entry */
        .otp-input {
            letter-spacing: 0.5em;
        }
        .otp-input::placeholder {
            letter-spacing: 0.2em;
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Ambient Background Glows -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-violet-600/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-fuchsia-600/20 rounded-full blur-[120px] pointer-events-none"></div>

    <!-- Main Card Container -->
    <div class="relative w-full max-w-md bg-slate-900/60 backdrop-blur-2xl border border-slate-800/80 rounded-3xl p-8 shadow-2xl shadow-violet-950/20">
        
        <!-- Icon Badge -->
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-violet-600 to-fuchsia-600 p-[1px] shadow-lg shadow-violet-500/20">
                <div class="w-full h-full bg-slate-950/80 rounded-[15px] flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-8 h-8 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Header Titles -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold tracking-tight text-white mb-2">Two-Step Verification</h2>
            <p class="text-sm text-slate-400">Please enter the 6-digit verification code sent to your registered email address.</p>
        </div>

        <!-- Notification Alerts -->
        <?php if ($error): ?>
            <div class="flex items-center gap-3 bg-red-500/10 border border-red-500/20 text-red-300 p-4 rounded-xl mb-6 text-sm backdrop-blur-sm">
                <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span><?=$error?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 p-4 rounded-xl mb-6 text-sm backdrop-blur-sm">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span><?=$success?></span>
            </div>
        <?php endif; ?>

        <!-- OTP Verification Form -->
        <form method="POST" class="space-y-6">
            <div>
                <label for="otp" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 text-center mb-2">Security Code</label>
                <input 
                    type="text" 
                    id="otp"
                    name="otp" 
                    placeholder="••••••" 
                    maxlength="6" 
                    required 
                    autocomplete="one-time-code"
                    class="otp-input w-full bg-slate-950/80 border border-slate-800 rounded-2xl py-3.5 px-4 text-center text-2xl font-mono text-white placeholder-slate-600 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20 transition-all duration-200"
                >
            </div>

            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-medium py-3.5 px-4 rounded-2xl shadow-lg shadow-violet-600/25 active:scale-[0.98] transition-all duration-200 cursor-pointer"
            >
                Verify Code
            </button>
        </form>

        <!-- Footer Resend Link -->
        <div class="mt-8 text-center border-t border-slate-800/60 pt-6">
            <p class="text-sm text-slate-400">
                Didn't receive the code? 
                <a href="udemy_resend_otp.php" class="text-violet-400 hover:text-fuchsia-400 font-medium underline underline-offset-4 transition-colors duration-200">
                    Resend OTP
                </a>
            </p>
        </div>

    </div>

</body>
</html>