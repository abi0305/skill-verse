<?php
session_start();
require_once "db.php";

// Check if database tables have been initialized
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'udemy_users'");
$db_initialized = ($table_check && mysqli_num_rows($table_check) > 0);

if (!$db_initialized) {
    // If not initialized, redirect or display a stylized setup installer notice
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Setup Required | Skill Verse</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="bg-[#0b0f19] text-slate-100 min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-8 shadow-2xl text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-violet-600/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-500/10 rounded-full blur-3xl"></div>
            
            <div class="w-16 h-16 bg-violet-600/10 text-violet-400 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-violet-500/20 shadow-lg">
                <i data-lucide="database" class="w-8 h-8"></i>
            </div>
            
            <h1 class="text-2xl font-bold text-white mb-2">Setup Required</h1>
            <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                The database tables and sample courses have not been initialized. Please run the setup routine to seed mock categories, video lectures, and demo accounts.
            </p>
            
            <a href="udemy_setup_db.php" class="w-full inline-flex items-center justify-center bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all duration-200 hover:-translate-y-0.5 shadow-violet-500/10">
                <i data-lucide="play" class="w-4 h-4 mr-2"></i> Run Installer & Seed Data
            </a>
        </div>
        <script>
            lucide.createIcons();
        </script>
    </body>
    </html>
    <?php
    exit();
}

// Fetch enrolled course IDs if logged in
$enrolled_course_ids = [];
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if ($user_id > 0) {
    $enroll_query = "SELECT course_id FROM `udemy_enrollments` WHERE `user_id` = $user_id";
    $enroll_res = mysqli_query($conn, $enroll_query);
    if ($enroll_res) {
        while ($row = mysqli_fetch_assoc($enroll_res)) {
            $enrolled_course_ids[] = intval($row['course_id']);
        }
    }
}

// Fetch Categories with Course Counts
$categories = [];
$cat_query = "SELECT c.*, (SELECT COUNT(*) FROM `udemy_courses` co WHERE co.category_id = c.id) as course_count 
              FROM `udemy_categories` c ORDER BY c.name ASC";
$cat_res = mysqli_query($conn, $cat_query);
if ($cat_res) {
    while ($row = mysqli_fetch_assoc($cat_res)) {
        $categories[] = $row;
    }
}

// Filters
$selected_cat = isset($_GET['category']) ? intval($_GET['category']) : 0;
$search_query = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';

// Build Courses Query
$course_sql = "SELECT c.*, cat.name as category_name FROM `udemy_courses` c 
               LEFT JOIN `udemy_categories` cat ON c.category_id = cat.id";
$where_clauses = [];

if ($selected_cat > 0) {
    $where_clauses[] = "c.category_id = $selected_cat";
}
if (!empty($search_query)) {
    $where_clauses[] = "(c.title LIKE '%$search_query%' OR c.subtitle LIKE '%$search_query%' OR c.description LIKE '%$search_query%' OR c.instructor_name LIKE '%$search_query%')";
}

if (count($where_clauses) > 0) {
    $course_sql .= " WHERE " . implode(" AND ", $where_clauses);
}
$course_sql .= " ORDER BY c.rating DESC, c.id DESC";

$courses = [];
$courses_res = mysqli_query($conn, $course_sql);
if ($courses_res) {
    while ($row = mysqli_fetch_assoc($courses_res)) {
        $courses[] = $row;
    }
}

