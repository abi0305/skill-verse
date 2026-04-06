<?php
include "db.php";
session_start();
if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}

$result = null;
$selectedDate = $_POST['date'] ?? date('Y-m-d');

if(isset($_POST['load'])){
    $dept = $_POST['department'];
    $year = $_POST['year'];
    $subject = $_POST['subject'];

    $sql="SELECT * FROM students 
          WHERE department='$dept' AND year='$year' 
          ORDER BY student_name ASC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mark Attendance - UCER</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; }
</style>
</head>

<body class="bg-slate-50 min-h-screen">

<nav class="bg-blue-800 text-white shadow-md p-4 mb-8">
<div class="container mx-auto flex justify-between items-center">
<h1 class="text-xl font-bold uppercase tracking-widest cursor-pointer" onclick="location.href='dashboard.php'">UCER Admin</h1>
<a href="dashboard.php" class="text-blue-100 hover:text-white transition">Dashboard</a>
</div>
</nav>

<div class="container mx-auto px-4 max-w-6xl">

<!-- Selection Form -->
<div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border">
<h2 class="text-xl font-bold mb-6">Select Class Details</h2>

<form method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

<select name="department" required class="w-full px-4 py-2 rounded-lg border">
<option value="CSE" <?php if(isset($dept) && $dept=="CSE") echo "selected"; ?>>CSE</option>
<option value="ECE" <?php if(isset($dept) && $dept=="ECE") echo "selected"; ?>>ECE</option>
<option value="EEE" <?php if(isset($dept) && $dept=="EEE") echo "selected"; ?>>EEE</option>
<option value="MECH" <?php if(isset($dept) && $dept=="MECH") echo "selected"; ?>>MECH</option>
<option value="CIVIL" <?php if(isset($dept) && $dept=="CIVIL") echo "selected"; ?>>CIVIL</option>
</select>

<select name="year" required class="w-full px-4 py-2 rounded-lg border">
<option value="first year" <?php if(isset($year) && $year=="first year") echo "selected"; ?>>First Year</option>
<option value="second year" <?php if(isset($year) && $year=="second year") echo "selected"; ?>>Second Year</option>
<option value="third year" <?php if(isset($year) && $year=="third year") echo "selected"; ?>>Third Year</option>
<option value="final year" <?php if(isset($year) && $year=="final year") echo "selected"; ?>>Final Year</option>
</select>

<div>
<label class="text-xs font-bold text-slate-500 uppercase">Subject</label>
<input name="subject" required placeholder="e.g. OS, DS"
class="w-full px-4 py-2 rounded-lg border">
</div>

<div>
<label class="text-xs font-bold text-slate-500 uppercase">Date</label>
<input type="date" name="date"
value="<?php echo $selectedDate; ?>"
required
class="w-full px-4 py-2 rounded-lg border">
</div>

<button type="submit" name="load"
class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg">
Load List
</button>

</form>
</div>


<?php if(isset($_POST['load'])): ?>

<?php if($result && $result->num_rows > 0): ?>

<form action="save_attendance.php" method="POST">
<div class="bg-slate-50 p-4 border-b flex justify-between items-center">
<span>
<b>Department:</b> <?php echo htmlspecialchars($dept); ?> |
<b>Year:</b> <?php echo htmlspecialchars($year); ?> |
<b>Subject:</b> <?php echo htmlspecialchars($subject); ?>
</span>
<span>
<b>Date:</b> <?php echo date('d M Y', strtotime($selectedDate)); ?>
</span>
</div>

<!-- Hidden Fields -->
<input type="hidden" name="department" value="<?php echo $dept; ?>">
<input type="hidden" name="year" value="<?php echo $year; ?>">
<input type="hidden" name="subject" value="<?php echo $subject; ?>">
<input type="hidden" name="date" value="<?php echo $selectedDate; ?>">

<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">

<thead>
<tr class="bg-slate-100 text-xs uppercase">
<th class="px-4 py-3">Student Name</th>
<?php for($p=1; $p<=7; $p++): ?>
<th class="px-4 py-3 text-center">Period <?php echo $p; ?></th>
<?php endfor; ?>
</tr>
</thead>

<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr class="border-t">
<td class="px-4 py-3 font-medium">
<?php echo $row['student_name']; ?>
</td>

<?php 
for($p=1; $p<=7; $p++):

$checkQuery = "SELECT status FROM attendance
WHERE student_id='{$row['id']}'
AND attendance_date='$selectedDate'
AND period='$p'
AND subject='$subject'
AND department='$dept'
AND year='$year'
LIMIT 1";

$checkResult = $conn->query($checkQuery);

$alreadyTaken = false;
$savedStatus = '';

if($checkResult && $checkResult->num_rows > 0){
$alreadyTaken = true;
$data = $checkResult->fetch_assoc();
$savedStatus = $data['status'];
}
?>

<td class="px-4 py-3 text-center">

<?php if($alreadyTaken): ?>
    <!-- Already Marked - Show Clearly -->
    <div class="bg-gray-100 border border-gray-300 rounded-lg py-2 px-3 opacity-70">
        
        <label class="mr-4 cursor-not-allowed text-gray-600 font-semibold">
            <input type="radio"
            value="Present"
            <?php if($savedStatus=='Present') echo 'checked'; ?>
            disabled>
            P
        </label>

        <label class="cursor-not-allowed text-gray-600 font-semibold">
            <input type="radio"
            value="Absent"
            <?php if($savedStatus=='Absent') echo 'checked'; ?>
            disabled>
            A
        </label>

        <div class="text-xs text-red-500 mt-1 font-semibold">
            ✓ Already Marked
        </div>
    </div>

<?php else: ?>
    <!-- Not Yet Marked -->
    <label class="mr-4">
        <input type="radio"
        name="attendance[<?php echo $row['id']; ?>][<?php echo $p; ?>]"
        value="Present">
        P
    </label>

    <label>
        <input type="radio"
        name="attendance[<?php echo $row['id']; ?>][<?php echo $p; ?>]"
        value="Absent">
        A
    </label>
<?php endif; ?>

</td>

<?php endfor; ?>
</tr>
<?php endwhile; ?>
</tbody>

</table>
</div>

<div class="p-6 bg-slate-50 text-right">
<button type="submit"
class="bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3 rounded-xl">
Save Attendance
</button>
</div>

</form>

<?php else: ?>

<div class="bg-red-100 text-red-700 p-6 rounded-xl text-center">
No students found!
</div>

<?php endif; ?>
<?php endif; ?>

</div>

</body>
</html>