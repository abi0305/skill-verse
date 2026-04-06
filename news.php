<?php
session_start();

if(!isset($_SESSION['authenticated'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","college");

if(isset($_POST['submit'])){

  $title = $_POST['title'];
  $description = $_POST['description'];
  $event_date = $_POST['event_date'];
  $event_time = $_POST['event_time'];
  $expiry_date = $_POST['expiry_date'];

  $sql = "INSERT INTO news_events
          (title, description, event_date, event_time, expiry_date)
          VALUES (?, ?, ?, ?, ?)";

  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "sssss",
      $title, $description, $event_date, $event_time, $expiry_date);

  mysqli_stmt_execute($stmt);

  echo "<script>alert('News Added Successfully');</script>";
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

  <h2 class="text-xl font-bold mb-4 text-center">Add News & Event</h2>

  <form method="POST">

    <label class="block mb-1 font-semibold">Title</label>
    <input type="text" name="title" required
      class="w-full border p-2 rounded mb-3">

    <label class="block mb-1 font-semibold">Description</label>
    <textarea name="description"
      class="w-full border p-2 rounded mb-3"></textarea>

    <label class="block mb-1 font-semibold">Event Date</label>
    <input type="date" name="event_date" required
      class="w-full border p-2 rounded mb-3">

    <label class="block mb-1 font-semibold">Event Time</label>
    <input type="time" name="event_time" required
      class="w-full border p-2 rounded mb-3">

    <label class="block mb-1 font-semibold">Expiry Date</label>
    <input type="date" name="expiry_date" required
      class="w-full border p-2 rounded mb-4">

    <button type="submit" name="submit"
      class="bg-blue-700 text-white px-4 py-2 rounded w-full hover:bg-blue-800">
      Add News
    </button>

  </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>