<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>UCER - Ramanathapuram</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-yellow-500 text-gray-800">
<!-- HEADER -->
<header class="bg-blue-800 text-white py-6 shadow-lg">
   <!-- LOGO -->
<div class="flex justify-center mt-6">
  <img src="au.png" alt="AU Logo" class="w-40 h-40 rounded-full shadow-lg">
</div>

  <div class="text-center">
    <h1 class="text-3xl font-bold text-amber-400">UNIVERSITY COLLEGE OF ENGINEERING</h1>
    <h2 class="text-xl mt-2">RAMANATHAPURAM</h2>
  </div>
</header>

<?php include 'navbar.php'; ?>

<!--SLIDER-->
<!-- IMAGE SLIDER -->
    <!-- IMAGE SLIDER -->
<div class="relative w-full max-w-7xl mx-auto overflow-hidden mt-6 h-[400px]">
  <div class="flex transition-transform duration-700 ease-in-out slider-track">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermdcollege1.jpg" class="w-full h-full flex-shrink-0">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College1-scaled.jpg" class="w-full h-full flex-shrink-0">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College2-1-scaled.jpg" class="w-full h-full flex-shrink-0">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College-scaled.jpg" class="w-full h-full flex-shrink-0">
  </div>
</div>

<style>
  /* Custom slider logic */
  .slider-track {
    width: 100%; /* 4 images = 4 * 100% */
  }

  @keyframes slide {
    0% { transform: translateX(0%); }
    25% { transform: translateX(-100%); }
    50% { transform: translateX(-200%); }
    75% { transform: translateX(-300%); }
    100% { transform: translateX(0%); }
  }

  .slider-track {
    height: 100%;
    animation: slide 10s infinite;
  }
</style>



<!-- MAIN CONTENT -->
<div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 p-6">

  <!-- WELCOME SECTION -->
  <div class="md:col-span-2 bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-2xl font-bold text-blue-900 mb-4">Welcome to UCER</h3>
    <p class="mb-3 font-semibold">Warm Greetings!</p>
    <p class="text-justify leading-relaxed">
      University College of Engineering Ramanathapuram (UCER) is one of the
      constituent colleges of Anna University Chennai, established in 2008.
      The college is located at Pullangudi on East Coast Road (NH 210),
      spread across 25 acres with excellent infrastructure.
      <br><br>
      UCER offers undergraduate engineering programmes in Civil, CSE, EEE,
      ECE and Mechanical Engineering. Admissions are through TNEA counselling.
      Inspired by Dr. A. P. J. Abdul Kalam’s vision, the institution focuses on
      creativity, thinking and excellence.
    </p>
  </div>

  <!-- NEWS & EVENTS -->
  <div class="bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-xl font-bold text-blue-900 mb-4">News & Events</h3>
    <div class="h-64 overflow-y-auto space-y-4">
      <p class="bg-gray-100 p-3 rounded">
        Quotations Invited for Hostel Mess Labour Contract<br>
        <span class="text-sm text-red-600">(Last Date: 26.09.2025)</span>
      </p>
      <p class="bg-gray-100 p-3 rounded">
        Graduation Day 2024 – 03.02.2025<br>
        <span class="text-sm">Anna University Regional Campus, Madurai</span>
      </p>
      <p class="bg-gray-100 p-3 rounded">
        Academic Schedule for UG (Feb – June 2025)
      </p>
      <p class="bg-gray-100 p-3 rounded">
        First Year College Opening: 09.09.2024
      </p>
    </div>
  </div>

</div>

<!-- VISION & MISSION -->
<div class="bg-blue-50 py-8">
  <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 px-6">
    <div class="bg-white p-6 rounded-lg shadow">
      <h3 class="text-xl font-bold text-blue-900 mb-2">Vision</h3>
      <p>
        To be the best at serving society by promoting the institution
        as a center of excellence in technical education and research.
      </p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
      <h3 class="text-xl font-bold text-blue-900 mb-2">Mission</h3>
      <p>
        To impart sound engineering knowledge, skills and moral values
        needed for highly challenging dynamic global careers.
      </p>
    </div>
  </div>
</div>


<!-- SERVICES SECTION -->
<div class="max-w-7xl mx-auto py-10 px-6">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">

    <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition">
      <img src="aukdc.jpeg" class="mx-auto h-40 mb-4">
      <h3 class="font-bold text-lg">Online Fee Payment</h3>
    </div>

    <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition">
      <img src="lap.jpg" class="mx-auto h-40 mb-4">
      <h3 class="font-bold text-lg">Online Skill Test For Placement</h3>
    </div>

    <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition">
      <img src="AICTE.png" class="mx-auto h-40 mb-4">
      <h3 class="font-bold text-lg">AICTE 360 degree Feedback</h3>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
