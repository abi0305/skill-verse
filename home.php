<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-gray-900 font-sans selection:bg-blue-100 selection:text-blue-900">

<!-- NAV BAR / HEADER -->
<header class="bg-blue-900 text-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <div class="flex items-center space-x-3">
      <span class="text-3xl">📚</span>
      <h1 class="text-2xl font-bold text-amber-400">Library Management</h1>
    </div>
    <a href="index.php" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-full font-medium transition-colors flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
      Back to Website
    </a>
  </div>
</header>

<div class="max-w-7xl mx-auto px-6 py-16">
  <div class="text-center mb-16">
    <h2 class="text-4xl font-bold text-blue-900 mb-4">Select Portal</h2>
    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Please identify your role to access the correct features of the library system.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
    <!-- Student Access -->
    <a href="book_availability.php" class="group bg-white rounded-[2rem] p-10 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-purple-50 text-center relative overflow-hidden flex flex-col justify-center items-center h-80">
      <div class="absolute inset-x-0 top-0 h-3 bg-purple-500"></div>
      <div class="w-28 h-28 bg-purple-50 group-hover:bg-purple-500 group-hover:text-white rounded-full flex items-center justify-center mb-6 transition-all duration-300 shadow-inner group-hover:shadow-lg">
        <span class="text-5xl group-hover:scale-110 transition-transform">🔍</span>
      </div>
      <h3 class="text-3xl font-bold text-gray-800 mb-3">Student Portal</h3>
      <p class="text-gray-500 text-lg">Check Book Availability Only</p>
    </a>

    <!-- Librarian Access -->
    <a href="librarian_login.php" class="group bg-white rounded-[2rem] p-10 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-amber-50 text-center relative overflow-hidden flex flex-col justify-center items-center h-80">
      <div class="absolute inset-x-0 top-0 h-3 bg-amber-400"></div>
      <div class="w-28 h-28 bg-amber-50 group-hover:bg-amber-400 group-hover:text-blue-900 rounded-full flex items-center justify-center mb-6 transition-all duration-300 shadow-inner group-hover:shadow-lg">
        <span class="text-5xl group-hover:scale-110 transition-transform">🔐</span>
      </div>
      <h3 class="text-3xl font-bold text-gray-800 mb-3">Librarian Portal</h3>
      <p class="text-gray-500 text-lg">Manage Library Inventory & Users</p>
    </a>
  </div>
</div>

</body>
</html>