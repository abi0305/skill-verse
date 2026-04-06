<?php
session_start();

if(isset($_SESSION['authenticated'])){
    header("Location: news.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['login'])){

    $user_name = $_POST['user_name'];
    $password = $_POST['password'];

    $query = "SELECT * FROM login WHERE user_name='$user_name' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
      $_SESSION['authenticated'] = true;
      $_SESSION['message'] = "Welcome";
        header("Location: news.php");        
        exit();
    } else {
      $_SESSION['message'] = "Invalid User_name or Password";
      header("Location: login.php");
      exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>UCER - Ramanathapuram</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-yellow-500 text-gray-800">
    <header class="bg-blue-800 text-white py-6 shadow-lg">
        <!-- LOGO -->
        <div class="flex justify-center mt-6">
            <img src="au.png" alt="AU Logo" class="w-28 h-28 md:w-32 md:h-32 rounded-full shadow-lg border-4 border-white/20">
        </div>
        <div class="text-center mt-4">
            <h1 class="text-2xl md:text-3xl font-bold text-amber-400 tracking-wide uppercase">University College of Engineering</h1>
            <h2 class="text-lg md:text-xl font-medium text-blue-100 mt-1">Ramanathapuram</h2>
        </div>
    </header>
<?php include 'navbar.php'; ?>

<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-lg shadow">

  <h2 class="text-xl font-bold mb-4 text-center">LOGIN</h2>
  <?php if(isset($_SESSION['message']) &&  $_SESSION['message']) { ?>
    <div class="bg-red-500 text-white px-4 py-2 rounded mb-3"><?php echo $_SESSION['message']; ?></div>
    <?php 
    $_SESSION['message'] = "";
  } ?>
  <form method="POST">

    <label class="block mb-1 font-semibold">User Name</label>
    <input type="text" name="user_name" required
      class="w-full border p-2 rounded mb-3">

    <label class="block mb-1 font-semibold">Password</label>
    <input type="password" name="password"
      class="w-full border p-2 rounded mb-3"/>

    <button type="submit" name="login"
      class="bg-blue-700 text-white px-4 py-2 rounded w-full hover:bg-blue-800">login
    </button>
  </form>
</div>
</br>
</br>

<?php include 'footer.php'; ?>

</body>
</html>