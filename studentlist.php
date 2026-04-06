<?php
include "db.php";
session_start();

if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}

/* ==========================
   FILTER SECTION
========================== */

$dept = $_POST['department'] ?? '';
$year = $_POST['year'] ?? '';

$where = [];

if(!empty($dept)){
    $dept = mysqli_real_escape_string($conn, $dept);
    $where[] = "department='$dept'";
}

if(!empty($year)){
    $year = mysqli_real_escape_string($conn, $year);
    $where[] = "year='$year'";
}

$sql = "SELECT * FROM students";

if(count($where) > 0){
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student List - UCER</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; }
</style>
</head>

<body class="bg-slate-50 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-blue-800 text-white shadow-md p-4 mb-8">
<div class="container mx-auto flex justify-between items-center">
<h1 class="text-xl font-bold uppercase tracking-widest cursor-pointer"
onclick="location.href='dashboard.php'">UCER Admin</h1>

<div class="flex gap-4 items-center">

<a href="add_student.php" class="text-blue-100 hover:text-white">+ Add New</a>
<a href="dashboard.php" class="text-blue-100 hover:text-white">Dashboard</a>

<form method="POST" class="flex gap-3">

<select name="department" onchange="this.form.submit()"
class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700">
<option value="">All Departments</option>
<option value="CSE" <?= ($dept=='CSE')?'selected':''; ?>>CSE</option>
<option value="ECE" <?= ($dept=='ECE')?'selected':''; ?>>ECE</option>
<option value="EEE" <?= ($dept=='EEE')?'selected':''; ?>>EEE</option>
<option value="MECH" <?= ($dept=='MECH')?'selected':''; ?>>MECH</option>
<option value="CIVIL" <?= ($dept=='CIVIL')?'selected':''; ?>>CIVIL</option>
</select>

<select name="year" onchange="this.form.submit()"
class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700">
<option value="">All Years</option>
<option value="first year" <?= ($year=='first year')?'selected':''; ?>>First Year</option>
<option value="second year" <?= ($year=='second year')?'selected':''; ?>>Second Year</option>
<option value="third year" <?= ($year=='third year')?'selected':''; ?>>Third Year</option>
<option value="final year" <?= ($year=='final year')?'selected':''; ?>>Final Year</option>
</select>

</form>

</div>
</div>
</nav>

<!-- STUDENT TABLE -->
<div class="container mx-auto px-4">

<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">

<div class="p-6 bg-slate-50 border-b">
<h2 class="text-xl font-bold text-slate-800">Master Student List</h2>
</div>

<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-slate-50 text-slate-500 text-xs uppercase">
<th class="px-6 py-4">Register No</th>
<th class="px-6 py-4">Student Name</th>
<th class="px-6 py-4">Year</th>
<th class="px-6 py-4">Department</th>
</tr>
</thead>

<tbody class="divide-y divide-slate-100">

<?php
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){
echo "<tr class='hover:bg-blue-50 transition'>
<td class='px-6 py-4 text-blue-600 font-mono'>{$row['register_no']}</td>
<td class='px-6 py-4 font-semibold text-slate-800'>{$row['student_name']}</td>
<td class='px-6 py-4 text-slate-600'>{$row['year']}</td>
<td class='px-6 py-4 text-slate-600 font-medium'>{$row['department']}</td>
</tr>";
}
}else{
echo "<tr><td colspan='4' class='p-12 text-center text-slate-400'>
No students found.
</td></tr>";
}
?>

</tbody>
</table>
</div>
</div>
</div>

<footer class="mt-12 text-center text-slate-400 text-sm pb-8">
&copy; <?php echo date('Y'); ?> University College of Engineering, Ramanathapuram.
</footer>

</body>
</html>