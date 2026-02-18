<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Civil Engineering - UCER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="max-w-7xl mx-auto px-6 py-12">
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
        <!-- About Section -->
       
        <!-- Faculty Section -->
        <section>
            <h3 class="text-3xl font-bold text-blue-900 border-b-4 border-blue-500 inline-block mb-8 pb-2">FACULTY</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="flex flex-col sm:flex-row items-center bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Dr.R.U.Ramasamy.jpg" alt="Dr.R.U.Ramasamy" class="w-32 h-32 object-cover rounded-full border-4 border-blue-100 shadow-md flex-shrink-0">
                    <div class="mt-4 sm:mt-0 sm:ml-6 text-center sm:text-left flex-1">
                        <h4 class="text-xl font-bold text-gray-900 leading-tight">Dr.R.U.Ramasamy</h4>
                        <h5 class="text-blue-600 font-medium mt-1">Designation: Librarian (Adhoc)</h5>
                        <p class="text-gray-500 mt-2 text-sm">Email: paralirur@gmail.com</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-center bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Mr.D.A.Bhaarathiraja.jpg" alt="Mr.D.A.Bhaarathiraja" class="w-32 h-32 object-cover rounded-full border-4 border-blue-100 shadow-md flex-shrink-0">
                    <div class="mt-4 sm:mt-0 sm:ml-6 text-center sm:text-left flex-1">
                        <h4 class="text-xl font-bold text-gray-900 leading-tight">Mr.D.A.Bharathiraja</h4>
                        <h5 class="text-blue-600 font-medium mt-1">Designation: Library Assistant (Adhoc)</h5>
                        <p class="text-gray-500 mt-2 text-sm">Email: bhaarathiraja6@gmail.com</p>
                    </div>
                </div>


            </div>
        </section>

    </div>
    <?php include 'footer.php'; ?>

</body>
</html>