// Get selected category details for display
$selected_cat_name = "";
if ($selected_cat > 0) {
    foreach ($categories as $cat) {
        if ($cat['id'] == $selected_cat) {
            $selected_cat_name = $cat['name'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Verse - Learning Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .hero-gradient {
    background-color: #090d16;
    background-image: 
        radial-gradient(at 10% 10%, rgba(99, 102, 241, 0.25) 0px, transparent 50%),
        radial-gradient(at 90% 20%, rgba(217, 70, 239, 0.22) 0px, transparent 50%),
        radial-gradient(at 50% 80%, rgba(6, 182, 212, 0.18) 0px, transparent 50%),
        radial-gradient(at 80% 90%, rgba(139, 92, 246, 0.2) 0px, transparent 50%);
    background-attachment: fixed;
}
        
        /* Toast Animations */
        .toast-animation {
            animation: slideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .toast-fade-out {
            animation: slideDownFade 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes slideUp {
            from { transform: translateY(20px) scale(0.95); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }
        @keyframes slideDownFade {
            from { transform: translateY(0) scale(1); opacity: 1; }
            to { transform: translateY(20px) scale(0.95); opacity: 0; }
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col hero-gradient">

<?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
<!-- ═══ ADMIN FLOATING BADGE (top-right corner, fixed) ═══ -->
<style>
@keyframes adminPulse {
  0%, 100% { box-shadow: 0 0 0 0 rgba(251,146,60,.55), 0 8px 32px rgba(251,146,60,.35); }
  60%       { box-shadow: 0 0 0 10px rgba(251,146,60,0),  0 8px 32px rgba(251,146,60,.35); }
}
@keyframes adminSpin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}
.admin-fab {
  position: fixed;
  top: 14px;
  right: 18px;
  z-index: 9999;
  display: flex;
  align-items: center;
  gap: 0;
  text-decoration: none;
  animation: adminPulse 2.4s ease-in-out infinite;
}
.admin-fab-icon {
  width: 44px;
  height: 44px;
  border-radius: 14px;
  background: linear-gradient(135deg,#f97316,#eab308);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  color: #fff;
  transition: transform .2s, border-radius .2s;
  border: 2px solid rgba(255,255,255,.18);
}
.admin-fab:hover .admin-fab-icon {
  transform: rotate(20deg) scale(1.1);
  border-radius: 50%;
}
.admin-fab-label {
  max-width: 0;
  overflow: hidden;
  white-space: nowrap;
  transition: max-width .3s ease, padding .3s ease, opacity .3s ease;
  opacity: 0;
  background: linear-gradient(135deg,#f97316,#eab308);
  color: #fff;
  font-size: .75rem;
  font-weight: 800;
  letter-spacing: .5px;
  border-radius: 0 12px 12px 0;
  padding: 0;
  line-height: 44px;
}
.admin-fab:hover .admin-fab-label {
  max-width: 110px;
  padding: 0 14px 0 6px;
  opacity: 1;
}
.admin-fab-dot {
  position: absolute;
  top: -4px;
  right: -4px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #22c55e;
  border: 2px solid #0b0f19;
  animation: adminPulse 1.8s ease-in-out infinite;
}

</style>
<a href="udemy_admin.php" class="admin-fab" title="Admin Command Center">
  <div class="admin-fab-icon" style="position:relative">
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 2L3 7v5c0 5.25 3.75 10.15 9 11.25C17.25 22.15 21 17.25 21 12V7L12 2z"/>
      <path d="M9 12l2 2 4-4"/>
    </svg>
    <span class="admin-fab-dot"></span>
  </div>
  <span class="admin-fab-label">Admin Panel</span>
</a>
<?php endif; ?>

    <!-- Header Navbar -->
    <header class="bg-[#0f172a]/80 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <!-- Logo -->
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white shrink-0">
                <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">SV</span>
                <span>Skill Verse</span>
            </a>

            <!-- Search Bar in Header (Visible on Desktop) -->
            <form action="udemy.php" method="GET" class="hidden md:flex flex-grow max-w-sm relative">
                <?php if ($selected_cat > 0): ?>
                    <input type="hidden" name="category" value="<?php echo $selected_cat; ?>">
                <?php endif; ?>
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>" placeholder="Search for anything (courses, skills, authors)..." class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-2.5 pl-10 pr-4 text-xs text-slate-100 placeholder-slate-550 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all duration-200">
            </form>

            <!-- User Actions & Cart / Language Options -->
            <div class="flex items-center gap-4 shrink-0">
                
                <!-- Globe Language Selector -->
                <div class="relative">
                    <button onclick="toggleLangDropdown()" class="w-8 h-8 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:border-slate-700 flex items-center justify-center gap-1 transition focus:outline-none" title="Select Language">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        <span id="selected-lang" class="text-[9px] font-bold text-slate-400 uppercase">EN</span>
                    </button>
                    <div id="lang-dropdown" class="absolute right-0 mt-2 w-32 bg-slate-900/95 backdrop-blur-xl border border-slate-800 rounded-xl shadow-2xl z-50 p-1 hidden">
                        <button onclick="selectLanguage('en', 'English')" class="w-full text-left px-3 py-1.5 text-[10px] font-bold text-slate-350 hover:bg-slate-800 hover:text-white rounded-lg transition">English</button>
                        <button onclick="selectLanguage('es', 'Español')" class="w-full text-left px-3 py-1.5 text-[10px] font-bold text-slate-355 hover:bg-slate-800 hover:text-white rounded-lg transition">Español</button>
                        <button onclick="selectLanguage('fr', 'Français')" class="w-full text-left px-3 py-1.5 text-[10px] font-bold text-slate-355 hover:bg-slate-800 hover:text-white rounded-lg transition">Français</button>
                        <button onclick="selectLanguage('de', 'Deutsch')" class="w-full text-left px-3 py-1.5 text-[10px] font-bold text-slate-355 hover:bg-slate-800 hover:text-white rounded-lg transition">Deutsch</button>
                        <button onclick="selectLanguage('jp', '日本語')" class="w-full text-left px-3 py-1.5 text-[10px] font-bold text-slate-355 hover:bg-slate-800 hover:text-white rounded-lg transition">日本語</button>
                    </div>
                </div>

                <!-- Interactive Shopping Cart -->
                <div class="relative">
                    <button onclick="toggleCartDropdown()" class="w-8 h-8 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:border-slate-700 flex items-center justify-center transition relative focus:outline-none" title="View Shopping Cart">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span id="cart-badge" class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-red-500 text-white font-extrabold text-[8px] rounded-full flex items-center justify-center leading-none hidden">0</span>
                    </button>
                    <div id="cart-dropdown" class="absolute right-0 mt-2 w-72 bg-slate-900/95 backdrop-blur-xl border border-slate-800 rounded-xl shadow-2xl z-50 overflow-hidden hidden">
                        <div class="p-3 border-b border-slate-800 bg-slate-950/40 flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-300 uppercase tracking-wider">Shopping Cart</span>
                            <button onclick="clearCart()" class="text-[9px] text-slate-500 hover:text-violet-400 font-bold transition">Clear All</button>
                        </div>
                        <div id="cart-items-list" class="p-2 max-h-60 overflow-y-auto divide-y divide-slate-850/40 space-y-1">
                            <!-- Populated dynamically via Javascript -->
                        </div>
                        <div class="p-3.5 border-t border-slate-800 bg-slate-950/20 flex flex-col gap-2.5">
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span class="text-slate-450">Subtotal:</span>
                                <span id="cart-subtotal" class="text-white font-extrabold text-sm">$0.00</span>
                            </div>
                            <button onclick="handleCheckout()" class="w-full bg-violet-600 hover:bg-violet-500 text-white font-bold py-2 rounded-lg text-[10px] transition duration-150 shadow-md">
                                Checkout Now
                            </button>
                        </div>
                    </div>
                </div>

                <a href="udemy.php" class="text-xs text-slate-400 hover:text-white font-medium transition hidden sm:inline-block">All Courses</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Logged In Dropdown Trigger -->
                    <div class="flex items-center gap-3 bg-slate-900/60 border border-slate-800 py-1.5 px-3 rounded-xl">
                        <div class="w-7 h-7 bg-gradient-to-tr from-violet-500 to-fuchsia-500 rounded-lg flex items-center justify-center text-xs font-bold text-white shadow-md shadow-violet-500/10 uppercase">
                            <?php echo substr($_SESSION['user_name'], 0, 2); ?>
                        </div>
                        <div class="hidden lg:block text-left">
                            <span class="block text-[10px] text-slate-400 font-semibold leading-none truncate max-w-[80px]"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <span class="text-[8px] text-violet-400 font-bold uppercase leading-none mt-0.5 block"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span>
                        </div>
                        
                        <!-- Portal links based on role -->
                        <?php if ($_SESSION['user_role'] === 'instructor' || $_SESSION['user_role'] === 'admin'): ?>
                          
                        <?php endif; ?>
                        
                        <?php /* Admin button moved to fixed corner badge below */ ?>
                        
                        <?php if ($_SESSION['user_role'] === 'student'): ?>
                            <a href="udemy_student.php" class="text-[10px] bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-1 px-2.5 rounded-lg transition" title="Go to Student Dashboard">My Learning</a>
                        <?php endif; ?>

                        <?php if ($_SESSION['user_role'] === 'instructor'): ?>
                            <a href="udemy_trainer.php" class="text-[10px] bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-1 px-2.5 rounded-lg transition" title="Go to Traniner Dashboard">Teach</a>
                        <?php endif; ?>
                        
                        

                        <?php if ($_SESSION['user_role'] === 'corporate'): ?>
                            <a href="udemy_corporate.php" class="text-[10px] bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-1 px-2.5 rounded-lg transition" title="Go to corporate Dashboard">Dashboard</a>
                        <?php endif; ?>
                        
                        <a href="udemy_auth.php?action=logout" class="text-slate-450 hover:text-red-400 p-0.5 transition" title="Sign Out">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Authentication CTA -->
                    <a href="udemy_auth.php?tab=login" class="text-xs font-medium text-slate-300 hover:text-white transition">Log In</a>
                    <a href="udemy_auth.php?tab=register" class="bg-violet-600 hover:bg-violet-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition duration-200 shadow-lg shadow-violet-500/10">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sub-navigation row -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-slate-800/40 flex items-center justify-start gap-8 text-xs font-semibold py-2">
            
            <!-- 1. Find Course Dropdown with flyout sublists -->
            <div class="relative group/main">
                <button class="text-slate-350 hover:text-white flex items-center gap-1 py-1 focus:outline-none select-none">
                    Find Course <i data-lucide="chevron-down" class="w-3.5 h-3.5 group-hover/main:rotate-180 transition-transform duration-200"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/main:visible group-hover/main:opacity-100 transition-all duration-150 z-50 p-1">
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Web Development</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <a href="udemy.php?search=HTML" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">HTML & CSS Bootcamps</a>
                            <a href="udemy.php?search=JavaScript" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">JavaScript Essentials</a>
                            <a href="udemy.php?search=React" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">React & Frontend</a>
                            <a href="udemy.php?search=Full-Stack" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Full-Stack Bootcamp</a>
                        </div>
                    </div>
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>IT & Cyber Security</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <a href="udemy.php?search=Hacking" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Ethical Hacking</a>
                            <a href="udemy.php?search=Security" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Network Security</a>
                            <a href="udemy.php?search=AWS" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">AWS Cloud Security</a>
                        </div>
                    </div>
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Design & UI/UX</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <a href="udemy.php?search=Figma" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Figma Prototyping</a>
                            <a href="udemy.php?search=Design" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Design Principles</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Get Certified Dropdown -->
            <div class="relative group/main2">
                <button class="text-slate-350 hover:text-white flex items-center gap-1 py-1 focus:outline-none select-none">
                    Get Certified <i data-lucide="chevron-down" class="w-3.5 h-3.5 group-hover/main2:rotate-180 transition-transform duration-200"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/main2:visible group-hover/main2:opacity-100 transition-all duration-150 z-50 p-1">
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Cloud Certifications</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <span class="block px-3 py-1.5 text-[9px] text-violet-400 font-bold uppercase tracking-wider">AWS Certificates</span>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-450 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Cloud Practitioner</a>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-455 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Solutions Architect</a>
                            <span class="block px-3 py-1.5 text-[9px] text-violet-400 font-bold uppercase tracking-wider mt-1">Azure Certificates</span>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-455 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Azure Fundamentals</a>
                        </div>
                    </div>
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Cyber Security</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">CompTIA Security+</a>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Ethical Hacking (CEH)</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Subscribe Dropdown -->
            <div class="relative group/main3">
                <button class="text-slate-350 hover:text-white flex items-center gap-1 py-1 focus:outline-none select-none">
                    Subscribe <i data-lucide="chevron-down" class="w-3.5 h-3.5 group-hover/main3:rotate-180 transition-transform duration-200"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/main3:visible group-hover/main3:opacity-100 transition-all duration-150 z-50 p-1">
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Personal Plan</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-2 space-y-1">
                            <span class="block text-[9px] text-violet-400 font-bold uppercase tracking-wider">Plan Highlights</span>
                            <span class="block text-[10px] text-slate-400">✓ Solo coding projects</span>
                            <span class="block text-[10px] text-slate-400">✓ 8,000+ top courses</span>
                            <span class="block text-[10px] text-slate-300 font-bold mt-1">$15.99 / month</span>
                        </div>
                    </div>
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Team Plan</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-2 space-y-1">
                            <span class="block text-[9px] text-violet-400 font-bold uppercase tracking-wider">Business Teams</span>
                            <span class="block text-[10px] text-slate-400">✓ 5 - 20 learners</span>
                            <span class="block text-[10px] text-slate-400">✓ Multi-user dashboard</span>
                            <span class="block text-[10px] text-slate-300 font-bold mt-1">$25.00 / user / mo</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Udemy Business Dropdown -->
            <div class="relative group/main4">
                <button class="text-slate-350 hover:text-white flex items-center gap-1 py-1 focus:outline-none select-none">
                    Business Plan <i data-lucide="chevron-down" class="w-3.5 h-3.5 group-hover/main4:rotate-180 transition-transform duration-200"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/main4:visible group-hover/main4:opacity-100 transition-all duration-150 z-50 p-1">
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Solutions</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Tech Training</a>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Leadership Upskilling</a>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">General Skill Sets</a>
                        </div>
                    </div>
                    <div class="relative group/sub flex items-center justify-between px-3 py-2 text-[11px] font-bold text-slate-350 hover:bg-violet-600/10 hover:text-violet-400 rounded-lg cursor-pointer transition">
                        <span>Resources</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-600 group-hover/sub:text-violet-400"></i>
                        <div class="absolute left-full top-0 ml-1.5 w-56 bg-slate-900/95 backdrop-blur-xl border border-slate-800/80 rounded-xl shadow-2xl invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 transition-all duration-150 p-1">
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Case Studies</a>
                            <a href="#" class="block px-3 py-2 text-[10px] text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-lg transition">Business Learning Blog</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Teach on Udemy Link -->
            <a href="udemy_trainer_landing.php" class="text-violet-400 hover:text-white flex items-center gap-1.5 py-1 font-bold transition">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                Teach on Skill Verse
            </a>
            <!-- 6. Corporate-->
            <a href="udemy_corp.php" class="text-violet-400 hover:text-white flex items-center gap-1.5 py-1 font-bold transition">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                Corporate
            </a>

        </div>
    </header>

    <!-- ============================================================ -->
    <!--  HERO IMAGE SLIDER  -->
    <!-- ============================================================ -->
    <div id="hero-slider" class="relative w-full overflow-hidden" style="height: 480px;">

        <!-- SLIDE 1 : Learning Person -->
        <div id="slide-1" class="slide absolute inset-0 w-full h-full transition-all duration-700 ease-in-out opacity-100 translate-x-0">
            <!-- Background image -->
            <div class="absolute inset-0">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1600&auto=format&fit=crop&q=90"
                     alt="Students learning together"
                     class="w-full h-full object-cover object-center">
                <!-- Lighter gradient overlay so image is brighter -->
                <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(7,9,24,0.70) 0%, rgba(7,9,24,0.42) 55%, rgba(7,9,24,0.12) 100%);"></div>
                <!-- Violet accent glow -->
                <div class="absolute bottom-0 left-0 w-96 h-40 blur-[80px] opacity-20" style="background:rgba(139,92,246,0.5);"></div>
            </div>

            <!-- Slide Content -->
            <div class="relative z-10 h-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 flex flex-col justify-center gap-5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 w-max text-[10px] font-bold uppercase tracking-widest rounded-full"
                      style="background:rgba(139,92,246,0.15);border:1px solid rgba(139,92,246,0.3);color:#a78bfa;">
                    🎓 Limited-Time Offer
                </span>

                <h2 class="font-extrabold leading-tight text-white max-w-xl"
                    style="font-size:clamp(1.8rem,4vw,3rem);">
                    Skill Fitness Starts
                    <span style="background:linear-gradient(135deg,#a78bfa,#f0abfc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        from ₹399
                    </span>
                </h2>

                <p class="text-slate-350 text-sm sm:text-base max-w-sm leading-relaxed">
                    Jumpstart your career with India's most affordable premium courses. Learn from industry veterans and certify your expertise.
                </p>

                <div class="flex flex-wrap gap-3 mt-2">
                    <a href="udemy_auth.php?tab=register" class="inline-flex items-center gap-2 font-bold text-white text-sm py-3 px-6 rounded-xl shadow-xl transition-all duration-200 hover:-translate-y-0.5"
                       style="background:linear-gradient(135deg,#7c3aed,#a855f7);box-shadow:0 8px 24px rgba(139,92,246,0.3);">
                        <i data-lucide="zap" class="w-4 h-4"></i> Claim Offer
                    </a>
                    <a href="udemy.php" class="inline-flex items-center gap-2 font-bold text-slate-200 text-sm py-3 px-6 rounded-xl border border-slate-700 bg-slate-900/60 backdrop-blur hover:bg-slate-800 transition">
                        Browse Courses
                    </a>
                </div>
            </div>
        </div>

        <!-- SLIDE 2 : Professional Person -->
        <div id="slide-2" class="slide absolute inset-0 w-full h-full transition-all duration-700 ease-in-out opacity-0 translate-x-full">
            <!-- Background image -->
            <div class="absolute inset-0">
                <!-- CSS gradient background (works on localhost without internet) -->
                <div class="absolute inset-0" style="
                    background: linear-gradient(135deg, 
                        #020617 0%, 
                        #0c1445 25%, 
                        #0e4a5c 55%, 
                        #0f766e 85%, 
                        #020617 100%);
                "></div>
                <!-- Decorative glowing orbs -->
                <div class="absolute top-10 right-20 w-72 h-72 rounded-full blur-[90px]" style="background:rgba(6,182,212,0.25);"></div>
                <div class="absolute bottom-0 right-40 w-56 h-56 rounded-full blur-[70px]" style="background:rgba(99,102,241,0.20);"></div>
                <div class="absolute top-0 left-1/2 w-40 h-40 rounded-full blur-[60px]" style="background:rgba(34,211,238,0.15);"></div>
                <!-- Subtle dot-grid SVG pattern overlay -->
                <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(rgba(255,255,255,0.4) 1px, transparent 1px);background-size:28px 28px;"></div>
                <!-- Left-side text readability overlay -->
                <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(2,6,23,0.80) 0%, rgba(2,6,23,0.40) 50%, transparent 100%);"></div>
            </div>

            <!-- Slide Content -->
            <div class="relative z-10 h-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 flex flex-col justify-center gap-5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 w-max text-[10px] font-bold uppercase tracking-widest rounded-full"
                      style="background:rgba(6,182,212,0.12);border:1px solid rgba(6,182,212,0.3);color:#67e8f9;">
                    🚀 Career Growth
                </span>

                <h2 class="font-extrabold leading-tight text-white max-w-lg"
                    style="font-size:clamp(1.8rem,4vw,3rem);">
                    Build
                    <span style="background:linear-gradient(135deg,#22d3ee,#818cf8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        In-Demand Skills
                    </span>
                    <br>Get Access.
                </h2>

                <p class="text-slate-350 text-sm sm:text-base max-w-sm leading-relaxed">
                    Top companies hire from our pool of certified learners. Level-up, get recognised, and launch your dream career today.
                </p>

                <div class="flex flex-wrap gap-3 mt-2">
                    <!-- Button 1 : Get Personal Plan -->
                    <a href="udemy_auth.php?tab=register" class="inline-flex items-center gap-2 font-bold text-white text-sm py-3 px-6 rounded-xl shadow-xl transition-all duration-200 hover:-translate-y-0.5"
                       style="background:linear-gradient(135deg,#0e7490,#0891b2);box-shadow:0 8px 24px rgba(6,182,212,0.3);">
                        <i data-lucide="user-check" class="w-4 h-4"></i> Get Personal Plan
                    </a>
                    <!-- Button 2 : Learn AI -->
                    <a href="udemy.php?search=AI" class="inline-flex items-center gap-2 font-bold text-slate-200 text-sm py-3 px-6 rounded-xl border border-slate-700 bg-slate-900/60 backdrop-blur hover:bg-violet-700 hover:border-violet-500 hover:text-white transition duration-200">
                        <i data-lucide="cpu" class="w-4 h-4 text-violet-400"></i> Learn AI
                    </a>
                </div>
            </div>
        </div>

        <!-- Slider Controls (Left / Right arrows) -->
        <button id="prev-btn" onclick="changeSlide(-1)"
                class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full flex items-center justify-center transition-all duration-200 hover:scale-110 focus:outline-none"
                style="background:rgba(15,23,42,0.70);border:1px solid rgba(255,255,255,0.08);">
            <i data-lucide="chevron-left" class="w-5 h-5 text-slate-300"></i>
        </button>
        <button id="next-btn" onclick="changeSlide(1)"
                class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full flex items-center justify-center transition-all duration-200 hover:scale-110 focus:outline-none"
                style="background:rgba(15,23,42,0.70);border:1px solid rgba(255,255,255,0.08);">
            <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
        </button>

        <!-- Dot Indicators -->
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
            <button id="dot-1" onclick="goToSlide(0)" class="w-6 h-1.5 rounded-full transition-all duration-300" style="background:#7c3aed;"></button>
            <button id="dot-2" onclick="goToSlide(1)" class="w-2 h-1.5 rounded-full transition-all duration-300 bg-slate-600 hover:bg-slate-400"></button>
        </div>
    </div>
    <!-- / HERO IMAGE SLIDER -->

    <!-- Main Section -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
        
        <!-- Hero Interactive Section -->
        <section class="relative rounded-3xl overflow-hidden glass-card p-8 sm:p-12 md:p-16 flex flex-col md:flex-row items-center justify-between gap-8">
            <!-- Background Ornaments -->
            <div class="absolute top-0 right-0 w-80 h-80 bg-violet-600/5 rounded-full blur-[80px] -z-10"></div>
            <div class="absolute bottom-0 left-0 w-80 h-80 bg-cyan-500/5 rounded-full blur-[80px] -z-10"></div>

            <div class="max-w-xl space-y-6 text-left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-violet-500/10 border border-violet-500/25 text-violet-400 rounded-full text-[10px] font-bold uppercase tracking-wider">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Learn without limits
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white leading-tight tracking-tight">
                    Skills for your future, delivered in <span class="bg-clip-text text-transparent bg-gradient-to-r from-violet-400 to-fuchsia-400">real-time</span>.
                </h1>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    Access premium study curriculums designed by industry professionals. Connect, practice with interactive lectures, and track your progress details instantly.
                </p>

                <!-- Search form for mobile & desktop -->
                <form action="udemy.php" method="GET" class="flex flex-col sm:flex-row gap-3 pt-2">
                    <?php if ($selected_cat > 0): ?>
                        <input type="hidden" name="category" value="<?php echo $selected_cat; ?>">
                    <?php endif; ?>
                    <div class="relative flex-grow">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <i data-lucide="search" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>" placeholder="What do you want to learn today?" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-3.5 pl-11 pr-4 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 transition-all duration-200">
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold py-3.5 px-6 rounded-xl text-xs transition duration-200 shadow-lg shadow-violet-500/10 shrink-0">
                        Search Catalog
                    </button>
                </form>
            </div>

            <!-- Visual Badge Panel -->
            <div class="hidden md:grid grid-cols-2 gap-4 max-w-sm shrink-0">
                <div class="p-5 rounded-2xl bg-slate-950/40 border border-slate-850 flex flex-col gap-2">
                    <i data-lucide="award" class="w-6 h-6 text-violet-400"></i>
                    <span class="text-lg font-bold text-white leading-none">High Quality</span>
                    <p class="text-[10px] text-slate-400 leading-tight">Hand-curated step-by-step masterclasses.</p>
                </div>
                <div class="p-5 rounded-2xl bg-slate-950/40 border border-slate-850 flex flex-col gap-2">
                    <i data-lucide="infinity" class="w-6 h-6 text-cyan-400"></i>
                    <span class="text-lg font-bold text-white leading-none">Lifetime Access</span>
                    <p class="text-[10px] text-slate-400 leading-tight">Learn at your own pace anytime, anywhere.</p>
                </div>
                <div class="p-5 rounded-2xl bg-slate-950/40 border border-slate-850 flex flex-col gap-2">
                    <i data-lucide="monitor" class="w-6 h-6 text-pink-400"></i>
                    <span class="text-lg font-bold text-white leading-none">Code Player</span>
                    <p class="text-[10px] text-slate-400 leading-tight">Interactive lecture interface with progress tracking.</p>
                </div>
                <div class="p-5 rounded-2xl bg-slate-950/40 border border-slate-850 flex flex-col gap-2">
                    <i data-lucide="users" class="w-6 h-6 text-emerald-400"></i>
                    <span class="text-lg font-bold text-white leading-none">Expert Guides</span>
                    <p class="text-[10px] text-slate-400 leading-tight">Connect directly with vetted instructors.</p>
                </div>
            </div>
        </section>

        <!-- Categories Selection Carousel -->
        <section class="space-y-4">
            <div class="flex justify-between items-end">
                <div>
                    <h2 class="text-lg font-bold text-white tracking-tight">Explore Categories</h2>
                    <p class="text-xs text-slate-455 mt-0.5">Filter bootcamps based on primary field categories.</p>
                </div>
                <?php if ($selected_cat > 0 || !empty($search_query)): ?>
                    <a href="udemy.php" class="text-xs text-violet-400 hover:text-violet-300 font-bold flex items-center gap-1.5 transition">
                        Reset Filters <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Categories Horizontal Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <?php foreach ($categories as $cat): ?>
                    <?php 
                    $is_selected = ($cat['id'] == $selected_cat);
                    
                    // Determine icon based on DB string
                    $icon_name = 'folder';
                    if ($cat['icon'] == 'code') $icon_name = 'code-2';
                    elseif ($cat['icon'] == 'briefcase') $icon_name = 'briefcase';
                    elseif ($cat['icon'] == 'terminal') $icon_name = 'terminal';
                    elseif ($cat['icon'] == 'layout') $icon_name = 'layout-template';
                    elseif ($cat['icon'] == 'trending-up') $icon_name = 'trending-up';
                    elseif ($cat['icon'] == 'smile') $icon_name = 'user-check';
                    ?>
                    <a href="udemy.php?category=<?php echo $cat['id']; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>" 
                       class="p-4 rounded-2xl flex flex-col gap-3 text-left transition duration-200 <?php echo $is_selected ? 'bg-violet-600/10 border-2 border-violet-500 shadow-md shadow-violet-500/5' : 'bg-slate-900/40 border border-slate-855 hover:bg-slate-855/40 hover:border-slate-800'; ?>">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 <?php echo $is_selected ? 'bg-violet-600 text-white' : 'bg-slate-955 border border-slate-855 text-slate-400'; ?>">
                            <i data-lucide="<?php echo $icon_name; ?>" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-xs font-bold truncate <?php echo $is_selected ? 'text-violet-400' : 'text-slate-200'; ?>"><?php echo htmlspecialchars($cat['name']); ?></span>
                            <span class="text-[9px] text-slate-500 font-semibold block mt-0.5 uppercase tracking-wider"><?php echo $cat['course_count']; ?> courses</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Courses Catalog Grid -->
        <section class="space-y-6">
            <div class="flex justify-between items-center border-b border-slate-850 pb-3">
                <div class="flex items-baseline gap-2">
                    <h2 class="text-xl font-bold text-white">
                        <?php 
                        if (!empty($search_query) && $selected_cat > 0) {
                            echo 'Search results matching "' . htmlspecialchars($search_query) . '" in ' . htmlspecialchars($selected_cat_name);
                        } elseif (!empty($search_query)) {
                            echo 'Search results matching "' . htmlspecialchars($search_query) . '"';
                        } elseif ($selected_cat > 0) {
                            echo htmlspecialchars($selected_cat_name) . ' courses';
                        } else {
                            echo 'Featured Study Bootcamps';
                        }
                        ?>
                    </h2>
                    <span class="text-xs text-slate-500 font-bold">(<?php echo count($courses); ?> loaded)</span>
                </div>
            </div>

            <?php if (count($courses) > 0): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($courses as $c): ?>
                        <?php 
                        $course_id = intval($c['id']);
                        $is_user_enrolled = in_array($course_id, $enrolled_course_ids);
                        ?>
                        <!-- Course Card -->
                        <div class="group bg-slate-900/40 border border-slate-855 rounded-2xl overflow-hidden flex flex-col h-full hover:border-slate-700/60 hover:-translate-y-1 transition-all duration-200 shadow-xl">
                            
                            <!-- Thumbnail Area -->
                            <div class="aspect-video w-full bg-slate-950 relative overflow-hidden">
                                <img src="<?php echo htmlspecialchars($c['image']); ?>" alt="Course Thumbnail" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                
                                <!-- Category badge overlay -->
                                <span class="absolute top-3 left-3 text-[9px] bg-slate-955/80 backdrop-blur border border-slate-800 text-violet-400 font-bold py-1 px-2.5 rounded-lg uppercase tracking-wider">
                                    <?php echo htmlspecialchars($c['category_name']); ?>
                                </span>

                                <!-- Level badge overlay -->
                                <span class="absolute bottom-3 left-3 text-[9px] bg-slate-955/80 backdrop-blur border border-slate-800 text-slate-350 font-bold py-1 px-2 rounded-lg">
                                    <?php echo htmlspecialchars($c['level']); ?>
                                </span>

                                <?php if ($is_user_enrolled): ?>
                                    <!-- Enrolled badge overlay -->
                                    <span class="absolute top-3 right-3 text-[9px] bg-emerald-600 text-white font-bold py-1 px-2 rounded-lg flex items-center gap-1 shadow-md shadow-emerald-600/10">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i> Enrolled
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Content Details -->
                            <div class="p-5 flex-grow flex flex-col justify-between gap-4">
                                <div class="space-y-2">
                                    <h3 class="font-bold text-sm text-slate-200 line-clamp-2 leading-snug group-hover:text-violet-400 transition-colors">
                                        <?php echo htmlspecialchars($c['title']); ?>
                                    </h3>
                                    <p class="text-[11px] text-slate-400 line-clamp-2 leading-relaxed">
                                        <?php echo htmlspecialchars($c['subtitle']); ?>
                                    </p>
                                    
                                    <!-- Instructor Bio line -->
                                    <div class="flex items-center gap-1.5 text-[10px] text-slate-500 font-semibold">
                                        <span>Instructor:</span>
                                        <span class="text-slate-300"><?php echo htmlspecialchars($c['instructor_name']); ?></span>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-850/60 flex flex-col gap-3">
                                    <!-- Rating Row -->
                                    <div class="flex items-center gap-1.5 text-xs">
                                        <span class="text-amber-400 font-bold"><?php echo number_format($c['rating'], 1); ?></span>
                                        <div class="flex text-amber-400"><i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i></div>
                                        <span class="text-slate-500 font-semibold">(<?php echo number_format($c['reviews_count']); ?> reviews)</span>
                                    </div>

                                    <!-- Price & CTA row -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-baseline gap-1.5">
                                            <span class="text-lg font-black text-white">$<?php echo number_format($c['price'], 2); ?></span>
                                            <span class="text-[10px] text-slate-500 line-through font-semibold">$<?php echo number_format($c['price'] * 3.5, 2); ?></span>
                                        </div>

                                        <div class="flex items-center gap-1.5">
                                            <!-- Details Button -->
                                            <a href="udemy_course.php?id=<?php echo $c['id']; ?>" class="inline-flex items-center gap-1 text-[10px] font-bold text-slate-300 bg-slate-900 border border-slate-800 hover:border-slate-700 rounded-lg py-1.5 px-2.5 transition">
                                                Details
                                            </a>
                                            
                                            <!-- Interactive Cart Toggle button -->
                                            <?php if ($is_user_enrolled): ?>
                                                <button disabled class="inline-flex items-center gap-1 text-[10px] font-bold text-slate-550 bg-slate-900 border border-slate-850 rounded-lg py-1.5 px-2.5 cursor-not-allowed">
                                                    Owned
                                                </button>
                                            <?php else: ?>
                                                <button onclick="event.preventDefault(); addToCart(<?php echo $course_id; ?>, '<?php echo addslashes(htmlspecialchars($c['title'])); ?>', <?php echo floatval($c['price']); ?>, '<?php echo addslashes(htmlspecialchars($c['image'])); ?>')" 
                                                        id="cart-btn-<?php echo $course_id; ?>" 
                                                        class="inline-flex items-center gap-1 text-[10px] font-bold text-violet-400 hover:text-white bg-violet-600/5 hover:bg-violet-600 border border-violet-500/20 rounded-lg py-1.5 px-2.5 transition">
                                                    Add to Cart
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- Empty state alert -->
                <div class="bg-slate-900/40 border border-slate-850 rounded-2xl p-12 text-center text-slate-400 space-y-4">
                    <div class="w-16 h-16 bg-slate-950 border border-slate-855 rounded-2xl flex items-center justify-center mx-auto text-slate-600 shadow-md">
                        <i data-lucide="search-code" class="w-8 h-8"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-bold text-white text-base">No matches found</h3>
                        <p class="text-xs max-w-sm mx-auto">We couldn't find any courses matching your search criteria. Try modifying your filters or checking search spellings.</p>
                    </div>
                    <a href="udemy.php" class="inline-flex items-center text-xs text-violet-400 hover:underline font-bold">
                        Browse all courses
                    </a>
                </div>
            <?php endif; ?>
        </section>

        <!-- Trending Topics in India Section -->
        <section class="space-y-8">
            <h2 class="text-2xl font-bold text-white tracking-tight">Trending topics in India</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">

                <!-- Column 1: AI skills for work -->
                <div class="space-y-5">
                    <h3 class="text-lg font-extrabold text-white tracking-tight">AI skills for work</h3>
                    <div class="space-y-4">
                        <div>
                            <a href="udemy.php?search=ChatGPT" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                See ChatGPT courses <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">56 lakh learners</p>
                        </div>
                    </div>
                    <a href="udemy.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white rounded-lg py-2 px-4 transition group mt-2">
                        Show all trending topics <i data-lucide="external-link" class="w-3 h-3 group-hover:translate-x-0.5 transition-transform"></i>
                    </a>
                </div>

                <!-- Column 2: Development -->
                <div class="space-y-5">
                    <h3 class="text-lg font-extrabold text-white tracking-tight">Development</h3>
                    <div class="space-y-4">
                        <div>
                            <a href="udemy.php?search=Python" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                Python <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">5 crore learners</p>
                        </div>
                        <div>
                            <a href="udemy.php?search=Web+Development" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                Web Development <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">1 crore learners</p>
                        </div>
                        <div>
                            <a href="udemy.php?search=Data+Science" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                Data Science <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">84 lakh learners</p>
                        </div>
                    </div>
                </div>

                <!-- Column 3: Data Analytics -->
                <div class="space-y-5">
                    <h3 class="text-lg font-extrabold text-white tracking-tight">Data Analytics</h3>
                    <div class="space-y-4">
                        <div>
                            <a href="udemy.php?search=Microsoft+Excel" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                Microsoft Excel <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">2 crore learners</p>
                        </div>
                        <div>
                            <a href="udemy.php?search=SQL" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                SQL <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">91 lakh learners</p>
                        </div>
                        <div>
                            <a href="udemy.php?search=Microsoft+Power+BI" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                Microsoft Power BI <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">53 lakh learners</p>
                        </div>
                    </div>
                </div>

                <!-- Column 4: Career Certifications -->
                <div class="space-y-5">
                    <h3 class="text-lg font-extrabold text-white tracking-tight">Career Certifications</h3>
                    <div class="space-y-4">
                        <div>
                            <a href="udemy.php?search=PMP" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                PMI Project Management Professional (PMP) <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">30 lakh learners</p>
                        </div>
                        <div>
                            <a href="udemy.php?search=AWS+Solutions+Architect" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                AWS Certified Solutions Architect - Associate <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">40 lakh learners</p>
                        </div>
                        <div>
                            <a href="udemy.php?search=AWS+Cloud+Practitioner" class="text-sm font-bold text-violet-400 hover:text-violet-300 transition inline-flex items-center gap-1 group">
                                AWS Certified Cloud Practitioner <i data-lucide="chevron-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">26 lakh learners</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Instructor Recruitment Section -->
        <section class="rounded-3xl border border-slate-800 bg-gradient-to-br from-slate-950 to-slate-900 p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl relative overflow-hidden">
            <!-- Background glowing ball -->
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-violet-500/5 rounded-full blur-[80px] pointer-events-none"></div>

            <div class="space-y-4 text-left max-w-xl">
                <h2 class="text-2xl font-bold text-white">College Faculty Become an Instructor</h2>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Instructors from around the world teach millions of learners on our platform. We provide the player toolsets, study dashboards, and curriculum structures to help you upload and monetize your expert knowledge.
                </p>
                <div class="flex items-center gap-6 text-xs text-slate-500 pt-1">
                    <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-violet-400"></i> Course Upload Tool</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-violet-400"></i> Direct Analytics Panel</span>
                </div>
            </div>

            <div class="shrink-0">
                <a href="udemy_college_trainer_landing.php" class="inline-flex items-center justify-center bg-violet-600 hover:bg-violet-500 text-white font-bold py-3.5 px-6 rounded-xl text-xs transition duration-200 shadow-lg shadow-violet-500/10">
                    <i data-lucide="user-plus" class="w-4 h-4 mr-2"></i> Start Teaching Today
                </a>
            </div>
        </section>

    </main>

        <footer class="footer">
            <style>
                /* ==========================================
   FOOTER CSS
========================================== */

/* Footer Background */
.footer{
    background:#1f2033;
    color:#fff;
    padding:50px 60px;
    font-family:'Segoe UI', Arial, sans-serif;
}

/* Container */
.footer-container{
    width:100%;
    max-width:1600px;
    margin:auto;
}

/* Grid */
.footer-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:70px;
    margin-bottom:45px;
}

/* Heading (same style as reference) */
.footer-column h3{
    font-size:18px;
    font-weight:700;
    color:#ffffff;
    margin-bottom:18px;
}

/* Links */
.footer-column a{
    display:block;
    color:#f1f1f1;
    text-decoration:none;
    font-size:15px;
    font-weight:400;
    line-height:2;
    transition:0.3s;
}

.footer-column a:hover{
    color:#c0b3ff;
}

/* Divider */
.footer hr{
    border:none;
    border-top:1px solid #3d3f58;
    margin:35px 0;
}

/* Bottom */
.footer-bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.logo h2{
    font-size:28px;
    font-weight:700;
    color:#a435f0;
}

.footer-bottom p{
    font-size:14px;
    color:#d4d4d4;
}

/* Social Icons */
.social-icons a{
    width:40px;
    height:40px;
    border:1px solid #666;
    border-radius:50%;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    color:#fff;
    margin-left:10px;
    transition:.3s;
}

.social-icons a:hover{
    background:#a435f0;
    border-color:#a435f0;
}

/* Responsive */
@media(max-width:992px){

.footer-grid{
grid-template-columns:repeat(2,1fr);
gap:40px;
}

}

@media(max-width:768px){

.footer-grid{
grid-template-columns:1fr;
}

.footer-bottom{
flex-direction:column;
text-align:center;
gap:20px;
}

}
</style>

        <div class="footer-container">

            <!-- First Row -->

            <div class="footer-grid">

                <div class="footer-column">
                    <h3>In-demand Careers</h3>
                    <a href="#">Data Scientist</a>
                    <a href="#">Full Stack Developer</a>
                    <a href="#">Cloud Engineer</a>
                    <a href="#">Project Manager</a>
                    <a href="#">Game Developer</a>
                    <a href="#">View All Careers</a>
                </div>

                <div class="footer-column">
                    <h3>Web Development</h3>
                    <a href="#">HTML</a>
                    <a href="#">CSS</a>
                    <a href="#">JavaScript</a>
                    <a href="#">React JS</a>
                    <a href="#">PHP & MySQL</a>
                </div>

                <div class="footer-column">
                    <h3>IT Certifications</h3>
                    <a href="#">AWS</a>
                    <a href="#">Azure</a>
                    <a href="#">Google Cloud</a>
                    <a href="#">Cyber Security</a>
                    <a href="#">Linux</a>
                </div>

                <div class="footer-column">
                    <h3>Leadership</h3>
                    <a href="#">Leadership Skills</a>
                    <a href="#">Management</a>
                    <a href="#">Project Management</a>
                    <a href="#">Productivity</a>
                    <a href="#">Communication</a>
                </div>

            </div>

            <hr>

            <!-- Second Row -->

            <div class="footer-grid">

                <div class="footer-column">
                    <h3>Certifications</h3>
                    <a href="#">Cyber Security</a>
                    <a href="#">Cloud</a>
                    <a href="#">Data Analytics</a>
                    <a href="#">HR Management</a>
                    <a href="#">View All</a>
                </div>

                <div class="footer-column">
                    <h3>Data Science</h3>
                    <a href="#">Python</a>
                    <a href="#">Machine Learning</a>
                    <a href="#">Deep Learning</a>
                    <a href="#">AI</a>
                    <a href="#">ChatGPT</a>
                </div>

                <div class="footer-column">
                    <h3>Communication</h3>
                    <a href="#">Presentation Skills</a>
                    <a href="#">Public Speaking</a>
                    <a href="#">Writing</a>
                    <a href="#">PowerPoint</a>
                    <a href="#">English</a>
                </div>

                <div class="footer-column">
                    <h3>Business Analytics</h3>
                    <a href="#">Excel</a>
                    <a href="#">SQL</a>
                    <a href="#">Power BI</a>
                    <a href="#">Tableau</a>
                    <a href="#">Business Analysis</a>
                </div>

            </div>

            <hr>

            <!-- Third Row -->

            <div class="footer-grid">

                <div class="footer-column">
                    <h3>About</h3>
                    <a href="#">About Us</a>
                    <a href="#">Careers</a>
                    <a href="#">Contact Us</a>
                    <a href="#">Blog</a>
                    <a href="#">Investors</a>
                </div>

                <div class="footer-column">
                    <h3>Discover</h3>
                    <a href="#">Get the App</a>
                    <a href="#">Become a Trainer</a>
                    <a href="#">Plans & Pricing</a>
                    <a href="#">Affiliate</a>
                    <a href="#">Help Center</a>
                </div>

                <div class="footer-column">
                    <h3>For Business</h3>
                    <a href="#">Corporate Training</a>
                    <a href="#">College Portal</a>
                    <a href="#">Employee Learning</a>
                </div>

                <div class="footer-column">
                    <h3>Legal</h3>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms & Conditions</a>
                    <a href="#">Accessibility</a>
                    <a href="#">Sitemap</a>
                </div>

            </div>

            <hr>

            <!-- Bottom -->

            <div class="footer-bottom">

                <div class="logo">
                    <h2>SkillHub</h2>
                </div>

                <p>© 2026 SkillHub. All Rights Reserved.</p>

                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

            </div>

        </div>

    </footer>

    <!-- Interactive Client Scripts -->
    <script>
        // Shopping Cart Implementation
        let cart = JSON.parse(localStorage.getItem('udemy_cart')) || [];

        function saveCart() {
            localStorage.setItem('udemy_cart', JSON.stringify(cart));
            updateCartUI();
        }

        function addToCart(id, title, price, image) {
            const index = cart.findIndex(item => item.id === id);
            if (index > -1) {
                cart.splice(index, 1);
                saveCart();
                showToast(`Removed "${title}" from cart`, 'info');
            } else {
                cart.push({ id, title, price, image });
                saveCart();
                showToast(`Added "${title}" to cart`, 'success');
            }
        }

        function removeFromCart(id) {
            const index = cart.findIndex(item => item.id === id);
            if (index > -1) {
                const title = cart[index].title;
                cart.splice(index, 1);
                saveCart();
                showToast(`Removed "${title}" from cart`, 'info');
            }
        }

        function clearCart() {
            if (cart.length === 0) return;
            cart = [];
            saveCart();
            showToast("Cleared all items from cart", "info");
        }

        function toggleCartDropdown() {
            const cartDrop = document.getElementById('cart-dropdown');
            const langDrop = document.getElementById('lang-dropdown');
            cartDrop.classList.toggle('hidden');
            langDrop.classList.add('hidden');
        }

        function updateCartUI() {
            // Count badge updating
            const badge = document.getElementById('cart-badge');
            badge.innerText = cart.length;
            if (cart.length === 0) {
                badge.classList.add('hidden');
            } else {
                badge.classList.remove('hidden');
            }

            // Dropdown items builder
            const listContainer = document.getElementById('cart-items-list');
            const subtotalEl = document.getElementById('cart-subtotal');
            
            if (cart.length === 0) {
                listContainer.innerHTML = `
                    <div class="py-6 text-center text-slate-500">
                        <i data-lucide="shopping-cart" class="w-7 h-7 mx-auto mb-2 text-slate-650"></i>
                        <span class="block text-[10px] font-medium">Your cart is empty</span>
                    </div>
                `;
                subtotalEl.innerText = "$0.00";
            } else {
                let html = '';
                let total = 0;
                cart.forEach(item => {
                    total += parseFloat(item.price);
                    html += `
                        <div class="flex items-center gap-2.5 p-2 hover:bg-slate-800/40 rounded-xl transition">
                            <img src="${item.image}" alt="" class="w-12 aspect-video object-cover rounded-lg shrink-0 border border-slate-800">
                            <div class="min-w-0 flex-grow">
                                <span class="block text-[10px] font-bold text-slate-200 truncate leading-snug">${item.title}</span>
                                <span class="block text-[10px] text-violet-400 font-extrabold mt-0.5">$${parseFloat(item.price).toFixed(2)}</span>
                            </div>
                            <button onclick="removeFromCart(${item.id})" class="p-1 text-slate-500 hover:text-red-400 transition shrink-0" title="Delete Course">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    `;
                });
                listContainer.innerHTML = html;
                subtotalEl.innerText = "$" + total.toFixed(2);
            }

            // Update course card button states
            const addButtons = document.querySelectorAll('[id^="cart-btn-"]');
            addButtons.forEach(btn => {
                const id = parseInt(btn.id.split('-')[2]);
                const inCart = cart.some(item => item.id === id);
                if (inCart) {
                    btn.innerHTML = `In Cart <i data-lucide="check" class="w-3 h-3 ml-1 text-emerald-450"></i>`;
                    btn.className = "inline-flex items-center gap-1 text-[10px] font-bold text-emerald-450 bg-emerald-500/10 border border-emerald-500/20 rounded-lg py-1.5 px-2.5 transition";
                } else {
                    btn.innerHTML = `Add to Cart <i data-lucide="shopping-cart" class="w-3 h-3 ml-1 text-violet-450"></i>`;
                    btn.className = "inline-flex items-center gap-1 text-[10px] font-bold text-violet-400 hover:text-white bg-violet-600/5 hover:bg-violet-600 border border-violet-500/20 rounded-lg py-1.5 px-2.5 transition";
                }
            });

            lucide.createIcons();
        }

        function handleCheckout() {
            if (cart.length === 0) {
                showToast("Your cart is empty!", "info");
                return;
            }
            toggleCartDropdown();
            showToast("Processing Payment...", "loading");
            
            setTimeout(() => {
                clearCart();
                showToast("Checkout successful! Course modules loaded.", "success");
            }, 1600);
        }

        // Language Selector Dropdown
        function toggleLangDropdown() {
            const langDrop = document.getElementById('lang-dropdown');
            const cartDrop = document.getElementById('cart-dropdown');
            langDrop.classList.toggle('hidden');
            cartDrop.classList.add('hidden');
        }

        function selectLanguage(langCode, langName) {
            localStorage.setItem('udemy_lang', langCode);
            document.getElementById('selected-lang').innerText = langCode.toUpperCase();
            toggleLangDropdown();
            showToast(`Language set to ${langName}!`, "success");
        }

        // Global Toast alert system
        function showToast(message, type = "success") {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'fixed bottom-6 right-6 z-[100] flex flex-col gap-3 pointer-events-none';
                document.body.appendChild(container);
            }

            // Dismiss active loader if necessary
            if (type !== 'loading') {
                dismissLoadingToast();
            }

            const toast = document.createElement('div');
            toast.className = 'toast-animation pointer-events-auto flex items-center gap-3 p-4 bg-slate-900/95 backdrop-blur-xl border border-violet-500/30 shadow-2xl shadow-violet-500/10 rounded-2xl max-w-sm text-xs font-semibold text-slate-100 transition-all duration-300';
            
            let iconHTML = '';
            if (type === 'success') {
                iconHTML = `<div class="w-6 h-6 bg-emerald-500/10 text-emerald-400 rounded-lg flex items-center justify-center shrink-0 border border-emerald-500/20"><i data-lucide="check-circle" class="w-4 h-4"></i></div>`;
            } else if (type === 'info') {
                iconHTML = `<div class="w-6 h-6 bg-cyan-500/10 text-cyan-400 rounded-lg flex items-center justify-center shrink-0 border border-cyan-500/20"><i data-lucide="info" class="w-4 h-4"></i></div>`;
            } else if (type === 'loading') {
                iconHTML = `<div class="w-6 h-6 bg-violet-500/10 text-violet-400 rounded-lg flex items-center justify-center shrink-0 border border-violet-500/20 animate-spin"><i data-lucide="loader-2" class="w-4 h-4"></i></div>`;
            }
            
            toast.innerHTML = `
                ${iconHTML}
                <div class="flex-grow leading-tight">${message}</div>
            `;
            
            container.appendChild(toast);
            lucide.createIcons();

            if (type !== 'loading') {
                setTimeout(() => {
                    toast.classList.remove('toast-animation');
                    toast.classList.add('toast-fade-out');
                    setTimeout(() => { toast.remove(); }, 300);
                }, 3200);
            } else {
                window.activeLoadingToast = toast;
            }
        }

        function dismissLoadingToast() {
            if (window.activeLoadingToast) {
                const toast = window.activeLoadingToast;
                toast.classList.remove('toast-animation');
                toast.classList.add('toast-fade-out');
                setTimeout(() => { toast.remove(); }, 300);
                window.activeLoadingToast = null;
            }
        }

        // Close dropdowns if clicking outside
        window.addEventListener('click', function(e) {
            const cartDropdown = document.getElementById('cart-dropdown');
            const langDropdown = document.getElementById('lang-dropdown');
            
            if (!e.target.closest('[onclick="toggleCartDropdown()"]') && !e.target.closest('#cart-dropdown')) {
                cartDropdown.classList.add('hidden');
            }
            if (!e.target.closest('[onclick="toggleLangDropdown()"]') && !e.target.closest('#lang-dropdown')) {
                langDropdown.classList.add('hidden');
            }
        });

        // Initialize state on DOM ready
        document.addEventListener("DOMContentLoaded", function() {
            updateCartUI();
            
            // Set language selector text from cache
            const savedLang = localStorage.getItem('udemy_lang') || 'en';
            document.getElementById('selected-lang').innerText = savedLang.toUpperCase();

            // Initialise slider
            initSlider();
        });

        // ============================================================
        //  IMAGE SLIDER
        // ============================================================
        let currentSlide = 0;
        const TOTAL_SLIDES = 2;
        let sliderTimer = null;

        function initSlider() {
            startAutoPlay();

            // Pause on hover
            const sliderEl = document.getElementById('hero-slider');
            if (sliderEl) {
                sliderEl.addEventListener('mouseenter', () => clearInterval(sliderTimer));
                sliderEl.addEventListener('mouseleave', () => startAutoPlay());
            }
        }

        function goToSlide(index) {
            if (index === currentSlide) return;
            const slides    = document.querySelectorAll('.slide');
            const prevIndex = currentSlide;
            currentSlide    = index;

            // Determine direction
            const direction = index > prevIndex ? 1 : -1;

            // Position incoming slide off-screen to the correct side
            slides[currentSlide].style.transform = `translateX(${direction * 100}%)`;
            slides[currentSlide].style.opacity   = '0';
            slides[currentSlide].style.display   = 'block';

            // Animate both in parallel (using a rAF so the initial position is painted first)
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    // Outgoing: slide out
                    slides[prevIndex].style.transform   = `translateX(${direction * -100}%)`;
                    slides[prevIndex].style.opacity     = '0';
                    // Incoming: slide in
                    slides[currentSlide].style.transform = 'translateX(0)';
                    slides[currentSlide].style.opacity   = '1';
                });
            });

            // Clean-up after transition ends
            setTimeout(() => {
                slides[prevIndex].style.display = '';
            }, 720);

            updateDots();
        }

        function changeSlide(direction) {
            const next = (currentSlide + direction + TOTAL_SLIDES) % TOTAL_SLIDES;
            goToSlide(next);
        }

        function updateDots() {
            for (let i = 1; i <= TOTAL_SLIDES; i++) {
                const dot = document.getElementById('dot-' + i);
                if (!dot) continue;
                if (i - 1 === currentSlide) {
                    dot.style.width      = '24px';
                    dot.style.background = '#7c3aed';
                } else {
                    dot.style.width      = '8px';
                    dot.style.background = '#475569';
                }
            }
        }

        function startAutoPlay() {
            clearInterval(sliderTimer);
            sliderTimer = setInterval(() => changeSlide(1), 5000);
        }
    </script>
</body>
</html>
