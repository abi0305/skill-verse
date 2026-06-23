<?php
session_start();
require_once "db.php";

$error = '';

// Pre-fill if already logged in
$prefill_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$prefill_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['trainer_name']);
    $email = trim($_POST['trainer_email']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required to get started.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Validate if account exists
        $stmt = $conn->prepare("SELECT id, name, role FROM udemy_users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (!isset($_SESSION['user_id']) || $_SESSION['user_email'] !== $email) {
                $error = "An account with this email already exists. Please login first.";
            } else {
                // Already logged in with this email, upgrade role if needed
                if ($user['role'] === 'student') {
                    $update = $conn->prepare("UPDATE udemy_users SET role = 'instructor' WHERE id = ?");
                    $update->bind_param("i", $user['id']);
                    $update->execute();
                    $_SESSION['user_role'] = 'instructor';
                }
                header("Location: udemy_trainer.php?tab=profile");
                exit();
            }
        } else {
            // Create a new trainer account
            $default_password = password_hash('trainer123', PASSWORD_BCRYPT);
            $insert = $conn->prepare("INSERT INTO udemy_users (name, email, password, role) VALUES (?, ?, ?, 'instructor')");
            $insert->bind_param("sss", $name, $email, $default_password);
            
            if ($insert->execute()) {
                $_SESSION['user_id'] = $insert->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'instructor';
                
                header("Location: udemy_trainer.php?tab=profile");
                exit();
            } else {
                $error = "Failed to create account. Please try again.";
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
    <title>Get Started as Trainer | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .hero-bg {
            background: radial-gradient(circle at 50% -20%, rgba(139,92,246,0.15) 0%, transparent 50%),
                        #0b0f19;
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col items-center justify-center hero-bg p-4">

    <!-- Header Logo -->
    <div class="mb-8">
        <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white">
            <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">U</span>
            <span>udemy</span>
        </a>
    </div>

    <!-- Registration Form Card -->
    <div class="w-full max-w-md bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-3xl shadow-2xl overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-violet-600 to-fuchsia-600"></div>
        
        <div class="p-8 space-y-6">
            <div class="text-center space-y-2">
                <h1 class="text-2xl font-bold text-white">Get Started as Trainer</h1>
                <p class="text-sm text-slate-400">Enter your details to initiate your profile setup and access the Trainer Portal.</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-3 rounded-xl text-sm flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Full Name *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="trainer_name" value="<?php echo htmlspecialchars($prefill_name); ?>" required placeholder="John Doe" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/50 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Email Address *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" name="trainer_email" value="<?php echo htmlspecialchars($prefill_email); ?>" required placeholder="john@example.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/50 transition">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-3.5 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-violet-500/20">
                        Continue to Portal <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>

            </form>
        </div>
        
        <div class="bg-slate-950/50 border-t border-slate-800/80 p-4 text-center">
            <p class="text-xs text-slate-500">
                By continuing, you agree to our <a href="#" class="text-violet-400 hover:underline">Trainer Terms</a> and <a href="#" class="text-violet-400 hover:underline">Privacy Policy</a>.
            </p>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
