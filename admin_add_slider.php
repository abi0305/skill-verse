<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<div class="bg-lime-300 text-red-700 font-serif font-semibold ">
    <body>
       <?php
$conn = new mysqli("localhost","root","","college");

if(isset($_POST['submit'])){
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"uploads/".$image);

    $conn->query("INSERT INTO sliders (image) VALUES ('$image')");
    echo "Slider Added Successfully!";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit" name="submit">Upload</button>
</form>
<?php
$conn = new mysqli("localhost","root","","college");
$result = $conn->query("SELECT * FROM sliders WHERE status=1");
?>

<div class="relative w-full max-w-7xl mx-auto overflow-hidden mt-6 h-[400px]">
  <div class="flex transition-transform duration-700 ease-in-out slider-track">

    <?php while($row = $result->fetch_assoc()) { ?>
        <img src="uploads/<?php echo $row['image']; ?>" 
             class="w-full h-full flex-shrink-0">
    <?php } ?>

  </div>
</div>
</body>
</html>