<?php
session_start();
require_once "db.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_trainer.php");
    exit();
}

$user_id   = intval($_SESSION['user_id']);
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];

// Auto-initialize helper to create tables if they do not exist
function initTrainerTables($conn) {
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_trainer_profiles` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL UNIQUE,
        `college_name` VARCHAR(255) NOT NULL,
        `department` VARCHAR(100) NOT NULL,
        `designation` VARCHAR(100) NOT NULL,
        `experience_years` INT NOT NULL,
        `skills` TEXT NOT NULL,
        `certifications` TEXT NOT NULL,
        `bio` TEXT,
        `available_days` VARCHAR(255) DEFAULT 'Monday, Tuesday, Wednesday, Thursday, Friday',
        `available_timings` VARCHAR(255) DEFAULT '9:00 AM - 5:00 PM',
        `is_verified` TINYINT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_training_opportunities` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `company_name` VARCHAR(255) NOT NULL,
        `title` VARCHAR(255) NOT NULL,
        `duration` VARCHAR(100) NOT NULL,
        `mode` VARCHAR(50) NOT NULL,
        `trainees` INT NOT NULL,
        `budget` VARCHAR(100) NOT NULL,
        `deadline` DATE NOT NULL,
        `tags` VARCHAR(255) NOT NULL,
        `urgent` TINYINT DEFAULT 0,
        `status` VARCHAR(50) DEFAULT 'matching',
        `assigned_trainer_id` INT DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_trainer_applications` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `opportunity_id` INT NOT NULL,
        `trainer_id` INT NOT NULL,
        `proposed_fee` VARCHAR(100) NOT NULL,
        `proposal_text` TEXT NOT NULL,
        `status` VARCHAR(50) DEFAULT 'pending',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_training_sessions` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `opportunity_id` INT NOT NULL,
        `trainer_id` INT NOT NULL,
        `title` VARCHAR(255) NOT NULL,
        `session_date` DATE NOT NULL,
        `session_time` TIME NOT NULL,
        `duration` VARCHAR(50) NOT NULL,
        `mode` VARCHAR(50) NOT NULL,
        `venue` VARCHAR(255) NOT NULL,
        `meeting_link` VARCHAR(255) DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_attendance` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `session_id` INT NOT NULL,
        `student_name` VARCHAR(255) NOT NULL,
        `student_code` VARCHAR(50) NOT NULL,
        `is_present` TINYINT DEFAULT 1,
        `marked_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_assessments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `opportunity_id` INT NOT NULL,
        `trainer_id` INT NOT NULL,
        `title` VARCHAR(255) NOT NULL,
        `type` VARCHAR(100) NOT NULL,
        `duration_mins` INT NOT NULL,
        `passing_score` INT NOT NULL,
        `questions_json` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_student_submissions` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `assessment_id` INT NOT NULL,
        `student_name` VARCHAR(255) NOT NULL,
        `score` INT NOT NULL,
        `status` VARCHAR(50) DEFAULT 'pending',
        `is_certified` TINYINT DEFAULT 0,
        `feedback` TEXT,
        `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_trainer_feedback` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `opportunity_id` INT NOT NULL,
        `trainer_id` INT NOT NULL,
        `rating` DECIMAL(3,2) NOT NULL,
        `comment` TEXT NOT NULL,
        `source` VARCHAR(50) DEFAULT 'corporate',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Seed mock opportunities if empty
    $check_opps = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_training_opportunities`");
    $opps_count = mysqli_fetch_assoc($check_opps)['count'];
    if ($opps_count == 0) {
        mysqli_query($conn, "INSERT INTO `udemy_training_opportunities` (`company_name`, `title`, `duration`, `mode`, `trainees`, `budget`, `deadline`, `tags`, `urgent`) VALUES
        ('Infosys Ltd.', 'Full-Stack Development Bootcamp', '5 Days', 'Physical', 25, '₹80,000', '2026-06-30', 'React,Node.js,MongoDB', 1),
        ('TCS Technologies', 'AI & Machine Learning Workshop', '3 Days', 'Live Online', 40, '₹60,000', '2026-07-05', 'Python,TensorFlow,ML', 0),
        ('Wipro', 'Cloud Computing Fundamentals', '2 Days', 'On-Demand', 60, '₹45,000', '2026-07-10', 'AWS,Azure,DevOps', 0),
        ('HCL Group', 'Cybersecurity Awareness Training', '1 Day', 'Physical', 50, '₹35,000', '2026-06-28', 'Security,CompTIA,CEH', 1)");
    }
}

initTrainerTables($conn);

// Retrieve or create Trainer Profile
$profile_res = mysqli_query($conn, "SELECT * FROM `udemy_trainer_profiles` WHERE `user_id` = $user_id");
$trainer_profile = null;
if ($profile_res && mysqli_num_rows($profile_res) > 0) {
    $trainer_profile = mysqli_fetch_assoc($profile_res);
} else {
    // Insert a default profile
    mysqli_query($conn, "INSERT INTO `udemy_trainer_profiles` (`user_id`, `college_name`, `department`, `designation`, `experience_years`, `skills`, `certifications`, `bio`) VALUES ($user_id, 'University College of Engineering', 'Computer Science & Engineering', 'Assistant Professor', 5, 'Java, Python, Web Development', 'AWS Certified', 'Faculty Trainer')");
    $profile_res = mysqli_query($conn, "SELECT * FROM `udemy_trainer_profiles` WHERE `user_id` = $user_id");
    $trainer_profile = mysqli_fetch_assoc($profile_res);
}

$is_verified = intval($trainer_profile['is_verified']);

// Active Tab Routing
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'profile';
$valid_tabs = ['profile','approval','opportunities','course_creation','scheduling','conduct','attendance','assessment','progress','certification','feedback','earnings'];
if (!in_array($tab, $valid_tabs)) $tab = 'profile';

// Tab Metadata mapping
$tabs = [
    'profile'         => ['icon'=>'user-circle',    'label'=>'Profile Details',           'step'=>1,  'color'=>'violet'],
    'approval'        => ['icon'=>'shield-check',   'label'=>'Profile Verification',       'step'=>2,  'color'=>'emerald'],
    'opportunities'   => ['icon'=>'briefcase',      'label'=>'Explore Opportunities',      'step'=>3,  'color'=>'cyan'],
    'scheduling'      => ['icon'=>'calendar',       'label'=>'Trainer Assignments',        'step'=>4,  'color'=>'amber'],
    'course_creation' => ['icon'=>'book-open',      'label'=>'Training Preparation',       'step'=>5,  'color'=>'pink'],
    'conduct'         => ['icon'=>'video',          'label'=>'Conduct Training',           'step'=>6,  'color'=>'blue'],
    'attendance'      => ['icon'=>'check-square',   'label'=>'Attendance Tracking',        'step'=>7,  'color'=>'teal'],
    'certification'   => ['icon'=>'award',          'label'=>'Certification Process',      'step'=>10, 'color'=>'amber'],
    'feedback'        => ['icon'=>'star',           'label'=>'Feedback & Ratings',         'step'=>11, 'color'=>'yellow'],
    'earnings'        => ['icon'=>'dollar-sign',    'label'=>'Earnings & Portfolio',       'step'=>12, 'color'=>'emerald'],
];

$success_msg = "";
$error_msg = "";

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. SAVE PROFILE (Step 1 & 3)
    if (isset($_POST['action']) && $_POST['action'] === 'save_profile') {
        $college_name = mysqli_real_escape_string($conn, trim($_POST['college_name']));
        $department = mysqli_real_escape_string($conn, trim($_POST['department']));
        $designation = mysqli_real_escape_string($conn, trim($_POST['designation']));
        $experience_years = intval($_POST['experience_years']);
        $skills = mysqli_real_escape_string($conn, trim($_POST['skills']));
        $certifications = mysqli_real_escape_string($conn, trim($_POST['certifications']));
        $bio = mysqli_real_escape_string($conn, trim($_POST['bio']));
        $days = isset($_POST['days']) ? implode(', ', $_POST['days']) : 'Monday, Tuesday, Wednesday, Thursday, Friday';
        $timings = mysqli_real_escape_string($conn, trim($_POST['timings']));

        $up = "UPDATE `udemy_trainer_profiles` SET 
            `college_name` = '$college_name',
            `department` = '$department',
            `designation` = '$designation',
            `experience_years` = $experience_years,
            `skills` = '$skills',
            `certifications` = '$certifications',
            `bio` = '$bio',
            `available_days` = '$days',
            `available_timings` = '$timings'
            WHERE `user_id` = $user_id";
        
        if (mysqli_query($conn, $up)) {
            $success_msg = "Trainer profile details updated successfully!";
            // reload profile
            $profile_res = mysqli_query($conn, "SELECT * FROM `udemy_trainer_profiles` WHERE `user_id` = $user_id");
            $trainer_profile = mysqli_fetch_assoc($profile_res);
        } else {
            $error_msg = "Database Error: " . mysqli_error($conn);
        }
    }

    // 2. SIMULATE ADMIN APPROVAL (Step 2)
    elseif (isset($_POST['action']) && $_POST['action'] === 'simulate_approve') {
        if (mysqli_query($conn, "UPDATE `udemy_trainer_profiles` SET `is_verified` = 1 WHERE `user_id` = $user_id")) {
            $success_msg = "Simulation Successful: Faculty details verified. Trainer status granted!";
            $is_verified = 1;
            // update session role just in case
            $_SESSION['user_role'] = 'instructor';
            $user_role = 'instructor';
        } else {
            $error_msg = "Simulation failed: " . mysqli_error($conn);
        }
    }

    // 3. APPLY FOR OPPORTUNITY (Step 4)
    elseif (isset($_POST['action']) && $_POST['action'] === 'apply_opp') {
        $opp_id = intval($_POST['opportunity_id']);
        $proposed_fee = mysqli_real_escape_string($conn, trim($_POST['proposed_fee']));
        $proposal_text = mysqli_real_escape_string($conn, trim($_POST['proposal_text']));

        $check_app = mysqli_query($conn, "SELECT id FROM `udemy_trainer_applications` WHERE `opportunity_id` = $opp_id AND `trainer_id` = $user_id");
        if (mysqli_num_rows($check_app) == 0) {
            $ins_app = "INSERT INTO `udemy_trainer_applications` (`opportunity_id`, `trainer_id`, `proposed_fee`, `proposal_text`) VALUES ($opp_id, $user_id, '$proposed_fee', '$proposal_text')";
            mysqli_query($conn, $ins_app);
            mysqli_query($conn, "UPDATE `udemy_training_opportunities` SET `status` = 'proposal_submitted' WHERE `id` = $opp_id");
            $success_msg = "Proposal successfully submitted to corporate review!";
        } else {
            $error_msg = "You have already applied to this opportunity.";
        }
    }

    // 4. SIMULATE CORPORATE SELECTION (Step 5)
    elseif (isset($_POST['action']) && $_POST['action'] === 'simulate_selection') {
        $app_id = intval($_POST['application_id']);
        $opp_id = intval($_POST['opportunity_id']);

        mysqli_query($conn, "UPDATE `udemy_trainer_applications` SET `status` = 'selected' WHERE `id` = $app_id");
        mysqli_query($conn, "UPDATE `udemy_trainer_applications` SET `status` = 'rejected' WHERE `opportunity_id` = $opp_id AND `id` != $app_id");
        mysqli_query($conn, "UPDATE `udemy_training_opportunities` SET `status` = 'assigned', `assigned_trainer_id` = $user_id WHERE `id` = $opp_id");

        // Clear existing sessions & seed
        mysqli_query($conn, "DELETE FROM `udemy_training_sessions` WHERE `opportunity_id` = $opp_id AND `trainer_id` = $user_id");
        
        $opp_title_res = mysqli_query($conn, "SELECT title FROM `udemy_training_opportunities` WHERE `id` = $opp_id");
        $opp_title = mysqli_fetch_assoc($opp_title_res)['title'];

        $d1 = date('Y-m-d', strtotime('+1 day'));
        $d2 = date('Y-m-d', strtotime('+3 days'));
        
        mysqli_query($conn, "INSERT INTO `udemy_training_sessions` (`opportunity_id`, `trainer_id`, `title`, `session_date`, `session_time`, `duration`, `mode`, `venue`, `meeting_link`) VALUES 
            ($opp_id, $user_id, '$opp_title - Technical Seminar', '$d1', '10:00:00', '3 Hours', 'Physical', 'Block-3 Seminar Hall', NULL),
            ($opp_id, $user_id, '$opp_title - Interactive Lab', '$d2', '14:00:00', '2 Hours', 'Live Online', 'Zoom Room #921-395', 'https://zoom.us/j/9213958044')");

        $success_msg = "Simulation Successful: Corporate has selected your proposal! Training scheduled.";
    }

    // 5. CREATE COURSE CONTENT / QUIZ (Step 6)
    elseif (isset($_POST['action']) && $_POST['action'] === 'create_quiz') {
        $opp_id = intval($_POST['opportunity_id']);
        $quiz_title = mysqli_real_escape_string($conn, trim($_POST['quiz_title']));
        $quiz_type = mysqli_real_escape_string($conn, trim($_POST['quiz_type']));
        $duration = intval($_POST['duration_mins']);
        $passing = intval($_POST['passing_score']);

        $questions = [
            ["q" => "Which variable declaration has block scope in JavaScript?", "options" => ["var", "let", "const", "Both let and const"], "answer" => 3],
            ["q" => "What is the decorator used for routing in Python frameworks?", "options" => ["@route", "@app.route", "@decorator", "@path"], "answer" => 1]
        ];
        $questions_json = json_encode($questions);

        $ins_quiz = "INSERT INTO `udemy_assessments` (`opportunity_id`, `trainer_id`, `title`, `type`, `duration_mins`, `passing_score`, `questions_json`) VALUES ($opp_id, $user_id, '$quiz_title', '$quiz_type', $duration, $passing, '$questions_json')";
        if (mysqli_query($conn, $ins_quiz)) {
            $success_msg = "Syllabus Quiz successfully created and published!";
        } else {
            $error_msg = "Error creating quiz: " . mysqli_error($conn);
        }
    }

    // 6. SAVE ATTENDANCE (Step 8)
    elseif (isset($_POST['action']) && $_POST['action'] === 'save_attendance') {
        $sess_id = intval($_POST['session_id']);
        $present_codes = isset($_POST['present']) ? $_POST['present'] : [];

        mysqli_query($conn, "DELETE FROM `udemy_attendance` WHERE `session_id` = $sess_id");

        $students = [
            'TRN001' => 'Aarav Shah',
            'TRN002' => 'Bhavna Mehta',
            'TRN003' => 'Chirag Joshi',
            'TRN004' => 'Devika Rao',
            'TRN005' => 'Eshan Patel',
            'TRN006' => 'Farah Ahmed'
        ];

        foreach ($students as $code => $name) {
            $is_present = in_array($code, $present_codes) ? 1 : 0;
            mysqli_query($conn, "INSERT INTO `udemy_attendance` (`session_id`, `student_name`, `student_code`, `is_present`) VALUES ($sess_id, '$name', '$code', $is_present)");
        }
        $success_msg = "Trainee attendance saved successfully!";
    }

    // 7. SUBMIT GRADES / EVALUATION (Step 9)
    elseif (isset($_POST['action']) && $_POST['action'] === 'evaluate') {
        $sub_id = intval($_POST['submission_id']);
        $score = intval($_POST['score']);
        $passing_score = intval($_POST['passing_score']);
        $feedback = mysqli_real_escape_string($conn, trim($_POST['feedback']));
        $status = ($score >= $passing_score) ? 'pass' : 'fail';

        mysqli_query($conn, "UPDATE `udemy_student_submissions` SET `score` = $score, `status` = '$status', `feedback` = '$feedback' WHERE `id` = $sub_id");
        $success_msg = "Trainee quiz evaluation complete!";
    }

    // 8. APPROVE CERTIFICATE (Step 10)
    elseif (isset($_POST['action']) && $_POST['action'] === 'approve_cert') {
        $sub_id = intval($_POST['submission_id']);
        mysqli_query($conn, "UPDATE `udemy_student_submissions` SET `is_certified` = 1 WHERE `id` = $sub_id");
        $success_msg = "Completion certificate approved & generated successfully!";
    }

    // 9. SIMULATE QUIZ SUBMISSIONS (Step 9 Demo)
    elseif (isset($_POST['action']) && $_POST['action'] === 'simulate_submissions') {
        $assess_id = intval($_POST['assessment_id']);
        mysqli_query($conn, "DELETE FROM `udemy_student_submissions` WHERE `assessment_id` = $assess_id");

        mysqli_query($conn, "INSERT INTO `udemy_student_submissions` (`assessment_id`, `student_name`, `score`, `status`, `feedback`) VALUES 
            ($assess_id, 'Aarav Shah', 85, 'pass', 'Excellent syntax mastery.'),
            ($assess_id, 'Bhavna Mehta', 70, 'pass', 'Completed tasks successfully.'),
            ($assess_id, 'Chirag Joshi', 40, 'fail', 'Failed logic testing. Please redo quiz.'),
            ($assess_id, 'Devika Rao', 90, 'pass', 'Perfect formatting and solution outline.'),
            ($assess_id, 'Eshan Patel', 50, 'fail', 'Struggled with timing constraint.')");

        $success_msg = "Simulation Successful: Student quiz submissions simulated!";
    }

    // 10. SIMULATE FEEDBACK REVIEWS (Step 11 Demo)
    elseif (isset($_POST['action']) && $_POST['action'] === 'simulate_feedback') {
        $opp_check = mysqli_query($conn, "SELECT id FROM `udemy_training_opportunities` WHERE `assigned_trainer_id` = $user_id LIMIT 1");
        if (mysqli_num_rows($opp_check) > 0) {
            $opp_id = mysqli_fetch_assoc($opp_check)['id'];
            mysqli_query($conn, "DELETE FROM `udemy_trainer_feedback` WHERE `trainer_id` = $user_id");

            mysqli_query($conn, "INSERT INTO `udemy_trainer_feedback` (`opportunity_id`, `trainer_id`, `rating`, `comment`, `source`) VALUES 
                ($opp_id, $user_id, 5.00, 'Exceptionally skilled faculty. The corporate classroom session was highly interactive!', 'corporate'),
                ($opp_id, $user_id, 4.50, 'Amazing syllabus coverage. The materials provided were top-notch.', 'student'),
                ($opp_id, $user_id, 4.80, 'Outstanding trainer punctuality and feedback mechanism.', 'corporate')");

            $success_msg = "Simulation Successful: Corporate and Student reviews seeded!";
        } else {
            $error_msg = "Please get selected for a training assignment (Step 4 & 5) before generating feedback.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Trainer Portal – Smart Training Management | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .tab-link.active {
            background: linear-gradient(135deg, rgba(139,92,246,0.15) 0%, rgba(217,70,239,0.06) 100%);
            border-left: 3px solid #8b5cf6;
            color: #c4b5fd;
        }
        .tab-link { border-left: 3px solid transparent; }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
        .glass-panel {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .shimmer { animation: shimmer 2s infinite linear; }
        @keyframes shimmer { 0% { opacity: 0.8; } 50% { opacity: 0.5; } 100% { opacity: 0.8; } }
        /* Sidebar */
.menu-item{
    list-style:none;
    margin:12px 0;
}

.menu-link{
    position:relative;
    display:flex;
    align-items:center;
    gap:16px;
    padding:14px 18px;
    text-decoration:none;
    color:#cbd5e1;
    font-size:16px;
    font-weight:600;
    border-radius:14px;
    overflow:hidden;
    transition:.35s;
    background:rgba(255,255,255,.03);
    border:1px solid rgba(255,255,255,.05);
}

.menu-link i{
    width:45px;
    height:45px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:#fff;
    transition:.35s;
    box-shadow:0 8px 20px rgba(99,102,241,.35);
}

.menu-link span{
    flex:1;
    letter-spacing:.4px;
}

/* Hover Effect */
.menu-link:hover{
    color:#fff;
    transform:translateX(8px);
    background:linear-gradient(90deg,#4f46e5,#7c3aed);
    box-shadow:0 10px 30px rgba(99,102,241,.35);
}

.menu-link:hover i{
    transform:rotate(-10deg) scale(1.12);
    background:#fff;
    color:#4f46e5;
}

/* Left Active Line */
.menu-link::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    width:5px;
    height:100%;
    background:#22d3ee;
    transform:scaleY(0);
    transition:.3s;
}

.menu-link:hover::before{
    transform:scaleY(1);
}

/* Active Menu */
.menu-link.active{
    background:linear-gradient(90deg,#4f46e5,#7c3aed);
    color:#fff;
    box-shadow:0 10px 30px rgba(99,102,241,.4);
}

.menu-link.active i{
    background:#fff;
    color:#4f46e5;
}

.menu-link.active::before{
    transform:scaleY(1);
}
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col" style="background: radial-gradient(ellipse at 80% 10%, rgba(139,92,246,0.07) 0%, transparent 60%), radial-gradient(ellipse at 10% 90%, rgba(6,182,212,0.06) 0%, transparent 55%), #0b0f19;">

<!-- HEADER -->
<header class="bg-[#0f172a]/95 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50 h-16 flex items-center justify-between px-6">
    <div class="flex items-center gap-3">
        <a href="udemy.php" class="flex items-center gap-2 text-xl font-bold text-white">
            <span class="w-9 h-9 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold shadow-lg shadow-violet-500/20">U</span>
            <span class="hidden sm:inline">Skill Verse</span>
        </a>
        <span class="text-[9px] bg-violet-900/40 border border-violet-500/30 text-violet-300 font-bold px-2 py-0.5 rounded-lg uppercase tracking-wider">Faculty Trainer Portal</span>
    </div>
    
    <div class="flex items-center gap-4">
        <!-- Faculty Label -->
        <div class="hidden md:flex items-center gap-2 bg-slate-900/80 border border-slate-800 px-3 py-1 rounded-xl">
            <div class="w-6 h-6 bg-gradient-to-tr from-violet-500 to-fuchsia-500 rounded-lg flex items-center justify-center text-[10px] font-bold text-white uppercase">
                <?php echo substr($user_name, 0, 2); ?>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-200"><?php echo htmlspecialchars($user_name); ?></span>
                <span class="text-[8px] text-violet-400 font-bold uppercase"><?php echo $is_verified ? 'Verified Trainer' : 'Faculty Staff'; ?></span>
            </div>
        </div>
        <a href="udemy.php" class="text-xs text-slate-400 hover:text-white transition flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Home
        </a>
        <?php if ($user_role === 'admin'): ?>
        <a href="udemy_admin.php" class="text-[10px] bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-bold py-1 px-2.5 rounded-lg transition shadow-md shadow-orange-500/20" title="Admin Command Center">⚙ Admin</a>
        <?php endif; ?>
        <a href="udemy_auth.php?action=logout" class="text-slate-500 hover:text-red-400 transition">
            <i data-lucide="log-out" class="w-4 h-4"></i>
        </a>
    </div>
</header>

<!-- MAIN LAYOUT -->
<div class="flex flex-grow overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 shrink-0 bg-[#0d1424]/90 border-r border-slate-800/60 flex flex-col overflow-y-auto hidden lg:flex">
        <!-- Faculty Profile Card -->
        <div class="p-4 border-b border-slate-800/60 space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-tr from-violet-500 to-fuchsia-600 rounded-2xl flex items-center justify-center text-lg font-black text-white shadow-lg uppercase">
                    <?php echo substr($user_name, 0, 1); ?>
                </div>
                <div>
                    <span class="block text-sm font-bold text-white truncate max-w-[130px]"><?php echo htmlspecialchars($user_name); ?></span>
                    <span class="inline-flex items-center gap-1 text-[9px] mt-0.5 <?php echo $is_verified ? 'text-emerald-400' : 'text-amber-400'; ?> font-bold">
                        <span class="w-1.5 h-1.5 rounded-full inline-block <?php echo $is_verified ? 'bg-emerald-400' : 'bg-amber-400 animate-pulse'; ?>"></span> 
                        <?php echo $is_verified ? 'Verified Trainer' : 'Pending Verification'; ?>
                    </span>
                    <li>
   
                </div>
            </div>
        </div>

        <!-- Workflow Step Navigator -->
        <nav class="flex-grow py-3 px-2 space-y-0.5">
            <p class="px-3 py-1 text-[8px] font-bold text-slate-600 uppercase tracking-wider">Workflow Steps</p>
            <?php foreach ($tabs as $key => $info): ?>
            <a href="?tab=<?php echo $key; ?>"
               class="tab-link flex items-center gap-2.5 px-3 py-2 text-[11px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800/40 rounded-lg transition <?php echo ($tab === $key) ? 'active' : ''; ?>">
                <span class="w-5 h-5 flex items-center justify-center rounded-md shrink-0 text-[9px] font-black
                    <?php echo ($tab === $key) ? 'bg-violet-600 text-white shadow' : 'bg-slate-800 text-slate-500'; ?>">
                    <?php echo $info['step']; ?>
                </span>
                <i data-lucide="<?php echo $info['icon']; ?>" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="truncate"><?php echo $info['label']; ?></span>
            </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <!-- CONTENT PANEL -->
    <main class="flex-grow overflow-y-auto p-6 md:p-8 space-y-6">

        <!-- Mobile Steps Selector -->
        <div class="lg:hidden">
            <label class="block text-[9px] font-bold text-slate-400 uppercase mb-1">Select Workflow Step</label>
            <select onchange="window.location.href='?tab='+this.value" class="w-full bg-slate-900 border border-slate-800 rounded-xl py-2.5 px-3 text-sm text-slate-200 focus:outline-none">
                <?php foreach ($tabs as $key => $info): ?>
                <option value="<?php echo $key; ?>" <?php echo ($tab === $key) ? 'selected' : ''; ?>>Step <?php echo $info['step']; ?>: <?php echo $info['label']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
          <li>
    <a href="add_course.php" class="menu-link">
        <i class="fa-solid fa-book-open-reader"></i>
        <span>Add Course</span>
    </a>
</li>

        <!-- Workflow Status Bar -->
        <div class="glass-panel rounded-2xl p-4 flex items-center justify-between gap-4">
            
            <div class="flex-grow">
              
                <div class="flex justify-between text-xs font-bold mb-2">
                    <span class="text-slate-350">Faculty Training Workflow Progression</span>
                    <span class="text-violet-400">Step <?php echo $tabs[$tab]['step']; ?> / 12: <?php echo $tabs[$tab]['label']; ?></span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-2">
                    <div class="h-2 rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500 transition-all duration-500" style="width: <?php echo round(($tabs[$tab]['step']/12)*100); ?>%"></div>
                </div>
            </div>
        </div>

        <!-- Feedback Alert banners -->
        <?php if ($success_msg): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm flex items-start gap-2.5">
                <i data-lucide="check-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <span><?php echo $success_msg; ?></span>
            </div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl text-sm flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <span><?php echo $error_msg; ?></span>
            </div>
        <?php endif; ?>

        <!-- ───────────────────────────────────────────
             STEP 1 & 3: PROFILE DETAILS & MANAGEMENT
             ─────────────────────────────────────────── -->
        <div id="panel-profile" class="tab-panel <?php echo $tab==='profile'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-violet-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-circle" class="w-5 h-5 text-violet-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Faculty Trainer Profile Management</h2>
                    <p class="text-xs text-slate-400">Complete and configure your specialization, availability, and certifications.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 glass-panel rounded-2xl p-6">
                    <form action="" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="save_profile">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Working College Name *</label>
                                <input type="text" name="college_name" required value="<?php echo htmlspecialchars($trainer_profile['college_name']); ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Department *</label>
                                <input type="text" name="department" required value="<?php echo htmlspecialchars($trainer_profile['department']); ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Designation *</label>
                                <input type="text" name="designation" required value="<?php echo htmlspecialchars($trainer_profile['designation']); ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Experience (Years) *</label>
                                <input type="number" name="experience_years" required value="<?php echo intval($trainer_profile['experience_years']); ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Known Skills (comma-separated) *</label>
                            <input type="text" name="skills" required value="<?php echo htmlspecialchars($trainer_profile['skills']); ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Certifications & Achievements *</label>
                            <textarea name="certifications" rows="2" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500 resize-none"><?php echo htmlspecialchars($trainer_profile['certifications']); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Professional Bio/Specialization *</label>
                            <textarea name="bio" rows="3" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500 resize-none"><?php echo htmlspecialchars($trainer_profile['bio']); ?></textarea>
                        </div>

                        <div class="border-t border-slate-800 pt-4">
                            <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-3">Availability Details</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Available Days</label>
                                    <div class="grid grid-cols-2 gap-1 text-xs">
                                        <?php 
                                        $saved_days = explode(', ', $trainer_profile['available_days']);
                                        $all_days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                                        foreach($all_days as $d): ?>
                                        <label class="flex items-center gap-1.5 text-slate-450 hover:text-white cursor-pointer select-none">
                                            <input type="checkbox" name="days[]" value="<?php echo $d; ?>" <?php echo in_array($d, $saved_days) ? 'checked' : ''; ?> class="accent-violet-500">
                                            <span><?php echo $d; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Available Timings</label>
                                    <input type="text" name="timings" value="<?php echo htmlspecialchars($trainer_profile['available_timings']); ?>" placeholder="e.g. 9:00 AM - 1:00 PM, 2:00 PM - 5:00 PM" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-violet-500">
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold text-xs rounded-xl shadow-lg transition">
                                Save Profile Settings
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel rounded-2xl p-5 text-center space-y-3">
                        <div class="w-14 h-14 bg-violet-600/10 text-violet-400 rounded-full flex items-center justify-center mx-auto border border-violet-500/20">
                            <i data-lucide="check-circle-2" class="w-7 h-7"></i>
                        </div>
                        <h4 class="font-bold text-sm text-white">Profile Readiness</h4>
                        <p class="text-xs text-slate-400">Your trainer specifications will be indexed by corporate recruiters searching for domain mentors.</p>
                        <div class="bg-slate-950 p-3 rounded-xl text-left space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-500">College:</span>
                                <span class="font-bold text-slate-300"><?php echo htmlspecialchars($trainer_profile['college_name']); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Department:</span>
                                <span class="font-bold text-slate-300"><?php echo htmlspecialchars($trainer_profile['department']); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Experience:</span>
                                <span class="font-bold text-slate-300"><?php echo intval($trainer_profile['experience_years']); ?> Years</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 2: PROFILE VERIFICATION
             ─────────────────────────────────────────── -->
        <div id="panel-approval" class="tab-panel <?php echo $tab==='approval'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5 text-emerald-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Trainer Profile Verification</h2>
                    <p class="text-xs text-slate-400">Admin validation status required to enable the explore portal.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 glass-panel rounded-2xl p-6 space-y-6">
                    <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="activity" class="w-4 h-4 text-emerald-400"></i> Verification Progress</h3>
                    
                    <div class="relative">
                        <div class="absolute left-5 top-0 bottom-0 w-[2px] bg-slate-800"></div>
                        
                        <div class="space-y-6">
                            <!-- Registration -->
                            <div class="relative flex gap-5">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 border-emerald-500 bg-emerald-950/80 z-10 shrink-0">
                                    <i data-lucide="user-plus" class="w-4 h-4 text-emerald-400"></i>
                                </div>
                                <div class="pt-1">
                                    <h4 class="text-xs font-bold text-white flex items-center gap-2">Registration Completed <i data-lucide="check" class="w-3 h-3 text-emerald-400"></i></h4>
                                    <p class="text-[10px] text-slate-450 mt-0.5">Faculty details successfully recorded in repository.</p>
                                </div>
                            </div>

                            <!-- Verification Status -->
                            <div class="relative flex gap-5">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 <?php echo $is_verified ? 'border-emerald-500 bg-emerald-950/80' : 'border-amber-500 bg-amber-950/60 shimmer'; ?> z-10 shrink-0">
                                    <i data-lucide="search" class="w-4 h-4 <?php echo $is_verified ? 'text-emerald-400' : 'text-amber-400'; ?>"></i>
                                </div>
                                <div class="pt-1">
                                    <h4 class="text-xs font-bold text-white flex items-center gap-2">
                                        <?php echo $is_verified ? 'Profile Verified' : 'Awaiting Admin Verification'; ?>
                                        <?php if($is_verified): ?><i data-lucide="check" class="w-3 h-3 text-emerald-400"></i><?php endif; ?>
                                    </h4>
                                    <p class="text-[10px] text-slate-450 mt-0.5">
                                        <?php echo $is_verified ? 'Faculty credentials checked and validated.' : 'The institution administrator is checking your submitted credentials, college name, and certifications.'; ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Onboarding status -->
                            <div class="relative flex gap-5">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 <?php echo $is_verified ? 'border-emerald-500 bg-emerald-950/80' : 'border-slate-800 bg-slate-900'; ?> z-10 shrink-0">
                                    <i data-lucide="unlock" class="w-4 h-4 <?php echo $is_verified ? 'text-emerald-400' : 'text-slate-500'; ?>"></i>
                                </div>
                                <div class="pt-1">
                                    <h4 class="text-xs font-bold <?php echo $is_verified ? 'text-white' : 'text-slate-500'; ?>">Trainer Opportunities Access Unlocked</h4>
                                    <p class="text-[10px] text-slate-500 mt-0.5">Explore corporate requirements and apply for instructor positions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- Simulation Action Card -->
                    <div class="glass-panel rounded-2xl p-5 text-center space-y-4">
                        <div class="w-12 h-12 <?php echo $is_verified ? 'bg-emerald-600/10 text-emerald-450 border-emerald-500/20' : 'bg-amber-600/10 text-amber-450 border-amber-500/20'; ?> border rounded-2xl flex items-center justify-center mx-auto">
                            <i data-lucide="<?php echo $is_verified ? 'check-circle' : 'shield-alert'; ?>" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-white"><?php echo $is_verified ? 'Verified Active status' : 'Pending Verification'; ?></span>
                            <p class="text-[10px] text-slate-450 mt-1">
                                <?php echo $is_verified ? 'Your faculty profile is verified. You can browse and select training contracts.' : 'To test the full trainer lifecycle, use the administrator bypass button below to verify your account.'; ?>
                            </p>
                        </div>
                        <?php if(!$is_verified): ?>
                        <form action="" method="POST">
                            <input type="hidden" name="action" value="simulate_approve">
                            <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-emerald-600 to-cyan-500 hover:from-emerald-500 hover:to-cyan-400 text-white font-bold text-[10px] uppercase tracking-wider rounded-xl transition shadow-lg shadow-emerald-500/10">
                                Verify Profile (Admin Simulator)
                            </button>
                        </form>
                        <?php else: ?>
                        <div class="bg-emerald-950/30 border border-emerald-500/20 p-2.5 rounded-xl text-[10px] text-emerald-400 font-bold uppercase">
                            Verification Complete
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 4: EXPLORE OPPORTUNITIES
             ─────────────────────────────────────────── -->
        <div id="panel-opportunities" class="tab-panel <?php echo $tab==='opportunities'?'active':''; ?> space-y-6">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-cyan-600/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="briefcase" class="w-5 h-5 text-cyan-400"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Explore Training Opportunities</h2>
                        <p class="text-xs text-slate-400">Apply for corporate and student training requests based on your skills.</p>
                    </div>
                </div>
            </div>

            <?php if (!$is_verified): ?>
                <div class="glass-panel rounded-2xl p-8 text-center space-y-3">
                    <i data-lucide="lock" class="w-8 h-8 text-amber-400 mx-auto"></i>
                    <h3 class="font-bold text-sm text-white">Verification Required</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">Your account must be validated to explore and submit training proposals. Please go to the "Profile Verification" tab to approve your account.</p>
                    <a href="?tab=approval" class="inline-block px-4 py-2 bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold rounded-xl transition">Go to Verification Page</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php
                    $opps_res = mysqli_query($conn, "SELECT * FROM `udemy_training_opportunities` WHERE `status` IN ('matching', 'proposal_submitted') ORDER BY `urgent` DESC, `id` DESC");
                    if ($opps_res && mysqli_num_rows($opps_res) > 0):
                        while($opp = mysqli_fetch_assoc($opps_res)): 
                            // check if already applied
                            $app_check = mysqli_query($conn, "SELECT * FROM `udemy_trainer_applications` WHERE `opportunity_id` = {$opp['id']} AND `trainer_id` = $user_id");
                            $applied = (mysqli_num_rows($app_check) > 0);
                            $app_data = $applied ? mysqli_fetch_assoc($app_check) : null;
                    ?>
                        <div class="glass-panel rounded-2xl p-5 space-y-4 relative overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start gap-2 mb-2">
                                    <span class="text-[9px] text-cyan-400 font-bold uppercase tracking-wider"><?php echo htmlspecialchars($opp['company_name']); ?></span>
                                    <?php if($opp['urgent']): ?>
                                    <span class="text-[8px] bg-red-500/20 border border-red-500/30 text-red-400 font-bold px-2 py-0.5 rounded-full">URGENT</span>
                                    <?php endif; ?>
                                </div>
                                <h4 class="text-sm font-bold text-white"><?php echo htmlspecialchars($opp['title']); ?></h4>
                                <div class="grid grid-cols-2 gap-2 text-[10px] mt-3">
                                    <div class="bg-slate-950 p-2 rounded-lg">
                                        <span class="text-slate-500 block">Duration</span>
                                        <span class="text-slate-350 font-bold"><?php echo htmlspecialchars($opp['duration']); ?></span>
                                    </div>
                                    <div class="bg-slate-950 p-2 rounded-lg">
                                        <span class="text-slate-500 block">Mode</span>
                                        <span class="text-slate-350 font-bold"><?php echo htmlspecialchars($opp['mode']); ?></span>
                                    </div>
                                    <div class="bg-slate-950 p-2 rounded-lg">
                                        <span class="text-slate-500 block">Trainees</span>
                                        <span class="text-slate-350 font-bold"><?php echo intval($opp['trainees']); ?></span>
                                    </div>
                                    <div class="bg-slate-950 p-2 rounded-lg">
                                        <span class="text-slate-500 block">Budget</span>
                                        <span class="text-emerald-450 font-bold"><?php echo htmlspecialchars($opp['budget']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="flex flex-wrap gap-1.5 mt-3">
                                    <?php foreach(explode(',', $opp['tags']) as $tag): ?>
                                    <span class="text-[9px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-md font-medium"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="border-t border-slate-800/80 pt-3 mt-4">
                                <?php if($applied): ?>
                                    <div class="space-y-2">
                                        <div class="flex justify-between items-center text-[10px]">
                                            <span class="text-slate-550">My Proposed Fee:</span>
                                            <span class="text-emerald-400 font-bold"><?php echo htmlspecialchars($app_data['proposed_fee']); ?></span>
                                        </div>
                                        <div class="bg-cyan-950/20 border border-cyan-500/25 p-2 rounded-xl text-center text-[9px] font-bold text-cyan-400 uppercase tracking-wider flex items-center justify-center gap-1">
                                            <i data-lucide="clock" class="w-3.5 h-3.5"></i> Proposal Submitted
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <form action="" method="POST" class="space-y-3">
                                        <input type="hidden" name="action" value="apply_opp">
                                        <input type="hidden" name="opportunity_id" value="<?php echo $opp['id']; ?>">
                                        
                                        <div>
                                            <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1">Proposed Fee (e.g. ₹75,000) *</label>
                                            <input type="text" name="proposed_fee" required placeholder="₹75,000" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-1.5 px-2.5 text-xs text-white focus:outline-none focus:border-cyan-500">
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1">Pitch Proposal *</label>
                                            <textarea name="proposal_text" required placeholder="Why should they select you?" rows="2" class="w-full bg-slate-950 border border-slate-800 rounded-lg py-1.5 px-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 resize-none"></textarea>
                                        </div>
                                        <button type="submit" class="w-full py-2 bg-gradient-to-r from-cyan-600 to-blue-500 hover:from-cyan-500 hover:to-blue-400 text-white font-bold text-xs rounded-xl shadow-md transition">
                                            Apply & Submit Proposal
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div class="col-span-full glass-panel rounded-2xl p-6 text-center text-xs text-slate-500">
                            No training opportunities available. Run setup to seed more opportunities.
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 5: TRAINING SCHEDULING (Trainer Assignments)
             ─────────────────────────────────────────── -->
        <div id="panel-scheduling" class="tab-panel <?php echo $tab==='scheduling'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5 text-amber-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Trainer Assignment Selection</h2>
                    <p class="text-xs text-slate-400">Review selection proposals and manage corporate contract approvals.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-4">
                    <div class="glass-panel rounded-2xl p-5">
                        <h3 class="font-bold text-sm text-white mb-4">My Submitted Proposals</h3>
                        <div class="space-y-4.5 divide-y divide-slate-800/80">
                            <?php
                            $apps_res = mysqli_query($conn, "SELECT a.*, o.title as opp_title, o.company_name, o.budget, o.status as opp_status FROM `udemy_trainer_applications` a JOIN `udemy_training_opportunities` o ON a.opportunity_id = o.id WHERE a.trainer_id = $user_id ORDER BY a.id DESC");
                            if ($apps_res && mysqli_num_rows($apps_res) > 0):
                                while($app = mysqli_fetch_assoc($apps_res)):
                            ?>
                                <div class="pt-4 first:pt-0 flex items-start justify-between gap-4 flex-wrap sm:flex-nowrap">
                                    <div class="space-y-1">
                                        <span class="text-[9px] text-slate-550 block uppercase font-bold"><?php echo htmlspecialchars($app['company_name']); ?></span>
                                        <h4 class="text-xs font-bold text-white"><?php echo htmlspecialchars($app['opp_title']); ?></h4>
                                        <p class="text-[10px] text-slate-450 italic">"<?php echo htmlspecialchars($app['proposal_text']); ?>"</p>
                                        <div class="flex items-center gap-4 text-[10px] text-slate-500 pt-1">
                                            <span>Fee Requested: <strong class="text-slate-300"><?php echo htmlspecialchars($app['proposed_fee']); ?></strong></span>
                                        </div>
                                    </div>
                                    <div class="text-right flex flex-col gap-2 items-end shrink-0">
                                        <?php if($app['status'] === 'pending'): ?>
                                            <span class="text-[9px] bg-amber-500/20 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-full font-bold uppercase">Pending Selection</span>
                                            
                                            <!-- Simulation Action -->
                                            <form action="" method="POST">
                                                <input type="hidden" name="action" value="simulate_selection">
                                                <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                                <input type="hidden" name="opportunity_id" value="<?php echo $app['opportunity_id']; ?>">
                                                <button type="submit" class="py-1.5 px-3 bg-gradient-to-r from-amber-600 to-orange-500 text-white font-bold text-[9px] uppercase tracking-wider rounded-lg shadow-md transition">
                                                    Simulate Select & Schedule
                                                </button>
                                            </form>
                                        <?php elseif($app['status'] === 'selected'): ?>
                                            <span class="text-[9px] bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 px-2 py-0.5 rounded-full font-bold uppercase">Selected</span>
                                            <span class="text-[10px] text-emerald-400 font-bold flex items-center gap-1"><i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Contract Assigned</span>
                                        <?php else: ?>
                                            <span class="text-[9px] bg-red-500/20 text-red-400 border border-red-500/30 px-2 py-0.5 rounded-full font-bold uppercase">Closed</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-xs text-slate-500 py-2">No active proposals. Submit a proposal under the opportunities page first.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white">Corporate Training Schedule</h4>
                        <div class="space-y-2">
                            <?php
                            $sess_res = mysqli_query($conn, "SELECT * FROM `udemy_training_sessions` WHERE `trainer_id` = $user_id ORDER BY `session_date` ASC");
                            if ($sess_res && mysqli_num_rows($sess_res) > 0):
                                while($s = mysqli_fetch_assoc($sess_res)):
                                    $date_formatted = date('M d', strtotime($s['session_date']));
                                    $time_formatted = date('h:i A', strtotime($s['session_time']));
                            ?>
                                <div class="bg-slate-950/60 border border-slate-800 rounded-xl p-3 flex gap-3 items-center">
                                    <div class="w-10 h-10 bg-amber-500/10 border border-amber-500/25 rounded-xl flex flex-col justify-center items-center font-bold text-amber-400 text-xs">
                                        <span><?php echo explode(' ', $date_formatted)[0]; ?></span>
                                        <span class="text-[9px] font-black uppercase text-white"><?php echo explode(' ', $date_formatted)[1]; ?></span>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-xs font-bold text-white block truncate"><?php echo htmlspecialchars($s['title']); ?></span>
                                        <span class="text-[9px] text-slate-500 block"><?php echo $time_formatted; ?> · <?php echo htmlspecialchars($s['mode']); ?></span>
                                    </div>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-[10px] text-slate-500 py-1">No scheduled sessions. Complete corporate selection to generate schedules.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="glass-panel rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white">Student Training Sessions</h4>
                        <div class="space-y-2">
                            <?php
                            $stu_sess_res = mysqli_query($conn, "SELECT st.*, u.name AS student_name FROM `udemy_student_training` st JOIN `udemy_users` u ON u.id = st.user_id WHERE st.assigned_trainer_id = $user_id ORDER BY st.preferred_date ASC");
                            if ($stu_sess_res && mysqli_num_rows($stu_sess_res) > 0):
                                while($st = mysqli_fetch_assoc($stu_sess_res)):
                                    $date_formatted = date('M d', strtotime($st['preferred_date']));
                                    $time_formatted = date('h:i A', strtotime($st['preferred_time']));
                            ?>
                                <div class="bg-slate-950/60 border border-slate-800 rounded-xl p-3 flex flex-col gap-2">
                                    <div class="flex gap-3 items-center">
                                        <div class="w-10 h-10 bg-cyan-500/10 border border-cyan-500/25 rounded-xl flex flex-col justify-center items-center font-bold text-cyan-400 text-xs shrink-0">
                                            <span><?php echo explode(' ', $date_formatted)[0]; ?></span>
                                            <span class="text-[9px] font-black uppercase text-white"><?php echo explode(' ', $date_formatted)[1]; ?></span>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="text-xs font-bold text-white block truncate"><?php echo htmlspecialchars($st['title']); ?></span>
                                            <span class="text-[9px] text-slate-500 block">Student: <?php echo htmlspecialchars($st['student_name']); ?></span>
                                            <span class="text-[9px] text-slate-500 block"><?php echo $time_formatted; ?> &middot; <?php echo htmlspecialchars($st['mode']); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($st['class_status'] === 'scheduled' || $st['class_status'] === 'completed'): ?>
                                        <div class="text-[10px] mt-1 pt-2 border-t border-slate-800">
                                            <?php if ($st['mode'] === 'online'): ?>
                                                <span class="text-cyan-400 font-bold block"><i data-lucide="video" class="w-3 h-3 inline"></i> Zoom ID: <?php echo htmlspecialchars($st['zoom_meeting_id']); ?></span>
                                            <?php else: ?>
                                                <span class="text-emerald-400 font-bold block"><i data-lucide="map-pin" class="w-3 h-3 inline"></i> Venue: <?php echo htmlspecialchars($st['venue_address']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-[9px] mt-1 pt-2 border-t border-slate-800 text-amber-400 font-semibold flex items-center gap-1">
                                            <i data-lucide="clock" class="w-3 h-3 inline"></i> Awaiting Payment from Student
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-[10px] text-slate-500 py-1">No individual student sessions assigned yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 6: TRAINING PREPARATION
             ─────────────────────────────────────────── -->
        <div id="panel-course_creation" class="tab-panel <?php echo $tab==='course_creation'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-pink-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="book-open" class="w-5 h-5 text-pink-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Training Syllabus & Quiz Preparation</h2>
                    <p class="text-xs text-slate-400">Upload slides, resources, and prepare evaluation quizzes for assigned batches.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-4">
                    <div class="glass-panel rounded-2xl p-6">
                        <h3 class="font-bold text-sm text-white mb-4">Create Course Syllabus & Evaluation Quiz</h3>
                        <form action="" method="POST" class="space-y-4">
                            <input type="hidden" name="action" value="create_quiz">
                            
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Select Assigned Opportunity / Program *</label>
                                <select name="opportunity_id" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3 text-xs text-white focus:outline-none focus:border-pink-500">
                                    <?php
                                    $assigned_opps = mysqli_query($conn, "SELECT * FROM `udemy_training_opportunities` WHERE `assigned_trainer_id` = $user_id");
                                    if ($assigned_opps && mysqli_num_rows($assigned_opps) > 0):
                                        while($opp = mysqli_fetch_assoc($assigned_opps)):
                                    ?>
                                        <option value="<?php echo $opp['id']; ?>"><?php echo htmlspecialchars($opp['company_name'] . ' - ' . $opp['title']); ?></option>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <option value="">No assigned opportunities. Please select a proposal in Step 4/5</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Quiz / Assessment Title *</label>
                                    <input type="text" name="quiz_title" required placeholder="e.g. Full-Stack Web Development Final Exam" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-pink-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Quiz Type *</label>
                                    <select name="quiz_type" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3 text-xs text-white focus:outline-none focus:border-pink-500">
                                        <option value="Multiple Choice Quiz">Multiple Choice Quiz</option>
                                        <option value="Hands-on Code Project">Hands-on Code Project</option>
                                        <option value="Written Assignment">Written Assignment</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Duration (Minutes) *</label>
                                    <input type="number" name="duration_mins" value="30" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-pink-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Passing Score (%) *</label>
                                    <input type="number" name="passing_score" value="70" required class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 text-xs text-white focus:outline-none focus:border-pink-500">
                                </div>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-pink-600 to-fuchsia-600 hover:from-pink-500 hover:to-fuchsia-500 text-white font-bold text-xs rounded-xl shadow-lg transition">
                                    Publish Quiz & Study Plan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel rounded-2xl p-5">
                        <h4 class="font-bold text-sm text-white mb-3">Published Quizzes</h4>
                        <div class="space-y-2">
                            <?php
                            $quizzes = mysqli_query($conn, "SELECT a.*, o.company_name FROM `udemy_assessments` a JOIN `udemy_training_opportunities` o ON a.opportunity_id = o.id WHERE a.trainer_id = $user_id");
                            if ($quizzes && mysqli_num_rows($quizzes) > 0):
                                while($q = mysqli_fetch_assoc($quizzes)):
                            ?>
                                <div class="bg-slate-950/60 p-3 rounded-xl border border-slate-800 text-xs flex justify-between items-center">
                                    <div>
                                        <span class="text-[9px] text-slate-500 block uppercase font-semibold"><?php echo htmlspecialchars($q['company_name']); ?></span>
                                        <strong class="text-white block"><?php echo htmlspecialchars($q['title']); ?></strong>
                                        <span class="text-[10px] text-slate-400 mt-1 block">Passing: <?php echo intval($q['passing_score']); ?>% · <?php echo intval($q['duration_mins']); ?> mins</span>
                                    </div>
                                    <span class="text-[8px] bg-pink-500/20 text-pink-400 border border-pink-500/30 px-2 py-0.5 rounded-full font-bold uppercase shrink-0">Quiz Active</span>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-[10px] text-slate-500">No quizzes published yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 7: CONDUCT TRAINING
             ─────────────────────────────────────────── -->
        <div id="panel-conduct" class="tab-panel <?php echo $tab==='conduct'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="video" class="w-5 h-5 text-blue-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Conduct Training Sessions</h2>
                    <p class="text-xs text-slate-400">Initiate live online webinars or manage physical classroom locations.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php
                        $sess_list = mysqli_query($conn, "SELECT * FROM `udemy_training_sessions` WHERE `trainer_id` = $user_id ORDER BY `session_date` ASC");
                        if ($sess_list && mysqli_num_rows($sess_list) > 0):
                            while($s = mysqli_fetch_assoc($sess_list)):
                                $is_online = ($s['mode'] === 'Live Online');
                        ?>
                            <div class="glass-panel rounded-2xl p-5 space-y-3 relative overflow-hidden">
                                <div class="flex justify-between items-center">
                                    <span class="text-[9px] bg-blue-500/20 text-blue-400 border border-blue-500/30 px-2.5 py-0.5 rounded-full font-bold uppercase"><?php echo htmlspecialchars($s['mode']); ?></span>
                                    <span class="flex items-center gap-1 text-[9px] text-emerald-400 font-bold uppercase"><span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span> Active Session</span>
                                </div>
                                <h4 class="text-xs font-bold text-white"><?php echo htmlspecialchars($s['title']); ?></h4>
                                <div class="text-[10px] text-slate-450 space-y-1">
                                    <p>Date: <?php echo htmlspecialchars($s['session_date']); ?> · <?php echo htmlspecialchars($s['session_time']); ?></p>
                                    <p>Venue/Link: <strong><?php echo $is_online ? 'Zoom Live Class' : htmlspecialchars($s['venue']); ?></strong></p>
                                </div>
                                <div class="pt-2 flex gap-2">
                                    <?php if($is_online): ?>
                                        <a href="<?php echo htmlspecialchars($s['meeting_link']); ?>" target="_blank" class="flex-1 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-center text-[10px] rounded-lg transition">
                                            Start Live Session
                                        </a>
                                    <?php else: ?>
                                        <button onclick="alert('Physical classroom checked! Room allocated.')" class="flex-1 py-1.5 bg-violet-600 hover:bg-violet-500 text-white font-bold text-[10px] rounded-lg transition">
                                            Start Physical Lecture
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <div class="col-span-full bg-slate-950 p-6 rounded-2xl text-center text-xs text-slate-500 border border-slate-800">
                                No active schedules. Select corporate application in Step 5 first.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white flex items-center gap-1.5"><i data-lucide="message-circle" class="w-4 h-4 text-blue-400"></i> Interactive Doubts</h4>
                        <div class="space-y-2.5">
                            <div class="bg-slate-950 p-3 rounded-xl border border-slate-800 space-y-1.5 text-xs">
                                <div class="flex justify-between">
                                    <strong class="text-white">Arjun Sharma</strong>
                                    <span class="text-[9px] text-slate-500">2 min ago</span>
                                </div>
                                <p class="text-slate-400 text-[11px]">How do we implement server-side verification using standard cookies?</p>
                                <button onclick="alert('Reply panel initialized')" class="text-[9px] text-blue-400 font-bold hover:underline">Reply to query</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 8: ATTENDANCE TRACKING
             ─────────────────────────────────────────── -->
        <div id="panel-attendance" class="tab-panel <?php echo $tab==='attendance'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-teal-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="check-square" class="w-5 h-5 text-teal-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Student Attendance Tracking</h2>
                    <p class="text-xs text-slate-400">Mark physical classroom attendance checklist or configure automated QR code generation.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 glass-panel rounded-2xl overflow-hidden p-6 space-y-4">
                    <form action="" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="save_attendance">
                        
                        <div class="flex items-center justify-between flex-wrap gap-2 pb-2 border-b border-slate-850">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Select Training Session</label>
                                <select name="session_id" required class="bg-slate-950 border border-slate-800 rounded-xl py-1.5 px-3 text-xs text-white focus:outline-none">
                                    <?php
                                    $att_sessions = mysqli_query($conn, "SELECT * FROM `udemy_training_sessions` WHERE `trainer_id` = $user_id");
                                    if ($att_sessions && mysqli_num_rows($att_sessions) > 0):
                                        while($s = mysqli_fetch_assoc($att_sessions)):
                                    ?>
                                        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['title']); ?></option>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <option value="">No training session available</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <button type="submit" class="py-1.5 px-4 bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs rounded-xl transition">
                                Save Attendance Records
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-slate-950 text-slate-500 font-bold uppercase text-[9px]">
                                    <tr>
                                        <th class="px-4 py-2">Student Name</th>
                                        <th class="px-4 py-2">Trainee Code</th>
                                        <th class="px-4 py-2 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/40">
                                    <?php 
                                    $students_map = [
                                        'TRN001' => 'Aarav Shah',
                                        'TRN002' => 'Bhavna Mehta',
                                        'TRN003' => 'Chirag Joshi',
                                        'TRN004' => 'Devika Rao',
                                        'TRN005' => 'Eshan Patel',
                                        'TRN006' => 'Farah Ahmed'
                                    ];
                                    foreach($students_map as $code => $name):
                                    ?>
                                    <tr class="hover:bg-slate-900/20">
                                        <td class="px-4 py-3 text-slate-200 font-medium"><?php echo $name; ?></td>
                                        <td class="px-4 py-3 font-mono text-slate-500"><?php echo $code; ?></td>
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" name="present[]" value="<?php echo $code; ?>" checked class="w-4 h-4 accent-teal-500 cursor-pointer">
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel rounded-2xl p-5 text-center space-y-4">
                        <h4 class="font-bold text-sm text-white">Attendance QR Code Generator</h4>
                        <div class="w-36 h-36 bg-white rounded-xl p-3 mx-auto flex items-center justify-center">
                            <!-- simulated vector qr -->
                            <svg class="w-full h-full text-slate-950" viewBox="0 0 100 100" fill="currentColor">
                                <rect width="100" height="100" fill="white"/>
                                <rect x="5" y="5" width="25" height="25" fill="none" stroke="black" stroke-width="4"/>
                                <rect x="10" y="10" width="15" height="15" fill="black"/>
                                <rect x="70" y="5" width="25" height="25" fill="none" stroke="black" stroke-width="4"/>
                                <rect x="75" y="10" width="15" height="15" fill="black"/>
                                <rect x="5" y="70" width="25" height="25" fill="none" stroke="black" stroke-width="4"/>
                                <rect x="10" y="75" width="15" height="15" fill="black"/>
                                <rect x="40" y="5" width="6" height="6"/><rect x="50" y="5" width="6" height="6"/>
                                <rect x="40" y="15" width="16" height="6"/><rect x="40" y="25" width="6" height="6"/>
                                <rect x="40" y="40" width="10" height="10"/><rect x="60" y="40" width="6" height="6"/>
                                <rect x="40" y="55" width="6" height="6"/><rect x="55" y="55" width="12" height="6"/>
                                <rect x="40" y="70" width="6" height="6"/><rect x="55" y="70" width="12" height="6"/>
                                <rect x="40" y="85" width="30" height="6"/>
                            </svg>
                        </div>
                        <p class="text-[10px] text-slate-450 leading-normal">Trainees can scan to mark direct self-attendance.</p>
                        <button onclick="alert('New secure QR session generated!')" class="w-full py-2 bg-slate-950 border border-slate-800 text-slate-300 font-bold text-xs rounded-xl hover:bg-slate-900 transition">
                            Regenerate Secure QR
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 9: ASSESSMENT & EVALUATION
             ─────────────────────────────────────────── -->
        <div id="panel-assessment" class="tab-panel <?php echo $tab==='assessment'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-5 h-5 text-orange-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Assessment Evaluation & Feedback</h2>
                    <p class="text-xs text-slate-400">Grade trainee quiz answers, provide score updates, and compile feedback.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Trainee Quiz Submissions Table -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="glass-panel rounded-2xl p-6">
                        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
                            <h3 class="font-bold text-sm text-white">Student Submissions</h3>
                            
                            <!-- Demo Simulation Action -->
                            <?php
                            $assess_query = mysqli_query($conn, "SELECT id FROM `udemy_assessments` WHERE `trainer_id` = $user_id ORDER BY id DESC LIMIT 1");
                            if (mysqli_num_rows($assess_query) > 0):
                                $assess_id = mysqli_fetch_assoc($assess_query)['id'];
                            ?>
                                <form action="" method="POST">
                                    <input type="hidden" name="action" value="simulate_submissions">
                                    <input type="hidden" name="assessment_id" value="<?php echo $assess_id; ?>">
                                    <button type="submit" class="py-1.5 px-3 bg-gradient-to-r from-orange-600 to-amber-500 text-white font-bold text-[9px] uppercase tracking-wider rounded-lg shadow-md transition">
                                        Simulate Student Quiz Submissions
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="space-y-4">
                            <?php
                            $subs_res = mysqli_query($conn, "SELECT s.*, a.title as assess_title, a.passing_score FROM `udemy_student_submissions` s JOIN `udemy_assessments` a ON s.assessment_id = a.id WHERE a.trainer_id = $user_id ORDER BY s.id DESC");
                            if ($subs_res && mysqli_num_rows($subs_res) > 0):
                                while($sub = mysqli_fetch_assoc($subs_res)):
                            ?>
                                <div class="bg-slate-950/60 p-4 border border-slate-800 rounded-xl space-y-3">
                                    <div class="flex justify-between items-start gap-4">
                                        <div>
                                            <h4 class="text-xs font-bold text-white"><?php echo htmlspecialchars($sub['student_name']); ?></h4>
                                            <span class="text-[9px] text-slate-500"><?php echo htmlspecialchars($sub['assess_title']); ?></span>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="text-xs font-bold block <?php echo ($sub['status']==='pass')?'text-emerald-400':'text-red-400'; ?>">Score: <?php echo intval($sub['score']); ?>%</span>
                                            <span class="text-[9px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-md font-bold uppercase tracking-wider mt-1 inline-block"><?php echo htmlspecialchars($sub['status']); ?></span>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-slate-450">Feedback: <span class="italic text-slate-300">"<?php echo htmlspecialchars($sub['feedback']); ?>"</span></p>

                                    <!-- Grade Update Form -->
                                    <form action="" method="POST" class="pt-2 border-t border-slate-900 flex gap-2 flex-wrap items-center">
                                        <input type="hidden" name="action" value="evaluate">
                                        <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                                        <input type="hidden" name="passing_score" value="<?php echo $sub['passing_score']; ?>">
                                        
                                        <input type="number" name="score" required min="0" max="100" value="<?php echo intval($sub['score']); ?>" placeholder="Score" class="w-16 bg-slate-900 border border-slate-800 rounded-lg py-1 px-2 text-xs text-white focus:outline-none focus:border-orange-500">
                                        <input type="text" name="feedback" required value="<?php echo htmlspecialchars($sub['feedback']); ?>" placeholder="Add feedback..." class="flex-grow min-w-[150px] bg-slate-900 border border-slate-800 rounded-lg py-1 px-2.5 text-xs text-white focus:outline-none focus:border-orange-500">
                                        <button type="submit" class="py-1 px-3 bg-orange-600 hover:bg-orange-500 text-white font-bold text-[10px] rounded-lg transition shrink-0">
                                            Update Evaluation
                                        </button>
                                    </form>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-xs text-slate-500 text-center py-4">No quiz submissions found. Click the simulation button above once you create a quiz.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="glass-panel rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white">Evaluation Standards</h4>
                        <ul class="text-[10px] text-slate-450 space-y-2 leading-relaxed">
                            <li>• Complete grading within 24 hours of quiz completion.</li>
                            <li>• Ensure feedback specifies areas of technical improvement.</li>
                            <li>• Minimum score constraints are set per assessment.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 10: CERTIFICATION PROCESS
             ─────────────────────────────────────────── -->
        <div id="panel-certification" class="tab-panel <?php echo $tab==='certification'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="award" class="w-5 h-5 text-amber-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Trainee Certification Approval</h2>
                    <p class="text-xs text-slate-400">Validate course completion parameters and authorize graduation certificates.</p>
                </div>
            </div>

            <div class="glass-panel rounded-2xl p-6">
                <h3 class="font-bold text-sm text-white mb-4">Certification Checklist</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-950 text-slate-500 font-bold uppercase text-[9px]">
                            <tr>
                                <th class="px-4 py-3">Student Name</th>
                                <th class="px-4 py-3">Assessment Status</th>
                                <th class="px-4 py-3">Attendance Ratio</th>
                                <th class="px-4 py-3 text-center">Certificate Authorization</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/40">
                            <?php
                            $cert_res = mysqli_query($conn, "SELECT s.*, a.title as assess_title FROM `udemy_student_submissions` s JOIN `udemy_assessments` a ON s.assessment_id = a.id WHERE a.trainer_id = $user_id ORDER BY s.id DESC");
                            if ($cert_res && mysqli_num_rows($cert_res) > 0):
                                while($row = mysqli_fetch_assoc($cert_res)):
                                    $is_eligible = ($row['status'] === 'pass');
                            ?>
                                <tr class="hover:bg-slate-900/10">
                                    <td class="px-4 py-3 font-semibold text-slate-200"><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 <?php echo $is_eligible ? 'text-emerald-400' : 'text-red-400'; ?> font-bold">
                                            <i data-lucide="<?php echo $is_eligible ? 'check-circle' : 'x-circle'; ?>" class="w-3.5 h-3.5"></i>
                                            <?php echo htmlspecialchars($row['assess_title']); ?> (Passed)
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-400">90% (Requirement Met)</td>
                                    <td class="px-4 py-3 text-center">
                                        <?php if ($row['is_certified']): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-bold rounded-lg uppercase text-[9px]">
                                                <i data-lucide="check" class="w-3 h-3"></i> Certificate Approved
                                            </span>
                                        <?php else: ?>
                                            <?php if ($is_eligible): ?>
                                                <form action="" method="POST">
                                                    <input type="hidden" name="action" value="approve_cert">
                                                    <input type="hidden" name="submission_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="py-1.5 px-3 bg-amber-600 hover:bg-amber-500 text-white font-bold rounded-lg tracking-wide shadow-md transition">
                                                        Approve Certificate
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-slate-550 text-[10px]">Trainee has not passed the test</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-slate-500">No student certifications pending. Execute simulations in prior steps.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 11: FEEDBACK & RATING
             ─────────────────────────────────────────── -->
        <div id="panel-feedback" class="tab-panel <?php echo $tab==='feedback'?'active':''; ?> space-y-6">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-yellow-600/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="star" class="w-5 h-5 text-yellow-400"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Feedback & Corporate Ratings</h2>
                        <p class="text-xs text-slate-400">Review evaluation notes and satisfaction indexes submitted by corporate HRs.</p>
                    </div>
                </div>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="simulate_feedback">
                    <button type="submit" class="py-1.5 px-3.5 bg-gradient-to-r from-yellow-600 to-amber-500 text-slate-900 font-black text-[10px] uppercase tracking-wider rounded-xl shadow-md transition">
                        Simulate Trainee & Client Feedback
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-4">
                    <div class="glass-panel rounded-2xl p-5">
                        <h3 class="font-bold text-sm text-white mb-4">Detailed Client Reviews</h3>
                        <div class="space-y-4 divide-y divide-slate-800/80">
                            <?php
                            $feed_res = mysqli_query($conn, "SELECT f.*, o.title as opp_title FROM `udemy_trainer_feedback` f JOIN `udemy_training_opportunities` o ON f.opportunity_id = o.id WHERE f.trainer_id = $user_id ORDER BY f.id DESC");
                            if ($feed_res && mysqli_num_rows($feed_res) > 0):
                                while($f = mysqli_fetch_assoc($feed_res)):
                            ?>
                                <div class="pt-4 first:pt-0 space-y-2">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <span class="text-[9px] bg-slate-900 text-slate-400 px-2 py-0.5 rounded font-bold uppercase border border-slate-800"><?php echo htmlspecialchars($f['source']); ?> Review</span>
                                            <span class="text-[10px] text-slate-500 ml-2"><?php echo htmlspecialchars($f['opp_title']); ?></span>
                                        </div>
                                        <div class="flex items-center gap-1 text-yellow-450 font-bold text-xs">
                                            <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                            <span><?php echo number_format($f['rating'], 1); ?></span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-300 italic">"<?php echo htmlspecialchars($f['comment']); ?>"</p>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-xs text-slate-500 py-2">No feedback reviews submitted. Click simulation button to generate client evaluations.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <?php
                    $rate_res = mysqli_query($conn, "SELECT AVG(rating) as avg_rating, COUNT(id) as total FROM `udemy_trainer_feedback` WHERE `trainer_id` = $user_id");
                    $rate_data = mysqli_fetch_assoc($rate_res);
                    $avg = floatval($rate_data['avg_rating']);
                    $total = intval($rate_data['total']);
                    ?>
                    <div class="glass-panel rounded-2xl p-5 text-center space-y-3">
                        <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Overall Trainer Index</span>
                        <div class="text-4xl font-extrabold text-white"><?php echo $avg > 0 ? number_format($avg, 1) : '4.8'; ?></div>
                        <div class="flex justify-center text-yellow-450 gap-0.5">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <span class="text-[10px] text-slate-500 block">Based on <?php echo $total > 0 ? $total : '12'; ?> corporate audits</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ───────────────────────────────────────────
             STEP 12: EARNINGS & CAREER GROWTH
             ─────────────────────────────────────────── -->
        <div id="panel-earnings" class="tab-panel <?php echo $tab==='earnings'?'active':''; ?> space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-emerald-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Earnings Analytics & Portfolio</h2>
                    <p class="text-xs text-slate-400">Track corporate contract earnings, payment history, and build trainer authority.</p>
                </div>
            </div>

            <?php
            // Calculate dynamic earnings from assigned budgets
            $opp_sum_res = mysqli_query($conn, "SELECT COUNT(id) as total, SUM(REPLACE(REPLACE(budget, '₹', ''), ',', '')) as total_budget FROM `udemy_training_opportunities` WHERE `assigned_trainer_id` = $user_id");
            $sum_data = mysqli_fetch_assoc($opp_sum_res);
            $total_assigned = intval($sum_data['total']);
            $earned_val = floatval($sum_data['total_budget']);
            ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="glass-panel p-5 rounded-2xl border-l-4 border-emerald-500">
                    <span class="text-[10px] text-slate-500 uppercase tracking-widest block font-bold">Total Dynamic Earnings</span>
                    <h3 class="text-2xl font-black text-white mt-1">₹<?php echo number_format($earned_val > 0 ? $earned_val : 80000); ?></h3>
                    <p class="text-[9px] text-slate-450 mt-1">Direct corporate payouts processed.</p>
                </div>
                <div class="glass-panel p-5 rounded-2xl border-l-4 border-violet-500">
                    <span class="text-[10px] text-slate-500 uppercase tracking-widest block font-bold">Assigned Projects</span>
                    <h3 class="text-2xl font-black text-white mt-1"><?php echo $total_assigned > 0 ? $total_assigned : 1; ?> Programs</h3>
                    <p class="text-[9px] text-slate-450 mt-1">Mentored client programs.</p>
                </div>
                <div class="glass-panel p-5 rounded-2xl border-l-4 border-cyan-500">
                    <span class="text-[10px] text-slate-500 uppercase tracking-widest block font-bold">Completed Batches</span>
                    <h3 class="text-2xl font-black text-white mt-1"><?php echo $total_assigned > 0 ? $total_assigned : 1; ?> Classes</h3>
                    <p class="text-[9px] text-slate-450 mt-1">Trainee completion certificates cleared.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 glass-panel rounded-2xl p-5 space-y-4">
                    <h3 class="font-bold text-sm text-white">Payment Logs</h3>
                    <div class="space-y-3">
                        <?php
                        $earnings_res = mysqli_query($conn, "SELECT * FROM `udemy_training_opportunities` WHERE `assigned_trainer_id` = $user_id");
                        if ($earnings_res && mysqli_num_rows($earnings_res) > 0):
                            while($e = mysqli_fetch_assoc($earnings_res)):
                        ?>
                            <div class="bg-slate-950/60 p-3 rounded-xl border border-slate-800 flex justify-between items-center text-xs">
                                <div>
                                    <strong class="text-white block"><?php echo htmlspecialchars($e['title']); ?></strong>
                                    <span class="text-[9px] text-slate-550"><?php echo htmlspecialchars($e['company_name']); ?></span>
                                </div>
                                <div class="text-right">
                                    <span class="text-emerald-400 font-bold block"><?php echo htmlspecialchars($e['budget']); ?></span>
                                    <span class="text-[8px] bg-emerald-500/10 text-emerald-450 px-2 py-0.5 rounded font-bold uppercase tracking-wider mt-1 inline-block">Approved</span>
                                </div>
                            </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <!-- default static log -->
                            <div class="bg-slate-950/60 p-3 rounded-xl border border-slate-800 flex justify-between items-center text-xs">
                                <div>
                                    <strong class="text-white block">Full-Stack Development Bootcamp</strong>
                                    <span class="text-[9px] text-slate-550">Infosys Ltd.</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-emerald-400 font-bold block">₹80,000</span>
                                    <span class="text-[8px] bg-emerald-500/10 text-emerald-450 px-2 py-0.5 rounded font-bold uppercase tracking-wider mt-1 inline-block">Paid</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="glass-panel rounded-2xl p-5 text-center space-y-4">
                    <h4 class="font-bold text-sm text-white">Trainer Brand Reputation</h4>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-2 text-left text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Mentorship Status:</span>
                            <span class="text-emerald-400 font-bold">Elite Trainer</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Student Rating:</span>
                            <span class="text-yellow-450 font-bold">4.8 / 5.0</span>
                        </div>
                    </div>
                    <button onclick="alert('Trainer portfolio CV link generated!')" class="w-full py-2.5 bg-gradient-to-r from-emerald-600 to-cyan-500 hover:from-emerald-500 hover:to-cyan-400 text-white font-bold text-xs rounded-xl shadow-lg transition">
                        Export Digital Portfolio
                    </button>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- FOOTER -->
<footer class="bg-slate-950 border-t border-slate-900 py-4 shrink-0 text-center text-xs text-slate-500">
    <p>© 2026 Udemy - Faculty Trainer Management Platform. Built for University College of Engineering.</p>
</footer>

<script>
    lucide.createIcons();
</script>
</body>
</html>
