<?php
include("db.php");

/* -----------------------------
   GET TRAINER DETAILS
------------------------------ */

if (!isset($_GET['id'])) {
    die("Invalid Request");
}
$user_id = (int)$_GET['id'];
$sql = "SELECT
    c.id,
    c.title,
    c.level,
    c.category_id,
    c.price,
    c.rating,
    v.duration,
    v.sort_order,
    c.created_at,
    c.status,
    v.section_name,
    v.lesson_title,
    v.video_file,
    c.subtitle,
    c.description,

    cat.name AS category_name,

    u.name AS instructor_name

FROM udemy_courses c

LEFT JOIN udemy_course_videos v
ON c.id = v.course_id

LEFT JOIN udemy_categories cat
ON c.category_id = cat.id

LEFT JOIN udemy_users u
ON c.instructor_id = u.id

WHERE c.id='$user_id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

  $id=$_POST['id'];
  $title=$_POST['title'];
  $instructor_name=$_POST['instructor_name'];
  $subtitle=$_POST['subtitle'];
  $description=$_POST['description'];
  $level=$_POST['level'];
  $category_id=$_POST['category_id'];
  $price=$_POST['price'];
  $rating=$_POST['rating'];
  $status=$_POST['status'];
  $duration=$_POST['duration'];
  $sort_order=$_POST['sort_order'];
  $section_name=$_POST['section_name'];
  $lesson_title=$_POST['lesson_title'];
  $video_file = $row['video_file'];

if(!empty($_FILES['video']['name'])){

    $video_file = time()."_".$_FILES['video']['name'];

    move_uploaded_file(
        $_FILES['video']['tmp_name'],
        "uploads/course/videos/".$video_file
    );
}

$sql1 = "UPDATE udemy_courses SET

title='$title',
subtitle='$subtitle',
description='$description',
level='$level',
category_id='$category_id',
price='$price',
rating='$rating',
status='$status'
WHERE id='$id'";

 if(!mysqli_query($conn,$sql1)){
        die(mysqli_error($conn));
    }

$sql2 = "UPDATE udemy_course_videos
SET
    
duration='$duration',
sort_order='$sort_order',
section_name='$section_name',
lesson_title='$lesson_title',
video_file='$video_file'
WHERE course_id='$id'";

 if(!mysqli_query($conn,$sql2)){
        die(mysqli_error($conn));
    }

    header("Location: udemy_admin.php?students#courses");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Corporate</title>

<style>

body{
    font-family:Poppins,sans-serif;
    background:#0f172a;
    color:white;
    padding:40px;
}

.container{
    width:500px;
    margin:auto;
    background:#1e293b;
    padding:30px;
    border-radius:10px;
}

input,select{

    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:20px;
    border-radius:6px;
    border:none;
}

button{

    background:#22c55e;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{

    background:#16a34a;
}

</style>

</head>

<body>

<div class="container">

<h2>Course Student</h2>


<form method="POST" enctype="multipart/form-data">

<input type="hidden"
name="id"
value="<?= $row['id'] ?>">

<label>Course Title</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($row['title']) ?>">

<label>Instructor</label>

<input
type="text"
value="<?= htmlspecialchars($row['instructor_name']) ?>"
readonly>

<label>Course Video</label>

<video width="500" controls>
<source src="uploads/course/videos/<?= $row['video_file'] ?>" type="video/mp4">
</video>

<br><br>

<input
type="file"
name="video">

<label>Subtitle</label>

<input
type="text"
name="subtitle"
value="<?= htmlspecialchars($row['subtitle']) ?>">

<label>Description</label>

<input type="textarea"
name="description"
value="<?= htmlspecialchars($row['description']) ?>">

<label>Section Name</label>

<input
type="text"
name="section_name"
value="<?= htmlspecialchars($row['section_name']) ?>">

<label>Lesson Title</label>

<input
type="text"
name="lesson_title"
value="<?= htmlspecialchars($row['lesson_title']) ?>">

<label>Level</label>

<select name="level">

<option <?= $row['level']=="Beginner"?"selected":"" ?>>Beginner</option>

<option <?= $row['level']=="Intermediate"?"selected":"" ?>>Intermediate</option>

<option <?= $row['level']=="Advanced"?"selected":"" ?>>Advanced</option>

</select>

<label>Category</label>

<select name="category_id" required>

    <option value="">-- Select Category --</option>

    <?php

    $cat = mysqli_query($conn, "SELECT id, name FROM udemy_categories");

    while($c = mysqli_fetch_assoc($cat)){

    ?>

        <option
            value="<?= $c['id']; ?>"
            <?= (isset($row['category_id']) && $row['category_id'] == $c['id']) ? 'selected' : ''; ?>>

            <?= htmlspecialchars($c['name']); ?>

        </option>

    <?php
    }
    ?>

</select>

<label>Price</label>

<input
type="number"
name="price"
value="<?= $row['price']?>">

<label>Rating</label>

<input
type="text"
name="rating"
value="<?= $row['rating']?>">

<label>Duration</label>

<input
type="text"
name="duration"
value="<?= $row['duration']?>">

<label>Sort Order</label>

<input
type="number"
name="sort_order"
value="<?= $row['sort_order']?>">

<label>Submitted Date</label>

<input
type="text"
value="<?= $row['created_at']?>"
readonly>

<label>Status</label>

<select name="status">

<option value="Pending"
<?= $row['status']=="Pending"?"selected":"" ?>>

Pending

</option>

<option value="Approved"
<?= $row['status']=="Approved"?"selected":"" ?>>

Approved

</option>

<option value="Rejected"
<?= $row['status']=="Rejected"?"selected":"" ?>>

Rejected

</option>

</select>

<br><br>

<button
type="submit"
name="update">

Update Course

</button>

</form>
</body>
</html>