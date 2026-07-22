<?php

include("db.php");

$id = $_GET['id'];

$sql = "DELETE FROM udemy_trainer_profiles
        WHERE id='$id'";

if(mysqli_query($conn,$sql)){

    header("Location: udemy_admin.php");

}else{

    echo "Delete Failed";

}

?>