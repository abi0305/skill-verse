<?php
include("db.php");

if(!isset($_GET['course_id'])){
    die("Course ID Missing");
}

$course_id=$_GET['course_id'];

if(isset($_POST['save'])){

    $section_name=mysqli_real_escape_string($conn,$_POST['section_name']);
    $lesson_title=mysqli_real_escape_string($conn,$_POST['lesson_title']);
    $duration=mysqli_real_escape_string($conn,$_POST['duration']);
    $sort_order=$_POST['sort_order'];

    $video="";

    if($_FILES['video_file']['name']!=""){

        $video=time()."_".$_FILES['video_file']['name'];

        move_uploaded_file(
            $_FILES['video_file']['tmp_name'],
            "uploads/videos/".$video
        );

    }

    $sql="INSERT INTO udemy_course_videos
    (
        course_id,
        section_name,
        lesson_title,
        video_file,
        duration,
        sort_order
    )
    VALUES
    (
        '$course_id',
        '$section_name',
        '$lesson_title',
        '$video',
        '$duration',
        '$sort_order'
    )";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Video Added Successfully');</script>";
    }
    else{
        die(mysqli_error($conn));
    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Course Video</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-slate-900">

<div class="max-w-4xl mx-auto mt-10">

<div class="bg-slate-800 rounded-2xl p-8 shadow-2xl">

<h1 class="text-3xl text-white font-bold mb-8">

<i class="fa-solid fa-circle-play text-indigo-500"></i>

Add Course Video

</h1>

<form method="POST" enctype="multipart/form-data">

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="text-gray-300">
Section Name
</label>

<input
type="text"
name="section_name"
required
class="w-full mt-2 p-3 rounded-lg bg-slate-900 text-white">

</div>

<div>

<label class="text-gray-300">
Lesson Title
</label>

<input
type="text"
name="lesson_title"
required
class="w-full mt-2 p-3 rounded-lg bg-slate-900 text-white">

</div>

<div>

<label class="text-gray-300">
Duration
</label>

<input
type="text"
name="duration"
placeholder="00:15:30"
class="w-full mt-2 p-3 rounded-lg bg-slate-900 text-white">

</div>

<div>

<label class="text-gray-300">
Lesson Order
</label>

<input
type="number"
name="sort_order"
value="1"
class="w-full mt-2 p-3 rounded-lg bg-slate-900 text-white">

</div>

<div class="md:col-span-2">

<label class="text-gray-300">
Upload Video
</label>

<input
type="file"
name="video_file"
accept="video/*"
required
class="w-full mt-2 p-3 rounded-lg bg-slate-900 text-white">

</div>

</div>

<button
type="submit"
name="save"
class="mt-8 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-xl text-lg">

<i class="fa-solid fa-upload"></i>

Upload Lesson

</button>

</form>

</div>

</div>

</body>
</html>