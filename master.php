<?php
include "db.php";
session_start();

if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}

$department = $_POST['department'] ?? "";
$year       = $_POST['year'] ?? "";
$from_date  = $_POST['from_date'] ?? "";
$to_date    = $_POST['to_date'] ?? "";

/* FILTER STUDENTS */
$where = [];

if(!empty($department)){
    $dept = mysqli_real_escape_string($conn, $department);
    $where[] = "department = '$dept'";
}

if(!empty($year)){
    $yr = mysqli_real_escape_string($conn, $year);
    $where[] = "year = '$yr'";
}

$where_clause = "";
if(count($where) > 0){
    $where_clause = "WHERE " . implode(" AND ", $where);
}

$students_query = "SELECT * FROM students $where_clause ORDER BY student_name ASC";
$students = mysqli_query($conn, $students_query);

/* CREATE DATE ARRAY */
$dates = [];
if(!empty($from_date) && !empty($to_date)){
    $start = strtotime($from_date);
    $end   = strtotime($to_date);

    for($i=$start; $i<=$end; $i+=86400){
        $dates[] = date("Y-m-d", $i);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Classwise From-To Attendance</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<div class="container mx-auto max-w-full mt-10">

<h2 class="text-2xl font-bold mb-6">
Classwise From-Date To-Date Attendance Report
</h2>

<form method="POST" class="flex gap-3 flex-wrap mb-6">

<select name="department" required class="px-3 py-2 border rounded">
<option value="">Select Department</option>
<option value="CSE">CSE</option>
<option value="ECE">ECE</option>
<option value="EEE">EEE</option>
<option value="MECH">MECH</option>
<option value="CIVIL">CIVIL</option>
</select>

<select name="year" required class="px-3 py-2 border rounded">
<option value="">Select Year</option>
<option value="first year">First Year</option>
<option value="second year">Second Year</option>
<option value="third year">Third Year</option>
<option value="final year">Final Year</option>
</select>

<input type="date" name="from_date" required class="px-3 py-2 border rounded">
<input type="date" name="to_date" required class="px-3 py-2 border rounded">

<button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
View Report
</button>

</form>

<?php if(!empty($dates) && mysqli_num_rows($students)>0): ?>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-center border text-sm">
<thead class="bg-slate-100">
<tr>
<th class="p-3 text-left">Student Name</th>

<?php foreach($dates as $d): 
for($p=1;$p<=7;$p++): ?>
<th class="p-2">
<?= date("d-m", strtotime($d)) ?><br>P<?= $p ?>
</th>
<?php endfor; endforeach; ?>

</tr>
</thead>
<tbody>

<?php 
while($student = mysqli_fetch_assoc($students)):

echo "<tr class='border-t'>";
echo "<td class='p-3 text-left font-semibold'>".$student['student_name']."</td>";

foreach($dates as $d){
    for($p=1;$p<=7;$p++){

        $att_query = "
            SELECT status FROM attendance 
            WHERE student_id='".$student['id']."' 
            AND attendance_date='$d'
            AND period='$p'
        ";
        $att_result = mysqli_query($conn, $att_query);
        $att = mysqli_fetch_assoc($att_result);

        if($att){
            if($att['status']=="Present"){
                echo "<td class='p-2 text-green-600 font-bold'>P</td>";
            }else{
                echo "<td class='p-2 text-red-600 font-bold'>A</td>";
            }
        }else{
            echo "<td class='p-2 text-gray-400'>-</td>";
        }
    }
}

echo "</tr>";

endwhile;
?>

</tbody>
</table>

</div>

<?php elseif(!empty($from_date)): ?>

<div class="p-6 text-center text-gray-400">
No records found for selected date range.
</div>

<?php endif; ?>

</div>
</body>
</html>