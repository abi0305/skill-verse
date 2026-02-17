<?php

extract($_POST);
$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

$sql = "SELECT * FROM student where student_name='".$student_name."' ";
// Execute the SQL query
$result = $conn->query($sql);

// Process the result set
if ($result->num_rows > 0) {
  // Output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. " - reg: " . $row["register_no"]. ". <br> Age: ".$row['age']." Gender: ".$row['gender'];
  }
} else {
  echo "0 results";
}


$conn->close();
?>