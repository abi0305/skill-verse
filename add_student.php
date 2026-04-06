<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - UCER Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-blue-800 text-white shadow-md p-4 mb-10">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold uppercase tracking-widest cursor-pointer" onclick="location.href='dashboard.php'">UCER Admin</h1>
            <a href="dashboard.php" class="text-blue-100 hover:text-white transition">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        <div class="max-w-lg mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">
            <div class="bg-blue-600 p-6">
                <h2 class="text-2xl font-bold text-white text-center">Student Registration</h2>
                <p class="text-blue-100 text-center mt-1">Enter student details below</p>
            </div>
            
            <form action="add_studentlist.php" method="post" class="p-8 space-y-6">
                <div class="space-y-1">
                    <label class="text-sm font-semibold text-slate-700">Register Number</label>
                    <input type="number" name="register_no" placeholder="e.g. 913221104001" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none">
                </div>

                <div class="space-y-1">
                    <label class="text-sm font-semibold text-slate-700">Student Name</label>
                    <input type="text" name="student_name" placeholder="Full Name" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-sm font-semibold text-slate-700">Year</label>
                        <select name="year" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none appearance-none">
                            <option value="">Select year</option>
                            <option value="first year">first year</option>
                            <option value="second year">second year</option>
                            <option value="third year">third year</option>
                            <option value="final year">final year</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-sm font-semibold text-slate-700">Department</label>
                        <select name="department" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none appearance-none">
                            <option value="">Select Dept</option>
                            <option value="CSE">CSE</option>
                            <option value="ECE">ECE</option>
                            <option value="EEE">EEE</option>
                            <option value="MECH">MECH</option>
                            <option value="CIVIL">CIVIL</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                    Register Student
                </button>
            </form>
        </div>
    </div>

    <footer class="mt-12 text-center text-slate-400 text-sm pb-8">
        &copy; <?php echo date('Y'); ?> University College of Engineering, Ramanathapuram.
    </footer>
</body>
</html>