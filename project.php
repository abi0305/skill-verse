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
<nav class="bg-blue-900 text-white shadow-md relative z-50">
  <ul class="flex flex-wrap justify-center gap-x-10 py-5 font-semibold">

    <!-- Home -->
    <li class="relative group">
      <a href="#" class="px-2 hover:text-yellow-300">Home</a>
      <ul class="absolute z-50 hidden group-hover:block bg-blue-900 text-white mt-4 before:absolute before:-top-4 before:left-0 before:w-full before:h-4 before:content-[''] w-40 shadow-xl rounded-md">
        <li><a href="alumini.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Alumni</a></li>
      </ul>
    </li>

    <!-- Administration -->
    <li class="relative group">
      <a href="#" class="px-2 hover:text-yellow-300">Administration</a>
      <ul class="absolute z-50 hidden group-hover:block bg-blue-900 text-white mt-4 before:absolute before:-top-4 before:left-0 before:w-full before:h-4 before:content-[''] w-60 shadow-xl rounded-md">
        <li><a href="vice.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Vice-Chancellor</a></li>
        <li><a href="registrar.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Registrar</a></li>
        <li><a href="reg.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Additional Registrar</a></li>
        <li><a href="dir.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Director (CCC)</a></li>
        <li><a href="dean.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Dean</a></li>
      </ul>
    </li>

    <!-- Academic -->
    <li class="relative group">
      <a href="#" class="px-2 hover:text-yellow-300">Academic</a>
      <ul class="absolute z-50 hidden group-hover:block bg-blue-900 text-white mt-4 before:absolute before:-top-4 before:left-0 before:w-full before:h-4 before:content-[''] w-60 shadow-xl rounded-md">
        <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Courses Offered</a></li>
        <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Regulation</a></li>
        <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Curriculum & Syllabi</a></li>
      </ul>
    </li>

    <!-- Department -->
    <li class="relative group">
      <a href="#" class="px-2 hover:text-yellow-300">Department</a>
      <ul class="absolute z-50 hidden group-hover:block bg-blue-900 text-white mt-4 before:absolute before:-top-4 before:left-0 before:w-full before:h-4 before:content-[''] w-64 shadow-xl rounded-md">
        <li><a href="civil.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Civil</a></li>
        <li><a href="cse.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">CSE</a></li>
        <li><a href="ece.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">ECE</a></li>
        <li><a href="eee.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">EEE</a></li>
        <li><a href="mech.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Mechanical</a></li>
        <li class="relative group/science">
          <a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm flex justify-between items-center">
             Science & Humanities
             <span class="text-lg">&rsaquo;</span>
          </a>
          <ul class="absolute z-50 left-full top-0 hidden group-hover/science:block bg-blue-900 text-white w-48 shadow-xl rounded-md">
            <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Maths</a></li>
            <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Physics</a></li>
            <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Chemistry</a></li>
            <li><a href="#" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">English</a></li>
          </ul>
        </li>
        <li><a href="physical.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Physical Education</a></li>
        <li><a href="lib.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Library</a></li>
        <li><a href="office.php" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Office</a></li>
      </ul>
    </li>

    <!-- Gallery -->
    <li>
      <a href="#" class="px-2 hover:text-yellow-300">Gallery</a>
    </li>

    <!-- Admission -->
    <li class="relative group">
      <a href="#" class="px-2 hover:text-yellow-300">Admission</a>
      <ul class="absolute z-50 hidden group-hover:block bg-blue-900 text-white mt-4 before:absolute before:-top-4 before:left-0 before:w-full before:h-4 before:content-[''] w-64 shadow-xl rounded-md">
        <li><a href="https://www.aucermd.edu.in/Files/pdf/Admission/UCER-College_fee-2024-25.pdf" target="_blank"class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">College Fee</a></li>
        <li><a href="https://www.aucermd.edu.in/Files/pdf/Admission/UCER-Hostel_fee-2022-23.pdf" target="_blank" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Hostel Fee</a></li>
        <li><a href="https://www.aucermd.edu.in/Files/pdf/Admission/Procedureforpayfees.pdf" target="_blank" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Fee Payment Procedure</a></li>
        <li><a href="https://www.aucermd.edu.in/Files/pdf/Admission/Required_documents.pdf" target="_blank" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Required Documents</a></li>
      </ul>
    </li>

    <!-- Placement -->
    <li>
      <a href="#" class="px-2 hover:text-yellow-300">Placement</a>
    </li>

    <!-- Download -->
    <li class="relative group">
      <a href="#" class="px-2 hover:text-yellow-300">Download</a>
      <ul class="absolute z-50 hidden group-hover:block bg-blue-900 text-white mt-4 before:absolute before:-top-4 before:left-0 before:w-full before:h-4 before:content-[''] w-72 shadow-xl rounded-md">
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Bonafide%20Certificate%20Form.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Bonafide Certificate</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Internal%20Assessment%20Details%20Form.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Internal Assessment Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Hostel%20Rules%20and%20Regulations.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Hostel Rules</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/College%20Rules%20&%20Regulations-2.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">College Rules</a></li>

        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Course%20discontinue%20form-1.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Course Discontinue Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Hostel_admission_form.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Hostel Admission Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Hostel%20room%20vacating%20form-1.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Hostel Vacating Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Student%20college%20leave%20form.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">College Leave Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Student%20hostel%20Leave%20Form-1.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Hostel Leave Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/wifi.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">WiFi Registration</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Sem-NoDue-Form.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">No Due Form</a></li>
        <li><a href="https://aucermd.edu.in/Files/pdf/Downloads/Staff_No_Dues_Form.pdf" class="dropdown-item block px-4 py-2 hover:bg-blue-800 hover:text-white transition-all duration-200 hover:translate-x-2 rounded-sm">Staff No Due Form</a></li>
      </ul>
    </li>

  </ul>
</nav>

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

<!-- FOOTER LINKS -->
<footer class="bg-gray-900 text-gray-200 py-10">
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-6">

    <div>
      <h3 class="font-bold mb-3">Quick Links</h3>
      <ul class="space-y-1 text-sm">
        <li>Anna University</li>
        <li>UGC</li>
        <li>AICTE</li>
        <li>NPTEL</li>
        <li>SWAYAM</li>
      </ul>
    </div>

    <div>
      <h3 class="font-bold mb-3">Important Links</h3>
      <ul class="space-y-1 text-sm">
        <li>Alumni</li>
        <li>Antiragging</li>
        <li>Grievance Redressal</li>
        <li>Online Feedback</li>
        <li>Contact Us</li>
      </ul>
    </div>

    <div>
      <h3 class="font-bold mb-3">Address</h3>
      <p class="text-sm leading-relaxed">
        University College of Engineering<br>
        Pullangudi, Ramanathapuram<br>
        Tamil Nadu – 623 513<br>
        Email: ucermd@gmail.com<br>
        Phone: 04567-260262
      </p>
    </div>

  </div>
</footer>

</body>
</html>
