<?php
session_start();
require_once "db.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $redirect = "udemy_auth.php?tab=login";
    if (isset($_GET['course_id'])) {
        $redirect .= "&redirect=udemy_player.php?course_id=" . intval($_GET['course_id']);
        if (isset($_GET['lecture_id'])) {
            $redirect .= "%26lecture_id=" . intval($_GET['lecture_id']);
        }
    }
    header("Location: " . $redirect);
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$current_lecture_id = isset($_GET['lecture_id']) ? intval($_GET['lecture_id']) : 0;

if ($course_id <= 0) {
    header("Location: udemy.php");
    exit();
}

// 1. Verify User is Enrolled
$enroll_check = mysqli_query($conn, "SELECT id FROM `udemy_enrollments` WHERE `user_id` = $user_id AND `course_id` = $course_id");
if (mysqli_num_rows($enroll_check) == 0) {
    // Not enrolled, redirect to landing page
    header("Location: udemy_course.php?id=" . $course_id);
    exit();
}

// 2. Fetch Course Details
$course_res = mysqli_query($conn, "SELECT title FROM `udemy_courses` WHERE `id` = $course_id");
$course = mysqli_fetch_assoc($course_res);

// 3. Fetch all sections and lectures for the sidebar
$sections = [];
$sec_query = "SELECT * FROM `udemy_sections` WHERE `course_id` = $course_id ORDER BY sort_order ASC";
$sec_result = mysqli_query($conn, $sec_query);

$first_lecture = null;
$current_lecture = null;

if ($sec_result) {
    while ($sec = mysqli_fetch_assoc($sec_result)) {
        $sec_id = $sec['id'];
        $lec_query = "SELECT * FROM `udemy_lectures` WHERE `section_id` = $sec_id ORDER BY sort_order ASC";
        $lec_result = mysqli_query($conn, $lec_query);
        $lectures = [];
        if ($lec_result) {
            while ($lec = mysqli_fetch_assoc($lec_result)) {
                if ($first_lecture === null) {
                    $first_lecture = $lec;
                }
                if ($lec['id'] == $current_lecture_id) {
                    $current_lecture = $lec;
                }
                $lectures[] = $lec;
            }
        }
        $sec['lectures'] = $lectures;
        $sections[] = $sec;
    }
}

