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
    $password = trim($_POST['trainer_password']);
    $college_name = trim($_POST['college_name']);
    $department = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $experience_years = intval($_POST['experience_years']);
    $specialization = trim($_POST['specialization']);
    $skills = trim($_POST['skills']);
    $certifications = trim($_POST['certifications']);

    if (empty($name) || empty($email) || empty($college_name) || empty($department) || empty($designation) || empty($specialization)) {
        $error = "Please fill in all required fields marked with *.";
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
            
            // Log in and upgrade role if needed
            $update = $conn->prepare("UPDATE udemy_users SET role = 'instructor' WHERE id = ?");
            $update->bind_param("i", $user['id']);
            $update->execute();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'instructor';

            // Insert or update trainer profile
            $profile_stmt = $conn->prepare("INSERT INTO udemy_trainer_profiles (user_id, college_name, department, designation, experience_years, skills, certifications, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE college_name=?, department=?, designation=?, experience_years=?, skills=?, certifications=?, bio=?");
            $profile_stmt->bind_param("isssisssssssiss", $user['id'], $college_name, $department, $designation, $experience_years, $skills, $certifications, $specialization, $college_name, $department, $designation, $experience_years, $skills, $certifications, $specialization);
            $profile_stmt->execute();

            header("Location: udemy_trainer.php?tab=approval");
            exit();
        } else {
            // Create a new trainer account
            $hashed_password = password_hash(empty($password) ? 'trainer123' : $password, PASSWORD_BCRYPT);
            $insert = $conn->prepare("INSERT INTO udemy_users (name, email, password, role) VALUES (?, ?, ?, 'instructor')");
            $insert->bind_param("sss", $name, $email, $hashed_password);
            
            if ($insert->execute()) {
                $new_user_id = $insert->insert_id;
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'instructor';
                
                // Insert trainer profile
                $profile_stmt = $conn->prepare("INSERT INTO udemy_trainer_profiles (user_id, college_name, department, designation, experience_years, skills, certifications, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $profile_stmt->bind_param("isssisss", $new_user_id, $college_name, $department, $designation, $experience_years, $skills, $certifications, $specialization);
                $profile_stmt->execute();

                header("Location: udemy_trainer.php?tab=approval");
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
    <title>Faculty Trainer Registration | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;850&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .hero-bg {
            background: radial-gradient(circle at 50% -20%, rgba(139,92,246,0.15) 0%, transparent 60%),
                        radial-gradient(circle at 10% 80%, rgba(6,182,212,0.06) 0%, transparent 50%),
                        #0b0f19;
        }
        .glass-card {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col items-center justify-center hero-bg p-4 md:p-8">

    <!-- Header Logo -->
    <div class="mb-6">
        <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white">
            <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">U</span>
            <span>udemy</span>
        </a>
    </div>

    <!-- Registration Form Card -->
    <div class="w-full max-w-2xl bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-3xl shadow-2xl overflow-hidden relative glass-card">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-violet-600 to-fuchsia-600"></div>
        
        <div class="p-6 md:p-10 space-y-6">
            <div class="text-center space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-violet-500/10 border border-violet-500/25 text-violet-400 rounded-full text-[10px] font-bold uppercase tracking-wider">
                    🏫 Faculty Trainer Management Platform
                </span>
                <h1 class="text-3xl font-extrabold text-white">Trainer Registration</h1>
                <p class="text-sm text-slate-400">Join our corporate training network. Complete your profile details to submit for verification.</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl text-sm flex items-start gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-6">
                
                <h3 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-2 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-violet-400"></i> Basic Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Full Name *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </span>
                            <input type="text" name="trainer_name" value="<?php echo htmlspecialchars($prefill_name); ?>" required placeholder="Dr. Jane Doe" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Professional Email *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </span>
                            <input type="email" name="trainer_email" value="<?php echo htmlspecialchars($prefill_email); ?>" required placeholder="jane.doe@college.edu" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Password *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </span>
                            <input type="password" name="trainer_password" required placeholder="••••••••" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                        </div>
                    </div>
                </div>

                <h3 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-2 flex items-center gap-2 pt-2">
                    <i data-lucide="graduation-cap" class="w-4 h-4 text-pink-400"></i> Academic & Faculty Details
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Working College Name *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                <i data-lucide="building-2" class="w-4 h-4"></i>
                            </span>
                            <input type="text" name="college_name" required placeholder="University College of Engineering" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Department *</label>
                        <select name="department" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-350 focus:outline-none focus:border-violet-500 transition">
                            <option value="">Select Department</option>
                            <option value="Computer Science & Engineering">Computer Science & Engineering</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Electronics & Communication">Electronics & Communication</option>
                            <option value="Electrical & Electronics">Electrical & Electronics</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Science & Humanities">Science & Humanities</option>
                            <option value="Management Studies (MBA)">Management Studies (MBA)</option>
                            <option value="Computer Applications (MCA)">Computer Applications (MCA)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Designation *</label>
                        <select name="designation" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-350 focus:outline-none focus:border-violet-500 transition">
                            <option value="">Select Designation</option>
                            <option value="Lecturer">Lecturer</option>
                            <option value="Assistant Professor">Assistant Professor</option>
                            <option value="Associate Professor">Associate Professor</option>
                            <option value="Professor">Professor</option>
                            <option value="Head of Department (HoD)">Head of Department (HoD)</option>
                            <option value="Dean / Principal">Dean / Principal</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Teaching/Industry Experience (Years) *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                <i data-lucide="clock" class="w-4 h-4"></i>
                            </span>
                            <input type="number" name="experience_years" required min="0" max="50" placeholder="5" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                        </div>
                    </div>
                </div>

                <h3 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-2 flex items-center gap-2 pt-2">
                    <i data-lucide="briefcase" class="w-4 h-4 text-cyan-400"></i> Trainer Profile & Expertise
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Primary Area of Specialization *</label>
                        <input type="text" name="specialization" required placeholder="e.g. Web Development / Artificial Intelligence" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Known Skills (comma-separated) *</label>
                        <input type="text" name="skills" required placeholder="e.g. Java, Python, React, AI, Machine Learning, Soft Skills" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1.5 ml-1">Certifications & Achievements</label>
                        <textarea name="certifications" rows="3" placeholder="e.g. AWS Solutions Architect, Google Professional ML Engineer, Oracle Java SE Certified" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition resize-none"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-3.5 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-violet-500/20">
                        Submit Registration & Continue <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>

            </form>
        </div>
        
        <div class="bg-slate-950/50 border-t border-slate-800/80 p-4 text-center">
            <p class="text-xs text-slate-500">
                Already registered? <a href="udemy_auth.php?tab=login" class="text-violet-400 hover:underline">Log In Here</a> to access your portal.
            </p>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
