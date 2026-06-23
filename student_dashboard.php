<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$id = $_SESSION['student_id'];

// Get student details
$student_query = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
$student = mysqli_fetch_assoc($student_query);

// Calculate Overall Attendance Percentage
$query_stats = "
SELECT 
    COUNT(DISTINCT CASE WHEN status='Present' THEN attendance_date END) AS present_days,
    COUNT(DISTINCT attendance_date) AS total_days
FROM attendance 
WHERE student_id='$id'
";
$stats_result = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($stats_result);

$present_days = $stats['present_days'] ?? 0;
$total_days = $stats['total_days'] ?? 0;
$percentage = ($total_days > 0) ? ($present_days / $total_days) * 100 : 0;

// Get Detailed Attendance Report
$query_report = "
SELECT attendance_date, subject, period, status 
FROM attendance 
WHERE student_id='$id' 
ORDER BY attendance_date DESC, period ASC
";
$report_result = mysqli_query($conn, $query_report);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | UCER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
        @keyframes progress {
            0% { stroke-dasharray: 0 100; }
        }
        .progress-circle {
            animation: progress 1.5s ease-out forwards;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    <!-- Sidebar / Nav -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-200">
                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 leading-tight">UCER Portal</h1>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Student Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-bold text-slate-900"><?php echo $student['student_name']; ?></p>
                        <p class="text-xs font-semibold text-slate-500"><?php echo $student['register_no']; ?></p>
                    </div>
                    <a href="logout.php" class="bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 px-4 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden sm:inline">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Welcome, <?php echo explode(' ', $student['student_name'])[0]; ?>! 👋</h2>
                <p class="text-slate-500 mt-1 font-medium">Here's your academic attendance overview.</p>
            </div>
            <div class="flex gap-3">
                <div class="bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-600">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Department</p>
                        <p class="text-sm font-bold text-slate-700"><?php echo $student['department']; ?></p>
                    </div>
                </div>
                <div class="bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-50 rounded-full flex items-center justify-center text-amber-600">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Year</p>
                        <p class="text-sm font-bold text-slate-700"><?php echo ucwords($student['year']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left: Stats Cards -->
            <div class="lg:col-span-1 space-y-8">
                
                <!-- Attendance Circle -->
                <div class="bg-white rounded-[2rem] shadow-xl p-8 border border-white relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-8 opacity-5 transform group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-pie text-9xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-8 font-outfit">Overall Attendance</h3>
                    
                    <div class="relative flex items-center justify-center">
                        <svg viewBox="0 0 36 36" class="w-48 h-48 transform -rotate-90">
                            <path class="stroke-slate-100" stroke-width="3" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="progress-circle <?php echo $percentage >= 75 ? 'stroke-emerald-500' : 'stroke-rose-500'; ?>" 
                                stroke-width="3" 
                                stroke-dasharray="<?php echo $percentage; ?>, 100" 
                                stroke-linecap="round" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute text-center">
                            <span class="text-4xl font-black text-slate-800"><?php echo round($percentage, 1); ?>%</span>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="bg-slate-50 p-4 rounded-2xl">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Present</p>
                            <p class="text-xl font-bold text-slate-800"><?php echo $present_days; ?> Days</p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Marked</p>
                            <p class="text-xl font-bold text-slate-800"><?php echo $total_days; ?> Days</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <?php if($percentage >= 75): ?>
                            <div class="bg-emerald-50 text-emerald-700 p-4 rounded-2xl flex items-center gap-3">
                                <i class="fas fa-check-circle text-xl"></i>
                                <div>
                                    <p class="font-bold text-sm">Attendance Safe</p>
                                    <p class="text-xs opacity-80">Keep it up to avoid shortage!</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="bg-rose-50 text-rose-700 p-4 rounded-2xl flex items-center gap-3">
                                <i class="fas fa-exclamation-circle text-xl"></i>
                                <div>
                                    <p class="font-bold text-sm">Attendance Shortage</p>
                                    <p class="text-xs opacity-80">Maintain minimum 75% for exams.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="bg-indigo-900 rounded-[2rem] shadow-xl p-8 text-white relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                    <h3 class="text-lg font-bold mb-4">Pro Tip 💡</h3>
                    <p class="text-indigo-100 text-sm leading-relaxed mb-6 font-medium">Regular attendance not only helps in exams but also builds strong technical foundations. Visit the library for reference materials on missed topics!</p>
                    <a href="home.php" class="inline-flex items-center gap-2 bg-white text-indigo-900 px-6 py-3 rounded-xl font-bold text-sm hover:bg-amber-400 transition-all">
                        Library Portal
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Detailed Report Table -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2rem] shadow-xl border border-white overflow-hidden">
                    <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-white/50 backdrop-blur-md sticky top-0 z-10">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">Attendance History</h3>
                            <p class="text-sm font-medium text-slate-500">Period-wise detail records</p>
                        </div>
                        <button onclick="window.print()" class="p-3 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-[0.15em]">
                                <tr>
                                    <th class="px-8 py-5">Date</th>
                                    <th class="px-8 py-5">Subject</th>
                                    <th class="px-8 py-5">Period</th>
                                    <th class="px-8 py-5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(mysqli_num_rows($report_result) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($report_result)): ?>
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="px-8 py-5 font-bold text-slate-700">
                                                <?php echo date('d M Y', strtotime($row['attendance_date'])); ?>
                                            </td>
                                            <td class="px-8 py-5">
                                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider">
                                                    <?php echo $row['subject']; ?>
                                                </span>
                                            </td>
                                            <td class="px-8 py-5 font-semibold text-slate-600">
                                                Period <?php echo $row['period']; ?>
                                            </td>
                                            <td class="px-8 py-5">
                                                <?php if($row['status'] == 'Present'): ?>
                                                    <span class="flex items-center gap-1.5 text-emerald-600 font-bold text-sm">
                                                        <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                                                        Present
                                                    </span>
                                                <?php else: ?>
                                                    <span class="flex items-center gap-1.5 text-rose-500 font-bold text-sm">
                                                        <div class="w-1.5 h-1.5 bg-rose-500 rounded-full"></div>
                                                        Absent
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="px-8 py-20 text-center">
                                            <div class="flex flex-col items-center gap-4 opacity-30">
                                                <i class="fas fa-folder-open text-6xl"></i>
                                                <p class="font-bold text-lg leading-tight">No attendance records found yet.<br><span class="text-sm font-medium">Wait for your staff to mark attendance.</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="max-w-7xl mx-auto px-4 py-12 text-center">
        <p class="text-slate-400 text-sm font-medium">© <?php echo date('Y'); ?> University College of Engineering, Ramanathapuram. All rights reserved.</p>
    </footer>

</body>
</html>
