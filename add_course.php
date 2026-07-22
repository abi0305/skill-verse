<?php
include("db.php");
session_start();

// Example Trainer Session
$trainer_id = $_SESSION['user_id'];     // Logged in trainer id
$trainer_name = $_SESSION['name'];      // Logged in trainer name

if(isset($_POST['save'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $subtitle = mysqli_real_escape_string($conn,$_POST['subtitle']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = $_POST['price'];
    $level = $_POST['level'];
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    // Upload Image
    $image="";

    if($_FILES['image']['name']!=""){

        $image=time()."_".$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "uploads/course/".$image
        );
    }
    



    $sql="INSERT INTO udemy_courses
    (
        title,
        subtitle,
        description,
        price,
        image,
        level,
        instructor_name,
        instructor_id,
        category_id,
        status
    )
    VALUES
    (
        '$title',
        '$subtitle',
        '$description',
        '$price',
        '$image',
        '$level',
        '$trainer_name',
        '$trainer_id',
        '$category_id',
        '$status'
    )";

    mysqli_query($conn,$sql);

$course_id = mysqli_insert_id($conn);

header("Location: add_course_videos.php?course_id=".$course_id);
exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Course</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-900">

<div class="max-w-5xl mx-auto mt-10 bg-slate-800 rounded-xl p-10 shadow-xl">

<h2 class="text-3xl text-white font-bold mb-8">

<i class="fa-solid fa-book mr-2"></i>

Create New Course

</h2>

<form method="POST" enctype="multipart/form-data">

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="text-gray-300">Course Title</label>

<input
type="text"
name="title"
required
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

</div>

<div>

<label class="text-gray-300">Subtitle</label>

<input
type="text"
name="subtitle"
required
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

</div>

<div class="md:col-span-2">

<label class="text-gray-300">Description</label>

<textarea
name="description"
rows="5"
class="w-full mt-2 p-3 rounded bg-slate-900 text-white"></textarea>

</div>

<div>

<label class="text-gray-300">Category</label>

<select
name="category_id"
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

<?php

$cat=mysqli_query($conn,"SELECT * FROM udemy_categories");

while($c=mysqli_fetch_assoc($cat)){

?>

<option value="<?=$c['id']?>">

<?=$c['name']?>

</option>

<?php } ?>

</select>

</div>

<div>

<label class="text-gray-300">Course Level</label>

<select
name="level"
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

<option>Beginner</option>

<option>Intermediate</option>

<option>Expert</option>

<option>All Levels</option>

</select>

</div>

<div>

<label class="text-gray-300">Price</label>

<input
type="number"
name="price"
required
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

</div>

<div>

<label class="text-gray-300">Thumbnail</label>

<input
type="file"
name="image"
required
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

</div>


<div>

<label class="text-gray-300">Status</label>

<select
name="status"
class="w-full mt-2 p-3 rounded bg-slate-900 text-white">

<option value="pending">Pending</option>

<option value="approved">Approved</option>

<option value="draft">Draft</option>

</select>

</div>

</div>

<button
type="submit"
name="save"
class="mt-8 bg-blue-600 hover:bg-blue-700 px-10 py-3 rounded-lg text-white font-semibold">

<i class="fa-solid fa-plus"></i>

Create Course

</button>

</form>

</div>

</body>

</html>