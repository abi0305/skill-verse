<?php
include "db.php";
session_start();

if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}

$conditions = [];

/* DEPARTMENT FILTER */
if(isset($_POST['department']) && !empty($_POST['department'])){
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $conditions[] = "s.department = '$dept'";
}

/* YEAR FILTER */
if(isset($_POST['year']) && !empty($_POST['year'])){
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $conditions[] = "s.year = '$year'";
}

/* BUILD WHERE */
$where = "";
if(count($conditions) > 0){
    $where = " WHERE " . implode(" AND ", $conditions);
}

$query = "
SELECT 
    s.student_name, 
    s.department,
    s.year,
    COUNT(CASE WHEN a.status='Present' THEN 1 END) AS present_days,
    COUNT(a.id) AS total_days
FROM students s
LEFT JOIN attendance a ON s.id = a.student_id
$where
GROUP BY s.id
ORDER BY s.student_name ASC
";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Defaulter List - UCER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen border-t-4 border-red-600">
    <nav class="bg-blue-800 text-white shadow-md p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold uppercase tracking-widest cursor-pointer" onclick="location.href='dashboard.php'">UCER Admin</h1>
            <a href="dashboard.php" class="text-blue-100 hover:text-white transition">Dashboard</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 max-w-5xl">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Defaulter List</h2>
                <div class="flex items-center gap-4 mt-1">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 bg-amber-400 rounded-full"></span>
                        <span class="text-xs font-semibold text-slate-500">Average: 50% - 75%</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 bg-red-600 rounded-full animate-pulse"></span>
                        <span class="text-xs font-semibold text-slate-500">Danger: Below 50%</span>
                    </div>
                </div>
            </div>
            
<form method="POST" class="flex gap-2">

<select name="department" onchange="this.form.submit()" class="px-4 py-2 rounded-lg border">
    <option value="">All Departments</option>
    <option value="CSE" <?=($dept ?? '')=='CSE'?'selected':''?>>CSE</option>
    <option value="ECE" <?=($dept ?? '')=='ECE'?'selected':''?>>ECE</option>
    <option value="EEE" <?=($dept ?? '')=='EEE'?'selected':''?>>EEE</option>
    <option value="MECH" <?=($dept ?? '')=='MECH'?'selected':''?>>MECH</option>
    <option value="CIVIL" <?=($dept ?? '')=='CIVIL'?'selected':''?>>CIVIL</option>
</select>

<select name="year" onchange="this.form.submit()" class="px-4 py-2 rounded-lg border">
    <option value="">All Years</option>
    <option value="first year" <?=($year ?? '')=='first year'?'selected':''?>>First Year</option>
    <option value="second year" <?=($year ?? '')=='second year'?'selected':''?>>Second Year</option>
    <option value="third year" <?=($year ?? '')=='third year'?'selected':''?>>Third Year</option>
    <option value="final year" <?=($year ?? '')=='final year'?'selected':''?>>Final Year</option>
</select>

</form>
        </div>
        

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-red-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-red-50 text-red-700 text-xs uppercase tracking-wider font-bold">
                            <th class="px-6 py-4">Student Name</th>
                            <th class="px-6 py-4">Department</th>
                            <th class="px-6 py-4">Attendance %</th>
                            <th class="px-6 py-4">Priority Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                        $found = false;
                        while($row=mysqli_fetch_assoc($result)): 
                            $percent = ($row['total_days']>0) ? ($row['present_days']/$row['total_days'])*100 : 0;
                            if($percent < 75):
                                $found = true;
                                
                                // Determine status and styling
                                if($percent >= 50) {
                                    $status_text = "Average Defaulters";
                                    $status_class = "bg-amber-100 text-amber-700 border-amber-200";
                                    $percent_class = "text-amber-600";
                                } else {
                                    $status_text = "In Danger Position";
                                    $status_class = "bg-red-100 text-red-700 border-red-200 animate-pulse";
                                    $percent_class = "text-red-700";
                                }
                        ?>
                        <tr class="hover:bg-slate-50 transition-colors border-b border-slate-100 last:border-0">
                            <td class="px-6 py-4 font-semibold text-slate-800"><?php echo $row['student_name']; ?></td>
                            <td class="px-6 py-4 text-slate-500 text-sm"><?php echo $row['department']; ?></td>
                            <td class="px-6 py-4">
                                <span class="font-bold <?php echo $percent_class; ?>"><?php echo round($percent,2); ?>%</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] uppercase tracking-wider border px-3 py-1.5 rounded-full font-bold inline-flex items-center gap-1.5 <?php echo $status_class; ?>">
                                    <?php if($percent < 50): ?>
                                        <span class="w-1.5 h-1.5 bg-red-600 rounded-full"></span>
                                    <?php endif; ?>
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endif; endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php if(!$found): ?>
                <div class="p-12 text-center text-slate-400">
                    <p class="text-lg">No defaulters found! All students are meeting the criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="mt-12 text-center text-slate-400 text-sm pb-8">
        University College of Engineering, Ramanathapuram - Compliance Monitoring.
    </footer>
</body>
</html>