<?php
session_start();
require_once "db.php";

// Redirect if not logged in or not instructor/admin
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'instructor' && $_SESSION['user_role'] != 'admin')) {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_instructor.php");
    exit();
}

$instructor_id = $_SESSION['user_id'];
$instructor_name = $_SESSION['user_name'];
$error = '';
$success = '';

// Active course to view/manage sections (defaults to query parameter `manage_id`)
$manage_id = isset($_GET['manage_id']) ? intval($_GET['manage_id']) : 0;

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. CREATE COURSE
    if (isset($_POST['action']) && $_POST['action'] == 'create_course') {
        $title = mysqli_real_escape_string($conn, trim($_POST['title']));
        $subtitle = mysqli_real_escape_string($conn, trim($_POST['subtitle']));
        $description = mysqli_real_escape_string($conn, trim($_POST['description']));
        $price = floatval($_POST['price']);
        $level = mysqli_real_escape_string($conn, $_POST['level']);
        $category_id = intval($_POST['category_id']);
        $image = mysqli_real_escape_string($conn, trim($_POST['image']));

        if (empty($image)) {
            $image = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop&q=80'; // default
        }

        if (empty($title) || empty($description) || $category_id <= 0) {
            $error = "Please fill in the required fields.";
        } else {
            $insert_course = "INSERT INTO `udemy_courses` (`title`, `subtitle`, `description`, `price`, `image`, `level`, `instructor_name`, `instructor_id`, `category_id`) 
                              VALUES ('$title', '$subtitle', '$description', $price, '$image', '$level', '$instructor_name', $instructor_id, $category_id)";
            if (mysqli_query($conn, $insert_course)) {
                $new_id = mysqli_insert_id($conn);
                $success = "Course created successfully! You can now manage its curriculum below.";
                $manage_id = $new_id;
            } else {
                $error = "Failed to create course: " . mysqli_error($conn);
            }
        }
    }
    
    // 2. CREATE SECTION
    elseif (isset($_POST['action']) && $_POST['action'] == 'create_section') {
        $sec_title = mysqli_real_escape_string($conn, trim($_POST['section_title']));
        $course_id = intval($_POST['course_id']);

        if (empty($sec_title) || $course_id <= 0) {
            $error = "Section title is required.";
        } else {
            // Find current sort order
            $order_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_sections` WHERE `course_id` = $course_id");
            $sort_order = mysqli_fetch_assoc($order_res)['count'] + 1;

            $insert_sec = "INSERT INTO `udemy_sections` (`course_id`, `title`, `sort_order`) VALUES ($course_id, '$sec_title', $sort_order)";
            if (mysqli_query($conn, $insert_sec)) {
                $success = "Section created successfully!";
                $manage_id = $course_id;
            } else {
                $error = "Failed to create section: " . mysqli_error($conn);
            }
        }
    }

    // 3. CREATE LECTURE
    elseif (isset($_POST['action']) && $_POST['action'] == 'create_lecture') {
        $lec_title = mysqli_real_escape_string($conn, trim($_POST['lecture_title']));
        $video_url = mysqli_real_escape_string($conn, trim($_POST['video_url']));
        $duration = mysqli_real_escape_string($conn, trim($_POST['duration']));
        $section_id = intval($_POST['section_id']);
        $course_id = intval($_POST['course_id']);

        if (empty($lec_title) || empty($video_url) || $section_id <= 0) {
            $error = "Lecture title and video URL are required.";
        } else {
            if (empty($duration)) $duration = "10:00";
            
            // Find current sort order
            $order_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_lectures` WHERE `section_id` = $section_id");
            $sort_order = mysqli_fetch_assoc($order_res)['count'] + 1;

            $insert_lec = "INSERT INTO `udemy_lectures` (`section_id`, `title`, `video_url`, `duration`, `sort_order`) 
                           VALUES ($section_id, '$lec_title', '$video_url', '$duration', $sort_order)";
            if (mysqli_query($conn, $insert_lec)) {
                $success = "Lecture added successfully!";
                $manage_id = $course_id;
            } else {
                $error = "Failed to add lecture: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch categories for creation form dropdown
$categories = [];
$cat_res = mysqli_query($conn, "SELECT * FROM `udemy_categories` ORDER BY name ASC");
while ($row = mysqli_fetch_assoc($cat_res)) {
    $categories[] = $row;
}

// Fetch all courses belonging to this instructor
$courses = [];
$courses_res = mysqli_query($conn, "SELECT c.*, cat.name as category_name, 
                                    (SELECT COUNT(*) FROM `udemy_enrollments` e WHERE e.course_id = c.id) as students_count 
                                    FROM `udemy_courses` c 
                                    LEFT JOIN `udemy_categories` cat ON c.category_id = cat.id 
                                    WHERE c.instructor_id = $instructor_id ORDER BY c.created_at DESC");
while ($row = mysqli_fetch_assoc($courses_res)) {
    $courses[] = $row;
}

// Calculate summary stats
$total_courses = count($courses);
$total_students = 0;
foreach ($courses as $c) {
    $total_students += $c['students_count'];
}

// Fetch details for currently managed course
$managed_course = null;
$managed_sections = [];
if ($manage_id > 0) {
    $managed_res = mysqli_query($conn, "SELECT * FROM `udemy_courses` WHERE id = $manage_id AND instructor_id = $instructor_id");
    if (mysqli_num_rows($managed_res) > 0) {
        $managed_course = mysqli_fetch_assoc($managed_res);

        // Fetch sections & lectures
        $sec_res = mysqli_query($conn, "SELECT * FROM `udemy_sections` WHERE course_id = $manage_id ORDER BY sort_order ASC");
        while ($sec = mysqli_fetch_assoc($sec_res)) {
            $sec_id = $sec['id'];
            $lec_res = mysqli_query($conn, "SELECT * FROM `udemy_lectures` WHERE section_id = $sec_id ORDER BY sort_order ASC");
            $lectures = [];
            while ($lec = mysqli_fetch_assoc($lec_res)) {
                $lectures[] = $lec;
            }
            $sec['lectures'] = $lectures;
            $managed_sections[] = $sec;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col">

    <!-- Header Navbar -->
    <header class="bg-[#0f172a] border-b border-slate-800/80 sticky top-0 z-40 h-20 flex items-center justify-between px-6 shrink-0">
        <div class="flex items-center gap-3">
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white shrink-0">
                <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">U</span>
                <span>udemy</span>
            </a>
            <span class="text-xs bg-slate-800 text-slate-400 font-bold px-2 py-1 rounded-md uppercase tracking-wider hidden sm:inline-block">Instructor Portal</span>
        </div>

        <div class="flex items-center gap-4">
            <span class="text-xs font-semibold text-slate-400 hidden md:inline">Welcome back, <strong class="text-white"><?php echo htmlspecialchars($instructor_name); ?></strong></span>
            <a href="udemy.php" class="text-xs font-medium text-slate-300 hover:text-white transition">Exit Portal</a>
        </div>
    </header>

    <!-- Main Container Grid -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        
        <!-- Alerts -->
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-200 p-4 rounded-xl text-sm flex items-start gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-400 shrink-0"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 p-4 rounded-xl text-sm flex items-start gap-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>

        <!-- Stat Cards Banner -->
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <!-- Courses Count -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 bg-violet-600/15 text-violet-400 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="monitor" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-white"><?php echo $total_courses; ?></span>
                    <span class="text-xs text-slate-400 font-medium">Courses Created</span>
                </div>
            </div>

            <!-- Students Enrolled -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 bg-cyan-600/15 text-cyan-400 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-white"><?php echo number_format($total_students); ?></span>
                    <span class="text-xs text-slate-400 font-medium">Students Enrolled</span>
                </div>
            </div>

            <!-- Instructor Rating -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-600/15 text-amber-400 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="star" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-white">4.8</span>
                    <span class="text-xs text-slate-400 font-medium">Instructor Rating</span>
                </div>
            </div>
        </section>

        <!-- Dynamic Content Tabs (Split into Course Manager and Course Creator) -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- LEFT COLUMN: COURSE CREATOR / LIST -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Quick Create Course Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-5 h-5 text-violet-400"></i>
                        Launch New Course
                    </h3>
                    
                    <form action="" method="POST" class="space-y-3.5">
                        <input type="hidden" name="action" value="create_course">
                        
                        <div>
                            <label class="block text-[10px] font-bold text-slate-450 uppercase mb-1">Course Title *</label>
                            <input type="text" name="title" required placeholder="e.g. Master React in 30 Days" class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-100 placeholder-slate-655 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-455 uppercase mb-1">Sub-heading / Tagline</label>
                            <input type="text" name="subtitle" placeholder="e.g. Deep dive into state, hooks, and routing" class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-100 placeholder-slate-655 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-455 uppercase mb-1">Description *</label>
                            <textarea name="description" rows="3" required placeholder="Describe what the student will learn..." class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-100 placeholder-slate-655 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-455 uppercase mb-1">Price ($) *</label>
                                <input type="number" step="0.01" name="price" value="19.99" required class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-455 uppercase mb-1">Skill Level</label>
                                <select name="level" class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-300 focus:outline-none focus:border-violet-500">
                                    <option value="All Levels">All Levels</option>
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Expert">Expert</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-455 uppercase mb-1">Category *</label>
                            <select name="category_id" required class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-300 focus:outline-none focus:border-violet-500">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-455 uppercase mb-1">Thumbnail URL (Unsplash/Img)</label>
                            <input type="text" name="image" placeholder="https://..." class="w-full bg-slate-950 border border-slate-850 rounded-xl py-2 px-3 text-xs text-slate-100 placeholder-slate-655 focus:outline-none focus:border-violet-500">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold rounded-xl transition duration-200 shadow-md shadow-violet-500/10">
                            Create Course
                        </button>
                    </form>
                </div>

                <!-- Instructor's courses list -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h3 class="text-base font-bold text-white">Your Publications</h3>
                    <div class="space-y-3">
                        <?php if (count($courses) > 0): ?>
                            <?php foreach ($courses as $c): ?>
                                <div class="p-3 bg-slate-950 border <?php echo ($c['id'] == $manage_id) ? 'border-violet-500' : 'border-slate-850'; ?> rounded-xl flex items-center justify-between gap-3 hover:border-slate-700 transition">
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-bold text-slate-200 truncate"><?php echo htmlspecialchars($c['title']); ?></h4>
                                        <span class="text-[10px] text-slate-450 block mt-0.5"><?php echo $c['students_count']; ?> students enrolled • $<?php echo $c['price']; ?></span>
                                    </div>
                                    <a href="udemy_instructor.php?manage_id=<?php echo $c['id']; ?>" class="shrink-0 p-1.5 rounded-lg bg-slate-900 border border-slate-800 hover:bg-violet-600 hover:border-violet-600 hover:text-white text-slate-400 transition" title="Manage Curriculum">
                                        <i data-lucide="edit" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="p-4 text-center text-xs text-slate-500">No publications yet. Start by filling the form above!</div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: COURSE CURRICULUM DESIGNER (ACCORDIONS & LECTURES EDITOR) -->
            <div class="lg:col-span-2">
                
                <?php if ($managed_course): ?>
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
                        
                        <!-- Header details -->
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-slate-800">
                            <div>
                                <span class="text-[10px] text-violet-400 font-bold uppercase tracking-wider block mb-0.5">MANAGING CURRICULUM</span>
                                <h2 class="text-xl font-bold text-white"><?php echo htmlspecialchars($managed_course['title']); ?></h2>
                                <p class="text-xs text-slate-400 mt-0.5">Add, reorder, or edit lectures and sections for this syllabus.</p>
                            </div>
                            <a href="udemy_course.php?id=<?php echo $managed_course['id']; ?>" class="shrink-0 text-xs py-2 px-3 bg-slate-850 hover:bg-slate-800 border border-slate-750 text-slate-300 rounded-xl transition flex items-center gap-1.5">
                                Preview Page
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <!-- Add Section Trigger Form -->
                        <div class="bg-slate-950/60 p-4 border border-slate-850 rounded-xl space-y-3">
                            <h4 class="font-bold text-xs text-slate-200">Create New Syllabus Section</h4>
                            <form action="" method="POST" class="flex gap-2">
                                <input type="hidden" name="action" value="create_section">
                                <input type="hidden" name="course_id" value="<?php echo $manage_id; ?>">
                                <input type="text" name="section_title" required placeholder="e.g. Chapter 3: Designing Databases" class="flex-1 bg-slate-900 border border-slate-800 rounded-lg py-2 px-3 text-xs text-slate-100 focus:outline-none focus:border-violet-500">
                                <button type="submit" class="shrink-0 bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs py-2 px-4 rounded-lg transition flex items-center gap-1">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Section
                                </button>
                            </form>
                        </div>

                        <!-- Existing sections breakdown -->
                        <div class="space-y-4">
                            <h3 class="font-bold text-sm text-slate-200">Active Outline:</h3>
                            
                            <?php if (count($managed_sections) > 0): ?>
                                <?php foreach ($managed_sections as $sec): ?>
                                    <div class="bg-slate-950 border border-slate-850 rounded-xl p-4 space-y-4">
                                        <!-- Section Heading -->
                                        <div class="flex items-center justify-between border-b border-slate-850 pb-2">
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="folder" class="w-4 h-4 text-violet-400"></i>
                                                <h4 class="font-bold text-xs sm:text-sm text-slate-200"><?php echo htmlspecialchars($sec['title']); ?></h4>
                                            </div>
                                            <span class="text-[10px] text-slate-450"><?php echo count($sec['lectures']); ?> lectures</span>
                                        </div>

                                        <!-- Lectures lists -->
                                        <div class="space-y-2">
                                            <?php if (count($sec['lectures']) > 0): ?>
                                                <?php foreach ($sec['lectures'] as $lec): ?>
                                                    <div class="p-2.5 bg-slate-900 border border-slate-850 rounded-lg flex items-center justify-between text-xs text-slate-300">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <i data-lucide="play-circle" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                                                            <span class="truncate font-medium"><?php echo htmlspecialchars($lec['title']); ?></span>
                                                        </div>
                                                        <div class="flex items-center gap-3 shrink-0">
                                                            <span class="font-mono text-[10px] text-slate-500 bg-slate-950 py-0.5 px-1.5 rounded"><?php echo $lec['duration']; ?></span>
                                                            <a href="<?php echo htmlspecialchars($lec['video_url']); ?>" target="_blank" class="text-violet-400 hover:underline" title="View Video URL">Video Link</a>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="text-center text-xs text-slate-500 py-2 border border-dashed border-slate-850 rounded-lg">No lectures configured yet.</div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Add Lecture to this Section -->
                                        <div class="pt-2 border-t border-slate-850/50">
                                            <details class="group">
                                                <summary class="list-none text-xs text-violet-400 hover:text-violet-300 cursor-pointer font-bold inline-flex items-center gap-1 focus:outline-none">
                                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Lecture to Section
                                                </summary>
                                                <form action="" method="POST" class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-2.5 p-3.5 bg-slate-900 rounded-xl border border-slate-850">
                                                    <input type="hidden" name="action" value="create_lecture">
                                                    <input type="hidden" name="section_id" value="<?php echo $sec['id']; ?>">
                                                    <input type="hidden" name="course_id" value="<?php echo $manage_id; ?>">
                                                    
                                                    <div class="sm:col-span-2">
                                                        <input type="text" name="lecture_title" required placeholder="Lecture Title (e.g. 1. Introduction)" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-1.5 px-3 text-xs text-slate-100 focus:outline-none focus:border-violet-500">
                                                    </div>
                                                    <div>
                                                        <input type="text" name="duration" placeholder="Duration (e.g. 15:45)" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-1.5 px-3 text-xs text-slate-100 focus:outline-none focus:border-violet-500">
                                                    </div>
                                                    <div class="sm:col-span-3">
                                                        <input type="text" name="video_url" required placeholder="Video URL (e.g. YouTube Embed URL)" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-1.5 px-3 text-xs text-slate-100 focus:outline-none focus:border-violet-500">
                                                        <p class="text-[9px] text-slate-500 mt-1">Hint: Embed youtube link or mp4 path. Example: https://www.youtube.com/embed/zjsYhbXv5n8</p>
                                                    </div>
                                                    <div class="sm:col-span-3 flex justify-end">
                                                        <button type="submit" class="bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs py-1.5 px-4 rounded-lg transition">
                                                            Submit Lecture
                                                        </button>
                                                    </div>
                                                </form>
                                            </details>
                                        </div>

                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-10 bg-slate-950 border border-slate-850 rounded-xl text-slate-500 text-xs">
                                    This course doesn't have sections. Add a section above first!
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                <?php else: ?>
                    <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-12 text-center text-slate-400 space-y-4">
                        <div class="w-16 h-16 bg-slate-800/80 rounded-2xl flex items-center justify-center mx-auto text-slate-500 shadow-md">
                            <i data-lucide="edit-3" class="w-8 h-8"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-bold text-white text-base">Select a course to manage</h3>
                            <p class="text-xs max-w-sm mx-auto">Choose one of your publications from the sidebar list to modify syllabus outline, append sections, or upload lesson videos.</p>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500">
            <p>© 2026 Udemy, Inc. All rights reserved. Built for University College of Engineering.</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
