<?php

$servername = "localhost";
$username   = "root";       // default in XAMPP
$password   = "";           // default empty in XAMPP
$database   = "college";    // your database name

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>
