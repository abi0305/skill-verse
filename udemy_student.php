<?php
session_start();
require_once "db.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_student.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Ensure student training table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_student_training` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `skills_required` VARCHAR(255) DEFAULT '',
    `mode` ENUM('online','offline') NOT NULL,
    `participants` INT DEFAULT 1,
    `preferred_date` DATE DEFAULT NULL,
    `preferred_time` TIME DEFAULT NULL,
    `duration_hours` INT DEFAULT 2,
    `assigned_trainer_id` INT DEFAULT NULL,
    `trainer_assigned_at` DATETIME DEFAULT NULL,
    `amount` DECIMAL(10,2) DEFAULT 0,
    `payment_status` ENUM('unpaid','paid') DEFAULT 'unpaid',
    `payment_id` INT DEFAULT NULL,
    `zoom_meeting_id` VARCHAR(50) DEFAULT '',
    `zoom_passcode` VARCHAR(20) DEFAULT '',
    `zoom_link` VARCHAR(255) DEFAULT '',
    `venue_address` VARCHAR(255) DEFAULT '',
    `class_status` ENUM('pending','trainer_assigned','payment_pending','scheduled','completed','cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Ensure certificates table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_certificates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `course_name` VARCHAR(255) NOT NULL,
    `cert_type` ENUM('video','online_training') DEFAULT 'video',
    `ref_id` INT DEFAULT NULL,
    `grade` VARCHAR(20) DEFAULT 'Pass',
    `issued_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Patch existing table: add cert_type and ref_id columns if they don't exist yet
$cols_q = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_certificates` LIKE 'cert_type'");
if ($cols_q && mysqli_num_rows($cols_q) === 0) {
    mysqli_query($conn, "ALTER TABLE `udemy_certificates` ADD COLUMN `cert_type` ENUM('video','online_training') DEFAULT 'video' AFTER `course_name`");
}
$cols_q2 = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_certificates` LIKE 'ref_id'");
if ($cols_q2 && mysqli_num_rows($cols_q2) === 0) {
    mysqli_query($conn, "ALTER TABLE `udemy_certificates` ADD COLUMN `ref_id` INT DEFAULT NULL AFTER `cert_type`");
}

// Ensure student reviews table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_student_reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `instructor_id` INT NOT NULL,
    `instructor_type` ENUM('trainer','course_instructor') DEFAULT 'course_instructor',
    `rating` TINYINT NOT NULL DEFAULT 5,
    `comment` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `student_instr_review` (`student_id`, `instructor_id`, `instructor_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ── Handle AJAX: AI Chat ────────────────────────────────────────────────────
if (isset($_GET['ajax']) && $_GET['ajax'] === 'ai_chat') {
    header('Content-Type: application/json');
    $question = trim($_POST['question'] ?? '');
    if (empty($question)) { echo json_encode(['reply' => 'Please type a question.']); exit; }

    // Build enrolled course context
    $ctx_q = mysqli_query($conn, "SELECT c.title, c.subtitle FROM udemy_enrollments e JOIN udemy_courses c ON c.id=e.course_id WHERE e.user_id=$user_id LIMIT 5");
    $ctx = '';
    if ($ctx_q) { while ($r = mysqli_fetch_assoc($ctx_q)) $ctx .= $r['title'] . ': ' . $r['subtitle'] . "; "; }

    $prompt = "You are an AI learning assistant for a student on an e-learning platform. The student is enrolled in: $ctx. Answer the following question helpfully and concisely. Keep answers under 150 words. Question: $question";

    // Call Gemini API
    $api_key = 'AIzaSyDemo_replace_with_real_key'; // Replace with your Gemini API key
    $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;
    $payload = json_encode(['contents' => [['parts' => [['text' => $prompt]]]]]);

    $ch = curl_init($api_url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 15
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);

    $reply = 'I could not get a response right now. Please try again in a moment.';
    if (!$err && $resp) {
        $data = json_decode($resp, true);
        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? $reply;
    }
    echo json_encode(['reply' => $reply]);
    exit;
}

// Handle POST actions for training requests
$msg = '';
$msg_type = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'request_training') {
        $title = mysqli_real_escape_string($conn, trim($_POST['title']));
        $skills = mysqli_real_escape_string($conn, trim($_POST['skills']));
        $mode = mysqli_real_escape_string($conn, $_POST['mode']);
        $pref_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);
        $pref_time = mysqli_real_escape_string($conn, $_POST['preferred_time']);
        $dur = intval($_POST['duration_hours']);
        
        if (empty($title) || empty($pref_date)) {
            $msg = "Please fill in the class title and date.";
            $msg_type = 'error';
        } else {
            $rate = ($mode === 'offline') ? 1500 : 1000;
            $amount = $rate * $dur;
            
            mysqli_query($conn, "INSERT INTO `udemy_student_training` 
                (user_id, title, skills_required, mode, preferred_date, preferred_time, duration_hours, amount, class_status)
                VALUES ($user_id, '$title', '$skills', '$mode', '$pref_date', '$pref_time', $dur, $amount, 'pending')");
            $inserted_id = mysqli_insert_id($conn);
            
            $skills_arr = array_map('trim', explode(',', $skills));
            $like_parts = [];
            foreach ($skills_arr as $sk) {
                if (empty(trim($sk))) continue;
                $sk = mysqli_real_escape_string($conn, $sk);
                $like_parts[] = "tp.skills LIKE '%$sk%'";
            }
            
            $assigned_trainer_id = null;
            if (!empty($like_parts)) {
                $skill_match = implode(' OR ', $like_parts);
                $trainer_q = mysqli_query($conn, "SELECT tp.user_id, u.name,
                    (SELECT COALESCE(AVG(rating), 5.0) FROM udemy_trainer_feedback WHERE trainer_id=tp.user_id) AS avg_rating,
                    (" . implode('+', array_map(fn($sk) => "(tp.skills LIKE '%" . mysqli_real_escape_string($conn, trim($sk)) . "%')", $skills_arr)) . ") AS skill_score
                    FROM udemy_trainer_profiles tp
                    JOIN udemy_users u ON u.id=tp.user_id
                    WHERE tp.is_verified=1 AND ($skill_match)
                    ORDER BY skill_score DESC, avg_rating DESC
                    LIMIT 1");
                if ($trainer_q && mysqli_num_rows($trainer_q) > 0) {
                    $best_trainer = mysqli_fetch_assoc($trainer_q);
                    $assigned_trainer_id = intval($best_trainer['user_id']);
                }
            }
            
            if (!$assigned_trainer_id) {
                $fallback_q = mysqli_query($conn, "SELECT user_id FROM udemy_trainer_profiles WHERE is_verified=1 LIMIT 1");
                if ($fallback_q && mysqli_num_rows($fallback_q) > 0) {
                    $assigned_trainer_id = intval(mysqli_fetch_assoc($fallback_q)['user_id']);
                }
            }
            
            if ($assigned_trainer_id) {
                $venue_part = "";
                if ($mode === 'offline') {
                    $venues = [
                        "CSE Seminar Hall, Block A, Room 302",
                        "ECE Main Auditorium, Block B, Ground Floor",
                        "Mechanical Workshop, Lab 2, North Campus",
                        "UCER Smart Classroom, Central Library, 1st Floor"
                    ];
                    $venue = mysqli_real_escape_string($conn, $venues[array_rand($venues)]);
                    $venue_part = ", venue_address='$venue'";
                }
                
                mysqli_query($conn, "UPDATE `udemy_student_training` SET 
                    assigned_trainer_id=$assigned_trainer_id, 
                    trainer_assigned_at=NOW(), 
                    class_status='trainer_assigned'
                    $venue_part
                    WHERE id=$inserted_id");
                    
                mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description)
                    VALUES ('student_class_auto_assign', 'udemy_student_training', $inserted_id, 'Auto-assigned trainer ID $assigned_trainer_id to student class \"$title\"')");
            }
            
            $msg = "Training request submitted! Admin has automatically matched you with a trainer. Please complete payment to schedule the session.";
        }
    }

    // ── Handle review submission ────────────────────────────────────────────
    if ($_POST['action'] === 'submit_review') {
        $instr_id   = intval($_POST['instructor_id'] ?? 0);
        $instr_type = in_array($_POST['instructor_type'] ?? '', ['trainer','course_instructor']) ? $_POST['instructor_type'] : 'course_instructor';
        $rating     = max(1, min(5, intval($_POST['rating'] ?? 5)));
        $comment    = mysqli_real_escape_string($conn, trim($_POST['comment'] ?? ''));

        if ($instr_id > 0 && !empty($comment)) {
            $exist_q = mysqli_query($conn, "SELECT id FROM udemy_student_reviews WHERE student_id=$user_id AND instructor_id=$instr_id AND instructor_type='$instr_type'");
            if ($exist_q && mysqli_num_rows($exist_q) > 0) {
                $rid = mysqli_fetch_assoc($exist_q)['id'];
                mysqli_query($conn, "UPDATE udemy_student_reviews SET rating=$rating, comment='$comment', created_at=NOW() WHERE id=$rid");
                $msg = 'Your review has been updated!';
            } else {
                mysqli_query($conn, "INSERT INTO udemy_student_reviews (student_id, instructor_id, instructor_type, rating, comment) VALUES ($user_id, $instr_id, '$instr_type', $rating, '$comment')");
                $msg = 'Review submitted! Thank you.';
            }
            if ($instr_type === 'trainer') {
                $st_q = mysqli_query($conn, "SELECT id FROM udemy_student_training WHERE user_id=$user_id AND assigned_trainer_id=$instr_id LIMIT 1");
                if ($st_q && mysqli_num_rows($st_q) > 0) {
                    $st_id = intval(mysqli_fetch_assoc($st_q)['id']);
                    $fb_q  = mysqli_query($conn, "SELECT id FROM udemy_trainer_feedback WHERE opportunity_id=$st_id AND trainer_id=$instr_id");
                    if ($fb_q && mysqli_num_rows($fb_q) > 0) {
                        $fid = mysqli_fetch_assoc($fb_q)['id'];
                        mysqli_query($conn, "UPDATE udemy_trainer_feedback SET rating=$rating, comment='$comment' WHERE id=$fid");
                    } else {
                        mysqli_query($conn, "INSERT INTO udemy_trainer_feedback (opportunity_id, trainer_id, rating, comment, source) VALUES ($st_id, $instr_id, $rating, '$comment', 'student')");
                    }
                }
            }
        } else {
            $msg = 'Please fill in all fields.'; $msg_type = 'error';
        }
    }
}

