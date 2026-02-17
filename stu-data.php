<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<?php
extract($_POST);
// $ProgrammeA = $_POST['ProgrammeA'];
// $ProgrammeB = $_POST['ProgrammeB'];
// $ProgrammeC = $_POST['ProgrammeC'];
// $std1 = $_POST['std1'];
// $std2 = $_POST['std2'];
// $std3 = $_POST['std3'];
// $boys = $_POST['boys1'];
// $girls = $_POST['girls1'];
// $boys = $_POST['boys2'];
// $girls = $_POST['girls2'];
// $boys = $_POST['boys3'];
// $girls = $_POST['girls3'];
// $total1 =$boys1+$girls1;
// $total2 =$boys2+$girls2;
// $total3 =$boys3+$girls3;



$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}


$sql = "INSERT INTO student (student_name, register_no, gender,age) 
VALUES ('".$student_name."',$register_no,'".$gender."',$age)";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();




?>
<div class="overflow-x-auto">
<table class="min-w-full border border-gray-300 bg-white shadow-lg rounded-lg">
<!-- echo"<table border='1'style='background:lightblue;'align-content: center;>";
echo"<tr 'bg-green-500 text-white' ><th>SI.NO<th>PROGRAMME </th><th>STD</th><th>NUMBER OF BOYS</th><th>NUMBER OF GIRLS</th><th>TOTAL</th></tr>";
echo"<tr style:'background-light blue'><td>1</td><td>$ProgrammeA</td><td>$std1</td><td>$boys1</td><td>$girls1</td><td>$total1</td></tr>";
echo"<tr style:'background-light blue' ><td>2</td><td>$ProgrammeB</td><td>$std2</td><td>$boys2</td><td>$girls2</td><td>$total2</td></tr>";
echo"<tr style:'background-light blue'><td>3</td><td>$ProgrammeC</td><td>$std3</td><td>$boys3</td><td>$girls3</td><<td>$total3</td></tr>";
echo "</table>"; -->
</div>
</body>
</html>

