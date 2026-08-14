<?php
include("db.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int)$_GET['id'];

$sql = "DELETE FROM udemy_student_training
        WHERE id = $id";

if (mysqli_query($conn, $sql)) {

    header("Location: udemy_admin.php#sessions");
    exit();

} else {

    die("Delete Failed: " . mysqli_error($conn));

}
?>