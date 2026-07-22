<?php
include("db.php");

/* -----------------------------
   GET TRAINER DETAILS
------------------------------ */

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$training_id = $_GET['id'];

$sql = "
SELECT
    u.id AS user_id,
    u.name,
    u.email,
    t.id AS training_id,
    t.skills_required,
    t.mode,
    t.assigned_trainer_id
FROM udemy_student_training t
INNER JOIN udemy_users u
ON u.id = t.user_id
WHERE t.id = '$training_id'
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die(mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("No course applied.");
}

$row = mysqli_fetch_assoc($result);


/* -----------------------------
   UPDATE DATA
------------------------------ */

if(isset($_POST['update'])){

    $user_id = $_POST['user_id'];
    $training_id = $_POST['training_id'];

    $name = $_POST['name'];
    $email = $_POST['email'];
    $skills_required = $_POST['skills_required'];
    $mode = $_POST['mode'];
    $assigned_trainer_id = $_POST['assigned_trainer_id'];

    /* Update User Table */

    $sql1 = "UPDATE udemy_users
            SET
            name='$name',
            email='$email'
            WHERE id='$user_id'";

    if(!mysqli_query($conn,$sql1)){
        die(mysqli_error($conn));
    }


    /* Update Student Training Table */

    $sql2 = "UPDATE udemy_student_training
            SET
            skills_required='$skills_required',
            mode='$mode',
            assigned_trainer_id='$assigned_trainer_id'
            WHERE id='$training_id'";

   
    header("Location:  udemy_admin.php?students#students");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>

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

<h2>Edit Student</h2>

<form method="POST">

<input
type="hidden"
name="user_id"
value="<?php echo $row['user_id']; ?>">

<input
type="hidden"
name="training_id"
value="<?php echo $row['training_id']; ?>">

<label>Name</label>

<input
type="text"
name="name"
value="<?php echo htmlspecialchars($row['name']); ?>"
required>

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($row['email']); ?>"
required>

<label>Skill Required</label>

<input
type="text"
name="skills_required"
value="<?php echo htmlspecialchars($row['skills_required']); ?>">

<label>Mode</label>

<select name="mode">

<option value="Online"
<?php if($row['mode']=="Online") echo "selected"; ?>>
Online
</option>

<option value="Offline"
<?php if($row['mode']=="Offline") echo "selected"; ?>>
Offline
</option>

<option value="Hybrid"
<?php if($row['mode']=="Hybrid") echo "selected"; ?>>
Hybrid
</option>

</select>

<label>Assigned Trainer ID</label>

<input
type="number"
name="assigned_trainer_id"
value="<?php echo $row['assigned_trainer_id']; ?>">

<button
type="submit"
name="update">
Update Student
</button>

</form>

</div>

</body>
</html>