// ── Auto-issue video certificates for enrolled/purchased courses ───────────
$enrolled_ids_q = mysqli_query($conn, "SELECT e.course_id, c.title, c.instructor_name FROM udemy_enrollments e JOIN udemy_courses c ON c.id=e.course_id WHERE e.user_id=$user_id");
if ($enrolled_ids_q) {
    while ($ec = mysqli_fetch_assoc($enrolled_ids_q)) {
        $cid   = intval($ec['course_id']);
        $cname = mysqli_real_escape_string($conn, $ec['title']);
        $chk = mysqli_query($conn, "SELECT id FROM udemy_certificates WHERE user_id=$user_id AND ref_id=$cid AND cert_type='video'");
        if ($chk && mysqli_num_rows($chk) === 0) {
            mysqli_query($conn, "INSERT INTO udemy_certificates (user_id, course_name, cert_type, ref_id, grade, issued_at) VALUES ($user_id, '$cname', 'video', $cid, 'Pass', NOW())");
        }
    }
}

// Auto-issue online-training certs for completed sessions
$comp_st_q = mysqli_query($conn, "SELECT st.id, st.title FROM udemy_student_training st WHERE st.user_id=$user_id AND st.class_status='completed'");
if ($comp_st_q) {
    while ($st = mysqli_fetch_assoc($comp_st_q)) {
        $stid   = intval($st['id']);
        $stname = mysqli_real_escape_string($conn, $st['title']);
        $chk2   = mysqli_query($conn, "SELECT id FROM udemy_certificates WHERE user_id=$user_id AND ref_id=$stid AND cert_type='online_training'");
        if ($chk2 && mysqli_num_rows($chk2) === 0) {
            mysqli_query($conn, "INSERT INTO udemy_certificates (user_id, course_name, cert_type, ref_id, grade, issued_at) VALUES ($user_id, '$stname', 'online_training', $stid, 'Pass', NOW())");
        }
    }
}

// Fetch dashboard numbers
$active_courses_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM udemy_enrollments WHERE user_id=$user_id"))['c'] ?? 0;
$upcoming_sessions_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM udemy_student_training WHERE user_id=$user_id AND class_status='scheduled'"))['c'] ?? 0;
$certs_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM udemy_certificates WHERE user_id=$user_id"))['c'] ?? 0;

