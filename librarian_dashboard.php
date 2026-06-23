<?php
session_start();
if(!isset($_SESSION['librarian_logged_in'])) {
    header("Location: librarian_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Librarian Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-gray-900 font-sans selection:bg-blue-100 selection:text-blue-900">

<!-- NAV BAR / HEADER -->
<header class="bg-gray-900 text-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <div class="flex items-center space-x-3">
      <span class="text-3xl">👨‍💼</span>
      <h1 class="text-2xl font-bold text-amber-400">Librarian Dashboard</h1>
    </div>
    <a href="librarian_logout.php" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full font-medium transition-colors shadow flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
      Secure Logout
    </a>
  </div>
</header>

<div class="max-w-7xl mx-auto px-6 py-12">
  <div class="text-center mb-12">
    <h2 class="text-4xl font-bold text-gray-800 mb-4">Management Controls</h2>
    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Manage library inventory, issues, returns, and track all books from this secure dashboard.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    
    <!-- Add Student -->
    <a href="add_stu.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-blue-50 text-center relative overflow-hidden flex flex-col justify-between">
      <div class="absolute inset-x-0 top-0 h-2 bg-blue-500"></div>
      <div class="w-20 h-20 mx-auto bg-blue-50 group-hover:bg-blue-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
        <span class="text-4xl group-hover:scale-110 transition-transform">👨‍🎓</span>
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Add Student</h3>
        <p class="text-sm text-gray-500">Register a new student member to the library system.</p>
      </div>
    </a>

    <!-- Add Book -->
    <a href="add_book.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-emerald-50 text-center relative overflow-hidden flex flex-col justify-between">
      <div class="absolute inset-x-0 top-0 h-2 bg-emerald-500"></div>
      <div class="w-20 h-20 mx-auto bg-emerald-50 group-hover:bg-emerald-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
        <span class="text-4xl group-hover:scale-110 transition-transform">📘</span>
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Add Book</h3>
        <p class="text-sm text-gray-500">Enter new book details into the library inventory.</p>
      </div>
    </a>

    <!-- Issue Book -->
    <a href="issue_book.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-amber-50 text-center relative overflow-hidden flex flex-col justify-between">
      <div class="absolute inset-x-0 top-0 h-2 bg-amber-500"></div>
      <div class="w-20 h-20 mx-auto bg-amber-50 group-hover:bg-amber-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
        <span class="text-4xl group-hover:scale-110 transition-transform">📤</span>
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Issue Book</h3>
        <p class="text-sm text-gray-500">Assign a book to a registered student member.</p>
      </div>
    </a>

    <!-- Return Book -->
    <a href="return_book.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-rose-50 text-center relative overflow-hidden flex flex-col justify-between">
      <div class="absolute inset-x-0 top-0 h-2 bg-rose-500"></div>
      <div class="w-20 h-20 mx-auto bg-rose-50 group-hover:bg-rose-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
        <span class="text-4xl group-hover:scale-110 transition-transform">📥</span>
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Return Book</h3>
        <p class="text-sm text-gray-500">Process book returns and update availability.</p>
      </div>
    </a>

    <!-- View Issued Books -->
    <a href="view_issued.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-cyan-50 text-center relative overflow-hidden flex flex-col justify-between">
      <div class="absolute inset-x-0 top-0 h-2 bg-cyan-500"></div>
      <div class="w-20 h-20 mx-auto bg-cyan-50 group-hover:bg-cyan-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
        <span class="text-4xl group-hover:scale-110 transition-transform">📋</span>
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">View Issued Books</h3>
        <p class="text-sm text-gray-500">Track all books currently borrowed by students.</p>
      </div>
    </a>

    <!-- Books Report -->
    <a href="all_books_report.php" class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-indigo-50 text-center relative overflow-hidden flex flex-col justify-between">
      <div class="absolute inset-x-0 top-0 h-2 bg-indigo-500"></div>
      <div class="w-20 h-20 mx-auto bg-indigo-50 group-hover:bg-indigo-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-6 transition-all duration-300">
        <span class="text-4xl group-hover:scale-110 transition-transform">📊</span>
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Books Report</h3>
        <p class="text-sm text-gray-500">Generate and view detailed reports of the inventory.</p>
      </div>
    </a>

  </div>
</div>

</body>
</html>
