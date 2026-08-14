<?php
include("db.php");

/* -----------------------------
   GET STUDENT TRAINING DETAILS
------------------------------ */

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$training_id = (int)$_GET['id'];

$sql = "
SELECT
    st.id,
    st.user_id,
    u.name AS student_name,
    st.title,
    st.skills_required,
    st.mode,
    st.preferred_date,
    st.preferred_time,
    st.duration_hours,
    st.assigned_trainer_id,
    st.amount,
    st.class_status
FROM udemy_student_training st
LEFT JOIN udemy_users u
ON st.user_id = u.id
WHERE st.id = $training_id
";

$result = mysqli_query($conn,$sql);

if(!$result){
    die(mysqli_error($conn));
}

if(mysqli_num_rows($result)==0){
    die("Student training not found.");
}

$row = mysqli_fetch_assoc($result);


/* -----------------------------
   UPDATE
------------------------------ */

if(isset($_POST['update'])){

    $training_id = $_POST['training_id'];

    $title = $_POST['title'];
    $skills_required = $_POST['skills_required'];
    $mode = $_POST['mode'];
    $preferred_date = $_POST['preferred_date'];
    $preferred_time = $_POST['preferred_time'];
    $duration_hours = $_POST['duration_hours'];
    $assigned_trainer_id = $_POST['assigned_trainer_id'];
    $amount = $_POST['amount'];
    $class_status = $_POST['class_status'];

    $sql = "
    UPDATE udemy_student_training
    SET
        title='$title',
        skills_required='$skills_required',
        mode='$mode',
        preferred_date='$preferred_date',
        preferred_time='$preferred_time',
        duration_hours='$duration_hours',
        assigned_trainer_id='$assigned_trainer_id',
        amount='$amount',
        class_status='$class_status'
    WHERE id='$training_id'
    ";

    if(!mysqli_query($conn,$sql)){
        die(mysqli_error($conn));
    }

    header("Location: udemy_admin.php#sessions");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student Training</title>

<style>

body{
    font-family:Poppins,sans-serif;
    background:#0f172a;
    color:#fff;
    padding:40px;
}

.container{
    width:600px;
    margin:auto;
    background:#1e293b;
    padding:30px;
    border-radius:10px;
}

input,select{
    width:100%;
    padding:10px;
    margin-bottom:18px;
    border:none;
    border-radius:6px;
}

button{
    background:#22c55e;
    color:#fff;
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

<h2>Edit Student Training</h2>

<form method="POST">

<input type="hidden" name="training_id" value="<?=$row['id']?>">

<label>Student Name</label>
<input type="text" value="<?=htmlspecialchars($row['student_name'])?>" readonly>

<label>Title</label>
<input type="text" name="title" value="<?=htmlspecialchars($row['title'])?>">

<label>Skills Required</label>
<input type="text" name="skills_required" value="<?=htmlspecialchars($row['skills_required'])?>">

<label>Mode</label>

<select name="mode">
    <option value="online" <?=$row['mode']=="online"?"selected":""?>>Online</option>
    <option value="offline" <?=$row['mode']=="offline"?"selected":""?>>Offline</option>
</select>


<label>Preferred Date</label>
<input type="date" name="preferred_date" value="<?=$row['preferred_date']?>">

<label>Preferred Time</label>
<input type="time" name="preferred_time" value="<?=$row['preferred_time']?>">

<label>Duration (Hours)</label>
<input type="number" name="duration_hours" value="<?=$row['duration_hours']?>">

<label>Assigned Trainer ID</label>
<input type="number" name="assigned_trainer_id" value="<?=$row['assigned_trainer_id']?>">

<label>Amount</label>
<input type="number" step="0.01" name="amount" value="<?=$row['amount']?>">

<label>Status</label>

<select name="class_status">
    <option value="pending" <?=$row['class_status']=="pending"?"selected":""?>>Pending</option>
    <option value="trainer_assigned" <?=$row['class_status']=="trainer_assigned"?"selected":""?>>Trainer Assigned</option>
    <option value="payment_pending" <?=$row['class_status']=="payment_pending"?"selected":""?>>Payment Pending</option>
    <option value="scheduled" <?=$row['class_status']=="scheduled"?"selected":""?>>Scheduled</option>
    <option value="in_progress" <?=$row['class_status']=="in_progress"?"selected":""?>>In Progress</option>
    <option value="completed" <?=$row['class_status']=="completed"?"selected":""?>>Completed</option>
    <option value="cancelled" <?=$row['class_status']=="cancelled"?"selected":""?>>Cancelled</option>
</select>

<button type="submit" name="update">
Update Student Training
</button>

</form>

</div>

</body>
</html>