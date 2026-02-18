<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni - UCER</title>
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
    <main class="flex-grow max-w-7xl mx-auto px-6 py-10 w-full">
        
        <!-- Page Title -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-blue-900 border-b-4 border-amber-400 inline-block pb-2">Alumni Association</h1>
        </div>

        <!-- Introduction -->
        <div class="bg-white rounded-xl shadow-md p-8 mb-10 border-l-4 border-blue-600">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Welcome
            </h2>
            <p class="text-gray-700 leading-
            relaxed text-lg">
                The Alumni Association of University College of Engineering Ramanathapuram welcomes you all to join with us. 
                This association fosters a sense of connectedness back to the institution. It brings in goodwill and voluntary commitment 
                to support future engineers of our institution, provides industry-institute relationships, and enthusiastically participates 
                in various activities organized by the college.
            </p>
        </div>

        <!-- Mission & Vision Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            
            <!-- Mission -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <div class="bg-blue-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Mission
                    </h3>
                </div>
                <div class="p-6">
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To act as a forum for exchange of information among its members and to act as fine link between the old students and college.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To provide students guidance for higher studies and career development as and when required by them, with help from alumni.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To maintain a compendium of all alumni in different parts of the world.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To arrange teaching and training classes to students.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Vision -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <div class="bg-amber-500 px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Vision
                    </h3>
                </div>
                <div class="p-6">
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="text-amber-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To act as a bridge among the students, staff, and alumni of UCER for mutual benefit and synergy.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-amber-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To build a better interaction through application of strengths and resources of alumni, students, and staff to improve the quality of society.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-amber-500 mr-2 mt-1">•</span>
                            <span class="text-gray-700">To actively work for relationship among the alumni for their career growth.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Registration CTA -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-xl shadow-xl p-10 text-center text-white">
            <h3 class="text-3xl font-bold mb-4">Join Our Community</h3>
            <p class="mb-8 text-blue-100 max-w-2xl mx-auto">Stay connected with your alma mater and fellow graduates. Register now to be part of our growing alumni network.</p>
            <a href="https://forms.gle/ojphecTW9r5WkBky9" target="_blank" class="inline-block bg-amber-400 text-blue-900 font-bold py-3 px-8 rounded-full hover:bg-amber-300 transform hover:-translate-y-1 transition duration-300 shadow-md">
                Alumni Registration Form
            </a>
        </div>

    </main>

     
   <?php include 'footer.php'; ?>

</body>
</html>