// Fetch enrolled courses
$enrolled_courses = [];
$ec_q = mysqli_query($conn, "SELECT e.*, c.title, c.subtitle, c.image, u.name AS instructor_name 
    FROM udemy_enrollments e 
    JOIN udemy_courses c ON c.id=e.course_id 
    LEFT JOIN udemy_users u ON u.id=c.instructor_id 
    WHERE e.user_id=$user_id");
if ($ec_q) while($r = mysqli_fetch_assoc($ec_q)) $enrolled_courses[] = $r;

// Fetch scheduled training classes
$scheduled_trainings = [];
$st_q = mysqli_query($conn, "SELECT st.*, u.name AS trainer_name 
    FROM udemy_student_training st 
    LEFT JOIN udemy_users u ON u.id=st.assigned_trainer_id 
    WHERE st.user_id=$user_id AND st.class_status='scheduled'
    ORDER BY st.preferred_date ASC");
if ($st_q) while($r = mysqli_fetch_assoc($st_q)) $scheduled_trainings[] = $r;

// Fetch all courses for catalog
$catalog_courses = [];
$cat_q = mysqli_query($conn, "SELECT c.*, cat.name AS category_name,
    (SELECT COUNT(*) FROM udemy_enrollments WHERE user_id=$user_id AND course_id=c.id) AS has_access
    FROM udemy_courses c
    LEFT JOIN udemy_categories cat ON cat.id=c.category_id
    WHERE c.status='approved'
    ORDER BY c.created_at DESC");
if ($cat_q) while($r = mysqli_fetch_assoc($cat_q)) $catalog_courses[] = $r;

// Fetch all requested classes
$all_requested_classes = [];
$arc_q = mysqli_query($conn, "SELECT st.*, u.name AS trainer_name 
    FROM udemy_student_training st 
    LEFT JOIN udemy_users u ON u.id=st.assigned_trainer_id 
    WHERE st.user_id=$user_id 
    ORDER BY st.created_at DESC");
if ($arc_q) while($r = mysqli_fetch_assoc($arc_q)) $all_requested_classes[] = $r;

// Fetch completed quizzes
$completed_submissions = [];
$sub_q = mysqli_query($conn, "SELECT s.*, a.title AS assessment_title 
    FROM udemy_student_submissions s 
    JOIN udemy_assessments a ON s.assessment_id=a.id 
    WHERE s.student_name='" . mysqli_real_escape_string($conn, $user_name) . "'");
if ($sub_q) while($r = mysqli_fetch_assoc($sub_q)) $completed_submissions[] = $r;

// Fetch certifications
$my_certs = [];
$cert_q = mysqli_query($conn, "SELECT * FROM udemy_certificates WHERE user_id=$user_id ORDER BY issued_at DESC");
if ($cert_q) while($r = mysqli_fetch_assoc($cert_q)) $my_certs[] = $r;

// ── Fetch instructors for feedback tab ────────────────────────────────────
$my_feedback_instructors = [];
$fi_q1 = mysqli_query($conn, "SELECT DISTINCT c.instructor_id, c.instructor_name, c.title AS context_title,
    'course_instructor' AS instructor_type
    FROM udemy_enrollments e JOIN udemy_courses c ON c.id=e.course_id
    WHERE e.user_id=$user_id AND c.instructor_id IS NOT NULL AND c.instructor_id > 0");
if ($fi_q1) while ($r = mysqli_fetch_assoc($fi_q1)) {
    $r['designation'] = 'Course Instructor'; $r['skills'] = ''; $r['bio'] = ''; $r['experience_years'] = 0; $r['avg_rating'] = null; $r['review_count'] = 0;
    $my_feedback_instructors[$r['instructor_id'] . '_course_instructor'] = $r;
}
$fi_q2 = mysqli_query($conn, "SELECT DISTINCT u.id AS instructor_id, u.name AS instructor_name,
    tp.designation, tp.skills, tp.bio, tp.experience_years,
    'trainer' AS instructor_type,
    (SELECT AVG(rating) FROM udemy_trainer_feedback WHERE trainer_id=u.id) AS avg_rating,
    (SELECT COUNT(*) FROM udemy_trainer_feedback WHERE trainer_id=u.id) AS review_count,
    st.title AS context_title
    FROM udemy_student_training st
    JOIN udemy_users u ON u.id=st.assigned_trainer_id
    LEFT JOIN udemy_trainer_profiles tp ON tp.user_id=u.id
    WHERE st.user_id=$user_id AND st.assigned_trainer_id IS NOT NULL");
if ($fi_q2) while ($r = mysqli_fetch_assoc($fi_q2)) {
    $my_feedback_instructors[$r['instructor_id'] . '_trainer'] = $r;
}
$my_reviews = [];
$rv_q = mysqli_query($conn, "SELECT * FROM udemy_student_reviews WHERE student_id=$user_id");
if ($rv_q) while ($r = mysqli_fetch_assoc($rv_q)) {
    $my_reviews[$r['instructor_id'] . '_' . $r['instructor_type']] = $r;
}

// Fetch notifications
$notifications = [];
$notif_q = mysqli_query($conn, "SELECT st.title, u.name AS trainer_name 
    FROM udemy_student_training st 
    JOIN udemy_users u ON u.id=st.assigned_trainer_id 
    WHERE st.user_id=$user_id AND st.class_status='trainer_assigned' 
    ORDER BY st.trainer_assigned_at DESC");
if ($notif_q) while($r = mysqli_fetch_assoc($notif_q)) $notifications[] = "Trainer " . $r['trainer_name'] . " has been assigned to your class '" . $r['title'] . "'. Please complete payment.";

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

$tabs = [
    'dashboard' => ['icon' => 'layout-dashboard', 'title' => 'Dashboard', 'desc' => 'Overview & upcoming sessions'],
    'enrollment' => ['icon' => 'book-open', 'title' => 'Course Enrollment', 'desc' => 'Browse and enroll'],
    'training' => ['icon' => 'video', 'title' => 'Attend Training', 'desc' => 'Physical, Live, or On-Demand'],
    'learning' => ['icon' => 'brain-circuit', 'title' => 'Learning Activities', 'desc' => 'Notes, AI assist & discussions'],
    'certification' => ['icon' => 'award', 'title' => 'Certification', 'desc' => 'Download QR certificates'],
    'feedback' => ['icon' => 'star', 'title' => 'Feedback & Rating', 'desc' => 'Rate trainers & courses']
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | Skill Verse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;800&family=Montserrat:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&family=Great+Vibes&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-panel {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .hero-bg {
            background: radial-gradient(circle at top right, rgba(6,182,212,0.1) 0%, transparent 40%),
                        radial-gradient(circle at bottom left, rgba(139,92,246,0.1) 0%, transparent 40%),
                        #0b0f19;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

        /* Custom Styles for Printable Certificate Template */
        .cert-font-title { font-family: 'Cinzel', serif; }
        .cert-font-body { font-family: 'Montserrat', sans-serif; }
        .cert-font-script { font-family: 'Great Vibes', cursive; }

        @media print {
            body * { visibility: hidden; }
            #printable-certificate-container, #printable-certificate-container * { visibility: visible; }
            #printable-certificate-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
                background: #ffffff !important;
                color: #111827 !important;
            }
            @page {
                size: landscape;
                margin: 0;
            }
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-200 min-h-screen flex hero-bg overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-72 glass-panel border-r border-slate-800/80 flex flex-col h-screen shrink-0 z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-800/80 shrink-0">
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white hover:opacity-80 transition">
                <span class="w-8 h-8 bg-gradient-to-tr from-cyan-600 to-blue-600 rounded-lg flex items-center justify-center font-bold text-sm shadow-lg shadow-cyan-500/20">SV</span>
                <span>Skill Verse</span>
            </a>
            <span class="ml-2 px-2 py-0.5 rounded-full bg-cyan-500/10 text-cyan-400 text-[10px] font-bold uppercase tracking-wider border border-cyan-500/20">Student</span>
        </div>

        <div class="p-6 border-b border-slate-800/80 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-600 to-blue-600 p-0.5">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_name); ?>&background=0f172a&color=fff" class="w-full h-full rounded-full border-2 border-slate-900 object-cover">
                </div>
                <div>
                    <h3 class="font-bold text-sm text-white truncate max-w-[140px]"><?php echo htmlspecialchars($user_name); ?></h3>
                    <p class="text-xs text-slate-500 truncate max-w-[140px]"><?php echo htmlspecialchars($user_email); ?></p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex justify-between text-xs mb-1.5 font-medium">
                    <span class="text-slate-400">Avg Completion</span>
                    <span class="text-cyan-400">42%</span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-1.5">
                    <div class="bg-gradient-to-r from-cyan-500 to-blue-500 h-1.5 rounded-full w-[42%]"></div>
                </div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <div class="px-3 mb-2">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Student Workflow</p>
            </div>
            
            <?php foreach ($tabs as $key => $data): ?>
                <a href="?tab=<?php echo $key; ?>" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group <?php echo $tab === $key ? 'bg-cyan-600/10 text-cyan-400' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200'; ?>">
                    <i data-lucide="<?php echo $data['icon']; ?>" class="w-5 h-5 <?php echo $tab === $key ? 'text-cyan-400' : 'text-slate-500 group-hover:text-slate-300'; ?>"></i>
                    <div class="flex-1">
                        <div class="text-sm font-semibold"><?php echo $data['title']; ?></div>
                    </div>
                    <?php if ($tab === $key): ?>
                        <div class="w-1.5 h-1.5 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.8)]"></div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        
        <div class="p-4 border-t border-slate-800/80 shrink-0">
            <a href="udemy_auth.php?action=logout" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition">
                <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="h-20 glass-panel border-b border-slate-800/80 flex items-center justify-between px-8 shrink-0 z-10">
            <div>
                <h1 class="text-xl font-bold text-white"><?php echo $tabs[$tab]['title']; ?></h1>
                <p class="text-xs text-slate-400 mt-0.5"><?php echo $tabs[$tab]['desc']; ?></p>
            </div>
            <div class="flex items-center gap-4 relative">
                <button onclick="document.getElementById('notifDropdown').classList.toggle('hidden')" class="w-10 h-10 rounded-full bg-slate-800/80 hover:bg-slate-700 border border-slate-700/50 flex items-center justify-center text-slate-400 hover:text-white transition relative">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    <?php if(!empty($notifications)): ?>
                        <span class="absolute top-2 right-2.5 w-2 h-2 bg-pink-500 rounded-full shadow-[0_0_8px_rgba(236,72,153,0.8)]"></span>
                    <?php endif; ?>
                </button>
                
                <div id="notifDropdown" class="hidden absolute top-12 right-0 w-80 bg-slate-800 border border-slate-700 rounded-xl shadow-2xl z-50 overflow-hidden">
                    <div class="p-3 border-b border-slate-700 bg-slate-900/50 flex justify-between items-center">
                        <span class="text-sm font-bold text-white">Notifications</span>
                        <span class="text-[10px] font-bold bg-cyan-500/20 text-cyan-400 px-2 py-0.5 rounded-full"><?= count($notifications) ?> New</span>
                    </div>
                    <div class="max-h-64 overflow-y-auto">
                        <?php if (empty($notifications)): ?>
                            <div class="p-4 text-center text-xs text-slate-400">No new notifications</div>
                        <?php else: foreach ($notifications as $n): ?>
                            <div class="p-4 border-b border-slate-700/50 hover:bg-slate-700/30 transition cursor-pointer">
                                <p class="text-xs text-slate-300"><?= htmlspecialchars($n) ?></p>
                                <a href="?tab=training" class="text-[10px] text-cyan-400 mt-2 inline-block font-semibold hover:underline">Complete Payment &rarr;</a>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Tab Content -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-6xl mx-auto">
                
                <?php if ($tab === 'dashboard'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-cyan-500">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-400">Active Courses</h3>
                                <div class="w-8 h-8 rounded-full bg-cyan-500/10 flex items-center justify-center text-cyan-400"><i data-lucide="book-open" class="w-4 h-4"></i></div>
                            </div>
                            <p class="text-3xl font-bold text-white mt-4"><?=$active_courses_count?></p>
                        </div>
                        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-amber-500">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-400">Upcoming Sessions</h3>
                                <div class="w-8 h-8 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400"><i data-lucide="calendar" class="w-4 h-4"></i></div>
                            </div>
                            <p class="text-3xl font-bold text-white mt-4"><?=$upcoming_sessions_count?></p>
                        </div>
                        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-emerald-500">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-400">Certificates Earned</h3>
                                <div class="w-8 h-8 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400"><i data-lucide="award" class="w-4 h-4"></i></div>
                            </div>
                            <p class="text-3xl font-bold text-white mt-4"><?=$certs_count?></p>
                        </div>
                    </div>

                    <h2 class="text-lg font-bold text-white mb-4">Continue Learning</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <?php if (empty($enrolled_courses)): ?>
                            <div class="glass-panel p-6 rounded-2xl border border-slate-700/50 flex flex-col items-center justify-center text-center text-slate-400">
                                <i data-lucide="book" class="w-10 h-10 mb-2 text-slate-500"></i>
                                <p>You have not enrolled in any video courses yet.</p>
                                <a href="?tab=enrollment" class="mt-3 px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-lg text-xs transition">Browse Courses</a>
                            </div>
                        <?php else: foreach ($enrolled_courses as $ec): ?>
                        <div class="glass-panel rounded-2xl overflow-hidden border border-slate-700/50 flex flex-col md:flex-row">
                            <div class="w-full md:w-48 h-32 md:h-auto bg-slate-800 relative">
                                <img src="<?=$ec['image'] ? htmlspecialchars($ec['image']) : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&q=80'?>" class="w-full h-full object-cover opacity-60">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <a href="udemy_player.php?course_id=<?=$ec['course_id']?>" class="w-12 h-12 bg-cyan-600/90 hover:bg-cyan-500 text-white rounded-full flex items-center justify-center backdrop-blur-md transition shadow-[0_0_15px_rgba(8,145,178,0.5)]">
                                        <i data-lucide="play" class="w-5 h-5 ml-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-white line-clamp-2"><?=htmlspecialchars($ec['title'])?></h3>
                                    <p class="text-xs text-slate-400 mt-1">Instructor: <?=htmlspecialchars($ec['instructor_name'] ?? 'Dr. Jenkins')?></p>
                                </div>
                                <div class="mt-4">
                                    <div class="flex justify-between text-[10px] mb-1 font-medium">
                                        <span class="text-slate-400">100% Video Access</span>
                                        <span class="text-cyan-400">Unlimited Watchtime</span>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-1.5">
                                        <div class="bg-cyan-500 h-1.5 rounded-full w-[100%]"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; endif; ?>
                        
                        <?php if (empty($scheduled_trainings)): ?>
                            <div class="glass-panel p-5 rounded-2xl border border-slate-700/50 flex flex-col items-center justify-center text-center text-slate-400">
                                <i data-lucide="calendar" class="w-10 h-10 mb-2 text-slate-500"></i>
                                <p>No scheduled custom training sessions.</p>
                                <a href="?tab=training" class="mt-3 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-lg text-xs transition border border-slate-700">Book Training</a>
                            </div>
                        <?php else: foreach ($scheduled_trainings as $st): 
                            $date_parts = explode('-', $st['preferred_date']);
                            $month = isset($date_parts[1]) ? date('M', mktime(0, 0, 0, $date_parts[1], 10)) : 'OCT';
                            $day = $date_parts[2] ?? '01';
                        ?>
                        <div class="glass-panel p-5 rounded-2xl border border-slate-700/50">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="px-2 py-1 text-[10px] font-bold rounded uppercase tracking-wider border <?= $st['mode']==='online'?'bg-red-500/10 text-red-400 border-red-500/20':'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'?>">
                                        <?=ucfirst($st['mode'])?> Class
                                    </span>
                                    <h3 class="font-bold text-white mt-2 text-lg"><?=htmlspecialchars($st['title'])?></h3>
                                    <p class="text-xs text-slate-400 mt-1">Trainer: <?=htmlspecialchars($st['trainer_name'])?></p>
                                </div>
                                <div class="bg-slate-800 p-2 rounded-lg text-center min-w-[60px]">
                                    <div class="text-[10px] text-slate-400 font-semibold uppercase"><?=$month?></div>
                                    <div class="text-xl font-bold text-white"><?=$day?></div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 text-xs text-slate-400 mb-4">
                                <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5"></i> <?=date('h:i A', strtotime($st['preferred_time']))?> (<?=$st['duration_hours']?> Hours)</span>
                                <?php if ($st['mode'] === 'online'): ?>
                                    <span class="flex items-center gap-1.5 text-cyan-400"><i data-lucide="video" class="w-3.5 h-3.5"></i> Zoom Meet ID: <strong><?=$st['zoom_meeting_id']?></strong></span>
                                <?php else: ?>
                                    <span class="flex items-center gap-1.5 text-emerald-400"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Venue Address: <strong><?=htmlspecialchars($st['venue_address'])?></strong></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($st['mode'] === 'online' && !empty($st['zoom_link'])): ?>
                                <a href="<?=$st['zoom_link']?>" target="_blank" class="w-full block text-center py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-semibold rounded-lg transition">Join Zoom Meeting</a>
                            <?php else: ?>
                                <button class="w-full py-2 bg-slate-800 text-white text-sm font-semibold rounded-lg border border-slate-700 cursor-default" disabled>Ready to Attend</button>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                
                <?php elseif ($tab === 'enrollment'): ?>
                    <div class="mb-6 flex justify-between items-center">
                        <div class="relative w-64">
                            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-2.5 text-slate-500"></i>
                            <input type="text" id="course_catalog_search" placeholder="Browse courses..." onkeyup="filterCatalog()" class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 pl-9 pr-4 text-sm text-white focus:border-cyan-500 outline-none">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="catalog_grid">
                        <?php if (empty($catalog_courses)): ?>
                            <div class="glass-panel p-8 text-center text-slate-500 col-span-full">
                                No courses available right now.
                            </div>
                        <?php else: foreach ($catalog_courses as $c): ?>
                        <div class="glass-panel rounded-2xl overflow-hidden border border-slate-700/50 hover:border-cyan-500/50 transition duration-300 group catalog-card">
                            <img src="<?=$c['image'] ? htmlspecialchars($c['image']) : 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400&q=80'?>" class="w-full h-40 object-cover opacity-80 group-hover:opacity-100 transition duration-300">
                            <div class="p-5">
                                <div class="flex gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-cyan-500/10 text-cyan-400 text-[9px] font-bold uppercase rounded border border-cyan-500/20"><?=htmlspecialchars($c['category_name'] ?? 'CS')?></span>
                                </div>
                                <h3 class="font-bold text-white mb-1 line-clamp-1 catalog-title"><?=htmlspecialchars($c['title'])?></h3>
                                <p class="text-xs text-slate-400 mb-3 line-clamp-2"><?=htmlspecialchars($c['subtitle'])?></p>
                                <div class="flex items-center justify-between border-t border-slate-800 pt-3">
                                    <span class="text-sm font-bold text-white">₹<?=number_format($c['price'], 2)?></span>
                                    <?php if ($c['has_access'] > 0): ?>
                                        <a href="udemy_player.php?course_id=<?=$c['id']?>" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-lg transition">Watch Now</a>
                                    <?php else: ?>
                                        <a href="udemy_student_payment.php?type=video_access&ref_id=<?=$c['id']?>&amount=<?=$c['price']?>&item=<?=urlencode($c['title'] . ' Video Access')?>" class="px-4 py-1.5 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold rounded-lg transition shadow-lg shadow-cyan-500/20">Buy Video Access</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>

                <?php elseif ($tab === 'training'): ?>
                    <?php if ($msg): ?>
                        <div class="mb-4 p-4 rounded-lg <?= $msg_type === 'success' ? 'bg-emerald-500/20 border border-emerald-500/50 text-emerald-400' : 'bg-red-500/20 border border-red-500/50 text-red-400' ?>">
                            <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-1 glass-panel p-6 rounded-2xl border border-slate-700/50 h-fit">
                            <h3 class="text-lg font-bold text-white mb-4">Request Custom Training</h3>
                            <form method="POST" action="?tab=training" class="space-y-4">
                                <input type="hidden" name="action" value="request_training">
                                <div>
                                    <label class="block text-xs text-slate-400 mb-1">Class Topic / Title</label>
                                    <input type="text" name="title" required placeholder="e.g. Advanced React Patterns" class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 px-3 text-sm text-white focus:border-cyan-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-400 mb-1">Skills Expected (comma separated)</label>
                                    <input type="text" name="skills" placeholder="React, Node, Typescript" class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 px-3 text-sm text-white focus:border-cyan-500 outline-none">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-slate-400 mb-1">Mode</label>
                                        <select name="mode" class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 px-3 text-sm text-white focus:border-cyan-500 outline-none">
                                            <option value="online">Online (Zoom)</option>
                                            <option value="offline">Offline (In-Person)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-slate-400 mb-1">Duration</label>
                                        <select name="duration_hours" class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 px-3 text-sm text-white focus:border-cyan-500 outline-none">
                                            <option value="1">1 Hour (₹1000)</option>
                                            <option value="2" selected>2 Hours (₹2000)</option>
                                            <option value="4">4 Hours (₹4000)</option>
                                            <option value="8">Full Day (8 hrs)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-slate-400 mb-1">Date</label>
                                        <input type="date" name="preferred_date" required min="<?=date('Y-m-d')?>" class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 px-3 text-sm text-white focus:border-cyan-500 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-slate-400 mb-1">Time</label>
                                        <input type="time" name="preferred_time" required class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 px-3 text-sm text-white focus:border-cyan-500 outline-none">
                                    </div>
                                </div>
                                <button type="submit" class="w-full mt-2 py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-sm font-bold rounded-lg transition shadow-lg shadow-cyan-500/20">Submit Request</button>
                            </form>
                        </div>
                        
                        <div class="lg:col-span-2 space-y-4">
                            <h3 class="text-lg font-bold text-white mb-2">My Training Requests</h3>
                            <?php if(empty($all_requested_classes)): ?>
                                <div class="glass-panel p-8 text-center text-slate-500 rounded-2xl">
                                    You have not requested any training sessions yet.
                                </div>
                            <?php else: foreach($all_requested_classes as $rc): ?>
                                <div class="glass-panel p-5 rounded-2xl border border-slate-700/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 text-[9px] font-bold rounded uppercase tracking-wider <?= $rc['mode']==='online'?'bg-red-500/10 text-red-400 border border-red-500/20':'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'?>">
                                                <?=ucfirst($rc['mode'])?>
                                            </span>
                                            <span class="text-xs text-slate-400"><?=date('M d, Y', strtotime($rc['preferred_date']))?> at <?=date('h:i A', strtotime($rc['preferred_time']))?></span>
                                        </div>
                                        <h4 class="font-bold text-white text-md"><?=htmlspecialchars($rc['title'])?></h4>
                                        <p class="text-xs text-slate-400 mt-0.5">Trainer: <?= $rc['trainer_name'] ? htmlspecialchars($rc['trainer_name']) : 'Assigning...' ?></p>
                                        
                                        <?php if ($rc['class_status'] === 'scheduled'): ?>
                                            <div class="mt-2 text-xs flex gap-3">
                                                <?php if($rc['mode'] === 'online'): ?>
                                                    <span class="text-cyan-400"><i data-lucide="video" class="w-3 h-3 inline"></i> Zoom ID: <strong><?=$rc['zoom_meeting_id']?></strong></span>
                                                <?php else: ?>
                                                    <span class="text-emerald-400"><i data-lucide="map-pin" class="w-3 h-3 inline"></i> Venue: <strong><?=htmlspecialchars($rc['venue_address'])?></strong></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="flex flex-col items-end gap-2">
                                        <?php if ($rc['class_status'] === 'pending'): ?>
                                            <span class="px-3 py-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-lg text-xs font-semibold flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5"></i> Pending Assignment</span>
                                        <?php elseif ($rc['class_status'] === 'trainer_assigned'): ?>
                                            <a href="udemy_student_payment.php?type=training&ref_id=<?=$rc['id']?>&amount=<?=$rc['amount']?>&item=<?=urlencode($rc['title'] . ' Training Session')?>" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold rounded-lg transition shadow-lg shadow-cyan-500/20 flex items-center gap-1">Pay ₹<?=$rc['amount']?> to Confirm</a>
                                        <?php elseif ($rc['class_status'] === 'scheduled'): ?>
                                            <?php if ($rc['mode'] === 'online' && !empty($rc['zoom_link'])): ?>
                                                <a href="<?=$rc['zoom_link']?>" target="_blank" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-xs font-bold rounded-lg transition shadow-lg shadow-red-500/20 flex items-center gap-1"><i data-lucide="video" class="w-3.5 h-3.5"></i> Join Zoom</a>
                                            <?php else: ?>
                                                <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg text-xs font-semibold flex items-center gap-1"><i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Scheduled</span>
                                            <?php endif; ?>
                                        <?php elseif ($rc['class_status'] === 'completed'): ?>
                                            <span class="px-3 py-1 bg-slate-800 text-slate-400 border border-slate-700 rounded-lg text-xs font-semibold flex items-center gap-1">Completed</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                <?php elseif ($tab === 'learning'): ?>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 space-y-6">
                            <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                                <h3 class="text-lg font-bold text-white mb-4">My Notes</h3>
                                <textarea class="w-full bg-slate-900 border border-slate-700 rounded-xl p-4 text-sm text-slate-200 focus:outline-none focus:border-cyan-500 resize-none h-32" placeholder="Jot down important concepts..."></textarea>
                                <div class="mt-3 flex justify-end">
                                    <button class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition">Save Note</button>
                                </div>
                                
                                <h3 class="text-lg font-bold text-white mt-6 mb-4">Bookmarked Lessons</h3>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between bg-slate-900 p-3 rounded-xl border border-slate-800">
                                        <div class="flex items-center gap-3">
                                            <i data-lucide="bookmark" class="w-4 h-4 text-cyan-400"></i>
                                            <span class="text-sm text-slate-300">Understanding Closures in JS</span>
                                        </div>
                                        <button class="text-xs text-slate-500 hover:text-red-400 transition">Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="glass-panel p-5 rounded-2xl border border-indigo-500/30 bg-gradient-to-b from-indigo-900/20 to-transparent flex flex-col" style="min-height:520px">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                                    <i data-lucide="bot" class="w-5 h-5 text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white">AI Learning Assistant</h3>
                                    <p class="text-[10px] text-indigo-300">Powered by Gemini · Ask anything about your courses</p>
                                </div>
                                <span id="ai-status" class="ml-auto px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Online</span>
                            </div>

                            <div id="ai-chat-box" class="flex-1 bg-slate-900/50 rounded-xl p-4 border border-slate-800 mb-3 overflow-y-auto space-y-3" style="height:340px">
                                <div class="flex items-start gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <i data-lucide="bot" class="w-3.5 h-3.5 text-white"></i>
                                    </div>
                                    <div class="bg-slate-800 rounded-2xl rounded-tl-none px-4 py-2.5 max-w-[85%]">
                                        <p class="text-xs text-slate-200 leading-relaxed">Hi <?= htmlspecialchars(explode(' ', $user_name)[0]) ?>! 👋 I'm your AI learning assistant. Ask me to <strong>explain a concept</strong>, <strong>summarize a topic</strong>, <strong>generate quiz questions</strong>, or anything related to your courses!</p>
                                    </div>
                                </div>
                                <?php $quick_chips = ['What is React useEffect?', 'Explain TCP/IP model', 'Tips for UI/UX design', 'Python vs JavaScript']; ?>
                                <div class="flex flex-wrap gap-2 pl-9">
                                    <?php foreach ($quick_chips as $chip): ?>
                                    <button onclick="sendAIMessage('<?= htmlspecialchars($chip) ?>')" class="px-2.5 py-1 bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-300 text-[10px] rounded-full border border-indigo-500/20 transition cursor-pointer">
                                        <?= htmlspecialchars($chip) ?>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <input id="ai-input" type="text" placeholder="Ask a question about your courses..."
                                    class="flex-1 bg-slate-900 border border-slate-700 rounded-xl py-2.5 px-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition"
                                    onkeydown="if(event.key==='Enter')sendAIMessage()">
                                <button onclick="sendAIMessage()" id="ai-send-btn"
                                    class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 hover:opacity-90 text-white rounded-xl flex items-center justify-center transition shrink-0 shadow-lg shadow-indigo-500/20">
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <style>
                        .ai-bubble-user { background: linear-gradient(135deg, rgba(99,102,241,.3), rgba(139,92,246,.2)); border: 1px solid rgba(99,102,241,.2); }
                        @keyframes aiPulse { 0%,100%{opacity:.4} 50%{opacity:1} }
                        .ai-typing span { display:inline-block; animation:aiPulse 1.2s ease infinite; }
                        .ai-typing span:nth-child(2){animation-delay:.2s}
                        .ai-typing span:nth-child(3){animation-delay:.4s}
                    </style>

              
                <?php elseif ($tab === 'certification'): ?>
                    <!-- 8️⃣ CERTIFICATION TAB & Dynamic Certificate Template -->
                    <div class="mb-6 flex justify-between items-end">
                        <div>
                            <h2 class="text-xl font-bold text-white">My Verified Certificates</h2>
                            <p class="text-sm text-slate-400 mt-1">
                                Complete your courses or live training to auto-generate official credentials with dynamic QR validation.
                            </p>
                        </div>
                    </div>

                    <?php if (empty($my_certs)): ?>
                    <div class="glass-panel p-16 text-center border border-slate-700/50 rounded-2xl">
                        <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-slate-800 flex items-center justify-center">
                            <i data-lucide="award" class="w-10 h-10 text-slate-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">No Certificates Issued Yet</h3>
                        <p class="text-slate-400 text-sm max-w-md mx-auto">Enroll in a course or request a completed training session to unlock your official verified certificate.</p>
                        <div class="flex items-center justify-center gap-4 mt-6">
                            <a href="?tab=enrollment" class="px-5 py-2.5 bg-cyan-600/20 hover:bg-cyan-600/30 text-cyan-400 font-bold rounded-xl text-sm transition border border-cyan-500/30">Browse Video Courses</a>
                            <a href="?tab=training" class="px-5 py-2.5 bg-blue-600/20 hover:bg-blue-600/30 text-blue-400 font-bold rounded-xl text-sm transition border border-blue-500/30">Book Live Training</a>
                        </div>
                    </div>
                    <?php else: ?>

                    <!-- Certificate List & Dynamic Previews -->
                    <div class="grid grid-cols-1 gap-8 mb-12">
                        <?php foreach ($my_certs as $cert): 
                            $cert_id_str = "UCER-" . date('Y', strtotime($cert['issued_at'])) . "-" . (($cert['cert_type'] ?? 'video') === 'video' ? 'VC' : 'OT') . sprintf('%04d', $cert['id']);
                            $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($cert_id_str);
                        ?>
                        <div class="glass-panel rounded-2xl p-6 border border-slate-700/60 shadow-2xl relative overflow-hidden">
                            <!-- Action Header -->
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 border-b border-slate-800 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                                        <i data-lucide="award" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white"><?= htmlspecialchars($cert['course_name']) ?></h3>
                                        <p class="text-xs text-slate-400">
                                            Issued: <span class="text-cyan-400"><?= date('F d, Y', strtotime($cert['issued_at'])) ?></span> &middot; 
                                            Type: <span class="text-amber-400 font-semibold"><?= strtoupper($cert['cert_type'] ?? 'video') ?></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="printCert(<?= $cert['id'] ?>)" class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-bold rounded-xl text-xs transition shadow-lg shadow-cyan-500/20 flex items-center gap-2">
                                        <i data-lucide="printer" class="w-4 h-4"></i> Download / Print PDF
                                    </button>
                                </div>
                            </div>

                            <!-- Certificate Card Screen Visual Preview -->
                            <div class="w-full bg-white text-slate-900 rounded-xl p-8 shadow-inner border-4 border-amber-600/30 relative overflow-hidden text-center cert-font-body">
                                <!-- Decorative Corners -->
                                <div class="absolute top-3 left-3 w-8 h-8 border-t-2 border-l-2 border-amber-600"></div>
                                <div class="absolute top-3 right-3 w-8 h-8 border-t-2 border-r-2 border-amber-600"></div>
                                <div class="absolute bottom-3 left-3 w-8 h-8 border-b-2 border-l-2 border-amber-600"></div>
                                <div class="absolute bottom-3 right-3 w-8 h-8 border-b-2 border-r-2 border-amber-600"></div>

                                <!-- Brand Logo Header -->
                                <div class="mb-4">
                                    <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-900 text-amber-400 font-bold text-lg rounded-xl mb-2 shadow-md">SV</div>
                                    <h4 class="cert-font-title text-2xl font-bold tracking-widest text-slate-900 uppercase">Skill Verse Academy</h4>
                                    <p class="text-[10px] tracking-widest uppercase font-semibold text-amber-700">Center for Excellence & Online Education</p>
                                </div>

                                <div class="my-4">
                                    <h5 class="cert-font-title text-xl font-bold text-amber-800 uppercase tracking-wide">Certificate of Completion</h5>
                                    <p class="text-xs text-slate-500 italic mt-1">This is to proudly certify that</p>
                                </div>

                                <!-- Student Name from DB -->
                                <div class="my-3">
                                    <div class="text-3xl font-extrabold text-slate-900 border-b-2 border-slate-300 inline-block px-8 py-1 tracking-wide">
                                        <?= htmlspecialchars($user_name) ?>
                                    </div>
                                </div>

                                <p class="text-xs text-slate-600 max-w-lg mx-auto leading-relaxed mt-2">
                                    has successfully satisfied all practical standards and completed the course requirements for:
                                </p>

                                <!-- Course Name from DB -->
                                <div class="my-3">
                                    <h6 class="text-xl font-bold text-cyan-800 tracking-tight"><?= htmlspecialchars($cert['course_name']) ?></h6>
                                </div>

                                <!-- Footer Metadata & Signature -->
                                <div class="mt-8 pt-4 border-t border-slate-200 grid grid-cols-3 items-end text-left">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase text-slate-400">Date Issued</p>
                                        <p class="text-xs font-bold text-slate-800"><?= date('M d, Y', strtotime($cert['issued_at'])) ?></p>
                                        <p class="text-[10px] font-bold uppercase text-slate-400 mt-2">Grade Achieved</p>
                                        <p class="text-xs font-bold text-emerald-600"><?= htmlspecialchars($cert['grade']) ?></p>
                                    </div>

                                    <div class="text-center">
                                        <img src="<?= $qr_url ?>" class="w-16 h-16 mx-auto border p-1 rounded bg-white shadow-sm" title="Verify Certificate">
                                        <p class="text-[9px] font-mono text-slate-400 mt-1"><?= $cert_id_str ?></p>
                                    </div>

                                    <div class="text-right">
                                        <div class="cert-font-script text-2xl text-slate-800 font-bold">Skill Verse Academic Director</div>
                                        <div class="w-32 ml-auto border-b border-slate-400 my-1"></div>
                                        <p class="text-[10px] font-bold uppercase text-slate-500">Authorized Signature</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Printable Hidden Area for Print Handler -->
                    <div id="printable-certificate-container" class="hidden">
                        <?php foreach ($my_certs as $cert): 
                            $cert_id_str = "UCER-" . date('Y', strtotime($cert['issued_at'])) . "-" . (($cert['cert_type'] ?? 'video') === 'video' ? 'VC' : 'OT') . sprintf('%04d', $cert['id']);
                            $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($cert_id_str);
                        ?>
                        <div id="print-cert-<?= $cert['id'] ?>" class="print-page-block" style="display:none; width: 100%; height: 100vh; padding: 40px; box-sizing: border-box; background: #fff;">
                            <div style="border: 12px double #b45309; padding: 40px; height: 100%; box-sizing: border-box; text-align: center; position: relative; font-family: 'Montserrat', sans-serif;">
                                
                                <div style="margin-bottom: 20px;">
                                    <h1 style="font-family: 'Cinzel', serif; font-size: 38px; color: #0f172a; margin: 0; text-transform: uppercase; letter-spacing: 3px;">Skill Verse Academy</h1>
                                    <p style="font-size: 12px; color: #b45309; text-transform: uppercase; letter-spacing: 2px; font-weight: bold; margin-top: 5px;">Official Certificate of Achievement</p>
                                </div>

                                <div style="margin: 30px 0;">
                                    <p style="font-size: 14px; color: #64748b; font-style: italic; margin-bottom: 10px;">This credential is proudly presented to</p>
                                    <h2 style="font-family: 'Cinzel', serif; font-size: 36px; color: #0f172a; margin: 0; border-bottom: 2px solid #cbd5e1; display: inline-block; padding: 0 30px 5px 30px;">
                                        <?= htmlspecialchars($user_name) ?>
                                    </h2>
                                </div>

                                <div style="margin: 20px auto; max-width: 650px;">
                                    <p style="font-size: 14px; color: #334155; line-height: 1.6;">
                                        for successfully demonstrating competence and completing all official coursework for the course project:
                                    </p>
                                    <h3 style="font-size: 24px; color: #0284c7; margin: 15px 0; font-weight: 700;"><?= htmlspecialchars($cert['course_name']) ?></h3>
                                </div>

                                <div style="position: absolute; bottom: 50px; left: 50px; right: 50px; display: flex; justify-content: space-between; align-items: flex-end;">
                                    <div style="text-align: left;">
                                        <p style="font-size: 11px; color: #64748b; margin: 0; text-transform: uppercase; font-weight: bold;">Issue Date</p>
                                        <p style="font-size: 14px; color: #0f172a; margin: 2px 0 10px 0; font-weight: bold;"><?= date('F d, Y', strtotime($cert['issued_at'])) ?></p>
                                        
                                        <p style="font-size: 11px; color: #64748b; margin: 0; text-transform: uppercase; font-weight: bold;">Grade Status</p>
                                        <p style="font-size: 14px; color: #16a34a; margin: 2px 0 0 0; font-weight: bold;"><?= htmlspecialchars($cert['grade']) ?></p>
                                    </div>

                                    <div style="text-align: center;">
                                        <img src="<?= $qr_url ?>" style="width: 80px; height: 80px; border: 1px solid #cbd5e1; padding: 3px;">
                                        <p style="font-size: 10px; font-family: monospace; color: #64748b; margin-top: 5px;"><?= $cert_id_str ?></p>
                                    </div>

                                    <div style="text-align: right;">
                                        <div style="font-family: 'Great Vibes', cursive; font-size: 28px; color: #0f172a;">Academic Director</div>
                                        <div style="width: 180px; border-bottom: 1px solid #94a3b8; margin: 5px 0 5px auto;"></div>
                                        <p style="font-size: 11px; color: #64748b; margin: 0; text-transform: uppercase; font-weight: bold;">Authorized Signature</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                <?php elseif ($tab === 'feedback'): ?>
                    <?php if ($msg && $tab === 'feedback'): ?>
                    <div class="mb-4 p-4 rounded-xl <?= $msg_type === 'error' ? 'bg-red-500/10 border border-red-500/30 text-red-300' : 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-300' ?> text-sm flex items-center gap-2">
                        <i data-lucide="<?= $msg_type === 'error' ? 'alert-circle' : 'check-circle' ?>" class="w-4 h-4 shrink-0"></i>
                        <?= htmlspecialchars($msg) ?>
                    </div>
                    <?php endif; ?>

                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-white">Rate Your Instructors</h2>
                        <p class="text-sm text-slate-400 mt-1">Only instructors who have taught you are shown below.</p>
                    </div>

                    <?php if (empty($my_feedback_instructors)): ?>
                    <div class="glass-panel p-16 text-center border border-slate-700/50 rounded-2xl">
                        <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-slate-800 flex items-center justify-center">
                            <i data-lucide="star" class="w-10 h-10 text-slate-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">No Instructors Yet</h3>
                        <p class="text-slate-400 text-sm max-w-md mx-auto">Enroll in a video course or attend a training session to rate your instructors here.</p>
                        <div class="flex justify-center gap-4 mt-6">
                            <a href="?tab=enrollment" class="px-5 py-2.5 bg-cyan-600/20 hover:bg-cyan-600/30 text-cyan-400 font-bold rounded-xl text-sm transition">Browse Courses</a>
                            <a href="?tab=training" class="px-5 py-2.5 bg-blue-600/20 hover:bg-blue-600/30 text-blue-400 font-bold rounded-xl text-sm transition">Book Training</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="grid grid-cols-1 gap-6">
                    <?php foreach ($my_feedback_instructors as $fkey => $inst):
                        $fi_id     = intval($inst['instructor_id']);
                        $fi_type   = htmlspecialchars($inst['instructor_type']);
                        $rk        = $fi_id . '_' . $inst['instructor_type'];
                        $existing  = $my_reviews[$rk] ?? null;
                        $avg_r     = $inst['avg_rating'] ? round(floatval($inst['avg_rating']), 1) : null;
                        $is_trainer = $inst['instructor_type'] === 'trainer';
                        $cur_rating = $existing ? intval($existing['rating']) : 5;
                    ?>
                    <div class="glass-panel rounded-2xl p-6 border border-slate-700/50 hover:border-cyan-500/20 transition">
                        <div class="flex flex-col lg:flex-row gap-6">

                            <div class="lg:w-60 shrink-0">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr <?= $is_trainer ? 'from-blue-600 to-cyan-500' : 'from-violet-600 to-pink-600' ?> flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <?= strtoupper(substr($inst['instructor_name'], 0, 2)) ?>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-white text-sm"><?= htmlspecialchars($inst['instructor_name']) ?></h3>
                                        <p class="text-[11px] <?= $is_trainer ? 'text-blue-400' : 'text-violet-400' ?> font-semibold mt-0.5">
                                            <?= $is_trainer ? htmlspecialchars($inst['designation'] ?: 'Trainer') : 'Course Instructor' ?>
                                        </p>
                                    </div>
                                </div>
                                <?php if ($is_trainer && !empty($inst['skills'])): ?>
                                <div class="flex flex-wrap gap-1 mb-3">
                                    <?php foreach (array_slice(array_map('trim', explode(',', $inst['skills'])), 0, 4) as $sk): ?>
                                    <span class="px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[10px] border border-slate-700"><?= htmlspecialchars($sk) ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($inst['context_title'])): ?>
                                <div class="px-3 py-1.5 rounded-lg bg-slate-900/60 border border-slate-800">
                                    <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">For Course / Session</p>
                                    <p class="text-xs text-slate-300 mt-0.5 truncate"><?= htmlspecialchars($inst['context_title']) ?></p>
                                </div>
                                <?php endif; ?>
                                <?php if ($avg_r): ?>
                                <div class="mt-3 flex items-center gap-2">
                                    <div class="flex"><?php for ($s=1;$s<=5;$s++): ?>
                                    <svg class="w-3.5 h-3.5 <?= $s<=$avg_r ? 'text-amber-400' : 'text-slate-600' ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <?php endfor; ?></div>
                                    <span class="text-xs text-amber-400 font-bold"><?= $avg_r ?></span>
                                    <span class="text-[10px] text-slate-500">(<?= intval($inst['review_count']) ?>)</span>
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="flex-1">
                                <?php if ($existing): ?>
                                <div class="mb-4 px-4 py-2.5 rounded-xl bg-emerald-500/5 border border-emerald-500/20 flex items-center gap-2">
                                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                    <p class="text-xs text-emerald-300">You've reviewed this instructor. Update below if needed.</p>
                                </div>
                                <?php endif; ?>

                                <form method="POST" action="?tab=feedback">
                                    <input type="hidden" name="action" value="submit_review">
                                    <input type="hidden" name="instructor_id" value="<?= $fi_id ?>">
                                    <input type="hidden" name="instructor_type" value="<?= $fi_type ?>">
                                    <input type="hidden" name="rating" value="<?= $cur_rating ?>" id="srating-<?= $fi_id ?>_<?= $inst['instructor_type'] ?>">

                                    <div class="mb-4">
                                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Your Rating</label>
                                        <div class="flex items-center gap-1" id="sstars-<?= $fi_id ?>_<?= $inst['instructor_type'] ?>">
                                            <?php for ($s=1;$s<=5;$s++): ?>
                                            <button type="button"
                                                class="w-9 h-9 star-sbtn <?= $s<=$cur_rating ? 'text-amber-400' : 'text-slate-600' ?>"
                                                onclick="setSRating('<?= $fi_id ?>_<?= $inst['instructor_type'] ?>', <?= $s ?>)"
                                                style="cursor:pointer;transition:transform .15s,color .15s"
                                                title="<?= $s ?> star<?= $s>1?'s':'' ?>">
                                                <svg fill="currentColor" viewBox="0 0 20 20" class="w-full h-full"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            </button>
                                            <?php endfor; ?>
                                            <span class="ml-3 text-sm font-semibold text-amber-400" id="slbl-<?= $fi_id ?>_<?= $inst['instructor_type'] ?>">
                                                <?= ['','Poor','Fair','Good','Great','Excellent!'][$cur_rating] ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Your Review <span class="text-red-400">*</span></label>
                                        <textarea name="comment" required rows="4" placeholder="Share your experience – what was taught well, what could improve..."
                                            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/30 transition resize-none"
                                        ><?= $existing ? htmlspecialchars($existing['comment']) : '' ?></textarea>
                                    </div>

                                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-bold rounded-xl text-sm shadow-lg shadow-amber-500/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                                        <i data-lucide="send" class="w-4 h-4"></i>
                                        <?= $existing ? 'Update Review' : 'Submit Review' ?>
                                    </button>
                                </form>

                                <?php if ($existing): ?>
                                <div class="mt-5 pt-4 border-t border-slate-800">
                                    <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider mb-2">Your Review (<?= date('M d, Y', strtotime($existing['created_at'])) ?>)</p>
                                    <div class="flex items-center gap-1 mb-2">
                                        <?php for($s=1;$s<=5;$s++): ?>
                                        <svg class="w-4 h-4 <?= $s<=intval($existing['rating']) ? 'text-amber-400':'text-slate-700' ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-sm text-slate-300 leading-relaxed"><?= htmlspecialchars($existing['comment']) ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                <?php endif; ?>
                
            </div>
        </div>
    </main>

    <!-- Toast Notifications -->
    <div id="toast" class="fixed bottom-6 right-6 bg-slate-800 text-white px-4 py-3 rounded-xl shadow-2xl border border-slate-700 flex items-center gap-3 transform transition-all duration-300 translate-y-20 opacity-0 z-50">
        <div class="w-8 h-8 rounded-full bg-cyan-500/20 flex items-center justify-center text-cyan-400 shrink-0">
            <i data-lucide="check" class="w-4 h-4"></i>
        </div>
        <div>
            <p class="font-bold text-sm">Success</p>
            <p class="text-xs text-slate-400" id="toast-msg">Action completed.</p>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').innerText = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => toast.classList.add('translate-y-20', 'opacity-0'), 3000);
        }

        function filterCatalog() {
            const q = document.getElementById('course_catalog_search').value.toLowerCase();
            document.querySelectorAll('.catalog-card').forEach(card => {
                const title = card.querySelector('.catalog-title').textContent.toLowerCase();
                card.style.display = title.includes(q) ? '' : 'none';
            });
        }

        // ── AI Chat ─────────────────────────────────────────────────────────
        async function sendAIMessage(prefill) {
            const input = document.getElementById('ai-input');
            const box   = document.getElementById('ai-chat-box');
            const btn   = document.getElementById('ai-send-btn');
            const q = prefill !== undefined ? prefill : input.value.trim();
            if (!q) return;
            input.value = '';

            box.innerHTML += `<div class="flex items-start gap-2 justify-end">
                <div class="ai-bubble-user rounded-2xl rounded-tr-none px-4 py-2.5 max-w-[85%]">
                    <p class="text-xs text-white leading-relaxed">${q.replace(/</g,'&lt;')}</p>
                </div>
                <div class="w-7 h-7 rounded-full bg-cyan-600 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold text-white"><?= strtoupper(substr($user_name,0,1)) ?></div>
            </div>`;

            const typingId = 'ai-typing-' + Date.now();
            box.innerHTML += `<div id="${typingId}" class="flex items-start gap-2">
                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.347.347A3.75 3.75 0 0113.5 19.5H10.5a3.75 3.75 0 01-2.651-1.098l-.347-.347z"/></svg></div>
                <div class="bg-slate-800 rounded-2xl rounded-tl-none px-4 py-3 ai-typing">
                    <span class="text-slate-400 text-lg">•</span><span class="text-slate-400 text-lg">•</span><span class="text-slate-400 text-lg">•</span>
                </div>
            </div>`;
            box.scrollTop = box.scrollHeight;
            btn.disabled = true;

            try {
                const fd = new FormData();
                fd.append('question', q);
                const res  = await fetch('?tab=learning&ajax=ai_chat', { method:'POST', body: fd });
                const data = await res.json();
                const reply = data.reply || 'Sorry, I could not get a response.';

                document.getElementById(typingId)?.remove();
                box.innerHTML += `<div class="flex items-start gap-2">
                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.347.347A3.75 3.75 0 0113.5 19.5H10.5a3.75 3.75 0 01-2.651-1.098l-.347-.347z"/></svg></div>
                    <div class="bg-slate-800 rounded-2xl rounded-tl-none px-4 py-2.5 max-w-[85%]">
                        <p class="text-xs text-slate-200 leading-relaxed">${reply.replace(/\n/g,'<br>').replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>').replace(/</g, (m, i, s) => s.indexOf('</') === i || s.indexOf('<br') === i || s.indexOf('<str') === i ? m : '&lt;')}</p>
                    </div>
                </div>`;
            } catch(e) {
                document.getElementById(typingId)?.remove();
                box.innerHTML += `<div class="text-xs text-red-400 pl-9">Connection error. Please try again.</div>`;
            }
            btn.disabled = false;
            box.scrollTop = box.scrollHeight;
        }

        // ── Star Rating for Feedback ─────────────────────────────────────────
        const sLabels = ['','Poor','Fair','Good','Great','Excellent!'];
        function setSRating(key, val) {
            document.getElementById('srating-' + key).value = val;
            document.getElementById('slbl-' + key).textContent = sLabels[val];
            document.querySelectorAll('#sstars-' + key + ' .star-sbtn').forEach((btn, idx) => {
                btn.style.color = idx < val ? '#f59e0b' : '#475569';
            });
        }
        document.querySelectorAll('[id^="sstars-"]').forEach(row => {
            const key = row.id.replace('sstars-', '');
            const btns = row.querySelectorAll('.star-sbtn');
            btns.forEach((btn, idx) => {
                btn.addEventListener('mouseenter', () => {
                    btns.forEach((b,i) => b.style.color = i <= idx ? '#fbbf24' : '#475569');
                    const lbl = document.getElementById('slbl-' + key);
                    if (lbl) lbl.textContent = sLabels[idx+1] + '?';
                });
                btn.addEventListener('mouseleave', () => {
                    const cur = parseInt(document.getElementById('srating-' + key).value);
                    btns.forEach((b,i) => b.style.color = i < cur ? '#f59e0b' : '#475569');
                    const lbl = document.getElementById('slbl-' + key);
                    if (lbl) lbl.textContent = sLabels[cur];
                });
            });
        });

        // ── Print Certificate Handler ────────────────────────────────────────
        function printCert(id) {
            const container = document.getElementById('printable-certificate-container');
            const target = document.getElementById('print-cert-' + id);
            
            if (!container || !target) return;

            // Hide all print pages
            document.querySelectorAll('.print-page-block').forEach(p => p.style.display = 'none');
            
            // Show printable container & target
            container.classList.remove('hidden');
            target.style.display = 'block';

            // Trigger Print
            window.print();

            // Reset after printing
            target.style.display = 'none';
            container.classList.add('hidden');
        }
    </script>
</body>
</html>