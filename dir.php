<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vice Chancellor - UCER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- HEADER -->
    <header class="bg-blue-800 text-white py-6 shadow-lg">
        <!-- LOGO -->
        <div class="flex justify-center mt-6">
            <img src="au.png" alt="AU Logo" class="w-28 h-28 md:w-32 md:h-32 rounded-full shadow-lg border-4 border-white/20">
        </div>
        <div class="text-center mt-4">
            <h1 class="text-2xl md:text-3xl font-bold text-amber-400 tracking-wide uppercase">University College of Engineering</h1>
            <h2 class="text-lg md:text-xl font-medium text-blue-100 mt-1">Ramanathapuram</h2>
        </div>
    </header>

   
    <?php include 'navbar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="flex-grow max-w-7xl mx-auto px-6 py-12 w-full flex justify-center items-start">
        
        <div class="w-full max-w-4xl">

            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 flex flex-col md:flex-row min-h-[300px]">
                
                <!-- Image Section -->
                <div class="md:w-2/5 bg-gradient-to-br from-blue-50 to-gray-100 flex items-center justify-center p-8">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-amber-400 rounded-lg blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                        <img src="https://www.aucermd.edu.in/wp-content/uploads/2021/07/Dr.-P.-Hariharan.jpg" alt="Dr. P. Hariharan" class="relative w-48 h-48 md:w-56 md:h-56 object-cover rounded-lg shadow-lg border-2 border-white transform transition duration-500 hover:scale-105">
                    </div>
                </div>

                <!-- Info Section -->
                <div class="md:w-3/5 p-8 md:p-10 flex flex-col justify-center">
                    <span class="inline-block px-3 py-1 mb-4 text-xs font-semibold tracking-wider text-blue-900 uppercase bg-blue-100 rounded-full w-fit">Profile</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Dr. P.Hariharan</h2>
                    <h3 class="text-xl md:text-2xl text-amber-500 font-semibold mb-6">Director</h3>
                    
                    <div class="space-y-2 mb-8">
                        <p class="text-gray-600 flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Center for constituent colleges
                            Anna University, Chennai
                        </p>
                    </div>

                    <div>
                        <button class="group relative inline-flex items-center justify-center px-8 py-3 text-base font-medium text-white bg-blue-600 rounded-full overflow-hidden transition-all duration-300 hover:bg-blue-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                            <span class="relative flex items-center">
                                View Full Profile
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            
        </div>

    </main>

   
    <?php include 'footer.php'; ?>

</body>
</html>