// If no current lecture specified, fall back to first lecture
if ($current_lecture === null && $first_lecture !== null) {
    $current_lecture = $first_lecture;
    $current_lecture_id = $first_lecture['id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_lecture ? htmlspecialchars($current_lecture['title']) : 'Lecture'; ?> - <?php echo htmlspecialchars($course['title']); ?> | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .player-height { height: calc(100vh - 80px); }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col overflow-hidden">

    <!-- Header Navbar -->
    <header class="h-20 bg-[#0f172a] border-b border-slate-800/80 flex items-center justify-between px-6 z-20 shrink-0">
        <div class="flex items-center gap-4">
            <a href="udemy_course.php?id=<?php echo $course_id; ?>" class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:border-slate-700 transition" title="Back to Course Landing Page">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <h1 class="text-sm font-bold text-white line-clamp-1 max-w-[280px] sm:max-w-md"><?php echo htmlspecialchars($course['title']); ?></h1>
                <p class="text-[10px] text-violet-400 font-semibold tracking-wider uppercase mt-0.5">Course Lecture Player</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Progress indicator -->
            <div class="hidden md:flex flex-col items-end gap-1">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-350">Your Progress</span>
                    <span class="text-xs font-bold text-violet-400" id="progress-text">0%</span>
                </div>
                <div class="w-28 bg-slate-850 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-violet-600 h-full transition-all duration-300" id="progress-bar" style="width: 0%;"></div>
                </div>
            </div>
            
            <a href="udemy.php" class="text-xs font-medium text-slate-400 hover:text-white transition hidden sm:inline-block">Home</a>
        </div>
    </header>

    <!-- Interactive Workspace Grid -->
    <div class="flex-grow player-height flex flex-col md:flex-row relative overflow-hidden">
        
        <!-- LEFT: IMMERSIVE VIDEO CONTAINER -->
        <div class="flex-1 flex flex-col overflow-y-auto bg-black relative">
            <?php if ($current_lecture): ?>
                <!-- Video Screen -->
                <div class="aspect-video w-full max-h-[70vh] bg-slate-950 flex items-center justify-center border-b border-slate-900">
                    <?php if (strpos($current_lecture['video_url'], 'embed') !== false || strpos($current_lecture['video_url'], 'youtube.com') !== false): ?>
                        <iframe class="w-full h-full" src="<?php echo htmlspecialchars($current_lecture['video_url']); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    <?php else: ?>
                        <!-- Standard HTML5 Video Player -->
                        <video class="w-full h-full object-contain" controls>
                            <source src="<?php echo htmlspecialchars($current_lecture['video_url']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php endif; ?>
                </div>

                <!-- Lecture Title & Info Tab Area -->
                <div class="p-6 sm:p-8 bg-[#0b0f19] space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-850 pb-6">
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-white"><?php echo htmlspecialchars($current_lecture['title']); ?></h2>
                            <span class="text-xs text-slate-400 mt-1 inline-block">Duration: <?php echo htmlspecialchars($current_lecture['duration']); ?> minutes</span>
                        </div>
                        <button onclick="toggleCompleted(<?php echo $current_lecture['id']; ?>)" id="btn-complete" class="shrink-0 flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-900 border border-slate-800 hover:border-slate-700 text-sm font-semibold rounded-xl text-slate-300 hover:text-white transition">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-slate-500" id="btn-complete-icon"></i>
                            <span id="btn-complete-text">Mark as Completed</span>
                        </button>
                    </div>

                    <!-- Description/Notes -->
                    <div class="space-y-3">
                        <h4 class="font-bold text-sm text-slate-200">About this lecture</h4>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-3xl">
                            In this lecture, we review the fundamental concepts and practical details corresponding to the current section. Follow along carefully, practice with the sandboxed files, and complete the exercise logs.
                        </p>
                    </div>

                    <!-- Resources list -->
                    <div class="space-y-3 pt-6 border-t border-slate-850">
                        <h4 class="font-bold text-xs text-slate-200 uppercase tracking-wider">Lecture Resources (1)</h4>
                        <div class="flex items-center justify-between p-3.5 bg-slate-900/50 border border-slate-850 rounded-xl max-w-md">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="file-text" class="w-4 h-4 text-violet-400"></i>
                                <span class="text-xs text-slate-300 font-medium">lecture-source-files.zip</span>
                            </div>
                            <a href="#" class="text-xs text-violet-400 hover:underline flex items-center gap-1">
                                Download
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center text-slate-400">
                    <i data-lucide="video-off" class="w-12 h-12 text-slate-650 mb-3"></i>
                    <h3 class="font-bold text-white">No lecture selected</h3>
                    <p class="text-xs">Choose a lecture from the curriculum sidebar on the right.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: INTERACTIVE CURRICULUM SIDEBAR -->
        <div id="sidebar-curriculum" class="w-full md:w-80 lg:w-96 border-t md:border-t-0 md:border-l border-slate-800 bg-[#0f172a] flex flex-col overflow-y-auto z-10">
            
            <div class="p-4 border-b border-slate-800 shrink-0 bg-slate-900/40">
                <h3 class="font-bold text-xs text-slate-300 uppercase tracking-wider">Course Content</h3>
            </div>

            <!-- Sections list -->
            <div class="divide-y divide-slate-850">
                <?php if (count($sections) > 0): ?>
                    <?php foreach ($sections as $sec): ?>
                        <div class="p-4 space-y-3">
                            <h4 class="font-bold text-xs text-slate-400 leading-tight"><?php echo htmlspecialchars($sec['title']); ?></h4>
                            
                            <!-- Lectures list -->
                            <div class="space-y-1.5">
                                <?php foreach ($sec['lectures'] as $lec): ?>
                                    <?php $is_active = ($lec['id'] == $current_lecture_id); ?>
                                    <div class="flex items-center gap-3 p-2 rounded-xl transition duration-150 <?php echo $is_active ? 'bg-violet-600/10 border border-violet-500/30' : 'border border-transparent hover:bg-slate-900/50'; ?>">
                                        <!-- Interactive Custom Checkbox -->
                                        <button onclick="toggleCompleted(<?php echo $lec['id']; ?>, true)" class="w-4 h-4 rounded border border-slate-700 shrink-0 flex items-center justify-center transition-colors" id="check-<?php echo $lec['id']; ?>">
                                            <i data-lucide="check" class="w-3 h-3 text-white hidden" id="check-icon-<?php echo $lec['id']; ?>"></i>
                                        </button>
                                        
                                        <!-- Link to switch lecture -->
                                        <a href="udemy_player.php?course_id=<?php echo $course_id; ?>&lecture_id=<?php echo $lec['id']; ?>" class="flex-1 min-w-0">
                                            <span class="block text-xs font-semibold <?php echo $is_active ? 'text-violet-400' : 'text-slate-300'; ?> truncate hover:text-white">
                                                <?php echo htmlspecialchars($lec['title']); ?>
                                            </span>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <i data-lucide="play" class="w-2.5 h-2.5 text-slate-500"></i>
                                                <span class="text-[10px] text-slate-500 font-mono"><?php echo $lec['duration']; ?></span>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-8 text-center text-xs text-slate-500">Curriculum not uploaded yet.</div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();

        // Unique key prefix for progress persistence
        const progressKey = "udemy_progress_c<?php echo $course_id; ?>";
        const currentLectureId = <?php echo $current_lecture_id ? $current_lecture_id : '0'; ?>;
        
        // Fetch progress map from localstorage
        let progress = JSON.parse(localStorage.getItem(progressKey)) || {};

        // Load checklists on page ready
        document.addEventListener("DOMContentLoaded", function() {
            updateCheckboxesUI();
            updateProgressPercentage();
        });

        function updateCheckboxesUI() {
            // Update all checkboxes on the sidebar
            Object.keys(progress).forEach(lectureId => {
                if (progress[lectureId]) {
                    const checkBtn = document.getElementById('check-' + lectureId);
                    const checkIcon = document.getElementById('check-icon-' + lectureId);
                    if (checkBtn && checkIcon) {
                        checkBtn.classList.remove('border-slate-700');
                        checkBtn.classList.add('bg-violet-600', 'border-violet-600');
                        checkIcon.classList.remove('hidden');
                    }
                }
            });

            // Update main action button
            if (currentLectureId > 0) {
                const completeBtn = document.getElementById('btn-complete');
                const completeText = document.getElementById('btn-complete-text');
                const completeIcon = document.getElementById('btn-complete-icon');

                if (progress[currentLectureId]) {
                    completeBtn.className = "shrink-0 flex items-center justify-center gap-2 py-2.5 px-4 bg-emerald-600 text-sm font-semibold rounded-xl text-white transition";
                    completeText.innerText = "Completed";
                    completeIcon.className = "w-4 h-4 text-white";
                    completeIcon.setAttribute('data-lucide', 'check-circle');
                } else {
                    completeBtn.className = "shrink-0 flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-900 border border-slate-800 hover:border-slate-700 text-sm font-semibold rounded-xl text-slate-300 hover:text-white transition";
                    completeText.innerText = "Mark as Completed";
                    completeIcon.className = "w-4 h-4 text-slate-500";
                    completeIcon.setAttribute('data-lucide', 'check-circle-2');
                }
                lucide.createIcons();
            }
        }

        function toggleCompleted(lectureId, clickedOnSidebar = false) {
            // Toggle local state
            progress[lectureId] = !progress[lectureId];
            
            // Persist
            localStorage.setItem(progressKey, JSON.stringify(progress));

            // Visual update for the checkbox in sidebar
            const checkBtn = document.getElementById('check-' + lectureId);
            const checkIcon = document.getElementById('check-icon-' + lectureId);
            
            if (checkBtn && checkIcon) {
                if (progress[lectureId]) {
                    checkBtn.classList.remove('border-slate-700');
                    checkBtn.classList.add('bg-violet-600', 'border-violet-600');
                    checkIcon.classList.remove('hidden');
                } else {
                    checkBtn.classList.remove('bg-violet-600', 'border-violet-600');
                    checkBtn.classList.add('border-slate-700');
                    checkIcon.classList.add('hidden');
                }
            }

            // If we toggled the currently active lecture, update the main CTA button too
            if (lectureId === currentLectureId) {
                const completeBtn = document.getElementById('btn-complete');
                const completeText = document.getElementById('btn-complete-text');
                const completeIcon = document.getElementById('btn-complete-icon');

                if (progress[lectureId]) {
                    completeBtn.className = "shrink-0 flex items-center justify-center gap-2 py-2.5 px-4 bg-emerald-600 text-sm font-semibold rounded-xl text-white transition";
                    completeText.innerText = "Completed";
                    completeIcon.className = "w-4 h-4 text-white";
                } else {
                    completeBtn.className = "shrink-0 flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-900 border border-slate-800 hover:border-slate-700 text-sm font-semibold rounded-xl text-slate-300 hover:text-white transition";
                    completeText.innerText = "Mark as Completed";
                    completeIcon.className = "w-4 h-4 text-slate-500";
                }
            }

            updateProgressPercentage();
        }

        function updateProgressPercentage() {
            // Calculate progress based on sidebar checkboxes total
            const allCheckButtons = document.querySelectorAll('[id^="check-"]');
            const totalLectures = allCheckButtons.length;
            if (totalLectures === 0) return;

            let completedCount = 0;
            allCheckButtons.forEach(btn => {
                const id = btn.id.split('-')[1];
                if (progress[id]) {
                    completedCount++;
                }
            });

            const percent = Math.round((completedCount / totalLectures) * 100);
            
            document.getElementById('progress-text').innerText = percent + "%";
            document.getElementById('progress-bar').style.width = percent + "%";
        }
    </script>
</body>
</html>
