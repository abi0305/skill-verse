<?php
session_start();
require_once "db.php";

// Auth gate
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'corporate') {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_corporate.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Corporate Admin';
$user_email= $_SESSION['user_email'] ?? '';

// Ensure tables exist
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_corporate_profiles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL UNIQUE, `company_name` VARCHAR(255) NOT NULL,
    `industry` VARCHAR(100) DEFAULT '', `company_size` VARCHAR(50) DEFAULT '', `contact_person` VARCHAR(100) DEFAULT '',
    `phone` VARCHAR(20) DEFAULT '', `gst_number` VARCHAR(50) DEFAULT '', `address` TEXT, `website` VARCHAR(255) DEFAULT '',
    `logo_url` VARCHAR(255) DEFAULT '', `is_profile_complete` TINYINT DEFAULT 0, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_corp_video_access` (
    `id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL, `course_id` INT NOT NULL,
    `payment_id` INT DEFAULT NULL, `granted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, `expires_at` DATE DEFAULT NULL,
    UNIQUE KEY `user_course` (`user_id`, `course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_corp_online_classes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL, `title` VARCHAR(255) NOT NULL,
    `skills_required` VARCHAR(255) DEFAULT '', `participants` INT DEFAULT 10,
    `preferred_date` DATE DEFAULT NULL, `preferred_time` TIME DEFAULT NULL, `duration_hours` INT DEFAULT 2,
    `assigned_trainer_id` INT DEFAULT NULL, `trainer_assigned_at` DATETIME DEFAULT NULL,
    `payment_id` INT DEFAULT NULL, `payment_status` ENUM('unpaid','paid') DEFAULT 'unpaid',
    `amount` DECIMAL(10,2) DEFAULT 0, `zoom_meeting_id` VARCHAR(50) DEFAULT '', `zoom_passcode` VARCHAR(20) DEFAULT '',
    `zoom_link` VARCHAR(255) DEFAULT '', `class_status` ENUM('pending','trainer_assigned','payment_pending','scheduled','in_progress','completed','cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_corp_instructor_reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `corp_user_id` INT NOT NULL,
    `instructor_id` INT NOT NULL,
    `instructor_type` ENUM('trainer','course_instructor') DEFAULT 'trainer',
    `rating` TINYINT NOT NULL DEFAULT 5,
    `comment` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `corp_instructor_review` (`corp_user_id`, `instructor_id`, `instructor_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Check profile
$prof_q = mysqli_query($conn, "SELECT * FROM udemy_corporate_profiles WHERE user_id=$user_id");
$profile = ($prof_q && mysqli_num_rows($prof_q) > 0) ? mysqli_fetch_assoc($prof_q) : null;
if (!$profile || !$profile['is_profile_complete']) {
    header("Location: udemy_corp_profile.php");
    exit();
}
$company_name = $profile['company_name'];

// Handle POST actions
$msg = ''; $msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'request_online_class') {
        $title    = mysqli_real_escape_string($conn, trim($_POST['class_title']));
        $skills   = mysqli_real_escape_string($conn, trim($_POST['skills_required']));
        $parts    = intval($_POST['participants']);
        $pref_date= mysqli_real_escape_string($conn, $_POST['preferred_date']);
        $pref_time= mysqli_real_escape_string($conn, $_POST['preferred_time']);
        $dur      = intval($_POST['duration_hours']);

        if (empty($title) || empty($skills) || empty($pref_date)) {
            $msg = "Please fill in all required fields.";
            $msg_type = 'error';
        } else {
            // Calculate amount: base ₹2000/hr * participants factor
            $base_rate = 2000;
            $amount = $base_rate * $dur * (1 + ($parts > 20 ? 0.5 : 0));

            // Auto-assign best matching trainer using skill matching + rating
            $skills_arr = array_map('trim', explode(',', $skills));
            $like_parts = [];
            foreach ($skills_arr as $sk) {
                $sk = mysqli_real_escape_string($conn, $sk);
                $like_parts[] = "tp.skills LIKE '%$sk%'";
            }
            $skill_match = implode(' OR ', $like_parts);

            $trainer_q = mysqli_query($conn, "SELECT tp.user_id, u.name,
                (SELECT AVG(rating) FROM udemy_trainer_feedback WHERE trainer_id=tp.user_id) AS avg_rating,
                (" . implode('+', array_map(fn($sk) => "(tp.skills LIKE '%" . mysqli_real_escape_string($conn, trim($sk)) . "%')", $skills_arr)) . ") AS skill_score
                FROM udemy_trainer_profiles tp
                JOIN udemy_users u ON u.id=tp.user_id
                WHERE tp.is_verified=1 AND ($skill_match)
                ORDER BY skill_score DESC, avg_rating DESC
                LIMIT 1");

            $assigned_trainer_id = null;
            if ($trainer_q && mysqli_num_rows($trainer_q) > 0) {
                $best_trainer = mysqli_fetch_assoc($trainer_q);
                $assigned_trainer_id = intval($best_trainer['user_id']);
            }

            $status_val = $assigned_trainer_id ? 'trainer_assigned' : 'pending';
            $t_id_val = $assigned_trainer_id ?? 'NULL';
            $t_at_val = $assigned_trainer_id ? 'NOW()' : 'NULL';

            mysqli_query($conn, "INSERT INTO udemy_corp_online_classes
                (user_id, title, skills_required, participants, preferred_date, preferred_time, duration_hours, amount, assigned_trainer_id, trainer_assigned_at, class_status)
                VALUES ($user_id, '$title', '$skills', $parts, '$pref_date', '$pref_time', $dur, $amount, $t_id_val, $t_at_val, '$status_val')");
            $class_id = mysqli_insert_id($conn);

            if ($assigned_trainer_id) {
                // Log auto action
                mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description)
                    VALUES ('auto_assign_trainer', 'udemy_corp_online_classes', $class_id,
                    'Auto-assigned trainer ID $assigned_trainer_id to online class \"$title\" based on skill match')");

                $msg = "Online class request submitted! Trainer auto-assigned. Please complete payment to receive your Zoom meeting link.";
            } else {
                $msg = "Online class request submitted! A trainer will be assigned shortly.";
            }
        }
    }

    if ($action === 'submit_review') {
        $instructor_id   = intval($_POST['instructor_id'] ?? 0);
        $instructor_type = in_array($_POST['instructor_type'] ?? '', ['trainer','course_instructor']) ? $_POST['instructor_type'] : 'trainer';
        $rating          = max(1, min(5, intval($_POST['rating'] ?? 5)));
        $comment         = mysqli_real_escape_string($conn, trim($_POST['comment'] ?? ''));

        if ($instructor_id <= 0 || empty($comment)) {
            $msg = "Please select an instructor and write a review comment.";
            $msg_type = 'error';
        } else {
            // Upsert: update if already reviewed
            $review_q = mysqli_query($conn, "SELECT id FROM udemy_corp_instructor_reviews
                WHERE corp_user_id=$user_id AND instructor_id=$instructor_id AND instructor_type='$instructor_type'");
            if ($review_q && mysqli_num_rows($review_q) > 0) {
                $rid = mysqli_fetch_assoc($review_q)['id'];
                mysqli_query($conn, "UPDATE udemy_corp_instructor_reviews
                    SET rating=$rating, comment='$comment', created_at=NOW()
                    WHERE id=$rid");
                $msg = "Your review has been updated successfully!";
            } else {
                mysqli_query($conn, "INSERT INTO udemy_corp_instructor_reviews
                    (corp_user_id, instructor_id, instructor_type, rating, comment)
                    VALUES ($user_id, $instructor_id, '$instructor_type', $rating, '$comment')");
                $msg = "Review submitted successfully! Thank you for your feedback.";
            }
            // Also sync into udemy_trainer_feedback for trainer-type reviews so trainer dashboard sees it
            if ($instructor_type === 'trainer') {
                $opp_id_q = mysqli_query($conn, "SELECT id FROM udemy_corp_online_classes WHERE user_id=$user_id AND assigned_trainer_id=$instructor_id LIMIT 1");
                $opp_id   = ($opp_id_q && mysqli_num_rows($opp_id_q) > 0) ? intval(mysqli_fetch_assoc($opp_id_q)['id']) : 0;
                if ($opp_id > 0) {
                    $esc_comment = mysqli_real_escape_string($conn, trim($_POST['comment'] ?? ''));
                    $exist_fb = mysqli_query($conn, "SELECT id FROM udemy_trainer_feedback WHERE opportunity_id=$opp_id AND trainer_id=$instructor_id AND source='corporate'");
                    if ($exist_fb && mysqli_num_rows($exist_fb) > 0) {
                        $fb_id = mysqli_fetch_assoc($exist_fb)['id'];
                        mysqli_query($conn, "UPDATE udemy_trainer_feedback SET rating=$rating, comment='$esc_comment' WHERE id=$fb_id");
                    } else {
                        mysqli_query($conn, "INSERT INTO udemy_trainer_feedback (opportunity_id, trainer_id, rating, comment, source) VALUES ($opp_id, $instructor_id, $rating, '$esc_comment', 'corporate')");
                    }
                }
            }
        }
    }
}

// Fetch data
$tab = $_GET['tab'] ?? 'dashboard';

// Dashboard stats
$total_spend   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS t FROM udemy_payments WHERE user_id=$user_id AND status='paid'"))['t'];
$video_count   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM udemy_corp_video_access WHERE user_id=$user_id"))['c'];
$class_count   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM udemy_corp_online_classes WHERE user_id=$user_id"))['c'];
$active_classes= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM udemy_corp_online_classes WHERE user_id=$user_id AND class_status IN ('scheduled','in_progress')"))['c'];

// Available courses
$courses = [];
$cq = mysqli_query($conn, "SELECT c.*, cat.name AS category_name,
    (SELECT COUNT(*) FROM udemy_corp_video_access WHERE user_id=$user_id AND course_id=c.id) AS has_access
    FROM udemy_courses c
    LEFT JOIN udemy_categories cat ON cat.id=c.category_id
    ORDER BY c.rating DESC");
if ($cq) while ($r = mysqli_fetch_assoc($cq)) $courses[] = $r;

// My video access
$my_videos = [];
$vq = mysqli_query($conn, "SELECT va.*, c.title, c.subtitle, c.image, c.rating, c.instructor_name
    FROM udemy_corp_video_access va
    JOIN udemy_courses c ON c.id=va.course_id
    WHERE va.user_id=$user_id ORDER BY va.granted_at DESC");
if ($vq) while ($r = mysqli_fetch_assoc($vq)) $my_videos[] = $r;

// Online classes
$my_classes = [];
$clq = mysqli_query($conn, "SELECT oc.*, u.name AS trainer_name, tp.designation, tp.skills AS trainer_skills
    FROM udemy_corp_online_classes oc
    LEFT JOIN udemy_users u ON u.id=oc.assigned_trainer_id
    LEFT JOIN udemy_trainer_profiles tp ON tp.user_id=oc.assigned_trainer_id
    WHERE oc.user_id=$user_id ORDER BY oc.created_at DESC");
if ($clq) while ($r = mysqli_fetch_assoc($clq)) $my_classes[] = $r;

// Payment history
$payments = [];
$pq = mysqli_query($conn, "SELECT * FROM udemy_payments WHERE user_id=$user_id ORDER BY created_at DESC");
if ($pq) while ($r = mysqli_fetch_assoc($pq)) $payments[] = $r;

// Instructors teaching this corporate user (trainers from online classes + course instructors from purchased videos)
$my_instructors = [];
// 1. Trainers from online classes (assigned, any status other than pending)
$tq = mysqli_query($conn, "SELECT DISTINCT u.id AS instructor_id, u.name AS instructor_name,
    tp.designation, tp.skills, tp.bio, tp.experience_years,
    'trainer' AS instructor_type,
    (SELECT AVG(rating) FROM udemy_trainer_feedback WHERE trainer_id=u.id) AS avg_rating,
    (SELECT COUNT(*) FROM udemy_trainer_feedback WHERE trainer_id=u.id) AS review_count,
    oc.title AS context_title
    FROM udemy_corp_online_classes oc
    JOIN udemy_users u ON u.id=oc.assigned_trainer_id
    LEFT JOIN udemy_trainer_profiles tp ON tp.user_id=u.id
    WHERE oc.user_id=$user_id AND oc.assigned_trainer_id IS NOT NULL");
if ($tq) while ($r = mysqli_fetch_assoc($tq)) {
    $my_instructors[$r['instructor_id'] . '_trainer'] = $r;
}
// 2. Course instructors from purchased video courses
$ciq = mysqli_query($conn, "SELECT DISTINCT c.instructor_id, c.instructor_name,
    'course_instructor' AS instructor_type, c.title AS context_title
    FROM udemy_corp_video_access va
    JOIN udemy_courses c ON c.id=va.course_id
    WHERE va.user_id=$user_id AND c.instructor_id IS NOT NULL AND c.instructor_id > 0");
if ($ciq) while ($r = mysqli_fetch_assoc($ciq)) {
    $key = $r['instructor_id'] . '_course_instructor';
    if (!isset($my_instructors[$key])) {
        $r['designation'] = 'Course Instructor'; $r['skills'] = ''; $r['bio'] = ''; $r['experience_years'] = 0; $r['avg_rating'] = null; $r['review_count'] = 0;
        $my_instructors[$key] = $r;
    }
}

// My existing reviews for reference in the review tab
$my_reviews = [];
$rq = mysqli_query($conn, "SELECT * FROM udemy_corp_instructor_reviews WHERE corp_user_id=$user_id");
if ($rq) while ($r = mysqli_fetch_assoc($rq)) {
    $my_reviews[$r['instructor_id'] . '_' . $r['instructor_type']] = $r;
}

$tabs_config = [
    'dashboard' => ['icon'=>'layout-dashboard','title'=>'Dashboard','desc'=>'Overview & Analytics'],
    'videos'    => ['icon'=>'play-circle','title'=>'Video Access','desc'=>'Browse & purchase courses'],
    'classes'   => ['icon'=>'video','title'=>'Online Classes','desc'=>'Book live Zoom sessions'],
    'payments'  => ['icon'=>'credit-card','title'=>'Payments','desc'=>'Transaction history'],
    'reviews'   => ['icon'=>'star','title'=>'Reviews','desc'=>'Rate your instructors'],
    'profile'   => ['icon'=>'building-2','title'=>'Profile','desc'=>'Company details'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $tabs_config[$tab]['title'] ?? 'Dashboard' ?> | <?= htmlspecialchars($company_name) ?> – Corporate Portal</title>
<meta name="description" content="Corporate training dashboard – manage video courses, online classes, payments and company profile.">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body { font-family:'Outfit',sans-serif; }
.glass { background:rgba(15,23,42,.6); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,.05); }
.hero-bg { background: radial-gradient(circle at top left,rgba(16,185,129,.1) 0%,transparent 40%), radial-gradient(circle at bottom right,rgba(59,130,246,.08) 0%,transparent 40%), #0b0f19; }
::-webkit-scrollbar { width:6px; }
::-webkit-scrollbar-track { background:transparent; }
::-webkit-scrollbar-thumb { background:rgba(255,255,255,.1); border-radius:10px; }
@keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
.fade-up { animation:fadeUp .4s ease forwards; }
.status-pending { background:rgba(251,191,36,.1); color:#fbbf24; border:1px solid rgba(251,191,36,.2); }
.status-assigned { background:rgba(59,130,246,.1); color:#60a5fa; border:1px solid rgba(59,130,246,.2); }
.status-scheduled { background:rgba(16,185,129,.1); color:#34d399; border:1px solid rgba(16,185,129,.2); }
.status-completed { background:rgba(139,92,246,.1); color:#a78bfa; border:1px solid rgba(139,92,246,.2); }
.status-paid { background:rgba(16,185,129,.1); color:#34d399; border:1px solid rgba(16,185,129,.2); }
</style>
</head>
<body class="bg-[#0b0f19] text-slate-200 min-h-screen flex hero-bg overflow-hidden">

<!-- ═══ SIDEBAR ═══ -->
<aside class="w-72 glass border-r border-slate-800/80 flex flex-col h-screen shrink-0 z-20">
  <div class="h-20 flex items-center px-6 border-b border-slate-800/80 shrink-0">
    <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white hover:opacity-80 transition">
      <span class="w-8 h-8 bg-gradient-to-tr from-emerald-600 to-blue-600 rounded-lg flex items-center justify-center font-bold text-sm shadow-lg shadow-emerald-500/20">U</span>
      <span>udemy</span>
    </a>
    <span class="ml-2 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-bold uppercase tracking-wider border border-emerald-500/20">Corporate</span>
  </div>

  <!-- Company Info -->
  <div class="p-6 border-b border-slate-800/80 shrink-0">
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-emerald-600 to-blue-600 flex items-center justify-center text-white font-bold text-sm">
        <?= strtoupper(substr($company_name,0,2)) ?>
      </div>
      <div>
        <h3 class="font-bold text-sm text-white truncate max-w-[140px]"><?= htmlspecialchars($company_name) ?></h3>
        <p class="text-xs text-slate-500 truncate max-w-[140px]"><?= htmlspecialchars($profile['industry']) ?></p>
      </div>
    </div>
  </div>

  <!-- Nav -->
  <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
    <div class="px-3 mb-2"><p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Corporate Portal</p></div>
    <?php foreach ($tabs_config as $key => $data): ?>
    <a href="?tab=<?= $key ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group <?= $tab===$key ? 'bg-emerald-600/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' ?>">
      <i data-lucide="<?= $data['icon'] ?>" class="w-5 h-5 <?= $tab===$key ? 'text-emerald-400' : 'text-slate-500 group-hover:text-slate-300' ?>"></i>
      <div class="flex-1">
        <div class="text-sm font-semibold"><?= $data['title'] ?></div>
      </div>
      <?php if ($tab===$key): ?><div class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(16,185,129,.8)]"></div><?php endif; ?>
    </a>
    <?php endforeach; ?>
  </nav>

  <div class="p-4 border-t border-slate-800/80 shrink-0 space-y-2">
    <a href="udemy.php" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 transition">
      <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Main
    </a>
    <a href="udemy_auth.php?action=logout" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-red-400/60 hover:text-red-400 hover:bg-red-500/10 transition">
      <i data-lucide="log-out" class="w-4 h-4"></i> Logout
    </a>
  </div>
</aside>

<!-- ═══ MAIN CONTENT ═══ -->
<main class="flex-1 flex flex-col h-screen overflow-hidden">
  <!-- Topbar -->
  <header class="h-20 glass border-b border-slate-800/80 flex items-center justify-between px-8 shrink-0 z-10">
    <div>
      <h1 class="text-xl font-bold text-white"><?= $tabs_config[$tab]['title'] ?? 'Dashboard' ?></h1>
      <p class="text-xs text-slate-400 mt-0.5"><?= $tabs_config[$tab]['desc'] ?? '' ?></p>
    </div>
    <div class="flex items-center gap-3">
      <span class="text-xs text-slate-500"><?= htmlspecialchars($user_email) ?></span>
      <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-xs font-bold">
        <?= strtoupper(substr($user_name,0,1)) ?>
      </div>
    </div>
  </header>

  <!-- Flash -->
  <?php if ($msg): ?>
  <div class="mx-8 mt-4 glass rounded-xl p-4 flex items-start gap-3 fade-up <?= $msg_type==='error' ? 'bg-red-500/10 text-red-300' : 'bg-emerald-500/10 text-emerald-300' ?>">
    <i data-lucide="<?= $msg_type==='error' ? 'alert-circle' : 'check-circle' ?>" class="w-5 h-5 shrink-0 mt-0.5"></i>
    <span class="text-sm"><?= htmlspecialchars($msg) ?></span>
  </div>
  <?php endif; ?>

  <div class="flex-1 overflow-y-auto p-8">
    <div class="max-w-6xl mx-auto fade-up">

<?php if ($tab === 'dashboard'): ?>
<!-- ═══ DASHBOARD ═══ -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
  <div class="glass p-6 rounded-2xl border-l-4 border-l-emerald-500">
    <div class="text-sm font-semibold text-slate-400 mb-2">Video Courses</div>
    <div class="flex items-end justify-between">
      <p class="text-3xl font-bold text-white"><?= $video_count ?></p>
      <i data-lucide="play-circle" class="w-6 h-6 text-emerald-500/50"></i>
    </div>
  </div>
  <div class="glass p-6 rounded-2xl border-l-4 border-l-blue-500">
    <div class="text-sm font-semibold text-slate-400 mb-2">Online Classes</div>
    <div class="flex items-end justify-between">
      <p class="text-3xl font-bold text-white"><?= $class_count ?></p>
      <i data-lucide="video" class="w-6 h-6 text-blue-500/50"></i>
    </div>
  </div>
  <div class="glass p-6 rounded-2xl border-l-4 border-l-amber-500">
    <div class="text-sm font-semibold text-slate-400 mb-2">Total Spend</div>
    <div class="flex items-end justify-between">
      <p class="text-3xl font-bold text-white">₹<?= number_format($total_spend) ?></p>
      <i data-lucide="indian-rupee" class="w-6 h-6 text-amber-500/50"></i>
    </div>
  </div>
  <div class="glass p-6 rounded-2xl border-l-4 border-l-violet-500">
    <div class="text-sm font-semibold text-slate-400 mb-2">Active Sessions</div>
    <div class="flex items-end justify-between">
      <p class="text-3xl font-bold text-white"><?= $active_classes ?></p>
      <i data-lucide="activity" class="w-6 h-6 text-violet-500/50"></i>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
  <a href="?tab=videos" class="glass p-6 rounded-2xl border border-slate-700/50 hover:border-emerald-500/30 transition group cursor-pointer block">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center group-hover:bg-emerald-500/20 transition">
        <i data-lucide="play-circle" class="w-7 h-7 text-emerald-400"></i>
      </div>
      <div>
        <h3 class="font-bold text-white text-lg">Purchase Video Access</h3>
        <p class="text-xs text-slate-400 mt-1">Browse courses and get instant access after payment</p>
      </div>
    </div>
  </a>
  <a href="?tab=classes" class="glass p-6 rounded-2xl border border-slate-700/50 hover:border-blue-500/30 transition group cursor-pointer block">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center group-hover:bg-blue-500/20 transition">
        <i data-lucide="video" class="w-7 h-7 text-blue-400"></i>
      </div>
      <div>
        <h3 class="font-bold text-white text-lg">Book Online Class</h3>
        <p class="text-xs text-slate-400 mt-1">Auto-assigned trainer + Zoom meeting after payment</p>
      </div>
    </div>
  </a>
</div>

<!-- My Videos -->
<?php if (!empty($my_videos)): ?>
<h2 class="text-lg font-bold text-white mb-4">My Video Courses</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
  <?php foreach (array_slice($my_videos, 0, 3) as $v): ?>
  <div class="glass rounded-2xl overflow-hidden border border-slate-700/50 group">
    <div class="h-36 bg-slate-800 relative overflow-hidden">
      <img src="<?= htmlspecialchars($v['image']) ?>" alt="" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
      <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 to-transparent"></div>
      <span class="absolute bottom-3 left-3 text-xs font-bold text-emerald-400 flex items-center gap-1"><i data-lucide="check-circle" class="w-3 h-3"></i> Purchased</span>
    </div>
    <div class="p-4">
      <h3 class="font-bold text-white text-sm line-clamp-1"><?= htmlspecialchars($v['title']) ?></h3>
      <p class="text-[11px] text-slate-500 mt-1"><?= htmlspecialchars($v['instructor_name']) ?></p>
      <a href="udemy_player.php?course_id=<?= $v['course_id'] ?>" class="mt-3 w-full py-2 bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 font-bold rounded-lg text-xs text-center block transition">
        <i data-lucide="play" class="w-3 h-3 inline"></i> Watch Now
      </a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Upcoming Zoom Classes -->
<?php
$upcoming = array_filter($my_classes, fn($c) => $c['class_status'] === 'scheduled');
if (!empty($upcoming)):
?>
<h2 class="text-lg font-bold text-white mb-4">Upcoming Zoom Classes</h2>
<div class="space-y-3 mb-8">
  <?php foreach ($upcoming as $c): ?>
  <div class="glass rounded-2xl p-5 border border-slate-700/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center"><i data-lucide="video" class="w-6 h-6 text-cyan-400"></i></div>
      <div>
        <h3 class="font-bold text-white"><?= htmlspecialchars($c['title']) ?></h3>
        <p class="text-xs text-slate-400 mt-1">Trainer: <?= htmlspecialchars($c['trainer_name'] ?? 'Pending') ?> · <?= date('M d, Y', strtotime($c['preferred_date'])) ?> at <?= date('h:i A', strtotime($c['preferred_time'])) ?></p>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <div class="text-right">
        <p class="text-xs text-slate-500">Zoom ID</p>
        <p class="text-sm font-mono font-bold text-cyan-400"><?= htmlspecialchars($c['zoom_meeting_id']) ?></p>
      </div>
      <a href="<?= htmlspecialchars($c['zoom_link']) ?>" target="_blank"
        class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold rounded-lg transition flex items-center gap-1.5">
        <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Join Meeting
      </a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>


<?php elseif ($tab === 'videos'): ?>
<!-- ═══ VIDEO ACCESS ═══ -->
<h2 class="text-lg font-bold text-white mb-2">Available Courses</h2>
<p class="text-sm text-slate-400 mb-6">Purchase access to watch video courses. Access granted instantly after payment.</p>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
  <?php foreach ($courses as $c):
    $has = intval($c['has_access']) > 0;
  ?>
  <div class="glass rounded-2xl overflow-hidden border border-slate-700/50 hover:border-emerald-500/20 transition group">
    <div class="h-40 bg-slate-800 relative overflow-hidden">
      <img src="<?= htmlspecialchars($c['image']) ?>" alt="" class="w-full h-full object-cover opacity-75 group-hover:opacity-100 transition">
      <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 to-transparent"></div>
      <span class="absolute top-3 right-3 px-2 py-1 bg-slate-900/80 text-amber-400 text-[10px] font-bold rounded-lg flex items-center gap-1">
        <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i> <?= $c['rating'] ?>
      </span>
      <?php if ($has): ?>
      <span class="absolute top-3 left-3 px-2 py-1 bg-emerald-500/90 text-white text-[10px] font-bold rounded-lg">PURCHASED</span>
      <?php endif; ?>
    </div>
    <div class="p-5">
      <p class="text-[10px] text-violet-400 font-bold uppercase tracking-wider mb-1"><?= htmlspecialchars($c['category_name'] ?? 'General') ?></p>
      <h3 class="font-bold text-white text-sm line-clamp-2 min-h-[40px]"><?= htmlspecialchars($c['title']) ?></h3>
      <p class="text-[11px] text-slate-500 mt-1"><?= htmlspecialchars($c['instructor_name']) ?></p>
      <div class="flex items-center justify-between mt-4 pt-3 border-t border-slate-800">
        <span class="text-lg font-bold text-white">₹<?= number_format($c['price'], 0) ?></span>
        <?php if ($has): ?>
          <a href="udemy_player.php?course_id=<?= $c['id'] ?>" class="px-4 py-2 bg-emerald-600/20 text-emerald-400 font-bold rounded-lg text-xs hover:bg-emerald-600/30 transition flex items-center gap-1.5">
            <i data-lucide="play" class="w-3.5 h-3.5"></i> Watch
          </a>
        <?php else: ?>
          <a href="udemy_corp_payment.php?type=video_access&ref_id=<?= $c['id'] ?>&amount=<?= $c['price'] ?>&item=<?= urlencode($c['title']) ?>"
            class="px-4 py-2 bg-gradient-to-r from-emerald-600 to-blue-600 text-white font-bold rounded-lg text-xs hover:opacity-90 transition flex items-center gap-1.5">
            <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Buy Access
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- My Videos -->
<?php if (!empty($my_videos)): ?>
<h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
  <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400"></i> My Purchased Videos
</h2>
<div class="bg-slate-900/60 rounded-xl border border-slate-800 overflow-hidden">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-800/50 text-slate-400 border-b border-slate-800">
      <tr><th class="px-6 py-3 font-semibold">#</th><th class="px-6 py-3 font-semibold">Course</th><th class="px-6 py-3 font-semibold">Instructor</th><th class="px-6 py-3 font-semibold">Purchased</th><th class="px-6 py-3 font-semibold text-right">Action</th></tr>
    </thead>
    <tbody class="divide-y divide-slate-800/50 text-slate-300">
      <?php foreach ($my_videos as $i => $v): ?>
      <tr class="hover:bg-slate-800/20 transition">
        <td class="px-6 py-3"><?= $i+1 ?></td>
        <td class="px-6 py-3 font-medium text-white"><?= htmlspecialchars($v['title']) ?></td>
        <td class="px-6 py-3"><?= htmlspecialchars($v['instructor_name']) ?></td>
        <td class="px-6 py-3 text-xs"><?= date('M d, Y', strtotime($v['granted_at'])) ?></td>
        <td class="px-6 py-3 text-right">
          <a href="udemy_player.php?course_id=<?= $v['course_id'] ?>" class="text-emerald-400 hover:underline text-xs font-bold">▶ Watch</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>


<?php elseif ($tab === 'classes'): ?>
<!-- ═══ ONLINE CLASSES ═══ -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-8 mb-10">
  <!-- Request Form -->
  <div class="lg:col-span-3 glass rounded-2xl p-8 border border-slate-700/50">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center"><i data-lucide="video" class="w-5 h-5 text-blue-400"></i></div>
      <div>
        <h2 class="font-bold text-white text-lg">Request Online Class</h2>
        <p class="text-xs text-slate-500">Trainer auto-assigned based on skill match · Zoom ID after payment</p>
      </div>
    </div>
    <form method="POST" class="space-y-5">
      <input type="hidden" name="action" value="request_online_class">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Class Title <span class="text-red-400">*</span></label>
          <input type="text" name="class_title" required placeholder="e.g. Advanced Python for Data Science"
            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Required Skills <span class="text-red-400">*</span></label>
          <input type="text" name="skills_required" required placeholder="e.g. Python, Machine Learning, TensorFlow"
            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
          <p class="text-[11px] text-slate-600 mt-1">Comma-separated. Used to auto-match the best trainer.</p>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Participants</label>
          <input type="number" name="participants" value="10" min="1"
            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-blue-500 transition">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Duration (Hours)</label>
          <select name="duration_hours" class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-blue-500 transition">
            <option value="1">1 Hour</option>
            <option value="2" selected>2 Hours</option>
            <option value="3">3 Hours</option>
            <option value="4">4 Hours</option>
            <option value="8">Full Day (8 Hours)</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Preferred Date <span class="text-red-400">*</span></label>
          <input type="date" name="preferred_date" required
            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-blue-500 transition">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Preferred Time</label>
          <input type="time" name="preferred_time" value="10:00"
            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-blue-500 transition">
        </div>
      </div>
      <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2">
        <i data-lucide="send" class="w-4 h-4"></i> Submit & Auto-Assign Trainer
      </button>
    </form>
  </div>

  <!-- How it works -->
  <div class="lg:col-span-2 space-y-4">
    <div class="glass rounded-2xl p-6 border border-slate-700/50">
      <h3 class="font-bold text-white mb-4 flex items-center gap-2"><i data-lucide="zap" class="w-4 h-4 text-amber-400"></i> How It Works</h3>
      <div class="space-y-4">
        <div class="flex gap-3"><div class="w-7 h-7 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xs font-bold shrink-0">1</div><div><p class="text-sm font-medium text-white">Submit Request</p><p class="text-[11px] text-slate-500">Fill in your training requirements</p></div></div>
        <div class="flex gap-3"><div class="w-7 h-7 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-xs font-bold shrink-0">2</div><div><p class="text-sm font-medium text-white">Auto-Assign Trainer</p><p class="text-[11px] text-slate-500">System matches the best-fit verified trainer</p></div></div>
        <div class="flex gap-3"><div class="w-7 h-7 rounded-full bg-amber-500/20 flex items-center justify-center text-amber-400 text-xs font-bold shrink-0">3</div><div><p class="text-sm font-medium text-white">Complete Payment</p><p class="text-[11px] text-slate-500">Pay via Razorpay secure checkout</p></div></div>
        <div class="flex gap-3"><div class="w-7 h-7 rounded-full bg-cyan-500/20 flex items-center justify-center text-cyan-400 text-xs font-bold shrink-0">4</div><div><p class="text-sm font-medium text-white">Get Zoom Meeting ID</p><p class="text-[11px] text-slate-500">Join the live session at scheduled time</p></div></div>
      </div>
    </div>
  </div>
</div>

<!-- My Classes List -->
<?php if (!empty($my_classes)): ?>
<h2 class="text-lg font-bold text-white mb-4">My Online Classes</h2>
<div class="space-y-4">
  <?php foreach ($my_classes as $c):
    $status_cls = match($c['class_status']){
      'scheduled'=>'status-scheduled','completed'=>'status-completed','trainer_assigned','payment_pending'=>'status-assigned',
      default=>'status-pending'
    };
  ?>
  <div class="glass rounded-2xl p-5 border border-slate-700/50">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center shrink-0">
          <i data-lucide="video" class="w-6 h-6 text-blue-400"></i>
        </div>
        <div>
          <h3 class="font-bold text-white"><?= htmlspecialchars($c['title']) ?></h3>
          <p class="text-xs text-slate-400 mt-1">
            <?= $c['trainer_name'] ? 'Trainer: <span class="text-emerald-400 font-semibold">' . htmlspecialchars($c['trainer_name']) . '</span>' : '<span class="text-amber-400">Awaiting trainer assignment</span>' ?>
            · <?= $c['preferred_date'] ? date('M d, Y', strtotime($c['preferred_date'])) : '' ?>
            · <?= $c['duration_hours'] ?>h
            · <?= $c['participants'] ?> participants
          </p>
          <div class="flex items-center gap-3 mt-2">
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $status_cls ?>"><?= ucfirst(str_replace('_',' ',$c['class_status'])) ?></span>
            <span class="text-xs text-slate-500">₹<?= number_format($c['amount']) ?></span>
          </div>
        </div>
      </div>
      <div class="flex items-center gap-3 shrink-0">
        <?php if ($c['class_status'] === 'trainer_assigned' && $c['payment_status'] === 'unpaid'): ?>
          <a href="udemy_corp_payment.php?type=online_class&ref_id=<?= $c['id'] ?>&amount=<?= $c['amount'] ?>&item=<?= urlencode($c['title'] . ' - Online Class') ?>"
            class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-bold rounded-lg text-xs hover:opacity-90 transition flex items-center gap-1.5 shadow-lg shadow-blue-500/20">
            <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Pay & Get Zoom ID
          </a>
        <?php elseif ($c['class_status'] === 'scheduled' && !empty($c['zoom_meeting_id'])): ?>
          <div class="text-right mr-3">
            <p class="text-[10px] text-slate-500 uppercase tracking-wider font-bold">Zoom ID</p>
            <p class="text-sm font-mono font-bold text-cyan-400"><?= htmlspecialchars($c['zoom_meeting_id']) ?></p>
            <p class="text-[10px] text-slate-500">Pass: <?= htmlspecialchars($c['zoom_passcode']) ?></p>
          </div>
          <a href="<?= htmlspecialchars($c['zoom_link']) ?>" target="_blank"
            class="px-4 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-lg text-xs transition flex items-center gap-1.5">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Join
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>


<?php elseif ($tab === 'payments'): ?>
<!-- ═══ PAYMENTS ═══ -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
  <div class="glass p-6 rounded-2xl border-l-4 border-l-emerald-500 text-center">
    <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Total Paid</p>
    <p class="text-3xl font-bold text-white">₹<?= number_format($total_spend) ?></p>
  </div>
  <div class="glass p-6 rounded-2xl border-l-4 border-l-blue-500 text-center">
    <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Transactions</p>
    <p class="text-3xl font-bold text-white"><?= count($payments) ?></p>
  </div>
  <div class="glass p-6 rounded-2xl border-l-4 border-l-violet-500 text-center">
    <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Payment Method</p>
    <p class="text-3xl font-bold text-white">Razorpay</p>
  </div>
</div>

<?php if (!empty($payments)): ?>
<div class="bg-slate-900/60 rounded-xl border border-slate-800 overflow-hidden">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-800/50 text-slate-400 border-b border-slate-800">
      <tr><th class="px-6 py-3 font-semibold">#</th><th class="px-6 py-3 font-semibold">Transaction ID</th><th class="px-6 py-3 font-semibold">Type</th><th class="px-6 py-3 font-semibold">Amount</th><th class="px-6 py-3 font-semibold">Card</th><th class="px-6 py-3 font-semibold">Status</th><th class="px-6 py-3 font-semibold">Date</th></tr>
    </thead>
    <tbody class="divide-y divide-slate-800/50 text-slate-300">
      <?php foreach ($payments as $i => $p): ?>
      <tr class="hover:bg-slate-800/20 transition">
        <td class="px-6 py-3"><?= $i+1 ?></td>
        <td class="px-6 py-3 font-mono text-xs text-white"><?= htmlspecialchars($p['transaction_id']) ?></td>
        <td class="px-6 py-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $p['payment_type']==='video_access'?'bg-emerald-500/10 text-emerald-400':'bg-blue-500/10 text-blue-400' ?>"><?= ucfirst(str_replace('_',' ',$p['payment_type'])) ?></span></td>
        <td class="px-6 py-3 font-bold text-white">₹<?= number_format($p['amount'],2) ?></td>
        <td class="px-6 py-3 text-xs">**** <?= $p['card_last4'] ?></td>
        <td class="px-6 py-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold status-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
        <td class="px-6 py-3 text-xs"><?= $p['paid_at'] ? date('M d, Y H:i', strtotime($p['paid_at'])) : '—' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
<div class="glass rounded-2xl p-12 text-center">
  <i data-lucide="credit-card" class="w-12 h-12 mx-auto text-slate-600 mb-4"></i>
  <p class="text-slate-500">No payment records yet. Purchase a video course or book an online class to get started.</p>
</div>
<?php endif; ?>


<?php elseif ($tab === 'reviews'): ?>
<!-- ═══ REVIEWS ═══ -->
<style>
.star-btn { cursor:pointer; transition:transform .15s,color .15s; }
.star-btn:hover,.star-btn.active { color:#f59e0b !important; transform:scale(1.2); }
.star-row:hover .star-btn { color:#fbbf24; }
.star-row .star-btn:hover ~ .star-btn { color:#475569 !important; transform:scale(1); }
.review-card { transition:border-color .2s,box-shadow .2s; }
.review-card:hover { border-color:rgba(16,185,129,.3); box-shadow:0 0 0 1px rgba(16,185,129,.1); }
</style>

<?php if (empty($my_instructors)): ?>
<div class="glass rounded-2xl p-16 text-center border border-slate-700/50">
  <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-slate-800 flex items-center justify-center">
    <i data-lucide="star" class="w-10 h-10 text-slate-600"></i>
  </div>
  <h3 class="text-lg font-bold text-white mb-2">No Instructors Yet</h3>
  <p class="text-slate-400 text-sm max-w-md mx-auto">Once you purchase a video course or book an online class with an assigned trainer, you can leave reviews here.</p>
  <div class="flex items-center justify-center gap-4 mt-6">
    <a href="?tab=videos" class="px-5 py-2.5 bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 font-bold rounded-xl text-sm transition">Browse Courses</a>
    <a href="?tab=classes" class="px-5 py-2.5 bg-blue-600/20 hover:bg-blue-600/30 text-blue-400 font-bold rounded-xl text-sm transition">Book a Class</a>
  </div>
</div>
<?php else: ?>

<div class="mb-6">
  <h2 class="text-lg font-bold text-white">Rate Your Instructors</h2>
  <p class="text-sm text-slate-400 mt-1">Only instructors who have taught your team are listed below.</p>
</div>

<div class="grid grid-cols-1 gap-6">
<?php foreach ($my_instructors as $key => $inst):
    $inst_id   = intval($inst['instructor_id']);
    $inst_type = htmlspecialchars($inst['instructor_type']);
    $review_key = $inst_id . '_' . $inst['instructor_type'];
    $existing  = $my_reviews[$review_key] ?? null;
    $avg_r     = $inst['avg_rating'] ? round(floatval($inst['avg_rating']), 1) : null;
    $is_trainer = $inst['instructor_type'] === 'trainer';
?>
<div class="glass review-card rounded-2xl p-6 border border-slate-700/50">
  <div class="flex flex-col lg:flex-row gap-6">

    <!-- Instructor Info -->
    <div class="lg:w-64 shrink-0">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr <?= $is_trainer ? 'from-blue-600 to-cyan-600' : 'from-violet-600 to-pink-600' ?> flex items-center justify-center text-white font-bold text-lg shadow-lg">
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
      <p class="text-[11px] text-slate-500 leading-relaxed">
        <?= $is_trainer && $inst['experience_years'] ? $inst['experience_years'] . ' yrs experience · ' : '' ?>
        <?= htmlspecialchars(substr($inst['bio'] ?: '', 0, 80)) . (strlen($inst['bio'] ?: '') > 80 ? '…' : '') ?>
      </p>
      <?php if (!empty($inst['context_title'])): ?>
      <div class="mt-3 px-3 py-1.5 rounded-lg bg-slate-900/60 border border-slate-800">
        <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">For Session</p>
        <p class="text-xs text-slate-300 mt-0.5 truncate"><?= htmlspecialchars($inst['context_title']) ?></p>
      </div>
      <?php endif; ?>
      <!-- Overall rating badge -->
      <?php if ($avg_r): ?>
      <div class="mt-3 flex items-center gap-2">
        <div class="flex">
          <?php for ($s=1;$s<=5;$s++): ?>
          <svg class="w-3.5 h-3.5 <?= $s<=$avg_r ? 'text-amber-400' : 'text-slate-600' ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          <?php endfor; ?>
        </div>
        <span class="text-xs text-amber-400 font-bold"><?= $avg_r ?></span>
        <span class="text-[10px] text-slate-500">(<?= intval($inst['review_count']) ?> reviews)</span>
      </div>
      <?php endif; ?>
    </div>

    <!-- Review Form -->
    <div class="flex-1">
      <?php if ($existing): ?>
      <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-500/5 border border-emerald-500/20 flex items-start gap-2">
        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
        <p class="text-xs text-emerald-300">You've already reviewed this instructor. You can update your review below.</p>
      </div>
      <?php endif; ?>

      <form method="POST" id="review-form-<?= $inst_id ?>_<?= $inst['instructor_type'] ?>">
        <input type="hidden" name="action" value="submit_review">
        <input type="hidden" name="instructor_id" value="<?= $inst_id ?>">
        <input type="hidden" name="instructor_type" value="<?= $inst_type ?>">
        <input type="hidden" name="rating" value="<?= $existing ? intval($existing['rating']) : 5 ?>" id="rating-val-<?= $inst_id ?>_<?= $inst['instructor_type'] ?>">

        <!-- Star Rating -->
        <div class="mb-5">
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Your Rating</label>
          <div class="star-row flex items-center gap-1" id="stars-<?= $inst_id ?>_<?= $inst['instructor_type'] ?>">
            <?php $cur_rating = $existing ? intval($existing['rating']) : 5; ?>
            <?php for ($s = 1; $s <= 5; $s++): ?>
            <button type="button"
              class="star-btn w-9 h-9 <?= $s <= $cur_rating ? 'text-amber-400' : 'text-slate-600' ?> <?= $s <= $cur_rating ? 'active' : '' ?>"
              onclick="setRating('<?= $inst_id ?>_<?= $inst['instructor_type'] ?>', <?= $s ?>)"
              title="<?= $s ?> star<?= $s>1?'s':'' ?>">
              <svg fill="currentColor" viewBox="0 0 20 20" class="w-full h-full"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </button>
            <?php endfor; ?>
            <span class="ml-3 text-sm font-semibold text-amber-400" id="rating-label-<?= $inst_id ?>_<?= $inst['instructor_type'] ?>">
              <?= ['','Poor','Fair','Good','Great','Excellent!'][$cur_rating] ?>
            </span>
          </div>
        </div>

        <!-- Comment -->
        <div class="mb-5">
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Your Review <span class="text-red-400">*</span></label>
          <textarea name="comment" required rows="4"
            placeholder="Share your experience with this instructor – what did they teach well, what could be improved..."
            class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/30 transition resize-none"
          ><?= $existing ? htmlspecialchars($existing['comment']) : '' ?></textarea>
        </div>

        <button type="submit"
          class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-bold rounded-xl text-sm shadow-lg shadow-amber-500/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
          <i data-lucide="send" class="w-4 h-4"></i>
          <?= $existing ? 'Update Review' : 'Submit Review' ?>
        </button>
      </form>
    </div>
  </div>

  <?php if ($existing): ?>
  <!-- Previous Review Display -->
  <div class="mt-5 pt-5 border-t border-slate-800">
    <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Your Previous Review</p>
    <div class="flex items-center gap-1 mb-2">
      <?php for ($s=1;$s<=5;$s++): ?>
      <svg class="w-4 h-4 <?= $s<=intval($existing['rating']) ? 'text-amber-400' : 'text-slate-700' ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
      <?php endfor; ?>
      <span class="ml-2 text-xs text-slate-500"><?= date('M d, Y', strtotime($existing['created_at'])) ?></span>
    </div>
    <p class="text-sm text-slate-300 leading-relaxed"><?= htmlspecialchars($existing['comment']) ?></p>
  </div>
  <?php endif; ?>
</div>
<?php endforeach; ?>
</div>

<script>
const ratingLabels = ['','Poor','Fair','Good','Great','Excellent!'];
function setRating(key, val) {
    document.getElementById('rating-val-' + key).value = val;
    document.getElementById('rating-label-' + key).textContent = ratingLabels[val];
    const stars = document.querySelectorAll('#stars-' + key + ' .star-btn');
    stars.forEach((btn, idx) => {
        btn.classList.toggle('active', idx < val);
        btn.style.color = idx < val ? '#f59e0b' : '#475569';
    });
}
// Hover effect
document.querySelectorAll('.star-row').forEach(row => {
    const key = row.id.replace('stars-', '');
    const stars = row.querySelectorAll('.star-btn');
    stars.forEach((btn, idx) => {
        btn.addEventListener('mouseenter', () => {
            stars.forEach((b, i) => { b.style.color = i <= idx ? '#fbbf24' : '#475569'; });
            row.querySelector + '';
            const lbl = document.getElementById('rating-label-' + key);
            if (lbl) lbl.textContent = ratingLabels[idx + 1] + '?';
        });
        btn.addEventListener('mouseleave', () => {
            const cur = parseInt(document.getElementById('rating-val-' + key).value);
            stars.forEach((b, i) => { b.style.color = i < cur ? '#f59e0b' : '#475569'; });
            const lbl = document.getElementById('rating-label-' + key);
            if (lbl) lbl.textContent = ratingLabels[cur];
        });
    });
});
</script>
<?php endif; ?>


<?php elseif ($tab === 'profile'): ?>
<!-- ═══ PROFILE ═══ -->
<div class="glass rounded-2xl p-8 border border-slate-700/50 max-w-3xl">
  <div class="flex items-center gap-4 mb-8">
    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-blue-600 flex items-center justify-center text-white font-bold text-xl">
      <?= strtoupper(substr($company_name,0,2)) ?>
    </div>
    <div>
      <h2 class="text-xl font-bold text-white"><?= htmlspecialchars($company_name) ?></h2>
      <p class="text-sm text-slate-400"><?= htmlspecialchars($profile['industry']) ?> · <?= htmlspecialchars($profile['company_size']) ?> employees</p>
    </div>
    <a href="udemy_corp_profile.php" class="ml-auto px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-lg transition flex items-center gap-1.5">
      <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit Profile
    </a>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <?php
    $fields = [
      ['Contact Person', $profile['contact_person'], 'user'],
      ['Email', $user_email, 'mail'],
      ['Phone', $profile['phone'], 'phone'],
      ['GST Number', $profile['gst_number'] ?: '—', 'file-text'],
      ['Website', $profile['website'] ?: '—', 'globe'],
      ['Member Since', date('M d, Y', strtotime($profile['created_at'])), 'calendar'],
    ];
    foreach ($fields as [$label, $value, $icon]):
    ?>
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center shrink-0"><i data-lucide="<?= $icon ?>" class="w-4 h-4 text-slate-500"></i></div>
      <div>
        <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider"><?= $label ?></p>
        <p class="text-sm text-white font-medium"><?= htmlspecialchars($value) ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($profile['address'])): ?>
  <div class="mt-6 pt-6 border-t border-slate-800">
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center shrink-0"><i data-lucide="map-pin" class="w-4 h-4 text-slate-500"></i></div>
      <div>
        <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Address</p>
        <p class="text-sm text-white font-medium"><?= nl2br(htmlspecialchars($profile['address'])) ?></p>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php endif; ?>

    </div>
  </div>
</main>

<script>lucide.createIcons();</script>
</body>
</html>
