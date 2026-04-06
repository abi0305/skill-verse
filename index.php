<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>UCER - Ramanathapuram</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-gray-900 font-sans selection:bg-blue-100 selection:text-blue-900">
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
<?php include('navbar.php');?>
<!--SLIDER-->
<!-- IMAGE SLIDER -->
    <!-- IMAGE SLIDER -->
     


<!-- IMAGE SLIDER -->
<div class="relative w-full max-w-7xl mx-auto overflow-hidden mt-6 h-[450px] rounded-2xl shadow-2xl group">
  <!-- Slides Container -->
  <div id="sliderTrack" class="flex transition-transform duration-700 ease-in-out h-full">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermdcollege1.jpg" class="w-full h-full flex-shrink-0 object-cover">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College1-scaled.jpg" class="w-full h-full flex-shrink-0 object-cover">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College2-1-scaled.jpg" class="w-full h-full flex-shrink-0 object-cover">
    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College-scaled.jpg" class="w-full h-full flex-shrink-0 object-cover">
  </div>

  <!-- Arrow Navigation -->
  <button id="prevBtn" class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/30 backdrop-blur-md hover:bg-white/50 text-white w-12 h-12 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 z-10 shadow-lg">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
  </button>
  <button id="nextBtn" class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/30 backdrop-blur-md hover:bg-white/50 text-white w-12 h-12 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 z-10 shadow-lg">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
  </button>

  <!-- Navigation Dots -->
  <div id="dotContainer" class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3 z-10">
    <!-- Dots added via JS -->
  </div>

  <!-- Overlay for Premium Look -->
  <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('sliderTrack');
    const slides = Array.from(track.children);
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');
    const dotContainer = document.getElementById('dotContainer');
    
    let currentIndex = 0;
    const totalSlides = slides.length;
    let autoPlayInterval;

    // Create Dots
    slides.forEach((_, index) => {
      const dot = document.createElement('button');
      dot.className = `w-3 h-3 rounded-full transition-all duration-300 ${index === 0 ? 'bg-amber-400 w-8' : 'bg-white/50 hover:bg-white'}`;
      dot.addEventListener('click', () => goToSlide(index));
      dotContainer.appendChild(dot);
    });

    const dots = Array.from(dotContainer.children);

    function updateSlider() {
      track.style.transform = `translateX(-${currentIndex * 100}%)`;
      
      // Update Dots
      dots.forEach((dot, index) => {
        if (index === currentIndex) {
          dot.className = 'w-8 h-3 rounded-full bg-amber-400 transition-all duration-300';
        } else {
          dot.className = 'w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300';
        }
      });
    }

    function goToSlide(index) {
      currentIndex = index;
      updateSlider();
      startAutoPlay();
    }

    function nextSlide() {
      currentIndex = (currentIndex + 1) % totalSlides;
      updateSlider();
    }

    function prevSlide() {
      currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
      updateSlider();
    }

    nextBtn.addEventListener('click', () => {
      nextSlide();
      startAutoPlay();
    });

    prevBtn.addEventListener('click', () => {
      prevSlide();
      startAutoPlay();
    });

    function startAutoPlay() {
      clearInterval(autoPlayInterval);
      autoPlayInterval = setInterval(nextSlide, 5000);
    }

    // Initial Start
    startAutoPlay();
  });
