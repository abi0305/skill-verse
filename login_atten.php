<?php
session_start();
include "db.php";

$error = "";
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM staff WHERE username='$username' AND password='$password'");
    
    if(mysqli_num_rows($query) > 0){
        $_SESSION['staff'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | UCER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 to-blue-900 min-h-screen text-slate-100 flex items-center justify-center p-6 selection:bg-amber-400 selection:text-slate-900 relative overflow-hidden">

    <!-- Decorative dynamic background circles -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 transform -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 transform translate-x-1/2 translate-y-1/2"></div>

    <div class="max-w-md w-full bg-white text-slate-800 rounded-[2.5rem] shadow-2xl overflow-hidden relative z-10 border border-white/20 backdrop-blur-sm">
        
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-800 to-indigo-700 p-8 text-center relative">
            <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-lg rotate-45 border-4 border-indigo-700">
                <i class="fas fa-user-shield text-blue-700 text-2xl -rotate-45"></i>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight mb-2">UCER Attendance Portal</h1>
            
        </div>

        <!-- Form Section -->
        <div class="p-8 pt-12 pb-10">
            <h2 class="text-xl font-bold text-slate-700 text-center mb-6">Welcome Back</h2>

            <?php if($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-600 px-4 py-3 rounded-lg flex items-center mb-6 shadow-sm">
                    <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                    <p class="font-medium text-sm"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div class="space-y-2">
                    <label for="username" class="text-sm font-semibold text-slate-600 ml-1">Username</label>
                    <div class="relative text-slate-400 focus-within:text-blue-600">
                        <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2"></i>
                        <input type="text" name="username" id="username" required autocomplete="username" placeholder="Enter your username"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none placeholder-slate-400">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-sm font-semibold text-slate-600 ml-1">Password</label>
                    <div class="relative text-slate-400 focus-within:text-blue-600">
                        <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2"></i>
                        <input type="password" name="password" id="password" required autocomplete="current-password" placeholder="••••••••"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none placeholder-slate-400">
                    </div>
                </div>

                <button type="submit" name="login" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-indigo-500/30 transition-all duration-300 transform hover:-translate-y-0.5 mt-4">
                    Sign In to Dashboard
                </button>
            </form>
            
            <div class="text-center mt-6">
                <a href="index.php" class="text-slate-400 hover:text-blue-600 text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Return to Main Website
                </a>
            </div>
        </div>
    </div>

</body>
</html>