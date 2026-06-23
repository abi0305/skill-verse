<?php
include "db.php";
session_start();

if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}

/* GET VALUES */
$report_type = $_POST['report_type'] ?? "overall";
$department  = $_POST['department'] ?? "";
$year        = $_POST['year'] ?? "";
$from_date   = $_POST['from_date'] ?? "";
$to_date     = $_POST['to_date'] ?? "";

/* DATE CONDITION */
$date_condition = "";

if(!empty($from_date) && !empty($to_date)){
    $date_condition = " AND a.attendance_date BETWEEN '$from_date' AND '$to_date' ";
}
else{
    if($report_type == "weekly"){
        $start_week = date('Y-m-d', strtotime("monday this week"));
        $end_week   = date('Y-m-d', strtotime("sunday this week"));
        $date_condition = " AND a.attendance_date BETWEEN '$start_week' AND '$end_week' ";
    }

    if($report_type == "monthly"){
        $current_month = date('m');
        $current_year  = date('Y');
        $date_condition = " AND MONTH(a.attendance_date)='$current_month' 
                            AND YEAR(a.attendance_date)='$current_year' ";
    }
}

/* STUDENT FILTER */
$where = [];

if(!empty($department)){
    $dept = mysqli_real_escape_string($conn, $department);
    $where[] = "s.department = '$dept'";
}

if(!empty($year)){
    $yr = mysqli_real_escape_string($conn, $year);
    $where[] = "s.year = '$yr'";
}

$where_clause = "";
if(count($where) > 0){
    $where_clause = "WHERE " . implode(" AND ", $where);
}

/* FINAL QUERY - 7 PERIODS = 1 DAY */
$query = "
SELECT 
    s.id,
    s.student_name,
    s.department,
    s.year,

    COUNT(DISTINCT CASE 
        WHEN a.status='Present' 
        THEN a.attendance_date 
    END) AS present_days,

    COUNT(DISTINCT a.attendance_date) AS total_days

FROM students s
LEFT JOIN attendance a 
    ON s.id = a.student_id
    $date_condition
$where_clause
GROUP BY s.id
ORDER BY s.student_name ASC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<nav class="bg-blue-800 text-white shadow-md p-4 mb-8">
    <div class="container mx-auto flex justify-between">
        <h1 class="text-xl font-bold cursor-pointer" onclick="location.href='dashboard.php'">
            UCER Admin
        </h1>
        <a href="dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="container mx-auto max-w-6xl">

<div class="flex justify-between items-center mb-6 flex-wrap gap-3">

<h2 class="text-2xl font-bold">
<?php
if(!empty($from_date) && !empty($to_date)){
    echo "Date-wise Attendance Report (7 Periods = 1 Day)";
}
elseif($report_type=="weekly"){
    echo "Weekly Attendance Report (7 Periods = 1 Day)";
}
elseif($report_type=="monthly"){
    echo "Monthly Attendance Report (7 Periods = 1 Day)";
}
else{
    echo "Overall Attendance Report (7 Periods = 1 Day)";
}
?>
</h2>

<form method="POST" class="flex gap-2 flex-wrap">

<select name="report_type" class="px-3 py-2 border rounded">
<option value="overall" <?=($report_type=="overall")?"selected":""?>>Overall</option>
<option value="weekly" <?=($report_type=="weekly")?"selected":""?>>Weekly</option>
<option value="monthly" <?=($report_type=="monthly")?"selected":""?>>Monthly</option>
</select>

<select name="department" class="px-3 py-2 border rounded">
<option value="">All Departments</option>
<option value="CSE" <?=($department=="CSE")?"selected":""?>>CSE</option>
<option value="ECE" <?=($department=="ECE")?"selected":""?>>ECE</option>
<option value="EEE" <?=($department=="EEE")?"selected":""?>>EEE</option>
<option value="MECH" <?=($department=="MECH")?"selected":""?>>MECH</option>
<option value="CIVIL" <?=($department=="CIVIL")?"selected":""?>>CIVIL</option>
</select>

<select name="year" class="px-3 py-2 border rounded">
<option value="">All Years</option>
<option value="first year" <?=($year=="first year")?"selected":""?>>First Year</option>
<option value="second year" <?=($year=="second year")?"selected":""?>>Second Year</option>
<option value="third year" <?=($year=="third year")?"selected":""?>>Third Year</option>
<option value="final year" <?=($year=="final year")?"selected":""?>>Final Year</option>
</select>

<input type="date" name="from_date" value="<?= $from_date ?>" class="px-3 py-2 border rounded">
<input type="date" name="to_date" value="<?= $to_date ?>" class="px-3 py-2 border rounded">

<button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
Filter
</button>

</form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full text-left">
<thead class="bg-slate-100">
<tr>
<th class="p-4">Student Name</th>
<th class="p-4">Department</th>
<th class="p-4">Year</th>
<th class="p-4">Present Days</th>
<th class="p-4">Total Days</th>
<th class="p-4">Attendance %</th>
<th class="p-4">Status</th>
</tr>
</thead>
<tbody>

<?php while($row=mysqli_fetch_assoc($result)):

$percent = ($row['total_days']>0) 
           ? ($row['present_days']/$row['total_days'])*100 
           : 0;
?>
<tr class="border-t hover:bg-slate-50 transition-colors">
    <td class="p-4 font-semibold"><?=$row['student_name']?></td>
    <td class="p-4"><?=$row['department']?></td>
    <td class="p-4"><?=$row['year']?></td>
    <td class="p-4 text-center"><?=$row['present_days']?></td>
    <td class="p-4 text-center"><?=$row['total_days']?></td>
    <td class="p-4 text-center font-bold"><?=round($percent,2)?>%</td>
    <td class="p-4">
        <?php 
        if($percent >= 75) {
            echo '<span class="text-green-600 font-bold uppercase text-[10px] tracking-wide bg-green-50 px-3 py-1 rounded-full border border-green-100 flex items-center justify-center">Safe</span>';
        } elseif($percent >= 50) {
            echo '<span class="text-amber-600 font-bold uppercase text-[10px] tracking-wide bg-amber-50 px-3 py-1 rounded-full border border-amber-100 flex items-center justify-center">Average Defaulter</span>';
        } else {
            echo '<span class="text-red-700 font-bold uppercase text-[10px] tracking-wide bg-red-50 px-3 py-1 rounded-full border border-red-100 animate-pulse flex items-center justify-center">In Danger Position</span>';
        }
        ?>
    </td>
</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php if(mysqli_num_rows($result)==0): ?>
<div class="p-6 text-center text-gray-400">
No records found.
</div>
<?php endif; ?>

</div>
</div>

</body>
</html>