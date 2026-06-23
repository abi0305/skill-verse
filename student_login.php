<?php
session_start();
include "db.php";

$error = "";
if(isset($_POST['login'])){
    $register_no = mysqli_real_escape_string($conn, $_POST['register_no']);
    
    // Students login using their register number
    $query = mysqli_query($conn, "SELECT * FROM students WHERE register_no='$register_no'");
    
    if(mysqli_num_rows($query) > 0){
        $student = mysqli_fetch_assoc($query);
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['student_name'];
        $_SESSION['register_no'] = $student['register_no'];
        header("Location: student_dashboard.php");
        exit();
    } else {
        $error = "Invalid Register Number. Please contact your department.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | UCER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
    
    <!-- Animated background elements -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600 rounded-full opacity-10 animate-pulse"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-600 rounded-full opacity-10 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="max-w-md w-full glass rounded-[2.5rem] shadow-2xl overflow-hidden relative z-10 border border-white">
        <div class="bg-gradient-to-br from-blue-700 to-indigo-800 p-10 text-center relative">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-2xl backdrop-blur-md mb-4 shadow-inner">
                <i class="fas fa-user-graduate text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Student Portal</h1>
            <p class="text-blue-100 mt-2 font-medium">Check your attendance & reports</p>
        </div>

        <div class="p-10">
            <?php if($error): ?>
                <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 px-4 py-3 rounded-lg flex items-center mb-8">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    <p class="text-sm font-semibold"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Register Number</label>
                    <div class="relative group">
                        <i class="fas fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors"></i>
                        <input type="text" name="register_no" required placeholder="Enter your 12-digit register no."
                            class="w-full pl-12 pr-4 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none font-semibold text-slate-700">
                    </div>
                </div>

                <button type="submit" name="login" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-500/30 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    Access My Dashboard
                    <i class="fas fa-arrow-right text-sm"></i>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-slate-100 text-center">
                <a href="index.php" class="text-slate-500 hover:text-blue-600 transition-colors inline-flex items-center gap-2 font-semibold">
                    <i class="fas fa-home"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>

</body>
</html>
