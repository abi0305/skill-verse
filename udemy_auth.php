<?php
session_start();
require_once "db.php";
require_once "utils/email_helper.php";
$error = "";
$success = "";
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'login';
// Logout functionality
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header("Location: udemy.php");
    exit();
}
// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $name = mysqli_real_escape_string($conn, trim($_POST['name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        if (empty($name) || empty($email)) {
            $error = "Please fill in all fields.";
        } else {
                        $result = mysqli_query($conn, "SELECT * FROM `udemy_users` WHERE `email` = '$email' AND `name` = '$name' AND `email_verified` = 1");
            if ($result && mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // Redirect back to home or previous page
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'udemy.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $error = "No account found with this Name and Email combination.";
            }
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare('SELECT id FROM udemy_users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "This email is already registered. Please log in.";
            $stmt->close();
        } else {
            $stmt->close();
            // Generate OTP
            $otp = random_int(100000, 999999);
            $otpHash = password_hash((string)$otp, PASSWORD_DEFAULT);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Insert user with email_verified = 0
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $insertUser = $conn->prepare('INSERT INTO udemy_users (name, email, password, role, email_verified) VALUES (?, ?, ?, ?, 0)');
            $insertUser->bind_param('ssss', $name, $email, $hashedPassword, $role);
            if (!$insertUser->execute()) {
                $error = "Registration failed. Please try again.";
            } else {
                $newUserId = $insertUser->insert_id;
                $insertUser->close();

                // Insert OTP record
                $insertOtp = $conn->prepare('INSERT INTO email_otps (user_id, email, otp_hash, expires_at, is_used) VALUES (?, ?, ?, ?, 0)');
                $insertOtp->bind_param('isss', $newUserId, $email, $otpHash, $expiresAt);
                $insertOtp->execute();
                $insertOtp->close();

                // Send OTP email
                $emailResult = sendOtpEmail($email, $otp);
                if (!$emailResult['success']) {
                    // Rollback on email failure
                    $conn->query("DELETE FROM udemy_users WHERE id = $newUserId");
                    $conn->query("DELETE FROM email_otps WHERE user_id = $newUserId");
                    $error = "Failed to send verification email. Please try again later.";
                } else {
                    // Store pending user id for verification
                    $_SESSION['pending_user_id'] = $newUserId;
                    header('Location: udemy_verify_otp.php');
                    exit();
                }
            }
        }
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Skill Verse - Login & Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Blur gradients -->
    <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-violet-600/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="max-w-md w-full bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-8 shadow-2xl relative z-10">
        <!-- Brand logo/name -->
        <div class="flex flex-col items-center mb-8">
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white">
                <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">SV</span>
                <span>Skill Verse</span>
            </a>
            <p class="text-slate-400 text-xs mt-2">Unlock your potential with premium courses</p>
        </div>
        <!-- Alert messages -->
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-200 p-3 rounded-xl text-sm mb-6 flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-400 shrink-0 mt-0.5"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 p-3 rounded-xl text-sm mb-6 flex items-start gap-2.5">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>
        <!-- Form switcher tabs -->
        <div class="flex bg-slate-950 p-1.5 rounded-xl mb-6 border border-slate-800/80">
            <button onclick="switchTab('login')" id="tab-login" class="flex-1 py-2 px-4 text-center text-sm font-medium rounded-lg transition-all duration-200 <?php echo $tab === 'login' ? 'bg-violet-600 text-white shadow-md' : 'text-slate-400 hover:text-slate-200'; ?>">
                Sign In
            </button>
            <button onclick="switchTab('register')" id="tab-register" class="flex-1 py-2 px-4 text-center text-sm font-medium rounded-lg transition-all duration-200 <?php echo $tab === 'register' ? 'bg-violet-600 text-white shadow-md' : 'text-slate-400 hover:text-slate-200'; ?>">
                Sign Up
            </button>
        </div>
        <!-- LOGIN FORM -->
        <form id="form-login" action="" method="POST" class="<?php echo $tab === 'login' ? '' : 'hidden'; ?> space-y-4">
            <input type="hidden" name="action" value="login">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Full Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all duration-200">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" name="email" required placeholder="name@example.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all duration-200">
                </div>
            </div>
            <button type="submit" class="w-full py-3 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-medium rounded-xl shadow-lg transition-all duration-200 hover:-translate-y-0.5 shadow-violet-500/10 mt-6">
                Sign In to Skill Verse
            </button>
        </form>
        <!-- REGISTER FORM -->
        <form id="form-register" action="" method="POST" class="<?php echo $tab === 'register' ? '' : 'hidden'; ?> space-y-4">
            <input type="hidden" name="action" value="register">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Full Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all duration-200">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" name="email" required placeholder="name@example.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all duration-200">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Create Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" name="password" required placeholder="Min. 6 characters" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all duration-200">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Role Type</label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="student" checked class="peer sr-only">
                        <div class="border border-slate-800 bg-slate-950/40 peer-checked:border-violet-500 peer-checked:bg-violet-500/10 rounded-xl p-3 text-center transition-all duration-200">
                            <span class="block text-xs font-bold text-slate-200">Student</span>
                            <span class="text-[10px] text-slate-400">Join to learn</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="instructor" class="peer sr-only">
                        <div class="border border-slate-800 bg-slate-950/40 peer-checked:border-violet-500 peer-checked:bg-violet-500/10 rounded-xl p-3 text-center transition-all duration-200">
                            <span class="block text-xs font-bold text-slate-200">Instructor</span>
                            <span class="text-[10px] text-slate-400">Join to teach</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="corporate" class="peer sr-only">
                        <div class="border border-slate-800 bg-slate-950/40 peer-checked:border-emerald-500 peer-checked:bg-emerald-500/10 rounded-xl p-3 text-center transition-all duration-200">
                            <span class="block text-xs font-bold text-slate-200">Corporate</span>
                            <span class="text-[10px] text-slate-400">Train teams</span>
                        </div>
                    </label>
                </div>
            </div>
            <button type="submit" class="w-full py-3 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-medium rounded-xl shadow-lg transition-all duration-200 hover:-translate-y-0.5 shadow-violet-500/10 mt-6">
                Create Account
            </button>
        </form>
        <!-- Terms notice -->
        <p class="text-[11px] text-slate-500 text-center mt-6">
            By signing up, you agree to our Terms of Use and Privacy Policy.
        </p>
    </div>
    <script>
        lucide.createIcons();
        
        function clearAlerts() {
            const alertBoxes = document.querySelectorAll('.bg-red-500\\/10, .bg-emerald-500\\/10');
            alertBoxes.forEach(box => box.style.display = 'none');
        }

        // Clear alerts when user starts typing
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', clearAlerts);
        });

        function switchTab(tab) {
            clearAlerts();
            const loginBtn = document.getElementById('tab-login');
            const registerBtn = document.getElementById('tab-register');
            const loginForm = document.getElementById('form-login');
            const registerForm = document.getElementById('form-register');
            if (tab === 'login') {
                loginBtn.className = "flex-1 py-2 px-4 text-center text-sm font-medium rounded-lg transition-all duration-200 bg-violet-600 text-white shadow-md";
                registerBtn.className = "flex-1 py-2 px-4 text-center text-sm font-medium rounded-lg transition-all duration-200 text-slate-400 hover:text-slate-200";
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
            } else {
                registerBtn.className = "flex-1 py-2 px-4 text-center text-sm font-medium rounded-lg transition-all duration-200 bg-violet-600 text-white shadow-md";
                loginBtn.className = "flex-1 py-2 px-4 text-center text-sm font-medium rounded-lg transition-all duration-200 text-slate-400 hover:text-slate-200";
                registerForm.classList.remove('hidden');
                loginForm.classList.add('hidden');
            }
        }
    </script>
</body>
</html>

