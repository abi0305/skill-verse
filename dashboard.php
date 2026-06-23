<?php
session_start();
if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}
$staff_name = $_SESSION['staff'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCER Attendance Portal</title>
    <!-- Tailwind CSS Component Flow -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-gray-900 selection:bg-blue-100 selection:text-blue-900 flex flex-col">

<!-- HEADER NAV -->
<header class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="flex items-center space-x-3">
      <span class="text-3xl text-amber-400"><i class="fas fa-university"></i></span>
      <h1 class="text-2xl font-bold tracking-wider text-white">UCER <span class="text-amber-400 border-l-2 border-white/20 pl-2 ml-1">ATTENDANCE PORTAL</span></h1>
    </div>
    
    <div class="flex items-center gap-6">
      <div class="text-blue-100 flex items-center font-medium">
        <i class="fas fa-user-circle text-xl mr-2"></i>
        Welcome
      </div>
      <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full font-bold transition-all shadow-md hover:shadow-lg flex items-center border border-red-400">
        <i class="fas fa-sign-out-alt mr-2"></i> Logout
      </a>
    </div>
  </div>
</header>

<main class="flex-grow max-w-7xl mx-auto px-6 py-12 w-full">
  <div class="text-center mb-12">
    <h2 class="text-4xl font-bold text-gray-800 mb-4 tracking-tight">Main Dashboard</h2>
    <p class="text-lg text-gray-500 max-w-2xl mx-auto">Select a module below to manage student records, mark daily attendance, or review analytical reports.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    
    <!-- ADD STUDENT -->
    <a href="add_student.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-indigo-50 text-center relative overflow-hidden flex flex-col items-center">
      <div class="absolute inset-x-0 top-0 h-2 bg-indigo-500"></div>
      <div class="w-20 h-20 bg-indigo-50 group-hover:bg-indigo-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-5 transition-all duration-300 shadow-inner">
        <i class="fas fa-user-plus text-3xl group-hover:scale-110 transition-transform"></i>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Add Student</h3>
      <p class="text-sm text-gray-500">Register new students into the attendance system.</p>
    </a>

    <!-- STUDENT LIST -->
    <a href="studentlist.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-blue-50 text-center relative overflow-hidden flex flex-col items-center">
      <div class="absolute inset-x-0 top-0 h-2 bg-blue-500"></div>
      <div class="w-20 h-20 bg-blue-50 group-hover:bg-blue-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-5 transition-all duration-300 shadow-inner">
        <i class="fas fa-users text-3xl group-hover:scale-110 transition-transform"></i>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Student List</h3>
      <p class="text-sm text-gray-500">View and manage the comprehensive student namelist.</p>
    </a>

    <!-- ATTENDANCE -->
    <a href="mark_attendance.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-emerald-50 text-center relative overflow-hidden flex flex-col items-center">
      <div class="absolute inset-x-0 top-0 h-2 bg-emerald-500"></div>
      <div class="w-20 h-20 bg-emerald-50 group-hover:bg-emerald-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-5 transition-all duration-300 shadow-inner">
        <i class="fas fa-calendar-check text-3xl group-hover:scale-110 transition-transform"></i>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Mark Attendance</h3>
      <p class="text-sm text-gray-500">Record and submit daily student presence sheets.</p>
    </a>

    <!-- VIEW REPORT -->
    <a href="report.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-amber-50 text-center relative overflow-hidden flex flex-col items-center">
      <div class="absolute inset-x-0 top-0 h-2 bg-amber-500"></div>
      <div class="w-20 h-20 bg-amber-50 group-hover:bg-amber-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-5 transition-all duration-300 shadow-inner">
        <i class="fas fa-chart-pie text-3xl group-hover:scale-110 transition-transform"></i>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Daily Reports</h3>
      <p class="text-sm text-gray-500">Generate individual and day-by-day attendance summaries.</p>
    </a>

    <!-- MASTER REPORT -->
    <a href="master.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-purple-50 text-center relative overflow-hidden flex flex-col items-center">
      <div class="absolute inset-x-0 top-0 h-2 bg-purple-500"></div>
      <div class="w-20 h-20 bg-purple-50 group-hover:bg-purple-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-5 transition-all duration-300 shadow-inner">
        <i class="fas fa-file-invoice-dollar text-3xl group-hover:scale-110 transition-transform"></i>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Master Roster</h3>
      <p class="text-sm text-gray-500">View comprehensive semester-long master attendance reports.</p>
    </a>

    <!-- DEFAULTERS -->
    <a href="defaulters.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-red-50 text-center relative overflow-hidden flex flex-col items-center">
      <div class="absolute inset-x-0 top-0 h-2 bg-red-600"></div>
      <div class="w-20 h-20 bg-red-50 group-hover:bg-red-600 group-hover:text-white rounded-2xl flex items-center justify-center mb-5 transition-all duration-300 shadow-inner">
        <i class="fas fa-user-slash text-3xl group-hover:scale-110 transition-transform text-red-600 group-hover:text-white"></i>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Defaulters</h3>
      <p class="text-sm text-gray-500">Identify students with low attendance and send automated warnings.</p>
    </a>

  </div>
</main>

<footer class="bg-white border-t border-slate-200 py-6 mt-auto">
  <div class="text-center text-slate-400 text-sm font-medium">
      &copy; <?php echo date('Y'); ?> University College of Engineering, Ramanathapuram <br> Smart Attendance Management System
  </div>
</footer>

</body>
</html>