<?php

include("db.php");

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$user_id = $_GET['id'];

/* Delete child table first */

$sql1 = "DELETE FROM udemy_corporate_profiles
         WHERE user_id='$user_id'";

mysqli_query($conn,$sql1);

/* Delete parent table */

$sql2 = "DELETE FROM udemy_corp_online_classes
         WHERE id='$user_id'";

if(mysqli_query($conn,$sql2)){

    header("Location: udemy_admin.php?corporate");
    exit();

}else{

    echo "Delete Failed : ".mysqli_error($conn);

}

?>