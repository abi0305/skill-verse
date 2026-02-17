<!DOCTYPE html>
<head>
  <title>get data</title>
  <head>
    <div class= "h-14 bg-gradient-to-r from-purple-500 to-pink-500">
    <body>
<?php

extract($_POST);
$conn = mysqli_connect("localhost", "root", "", "college");
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

$sql = "UPDATE course 
        SET ProgrammeA='$ProgrammeA',
            std1='$std1',
            Number_of_boys='$Number_of_boys',
            Number_of_girls='$Number_of_girls',
            Total='$Total'
        WHERE id='$id'";

$result = $conn->query($sql);

if ($result === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error updating record: " . $conn->error;
}


?>
</div>
</body>
</html>