<?php
session_start();
require_once "db.php";

// --- Ensure table & columns exist ---
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_training_opportunities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_name` VARCHAR(255) NOT NULL DEFAULT '',
    `title` VARCHAR(255) NOT NULL DEFAULT '',
    `tags` VARCHAR(255) DEFAULT '',
    `mode` VARCHAR(100) DEFAULT 'Online',
    `participants` INT DEFAULT 20,
    `duration` VARCHAR(100) DEFAULT '4 Weeks',
    `budget` INT DEFAULT 0,
    `deadline` DATE DEFAULT NULL,
    `status` VARCHAR(50) DEFAULT 'matching',
    `assigned_trainer_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$opp_cols = [
    'deadline'            => "ADD COLUMN `deadline` DATE DEFAULT NULL",
    'assigned_trainer_id' => "ADD COLUMN `assigned_trainer_id` INT DEFAULT NULL",
    'tags'                => "ADD COLUMN `tags` VARCHAR(255) DEFAULT ''",
    'participants'        => "ADD COLUMN `participants` INT DEFAULT 20",
    'duration'            => "ADD COLUMN `duration` VARCHAR(100) DEFAULT '4 Weeks'",
    'company_name'        => "ADD COLUMN `company_name` VARCHAR(255) DEFAULT ''"
];
foreach ($opp_cols as $col => $ddl) {
    $chk = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_training_opportunities` LIKE '$col'");
    if ($chk && mysqli_num_rows($chk) == 0) {
        mysqli_query($conn, "ALTER TABLE `udemy_training_opportunities` $ddl");
    }
}

// --- Handle POST ---
$msg      = '';
$msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'submit_request') {
        $company      = mysqli_real_escape_string($conn, trim($_POST['company_name']));
        $title        = mysqli_real_escape_string($conn, trim($_POST['title']));
        $tags         = mysqli_real_escape_string($conn, trim($_POST['tags']));
        $mode         = mysqli_real_escape_string($conn, $_POST['mode']);
        $participants = intval($_POST['participants']);
        $duration     = mysqli_real_escape_string($conn, trim($_POST['duration']));
        $budget       = intval($_POST['budget']);
        $deadline     = mysqli_real_escape_string($conn, $_POST['deadline']);

        if (empty($company) || empty($title) || empty($tags) || empty($deadline)) {
            $msg = "Please fill in all required fields.";
            $msg_type = 'error';
        } else {
            mysqli_query($conn, "INSERT INTO `udemy_training_opportunities`
                (company_name, title, tags, mode, participants, duration, budget, deadline, status, created_at)
                VALUES ('$company','$title','$tags','$mode',$participants,'$duration',$budget,'$deadline','matching',NOW())");
            $msg = "Training request submitted! The admin will review and assign a trainer shortly.";
        }
    }
}

// --- Fetch requests ---
$all_requests = [];
$rq = mysqli_query($conn, "SELECT o.*, u.name AS trainer_name, tp.designation, tp.experience_years, tp.skills AS trainer_skills
    FROM udemy_training_opportunities o
    LEFT JOIN udemy_users u ON u.id = o.assigned_trainer_id
    LEFT JOIN udemy_trainer_profiles tp ON tp.user_id = o.assigned_trainer_id
    ORDER BY o.created_at DESC");
if ($rq) while ($r = mysqli_fetch_assoc($rq)) $all_requests[] = $r;

// --- Fetch verified trainers ---
$trainers = [];
$tq = mysqli_query($conn, "SELECT u.name, tp.designation, tp.experience_years, tp.skills,
    (SELECT AVG(rating) FROM udemy_trainer_feedback WHERE trainer_id=tp.user_id) AS avg_rating
    FROM udemy_trainer_profiles tp
    JOIN udemy_users u ON u.id=tp.user_id
    WHERE tp.is_verified=1 ORDER BY avg_rating DESC");
if ($tq) while ($t = mysqli_fetch_assoc($tq)) $trainers[] = $t;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Corporate Training Portal | Udemy for Enterprise</title>
<meta name="description" content="Submit and track corporate training requests. Our admin matches you with verified expert trainers.">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body { font-family:'Outfit',sans-serif; }
.glass { background:rgba(15,23,42,.55); backdrop-filter:blur(18px); -webkit-backdrop-filter:blur(18px); border:1px solid rgba(255,255,255,.06); }
.hero-bg { background: radial-gradient(circle at 80% 10%,rgba(139,92,246,.15) 0%,transparent 55%), radial-gradient(circle at 10% 85%,rgba(6,182,212,.10) 0%,transparent 50%), #0b0f19; }
@keyframes fadeUp { from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)} }
.fade-up { animation:fadeUp .5s ease forwards; }
.sb-matching  { background:rgba(251,191,36,.12); color:#fbbf24; border:1px solid rgba(251,191,36,.25); }
.sb-assigned  { background:rgba(52,211,153,.12);  color:#34d399; border:1px solid rgba(52,211,153,.25); }
.sb-completed { background:rgba(99,102,241,.12);  color:#818cf8; border:1px solid rgba(99,102,241,.25); }
</style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col hero-bg">

<!-- Navbar -->
<header class="bg-[#0f172a]/80 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
    <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold text-white shrink-0">
      <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg">U</span>
      <span>udemy</span>
    </a>
    <div class="flex items-center gap-3">
      <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-cyan-600/10 border border-cyan-500/20 text-cyan-400 text-xs font-bold uppercase tracking-widest">
        <i data-lucide="building-2" class="w-3.5 h-3.5"></i> Corporate Portal
      </span>
      <?php if (isset($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'corporate'): ?>
        <a href="udemy_corporate.php" class="text-sm font-bold text-emerald-400 hover:text-emerald-300 transition flex items-center gap-1.5">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Corporate Dashboard
        </a>
      <?php else: ?>
        <a href="udemy_auth.php?tab=login&redirect=udemy_corporate.php" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition flex items-center gap-1.5">
          <i data-lucide="log-in" class="w-4 h-4"></i> Corporate Sign In
        </a>
      <?php endif; ?>
      <a href="udemy.php" class="text-sm font-medium text-slate-400 hover:text-white transition">&larr; Back</a>
    </div>
  </div>
</header>

<main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12 space-y-14">

  <!-- Hero -->
  <section class="text-center space-y-5 fade-up">
    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-violet-600/10 border border-violet-500/20 text-violet-400 text-xs font-bold uppercase tracking-widest">
      <i data-lucide="briefcase" class="w-4 h-4"></i> Enterprise Learning Solutions
    </div>
    <h1 class="text-4xl sm:text-5xl font-black text-white leading-tight">
      Upskill your workforce with<br>
      <span class="text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-fuchsia-400">expert-led corporate training</span>
    </h1>
    <p class="text-slate-400 text-lg max-w-2xl mx-auto leading-relaxed">
      Submit your training requirement and our admin will match you with the most suitable verified trainer based on skills, experience, and ratings.
    </p>
    <div class="flex items-center justify-center gap-8 pt-2">
      <div class="text-center"><div class="text-3xl font-black text-violet-400"><?= count($trainers) ?>+</div><div class="text-xs text-slate-500 font-semibold mt-0.5">Verified Trainers</div></div>
      <div class="w-px h-10 bg-slate-800"></div>
      <div class="text-center"><div class="text-3xl font-black text-emerald-400"><?= count($all_requests) ?></div><div class="text-xs text-slate-500 font-semibold mt-0.5">Active Requests</div></div>
      <div class="w-px h-10 bg-slate-800"></div>
      <div class="text-center"><div class="text-3xl font-black text-cyan-400">100%</div><div class="text-xs text-slate-500 font-semibold mt-0.5">Placement Rate</div></div>
    </div>
  </section>

  <!-- Flash -->
  <?php if ($msg): ?>
  <div class="glass rounded-2xl p-4 flex items-start gap-3 fade-up <?= $msg_type==='error' ? 'bg-red-500/10 text-red-300' : 'bg-emerald-500/10 text-emerald-300' ?>">
    <i data-lucide="<?= $msg_type==='error' ? 'alert-circle' : 'check-circle' ?>" class="w-5 h-5 shrink-0 mt-0.5"></i>
    <span><?= htmlspecialchars($msg) ?></span>
  </div>
  <?php endif; ?>

  <!-- Form + Sidebar -->
  <section class="grid grid-cols-1 lg:grid-cols-5 gap-8 fade-up">

    <!-- Request Form -->
    <div class="lg:col-span-3 glass rounded-3xl p-8 space-y-6">
      <div class="flex items-center gap-3 mb-2">
        <div class="w-10 h-10 bg-violet-600/20 rounded-xl flex items-center justify-center"><i data-lucide="file-plus" class="w-5 h-5 text-violet-400"></i></div>
        <div>
          <h2 class="text-lg font-bold text-white">Submit Training Request</h2>
          <p class="text-xs text-slate-500">Fill in your requirements — admin will assign the best-fit trainer.</p>
        </div>
      </div>
      <form method="POST" class="space-y-5">
        <input type="hidden" name="action" value="submit_request">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Company Name <span class="text-red-400">*</span></label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="building-2" class="w-4 h-4"></i></span>
            <input type="text" name="company_name" required placeholder="e.g. TechCorp Solutions Pvt. Ltd."
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"></div>
          </div>

          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Program Title <span class="text-red-400">*</span></label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="graduation-cap" class="w-4 h-4"></i></span>
            <input type="text" name="title" required placeholder="e.g. Advanced React.js & Full Stack Workshop"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"></div>
          </div>

          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Required Skills / Topics <span class="text-red-400">*</span></label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="tag" class="w-4 h-4"></i></span>
            <input type="text" name="tags" required placeholder="e.g. React, Node.js, REST API, Python"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition"></div>
            <p class="text-[11px] text-slate-600 mt-1">Separate multiple skills with commas.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Delivery Mode</label>
            <select name="mode" class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition">
              <option>Live Online</option><option>Physical (On-Site)</option><option>Hybrid</option><option>Recorded / Self-Paced</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Participants</label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="users" class="w-4 h-4"></i></span>
            <input type="number" name="participants" value="20" min="1"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition"></div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Duration</label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="clock" class="w-4 h-4"></i></span>
            <input type="text" name="duration" value="4 Weeks" placeholder="e.g. 3 Days, 2 Weeks"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-violet-500 transition"></div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Budget (&#8377;)</label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="indian-rupee" class="w-4 h-4"></i></span>
            <input type="number" name="budget" value="50000" min="0"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition"></div>
          </div>

          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Target Start Date <span class="text-red-400">*</span></label>
            <div class="relative"><span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="calendar" class="w-4 h-4"></i></span>
            <input type="date" name="deadline" required
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 focus:outline-none focus:border-violet-500 transition"></div>
          </div>
        </div>

        <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold rounded-xl shadow-lg shadow-violet-500/20 transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-center gap-2">
          <i data-lucide="send" class="w-4 h-4"></i> Submit Training Request
        </button>
      </form>
    </div>

    <!-- Verified Trainer Showcase -->
    <div class="lg:col-span-2 space-y-4">
      <div class="flex items-center gap-2 mb-1">
        <i data-lucide="award" class="w-5 h-5 text-amber-400"></i>
        <h2 class="text-base font-bold text-white">Our Verified Trainers</h2>
      </div>
      <?php if (empty($trainers)): ?>
        <div class="glass rounded-2xl p-6 text-center text-slate-500 text-sm">
          <i data-lucide="users" class="w-8 h-8 mx-auto mb-3 opacity-40"></i>
          No verified trainers yet. Check back soon.
        </div>
      <?php else: ?>
        <?php foreach (array_slice($trainers, 0, 6) as $t):
          $rat = round($t['avg_rating'] ?? 4.5, 1);
          $sp  = implode(', ', array_slice(array_map('trim', explode(',', $t['skills'])), 0, 3));
        ?>
        <div class="glass rounded-2xl p-4 flex items-start gap-3 hover:border-violet-500/30 transition">
          <div class="w-10 h-10 bg-gradient-to-tr from-violet-500 to-fuchsia-500 rounded-xl flex items-center justify-center font-bold text-sm text-white shrink-0">
            <?= strtoupper(substr($t['name'],0,2)) ?>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2">
              <span class="font-semibold text-white text-sm truncate"><?= htmlspecialchars($t['name']) ?></span>
              <span class="text-xs text-amber-400 font-bold shrink-0">&#9733; <?= $rat ?></span>
            </div>
            <p class="text-[11px] text-slate-500 mt-0.5"><?= htmlspecialchars($t['designation'] ?? 'Trainer') ?> &middot; <?= $t['experience_years'] ?? 0 ?> yrs</p>
            <p class="text-[11px] text-violet-400 mt-1 truncate"><?= htmlspecialchars($sp) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  

</main>

<footer class="bg-slate-950 border-t border-slate-900 py-6 mt-auto">
  <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500">
    &copy; 2026 Udemy Corporate Training Portal &middot; University College of Engineering
  </div>
</footer>

<script>lucide.createIcons();</script>
</body>
</html>
