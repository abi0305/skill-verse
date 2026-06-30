<?php
session_start();
require_once "db.php";

// Auth gate – must be logged in as corporate
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'corporate') {
    header("Location: udemy_auth.php?tab=register");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? '';
$user_email= $_SESSION['user_email'] ?? '';

// Ensure table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_corporate_profiles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `company_name` VARCHAR(255) NOT NULL,
    `industry` VARCHAR(100) DEFAULT '',
    `company_size` VARCHAR(50) DEFAULT '',
    `contact_person` VARCHAR(100) DEFAULT '',
    `phone` VARCHAR(20) DEFAULT '',
    `gst_number` VARCHAR(50) DEFAULT '',
    `address` TEXT,
    `website` VARCHAR(255) DEFAULT '',
    `logo_url` VARCHAR(255) DEFAULT '',
    `is_profile_complete` TINYINT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Check if profile already exists
$existing = mysqli_query($conn, "SELECT * FROM udemy_corporate_profiles WHERE user_id=$user_id");
$profile = ($existing && mysqli_num_rows($existing) > 0) ? mysqli_fetch_assoc($existing) : null;

$msg = '';
$msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_profile') {
    $company   = mysqli_real_escape_string($conn, trim($_POST['company_name']));
    $industry  = mysqli_real_escape_string($conn, trim($_POST['industry']));
    $size      = mysqli_real_escape_string($conn, trim($_POST['company_size']));
    $contact   = mysqli_real_escape_string($conn, trim($_POST['contact_person']));
    $phone     = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $gst       = mysqli_real_escape_string($conn, trim($_POST['gst_number']));
    $address   = mysqli_real_escape_string($conn, trim($_POST['address']));
    $website   = mysqli_real_escape_string($conn, trim($_POST['website']));

    if (empty($company) || empty($contact) || empty($phone)) {
        $msg = "Please fill in all required fields.";
        $msg_type = 'error';
    } else {
        if ($profile) {
            mysqli_query($conn, "UPDATE udemy_corporate_profiles SET
                company_name='$company', industry='$industry', company_size='$size',
                contact_person='$contact', phone='$phone', gst_number='$gst',
                address='$address', website='$website', is_profile_complete=1
                WHERE user_id=$user_id");
        } else {
            mysqli_query($conn, "INSERT INTO udemy_corporate_profiles
                (user_id, company_name, industry, company_size, contact_person, phone, gst_number, address, website, is_profile_complete)
                VALUES ($user_id, '$company', '$industry', '$size', '$contact', '$phone', '$gst', '$address', '$website', 1)");
        }
        header("Location: udemy_corporate.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complete Your Corporate Profile | Udemy</title>
<meta name="description" content="Set up your corporate profile to access enterprise training solutions.">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body { font-family:'Outfit',sans-serif; }
.hero-bg { background: radial-gradient(circle at 30% 20%,rgba(16,185,129,.12) 0%,transparent 50%), radial-gradient(circle at 80% 80%,rgba(59,130,246,.08) 0%,transparent 50%), #0b0f19; }
@keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
.fade-up { animation: fadeUp .5s ease forwards; }
.glass { background:rgba(15,23,42,.6); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,.05); }
</style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex items-center justify-center p-4 hero-bg">

<div class="max-w-2xl w-full fade-up">
  <!-- Header -->
  <div class="text-center mb-8">
    <a href="udemy.php" class="inline-flex items-center gap-2 text-2xl font-bold tracking-tight text-white mb-4">
      <span class="w-10 h-10 bg-gradient-to-tr from-emerald-600 to-blue-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-emerald-500/20">U</span>
      <span>udemy</span>
    </a>
    <h1 class="text-3xl font-bold text-white mt-4">Complete Your Corporate Profile</h1>
    <p class="text-slate-400 text-sm mt-2">Tell us about your company to unlock enterprise training features</p>
  </div>

  <!-- Flash -->
  <?php if ($msg): ?>
  <div class="glass rounded-2xl p-4 flex items-start gap-3 mb-6 <?= $msg_type==='error' ? 'bg-red-500/10 text-red-300' : 'bg-emerald-500/10 text-emerald-300' ?>">
    <i data-lucide="<?= $msg_type==='error' ? 'alert-circle' : 'check-circle' ?>" class="w-5 h-5 shrink-0 mt-0.5"></i>
    <span><?= htmlspecialchars($msg) ?></span>
  </div>
  <?php endif; ?>

  <!-- Profile Steps -->
  <div class="flex items-center justify-center gap-3 mb-8">
    <div class="flex items-center gap-2">
      <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white text-xs font-bold"><i data-lucide="check" class="w-4 h-4"></i></div>
      <span class="text-xs font-semibold text-emerald-400">Account Created</span>
    </div>
    <div class="w-12 h-px bg-slate-700"></div>
    <div class="flex items-center gap-2">
      <div class="w-8 h-8 rounded-full bg-gradient-to-r from-emerald-500 to-blue-500 flex items-center justify-center text-white text-xs font-bold animate-pulse">2</div>
      <span class="text-xs font-semibold text-white">Company Profile</span>
    </div>
    <div class="w-12 h-px bg-slate-700"></div>
    <div class="flex items-center gap-2">
      <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-500 text-xs font-bold">3</div>
      <span class="text-xs font-semibold text-slate-500">Dashboard</span>
    </div>
  </div>

  <!-- Form -->
  <div class="glass rounded-3xl p-8">
    <form method="POST" class="space-y-5">
      <input type="hidden" name="action" value="save_profile">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <!-- Company Name -->
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Company Name <span class="text-red-400">*</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="building-2" class="w-4 h-4"></i></span>
            <input type="text" name="company_name" required value="<?= htmlspecialchars($profile['company_name'] ?? '') ?>"
              placeholder="e.g. TechCorp Solutions Pvt. Ltd."
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
          </div>
        </div>

        <!-- Industry -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Industry</label>
          <select name="industry" class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-emerald-500 transition">
            <option value="IT & Software" <?= ($profile['industry'] ?? '')==='IT & Software'?'selected':'' ?>>IT & Software</option>
            <option value="Finance & Banking" <?= ($profile['industry'] ?? '')==='Finance & Banking'?'selected':'' ?>>Finance & Banking</option>
            <option value="Manufacturing" <?= ($profile['industry'] ?? '')==='Manufacturing'?'selected':'' ?>>Manufacturing</option>
            <option value="Healthcare" <?= ($profile['industry'] ?? '')==='Healthcare'?'selected':'' ?>>Healthcare</option>
            <option value="Education" <?= ($profile['industry'] ?? '')==='Education'?'selected':'' ?>>Education</option>
            <option value="Retail & E-Commerce" <?= ($profile['industry'] ?? '')==='Retail & E-Commerce'?'selected':'' ?>>Retail & E-Commerce</option>
            <option value="Other" <?= ($profile['industry'] ?? '')==='Other'?'selected':'' ?>>Other</option>
          </select>
        </div>

        <!-- Company Size -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Company Size</label>
          <select name="company_size" class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 focus:outline-none focus:border-emerald-500 transition">
            <option value="1-50" <?= ($profile['company_size'] ?? '')==='1-50'?'selected':'' ?>>1-50 employees</option>
            <option value="51-200" <?= ($profile['company_size'] ?? '')==='51-200'?'selected':'' ?>>51-200 employees</option>
            <option value="201-500" <?= ($profile['company_size'] ?? '')==='201-500'?'selected':'' ?>>201-500 employees</option>
            <option value="501-1000" <?= ($profile['company_size'] ?? '')==='501-1000'?'selected':'' ?>>501-1000 employees</option>
            <option value="1000+" <?= ($profile['company_size'] ?? '')==='1000+'?'selected':'' ?>>1000+ employees</option>
          </select>
        </div>

        <!-- Contact Person -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Contact Person <span class="text-red-400">*</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="user" class="w-4 h-4"></i></span>
            <input type="text" name="contact_person" required value="<?= htmlspecialchars($profile['contact_person'] ?? $user_name) ?>"
              placeholder="e.g. Rajesh Kumar"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
          </div>
        </div>

        <!-- Phone -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Phone <span class="text-red-400">*</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="phone" class="w-4 h-4"></i></span>
            <input type="tel" name="phone" required value="<?= htmlspecialchars($profile['phone'] ?? '') ?>"
              placeholder="e.g. +91 98765 43210"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
          </div>
        </div>

        <!-- GST Number -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">GST Number</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="file-text" class="w-4 h-4"></i></span>
            <input type="text" name="gst_number" value="<?= htmlspecialchars($profile['gst_number'] ?? '') ?>"
              placeholder="e.g. 22AAAAA0000A1Z5"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
          </div>
        </div>

        <!-- Website -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Website</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="globe" class="w-4 h-4"></i></span>
            <input type="url" name="website" value="<?= htmlspecialchars($profile['website'] ?? '') ?>"
              placeholder="https://yourcompany.com"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
          </div>
        </div>

        <!-- Address -->
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Company Address</label>
          <div class="relative">
            <span class="absolute top-3 left-3.5 text-slate-500"><i data-lucide="map-pin" class="w-4 h-4"></i></span>
            <textarea name="address" rows="2" placeholder="Full company address"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition resize-none"><?= htmlspecialchars($profile['address'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-emerald-600 to-blue-600 hover:from-emerald-500 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/20 transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-4">
        <i data-lucide="arrow-right" class="w-4 h-4"></i> Save Profile & Go to Dashboard
      </button>
    </form>
  </div>

  <p class="text-center text-[11px] text-slate-500 mt-6">
    You can update these details anytime from your dashboard settings.
  </p>
</div>

<script>lucide.createIcons();</script>
</body>
</html>