</script>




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
      The college currently offers five under graduateprogrammes in engineering with an intake of 60 students in each branch and each medium of study viz. <br><br>
      Civil Engineering (English and Tamil Medium), ComputerScience and Engineering, Electrical and Electronics Engineering, Electronicsand Communication Engineering, and Mechanical Engineering (English andTamil Medium).
      Students are admitted to this instituition through TNEA single window counselling conducted by Anna University Chennai. <br><br>
      One of the quotes of Dr. A P J Abdul Kalam to students emphasizes that “Learning gives Creativity, Creativity leads to Thinking, Thinking provides Knowledge,  Knowledge makes you Great”.<br><br>
       Keeping thisin mind, the institution provides necessary facilities, conducivelearning environment and ample opportunities for students to achieve greaterheights in their life.
    </p>
  </div>

  <!-- NEWS & EVENTS -->
  <div class="space-y-6">
    <!-- News Section -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-blue-100 h-[350px] flex flex-col">
      <div class="bg-blue-900 px-6 py-4 flex items-center justify-between">
        <h3 class="text-lg font-bold text-amber-400 flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v6h6"></path></svg>
          News & Events
        </h3>
        <span class="animate-pulse bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider">Latest</span>
      </div>
      
      <div class="p-4 overflow-y-auto flex-grow custom-scrollbar space-y-3">
        <?php
          $conn = mysqli_connect("localhost","root","","college");
          $today = date("Y-m-d");     
          $sql = "SELECT * FROM news_events WHERE expiry_date >= '$today' ORDER BY event_date ASC";
          $result = mysqli_query($conn,$sql);

          if (mysqli_num_rows($result) > 0) {
             while($row = mysqli_fetch_assoc($result)) {
                echo "<div class='group p-3 rounded-xl bg-blue-50 hover:bg-white border border-transparent hover:border-blue-200 transition-all duration-300 shadow-sm hover:shadow-md'>";
                echo "  <div class='flex justify-between items-start mb-1'>";
                echo "    <p class='font-bold text-blue-900 group-hover:text-blue-700 leading-tight'>" . $row['title'] . "</p>";
                echo "    <span class='text-[10px] font-bold bg-white px-2 py-0.5 rounded-lg border border-blue-100 text-blue-600 whitespace-nowrap ml-2'>" . date("d M", strtotime($row['event_date'])) . "</span>";
                echo "  </div>";
                echo "  <p class='text-xs text-gray-600 line-clamp-2'>" . $row['description'] . "</p>";
                echo "</div>";
             }
          } else {
             echo "<div class='text-center py-10 text-gray-400 italic text-sm'>No recent news available</div>";
          }
        ?>
      </div>
      <!--<div class="bg-gray-50 p-2 text-center">
        <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors uppercase tracking-widest">View All Events →</a>
      </div>-->
    </div>

    <!-- Event Images Section -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-blue-100 h-[400px] flex flex-col">
      <div class="bg-blue-900 px-6 py-4">
        <h3 class="text-lg font-bold text-amber-400 flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
          Event Gallery
        </h3>
      </div>
      
      <div class="p-4 overflow-y-auto flex-grow custom-scrollbar space-y-4">
        <?php
          $conn = mysqli_connect("localhost", "root", "", "college");
          $sql = "SELECT * FROM sliders ORDER BY id DESC";
          $result = mysqli_query($conn, $sql);

          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "<div class='group bg-white rounded-xl overflow-hidden border border-gray-100 hover:border-blue-200 transition-all duration-300 shadow-sm hover:shadow-md'>";
                  echo "  <div class='relative'>";
                  echo "    <img src='" . $row['image'] . "' alt='Event' class='w-full h-32 object-cover group-hover:scale-105 transition-transform duration-500'>";
                  echo "    <div class='absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2'>";
                  echo "      <p class='text-[10px] text-white font-medium'>" . date("d M Y", strtotime($row['date'])) . "</p>";
                  echo "    </div>";
                  echo "  </div>";
                  echo "  <div class='p-3'>";
                  echo "    <p class='text-xs text-gray-700 font-medium line-clamp-2'>" . $row['description'] . "</p>";
                  echo "  </div>";
                  echo "</div>";
              }
          } else {
              echo "<div class='text-center py-10 text-gray-400 italic text-sm'>No gallery items found</div>";
          }
        ?>
      </div>
    </div>
  </div>
</div>

<style>
  .custom-scrollbar::-webkit-scrollbar {
    width: 6px;
  }
  .custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }
  .custom-scrollbar::-webkit-scrollbar-thumb {
    background: #1e3a8a;
    border-radius: 10px;
  }
  .custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #1e40af;
  }
</style>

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
      <a href="https://www.auegov.ac.in/">
      <img src="aukdc.jpeg" class="mx-auto h-40 mb-4">
      <h3 class="font-bold text-lg">Online Fee Payment</h3>
</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition">
      <a href="https://www.indiabix.com/">
      <img src="lap.jpg" class="mx-auto h-40 mb-4">
      <h3 class="font-bold text-lg">Online Skill Test For Placement</h3>
</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition">
      <a href="https://smartcookie.in/AICTE-360degreefeedback">
      <img src="AICTE.png" class="mx-auto h-40 mb-4">
      <h3 class="font-bold text-lg">AICTE 360 degree Feedback</h3>
</a>
    </div>

  </div>
</div>
 <?php include 'footer.php'; ?>

</body>
</html>