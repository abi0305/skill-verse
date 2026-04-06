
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
    <nav class="bg-blue-800 text-white shadow-md p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold uppercase tracking-widest cursor-pointer" onclick="location.href='dashboard.php'">UCER Admin</h1>
            <div class="flex gap-4">
                <a href="add_student.php" class="text-blue-100 hover:text-white transition">+ Add New</a>
                <a href="dashboard.php" class="text-blue-100 hover:text-white transition">Dashboard</a>
                
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4">
    <?php
    include "db.php";
    
    $success_msg = "";
    $error_msg = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $register_no = mysqli_real_escape_string($conn, $_POST['register_no'] ?? '');
        $student_name = mysqli_real_escape_string($conn, $_POST['student_name'] ?? '');
        $year = mysqli_real_escape_string($conn, $_POST['year'] ?? '');
        $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
        
        if ($register_no && $student_name && $year && $department) {
            $sql_insert = "INSERT INTO students (register_no, student_name, year, department)
                           VALUES ('$register_no', '$student_name', '$year','$department')";

            if ($conn->query($sql_insert)) {
                $success_msg = "Student registered successfully!";
            } else {
                $error_msg = "Error: " . $conn->error;
            }
        }
    }
    
    if($success_msg) echo "<div class='max-w-4xl mx-auto mb-6 p-4 bg-green-100 text-green-700 rounded-xl border border-green-200 font-semibold text-center'>$success_msg</div>";
    if($error_msg) echo "<div class='max-w-4xl mx-auto mb-6 p-4 bg-red-100 text-red-700 rounded-xl border border-red-200 font-semibold text-center'>$error_msg</div>";

    $sql = "SELECT * FROM students ORDER BY id DESC";
    $result = $conn->query($sql);
    ?>

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">
        <div class="p-6 bg-slate-50 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">Master Student List</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4">Register No</th>
                        <th class="px-6 py-4">Student Name</th>
                        <th class="px-6 py-4">Year</th>
                        <th class="px-6 py-4">Department</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr class='hover:bg-blue-50/50 transition-colors'>
                                <td class='px-6 py-4 font-mono text-sm text-blue-600'>{$row['register_no']}</td>
                                <td class='px-6 py-4 font-semibold text-slate-800'>{$row['student_name']}</td>
                                <td class='px-6 py-4 text-slate-600'>{$row['year']}</td>
                                <td class='px-6 py-4 text-slate-600 font-medium'>{$row['department']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='p-12 text-center text-slate-400'>No students registered yet.</td></tr>";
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