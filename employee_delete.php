<?php

include("db.php");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM udemy_employees WHERE id='$id'");

header("Location: udemy_admin.php?students#emp_list");

?>