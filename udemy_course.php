<?php
session_start();
require_once "db.php";

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($course_id <= 0) {
    header("Location: udemy.php");
    exit();
}

// Fetch Course details
$query = "SELECT c.*, cat.name as category_name FROM `udemy_courses` c 
          LEFT JOIN `udemy_categories` cat ON c.category_id = cat.id 
          WHERE c.id = $course_id";
$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: udemy.php");
    exit();
}
$course = mysqli_fetch_assoc($result);

// Check if user is enrolled
$is_enrolled = false;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $enroll_check = mysqli_query($conn, "SELECT id FROM `udemy_enrollments` WHERE `user_id` = $user_id AND `course_id` = $course_id");
    if (mysqli_num_rows($enroll_check) > 0) {
        $is_enrolled = true;
    }
}

// Handle enrollment request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: udemy_auth.php?tab=login&redirect=udemy_course.php?id=" . $course_id);
        exit();
    }

    $user_id = $_SESSION['user_id'];
    // Enroll the user
    $insert_enroll = "INSERT IGNORE INTO `udemy_enrollments` (`user_id`, `course_id`) VALUES ($user_id, $course_id)";
    if (mysqli_query($conn, $insert_enroll)) {
        // Find first lecture of course to redirect to player
        $lec_query = "SELECT l.id FROM `udemy_lectures` l 
                      JOIN `udemy_sections` s ON l.section_id = s.id 
                      WHERE s.course_id = $course_id ORDER BY s.sort_order ASC, l.sort_order ASC LIMIT 1";
        $lec_res = mysqli_query($conn, $lec_query);
        $redirect_url = "udemy_player.php?course_id=" . $course_id;
        if ($lec_res && mysqli_num_rows($lec_res) > 0) {
            $lec = mysqli_fetch_assoc($lec_res);
            $redirect_url .= "&lecture_id=" . $lec['id'];
        }
        header("Location: " . $redirect_url);
        exit();
    }
}

// Fetch sections and lectures
$sections = [];
$sec_query = "SELECT * FROM `udemy_sections` WHERE `course_id` = $course_id ORDER BY sort_order ASC";
$sec_result = mysqli_query($conn, $sec_query);
if ($sec_result) {
    while ($sec = mysqli_fetch_assoc($sec_result)) {
        $sec_id = $sec['id'];
        $lec_query = "SELECT * FROM `udemy_lectures` WHERE `section_id` = $sec_id ORDER BY sort_order ASC";
        $lec_result = mysqli_query($conn, $lec_query);
        $lectures = [];
        if ($lec_result) {
            while ($lec = mysqli_fetch_assoc($lec_result)) {
                $lectures[] = $lec;
            }
        }
        $sec['lectures'] = $lectures;
        $sections[] = $sec;
    }
}

