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

$sql = "SELECT * FROM student where register_no='".$register_no."' LIMIT 1";
$result = $conn->query($sql);
// if ($result->num_rows > 0) {
//   while($row = $result->fetch_assoc()) {
//     echo "ID: " . $row["id"] . 
//      " - Student Name " . $row["student_name"] . 
//      ". <br> Register No : " . $row["register_no"] . "<br>";

//   }
// } else {
//   echo "results";
// }
$student_name=$age=$register_no="";
if ($result && $result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $student_name=$row["student_name"];
    $age=$row["age"];
    $register_no=$row["register_no"];  
    $id=$row["id"];  
?>

<form action="update-data.php" method="post">
    <input type="hidden" placeholder="id" name="id" value="<?php echo $id ?>">
    <input type="text" placeholder="student_name" name="student_name" value="<?php echo $student_name ?>">
    <input type="text" placeholder="register_no" name="register_no" value="<?php echo $register_no ?>">
    <input type="text" placeholder="age" name="age" value="<?php echo $age ?>">
    <input type="submit" value="Update">
</form>



<?php 
} else {
    echo "No results found";
}

?>
</div>
</body>
</html>