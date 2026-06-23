<?php
session_start();
if(isset($_SESSION['librarian_logged_in'])) {
    header("Location: librarian_dashboard.php");
    exit();
}
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    // For demonstration using a static admin account. You can connect to your DB here if you have a librarian table.
    if($username === 'admin' && $password === 'admin123') { 
        $_SESSION['librarian_logged_in'] = true;
        header("Location: librarian_dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Librarian Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-900 to-indigo-800 min-h-screen text-gray-900 font-sans flex items-center justify-center p-6">

<div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden relative">
  <div class="absolute top-0 inset-x-0 h-2 bg-amber-400"></div>
  <div class="p-8 pb-6 text-center">
    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
      <span class="text-4xl">🔐</span>
    </div>
    <h2 class="text-2xl font-bold text-blue-900 mb-1">Librarian Login</h2>
    <p class="text-gray-500 text-sm">Please sign in to access management controls</p>
  </div>
  
  <div class="px-8 pb-8">
    <?php if($error): ?>
      <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 text-sm">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-5">
        <label class="block text-gray-700 font-bold mb-2 text-sm">Username</label>
        <input type="text" name="username" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition-all duration-300" placeholder="admin">
      </div>
      <div class="mb-6">
        <label class="block text-gray-700 font-bold mb-2 text-sm">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition-all duration-300" placeholder="admin123">
      </div>
      
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all duration-300 shadow-lg hover:shadow-blue-600/30 transform hover:-translate-y-0.5">
        Unlock Dashboard
      </button>
    </form>
    
    <div class="text-center mt-8">
      <a href="home.php" class="text-gray-400 hover:text-blue-600 font-medium transition-colors text-sm">← Back to Portal Selection</a>
    </div>
  </div>
</div>

</body>
</html>
