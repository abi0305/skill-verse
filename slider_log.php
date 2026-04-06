<?php
session_start();

if(!isset($_SESSION['authenticated'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","college");

if(isset($_POST['submit'])){

  $date = $_POST['date'];
  $image = $_POST['image'];
  $description = $_POST['description'];

  $sql = "INSERT INTO sliders
          (date, image, description)
          VALUES (?, ?, ?)";

  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "sss",
      $date, $image, $description);

  mysqli_stmt_execute($stmt);

  echo "<script>alert('Image Added Successfully');</script>";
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
<?php include 'header.php'; ?>
<?php include 'admin-navbar.php'; ?>

<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-lg shadow">

  <h2 class="text-xl font-bold mb-4 text-center">Sliders</h2>

  <form method="POST">

    <label class="block mb-1 font-semibold">Date</label>
    <input type="date" name="date" required
      class="w-full border p-2 rounded mb-3">
    <label class="block mb-1 font-semibold">Image</label>
    <input type="file" name="image" required
      class="w-full border p-2 rounded mb-3">  

    <label class="block mb-1 font-semibold">Description</label>
    <textarea name="description"
      class="w-full border p-2 rounded mb-3"></textarea>

    <button type="submit" name="submit"
      class="bg-blue-700 text-white px-4 py-2 rounded w-full hover:bg-blue-800">
      Add slider
    </button>

  </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>