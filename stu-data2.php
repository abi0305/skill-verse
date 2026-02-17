<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<div class="bg-lime-300 text-red-700 font-serif font-semibold ">
<body>
<?php
extract($_POST);
$ProgrammeA = $_POST['ProgrammeA'];
$std1 = $_POST['std1'];
$Number_of_boys = $_POST['Number_of_boys'];
$Number_of_girls = $_POST['Number_of_girls'];
$Total =$Number_of_boys+$Number_of_girls;
$ProgrammeB = $_POST['ProgrammeB'];
$Std2 = $_POST['Std2'];
$Number_of_boys2 = $_POST['Number_of_boys2'];
$Number_of_girls2 = $_POST['Number_of_girls2'];
$Total2 =$Number_of_boys2+$Number_of_girls2;
$ProgrammeC = $_POST['ProgrammeC'];
$Std3 = $_POST['Std3'];
$Number_of_boys3 = $_POST['Number_of_boys3'];
$Number_of_girls3 = $_POST['Number_of_girls3'];
$Total3 =$Number_of_boys3+$Number_of_girls3;


$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}


$sql = "INSERT INTO course 
(ProgrammeA, std1, Number_of_boys, Number_of_girls, Total,
 ProgrammeB, Std2, Number_of_boys2, Number_of_girls2, Total2,
 ProgrammeC, Std3, Number_of_boys3, Number_of_girls3, Total3) 
VALUES (
'$ProgrammeA',$std1,$Number_of_boys,$Number_of_girls,$Total,
'$ProgrammeB',$Std2,$Number_of_boys2,$Number_of_girls2,$Total2,
'$ProgrammeC',$Std3,$Number_of_boys3,$Number_of_girls3,$Total3
)";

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
</div>
</html>

