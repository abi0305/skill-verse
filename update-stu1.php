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

$sql = "SELECT * FROM course where ProgrammeA='".$ProgrammeA."' LIMIT 1";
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
$ProgrammeA=$std1=$Number_of_boys=$Number_of_girls=$Total="";
if ($result && $result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $ProgrammeA=$row["ProgrammeA"];
    $std1=$row["std1"];
    $Number_of_boys=$row["Number_of_boys"]; 
    $Number_of_girls=$row["Number_of_girls"];
    $Total=$row["Total"];
    $id=$row["id"];  
?>

<form action="update-studata.php" method="post">
    <input type="hidden" placeholder="id" name="id" value="<?php echo $id ?>">
    <input type="text" placeholder="ProgrammeA" name="ProgrammeA" value="<?php echo $ProgrammeA ?>">

    <input type="number" placeholder="std" name="std1" value="<?php echo $std1 ?>">
    <input type="number" placeholder="Number_of_boys" name="Number_of_boys" value="<?php echo $Number_of_boys ?>">
    <input type="number" placeholder="Number_of_girls" name="Number_of_girls" value="<?php echo $Number_of_girls ?>">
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