// Calculate total lectures and duration
$total_lectures = 0;
foreach ($sections as $s) {
    $total_lectures += count($s['lectures']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col relative">

    <!-- Navbar -->
    <header class="bg-[#0f172a]/80 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white shrink-0">
                <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">U</span>
                <span>udemy</span>
            </a>
            <div class="flex items-center gap-4">
                <a href="udemy.php" class="text-sm text-slate-400 hover:text-white transition">Browse Courses</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider hidden sm:inline-block">Logged In: <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <?php else: ?>
                    <a href="udemy_auth.php?tab=login" class="text-sm font-medium text-slate-300 hover:text-white transition">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative">
        <!-- Main Layout Split -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- Left Side Details -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Course Header Breadcrumbs -->
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    <a href="udemy.php" class="hover:text-violet-400">Courses</a>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-650"></i>
                    <span class="text-violet-400"><?php echo htmlspecialchars($course['category_name']); ?></span>
                </div>

                <!-- Course Title and Summary -->
                <div class="space-y-4">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
                        <?php echo htmlspecialchars($course['title']); ?>
                    </h1>
                    <p class="text-slate-300 text-lg">
                        <?php echo htmlspecialchars($course['subtitle']); ?>
                    </p>
                    
                    <!-- Meta Row -->
                    <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-sm">
                        <div class="flex items-center gap-1.5">
                            <span class="text-amber-400 font-bold"><?php echo number_format($course['rating'], 1); ?></span>
                            <div class="flex text-amber-400"><i data-lucide="star" class="w-4 h-4 fill-amber-400"></i></div>
                            <span class="text-slate-400">(<?php echo number_format($course['reviews_count']); ?> reviews)</span>
                        </div>
                        <div class="text-slate-400">
                            Created by <span class="text-violet-300 font-medium"><?php echo htmlspecialchars($course['instructor_name']); ?></span>
                        </div>
                        <div class="flex items-center gap-1 text-slate-400">
                            <i data-lucide="globe" class="w-4 h-4 text-slate-500"></i>
                            <span>English</span>
                        </div>
                    </div>
                </div>

                <!-- Course Description -->
                <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="book-open" class="w-5 h-5 text-violet-400"></i>
                        Course Overview
                    </h2>
                    <p class="text-slate-350 text-sm leading-relaxed whitespace-pre-line">
                        <?php echo htmlspecialchars($course['description']); ?>
                    </p>
                </div>

                <!-- Course Curriculum Structure -->
                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <div>
                            <h2 class="text-xl font-bold text-white">Course Curriculum</h2>
                            <p class="text-xs text-slate-400 mt-1"><?php echo count($sections); ?> sections • <?php echo $total_lectures; ?> lectures</p>
                        </div>
                    </div>

                    <!-- Accordion container -->
                    <div class="space-y-3">
                        <?php if (count($sections) > 0): ?>
                            <?php foreach ($sections as $index => $sec): ?>
                                <div class="bg-slate-900/50 border border-slate-850 rounded-xl overflow-hidden">
                                    
                                    <!-- Accordion Header -->
                                    <button onclick="toggleAccordion('sec-<?php echo $sec['id']; ?>')" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-850/50 transition">
                                        <div class="flex items-center gap-3">
                                            <i data-lucide="folder-open" class="w-4 h-4 text-violet-400 shrink-0"></i>
                                            <div>
                                                <h4 class="font-bold text-sm text-slate-200"><?php echo htmlspecialchars($sec['title']); ?></h4>
                                                <span class="text-[10px] text-slate-400"><?php echo count($sec['lectures']); ?> lectures</span>
                                            </div>
                                        </div>
                                        <i data-lucide="chevron-down" id="icon-sec-<?php echo $sec['id']; ?>" class="w-4 h-4 text-slate-400 transition-transform duration-200"></i>
                                    </button>

                                    <!-- Accordion Content -->
                                    <div id="content-sec-<?php echo $sec['id']; ?>" class="hidden border-t border-slate-850/50 bg-slate-950/20 divide-y divide-slate-850/40">
                                        <?php if (count($sec['lectures']) > 0): ?>
                                            <?php foreach ($sec['lectures'] as $lec): ?>
                                                <div class="p-3.5 pl-11 flex items-center justify-between text-xs text-slate-350 hover:bg-slate-900/40 transition">
                                                    <div class="flex items-center gap-2">
                                                        <i data-lucide="play-circle" class="w-3.5 h-3.5 text-slate-500"></i>
                                                        <span><?php echo htmlspecialchars($lec['title']); ?></span>
                                                    </div>
                                                    <span class="text-slate-500 font-mono"><?php echo $lec['duration']; ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="p-4 text-center text-xs text-slate-500">No lectures in this section yet.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-8 bg-slate-900/20 border border-slate-850 rounded-xl text-slate-400 text-sm">
                                Curriculum breakdown is currently being structured. Check back soon!
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Instructor bio card -->
                <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-lg font-bold text-white">Your Instructor</h2>
                    <div class="flex flex-col sm:flex-row gap-5 items-start">
                        <div class="w-16 h-16 bg-gradient-to-tr from-violet-500 to-fuchsia-500 rounded-2xl flex items-center justify-center font-bold text-2xl text-white shadow-lg shadow-violet-500/10 shrink-0 uppercase">
                            <?php echo substr($course['instructor_name'], 0, 2); ?>
                        </div>
                        <div class="space-y-2">
                            <h4 class="text-base font-bold text-white"><?php echo htmlspecialchars($course['instructor_name']); ?></h4>
                            <p class="text-xs text-violet-400 font-medium">Senior Educational Specialist</p>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Professional certified educator with extensive expertise in creating industry-level study bootcamps. Passionate about empowering students through high-quality structured training paths.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sticky Sidebar Card (Right Side) -->
            <div class="lg:col-span-1 lg:sticky lg:top-28 space-y-6">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
                    <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="Course preview" class="w-full aspect-video object-cover">
                    
                    <div class="p-6 space-y-6">
                        <!-- Pricing Row -->
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold text-white">$<?php echo number_format($course['price'], 2); ?></span>
                            <span class="text-sm text-slate-400 line-through">$<?php echo number_format($course['price'] * 3.5, 2); ?></span>
                            <span class="text-xs font-bold text-emerald-400 uppercase bg-emerald-500/10 px-1.5 py-0.5 rounded">80% OFF</span>
                        </div>

                        <!-- CTA buttons -->
                        <?php if ($is_enrolled): ?>
                            <?php
                            // Fetch first lecture to play
                            $first_lec_id = 0;
                            if (count($sections) > 0 && count($sections[0]['lectures']) > 0) {
                                $first_lec_id = $sections[0]['lectures'][0]['id'];
                            }
                            ?>
                            <a href="udemy_player.php?course_id=<?php echo $course_id; ?><?php echo $first_lec_id > 0 ? '&lecture_id=' . $first_lec_id : ''; ?>" class="w-full inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3.5 rounded-xl transition duration-200 shadow-lg shadow-emerald-500/10">
                                <i data-lucide="play-circle" class="w-5 h-5 mr-2"></i>
                                Resume Learning
                            </a>
                        <?php else: ?>
                            <form action="" method="POST">
                                <button type="submit" name="enroll" class="w-full bg-violet-600 hover:bg-violet-500 text-white font-bold py-3.5 rounded-xl transition duration-200 shadow-lg shadow-violet-500/10">
                                    Enroll in Course
                                </button>
                            </form>
                            <p class="text-[10px] text-center text-slate-500">30-Day Money-Back Guarantee</p>
                        <?php endif; ?>

                        <!-- Features list -->
                        <div class="space-y-3 pt-4 border-t border-slate-800 text-xs">
                            <h4 class="font-bold text-slate-300 uppercase tracking-wider text-[10px]">This Course Includes:</h4>
                            
                            <div class="flex items-center gap-3 text-slate-350">
                                <i data-lucide="monitor" class="w-4 h-4 text-violet-400"></i>
                                <span>Full HD video lectures</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-350">
                                <i data-lucide="files" class="w-4 h-4 text-violet-400"></i>
                                <span>Downloadable supplemental resources</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-350">
                                <i data-lucide="infinity" class="w-4 h-4 text-violet-400"></i>
                                <span>Full lifetime access</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-350">
                                <i data-lucide="smartphone" class="w-4 h-4 text-violet-400"></i>
                                <span>Access on mobile and desktop devices</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-350">
                                <i data-lucide="award" class="w-4 h-4 text-violet-400"></i>
                                <span>Certificate of completion</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500">
            <p>© 2026 Udemy, Inc. All rights reserved. Built for University College of Engineering.</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        function toggleAccordion(id) {
            const content = document.getElementById('content-' + id);
            const icon = document.getElementById('icon-' + id);
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }
    </script>
</body>
</html>
