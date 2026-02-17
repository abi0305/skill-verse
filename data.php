<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
</head>
<body>
<?php
extract($_POST);
$name = $_POST['fname'].$_POST['lname'];
$age = $_POST['age'];
$gender = $_POST['gender'];
echo"<table border='1'cellpadding='10' style='border-collapse:collapse;'>";
echo"<tr style='background:red;'><td>Name</td><td>$name</td></tr>";
echo"<tr><td>Age</td><td>$age</td></tr>";
echo"<tr><td>Gender</td><td>$gender</td></tr>";
echo "</table>";

   



?>

</body>
</html>

