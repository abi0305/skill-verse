<?php

include("db.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$training_id = (int)$_GET['id'];

/* Get the corresponding user_id */

$result = mysqli_query($conn,
    "SELECT user_id
     FROM udemy_student_training
     WHERE id='$training_id'"
);

if(mysqli_num_rows($result)==0){
    die("Training record not found");
}

$row = mysqli_fetch_assoc($result);

$user_id = $row['user_id'];

/* Delete child table */

if(!mysqli_query($conn,
    "DELETE FROM udemy_student_training
     WHERE id='$training_id'"
)){
    die(mysqli_error($conn));
}

/* Delete parent table */

if(!mysqli_query($conn,
    "DELETE FROM udemy_users
     WHERE id='$user_id'"
)){
    die(mysqli_error($conn));
}

header("Location: udemy_admin.php?students");
exit();



?>