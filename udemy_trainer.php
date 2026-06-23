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

// Active tab
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'profile';
$valid_tabs = ['profile','approval','opportunities','course_creation','scheduling','conduct','attendance','assessment','progress','certification','feedback','earnings'];
if (!in_array($tab, $valid_tabs)) $tab = 'profile';

// Tab metadata
$tabs = [
    'profile'         => ['icon'=>'user-circle',    'label'=>'Profile & Registration',    'step'=>1,  'color'=>'violet'],
    'approval'        => ['icon'=>'shield-check',   'label'=>'Approval Status',            'step'=>2,  'color'=>'emerald'],
    'opportunities'   => ['icon'=>'briefcase',      'label'=>'Training Opportunities',     'step'=>3,  'color'=>'cyan'],
    'course_creation' => ['icon'=>'book-open',      'label'=>'Course Creation',            'step'=>4,  'color'=>'pink'],
    'scheduling'      => ['icon'=>'calendar',       'label'=>'Training Scheduling',        'step'=>5,  'color'=>'amber'],
    'conduct'         => ['icon'=>'video',          'label'=>'Conduct Training',           'step'=>6,  'color'=>'blue'],
    'attendance'      => ['icon'=>'check-square',   'label'=>'Attendance Management',      'step'=>7,  'color'=>'teal'],
    'assessment'      => ['icon'=>'clipboard-list', 'label'=>'Assessment & Evaluation',   'step'=>8,  'color'=>'orange'],
    'progress'        => ['icon'=>'trending-up',    'label'=>'Progress Monitoring',        'step'=>9,  'color'=>'lime'],
    'certification'   => ['icon'=>'award',          'label'=>'Certification Approval',     'step'=>10, 'color'=>'amber'],
    'feedback'        => ['icon'=>'star',           'label'=>'Feedback & Ratings',         'step'=>11, 'color'=>'yellow'],
    'earnings'        => ['icon'=>'dollar-sign',    'label'=>'Earnings & Analytics',       'step'=>12, 'color'=>'emerald'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Portal – Smart Corporate Training | Udemy</title>
    <meta name="description" content="Manage your complete trainer workflow: register, create courses, schedule sessions, manage attendance, assess students and track earnings.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }

        /* Sidebar active state */
        .tab-link.active {
            background: linear-gradient(135deg, rgba(139,92,246,0.18) 0%, rgba(217,70,239,0.08) 100%);
            border-left: 3px solid #8b5cf6;
            color: #c4b5fd;
        }
        .tab-link { border-left: 3px solid transparent; }

        /* Content panel */
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Progress bar */
        .prog-bar { transition: width 1.2s cubic-bezier(.4,0,.2,1); }

        /* QR shimmer */
        @keyframes qrPulse {
            0%,100% { opacity: 1; }
            50% { opacity: .6; }
        }
        .qr-pulse { animation: qrPulse 2s ease-in-out infinite; }

        /* Rating star fill */
        .star-filled { color: #f59e0b; }
        .star-empty  { color: #334155; }

        /* Card hover lift */
        .lift-card { transition: transform .2s, box-shadow .2s; }
        .lift-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(139,92,246,.12); }

        /* Glass card */
        .glass {
            background: rgba(15,23,42,.55);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,.05);
        }

        /* Scroll-smooth sidebar on mobile */
        .sidebar-scroll { scrollbar-width: thin; scrollbar-color: #334155 transparent; }

        /* Glowing badge */
        .badge-glow {
            box-shadow: 0 0 10px rgba(139,92,246,.4);
        }

        /* Timeline connector */
        .timeline-line { width: 2px; background: linear-gradient(180deg, #7c3aed, #0891b2, #10b981); }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col" style="background: radial-gradient(ellipse at 80% 10%, rgba(139,92,246,0.07) 0%, transparent 60%), radial-gradient(ellipse at 10% 90%, rgba(6,182,212,0.06) 0%, transparent 55%), #0b0f19;">

<!-- ═══════════════════════════════════════════
     HEADER
═══════════════════════════════════════════ -->
<header class="bg-[#0f172a]/90 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50 h-16 flex items-center justify-between px-5 shrink-0">
    <div class="flex items-center gap-3">
        <a href="udemy.php" class="flex items-center gap-2 text-xl font-bold text-white">
            <span class="w-9 h-9 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold shadow-lg shadow-violet-500/20">U</span>
            <span class="hidden sm:inline">udemy</span>
        </a>
        <span class="text-[10px] bg-violet-900/40 border border-violet-500/30 text-violet-300 font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider">Trainer Portal</span>
    </div>
    <div class="flex items-center gap-4">
        <div class="hidden md:flex items-center gap-2 bg-slate-900/60 border border-slate-800 px-3 py-1.5 rounded-xl">
            <div class="w-6 h-6 bg-gradient-to-tr from-violet-500 to-fuchsia-500 rounded-lg flex items-center justify-center text-[10px] font-bold text-white uppercase">
                <?php echo substr($user_name, 0, 2); ?>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-200 leading-none"><?php echo htmlspecialchars($user_name); ?></span>
                <span class="text-[8px] text-violet-400 font-bold uppercase"><?php echo htmlspecialchars($user_role); ?></span>
            </div>
        </div>
        <a href="udemy.php" class="text-xs font-medium text-slate-400 hover:text-white transition flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Platform
        </a>
        <a href="udemy_auth.php?action=logout" class="text-slate-500 hover:text-red-400 transition" title="Logout">
            <i data-lucide="log-out" class="w-4 h-4"></i>
        </a>
    </div>
</header>

<!-- ═══════════════════════════════════════════
     MAIN LAYOUT
═══════════════════════════════════════════ -->
<div class="flex flex-grow overflow-hidden">

    <!-- ─── SIDEBAR ─── -->
    <aside class="w-64 shrink-0 bg-[#0d1424]/80 border-r border-slate-800/60 flex flex-col overflow-y-auto sidebar-scroll hidden lg:flex">

        <!-- Trainer Stats Summary -->
        <div class="p-4 border-b border-slate-800/60 space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-tr from-violet-500 to-fuchsia-600 rounded-2xl flex items-center justify-center text-lg font-black text-white shadow-lg shadow-violet-500/20 uppercase">
                    <?php echo substr($user_name, 0, 1); ?>
                </div>
                <div>
                    <span class="block text-sm font-bold text-white leading-tight"><?php echo htmlspecialchars($user_name); ?></span>
                    <span class="inline-flex items-center gap-1 text-[9px] text-emerald-400 font-bold mt-0.5">
                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full inline-block"></span> Trainer Active
                    </span>
                </div>
            </div>
            <!-- Mini stats -->
            <div class="grid grid-cols-3 gap-1.5 text-center">
                <div class="bg-slate-900/60 rounded-lg py-1.5">
                    <span class="block text-sm font-bold text-white">12</span>
                    <span class="text-[8px] text-slate-500">Sessions</span>
                </div>
                <div class="bg-slate-900/60 rounded-lg py-1.5">
                    <span class="block text-sm font-bold text-violet-400">4.8</span>
                    <span class="text-[8px] text-slate-500">Rating</span>
                </div>
                <div class="bg-slate-900/60 rounded-lg py-1.5">
                    <span class="block text-sm font-bold text-emerald-400">₹48K</span>
                    <span class="text-[8px] text-slate-500">Earned</span>
                </div>
            </div>
        </div>

        <!-- Workflow Steps Navigation -->
        <nav class="flex-grow py-3 px-2 space-y-0.5">
            <p class="px-3 py-1 text-[9px] font-bold text-slate-600 uppercase tracking-widest">Workflow Steps</p>
            <?php foreach ($tabs as $key => $info): ?>
            <a href="?tab=<?php echo $key; ?>"
               class="tab-link flex items-center gap-2.5 px-3 py-2.5 text-[11px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800/40 rounded-lg transition <?php echo ($tab === $key) ? 'active' : ''; ?>"
               onclick="switchTab('<?php echo $key; ?>'); return false;">
                <span class="w-5 h-5 flex items-center justify-center rounded-md shrink-0 text-[9px] font-black
                    <?php echo ($tab === $key) ? 'bg-violet-600 text-white' : 'bg-slate-800 text-slate-500'; ?>">
                    <?php echo $info['step']; ?>
                </span>
                <i data-lucide="<?php echo $info['icon']; ?>" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="truncate"><?php echo $info['label']; ?></span>
            </a>
            <?php endforeach; ?>
        </nav>

        <!-- Go to Instructor Dashboard -->
        <?php if ($user_role === 'instructor' || $user_role === 'admin'): ?>
        <div class="p-3 border-t border-slate-800">
            <a href="udemy_instructor.php" class="flex items-center gap-2 px-3 py-2 bg-violet-600/10 border border-violet-500/20 hover:bg-violet-600/20 text-violet-400 text-[10px] font-bold rounded-lg transition">
                <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i> Instructor Dashboard
            </a>
        </div>
        <?php endif; ?>
    </aside>

    <!-- ─── CONTENT AREA ─── -->
    <main class="flex-grow overflow-y-auto p-5 sm:p-8 space-y-6">

        <!-- Mobile Tab Picker -->
        <div class="lg:hidden">
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Select Workflow Step</label>
            <select id="mobile-tab-select" onchange="switchTab(this.value)" class="w-full bg-slate-900 border border-slate-800 rounded-xl py-2.5 px-3 text-sm text-slate-200 focus:outline-none focus:border-violet-500">
                <?php foreach ($tabs as $key => $info): ?>
                <option value="<?php echo $key; ?>" <?php echo ($tab === $key) ? 'selected' : ''; ?>>Step <?php echo $info['step']; ?>: <?php echo $info['label']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Workflow Progress Bar -->
        <div class="glass rounded-2xl p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-300">Workflow Completion</span>
                <span class="text-xs font-bold text-violet-400">Step <?php echo $tabs[$tab]['step']; ?> of 12</span>
            </div>
            <div class="w-full bg-slate-800 rounded-full h-2">
                <div class="prog-bar h-2 rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500"
                     style="width: <?php echo round(($tabs[$tab]['step']/12)*100); ?>%"></div>
            </div>
            <div class="flex justify-between mt-1.5">
                <?php foreach($tabs as $k => $t): ?>
                <div class="w-2 h-2 rounded-full <?php echo ($tab === $k) ? 'bg-violet-500 ring-2 ring-violet-400/30' : (array_search($k, array_keys($tabs)) < array_search($tab, array_keys($tabs)) ? 'bg-emerald-500' : 'bg-slate-700'); ?> transition-all"></div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: PROFILE & REGISTRATION (Step 1)
        ══════════════════════════════════════ -->
        <div id="panel-profile" class="tab-panel space-y-6 <?php echo $tab==='profile'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-violet-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-circle" class="w-5 h-5 text-violet-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Registration & Profile Creation</h2>
                    <p class="text-xs text-slate-400">Complete your trainer profile to unlock the platform.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile Form -->
                <div class="lg:col-span-2 glass rounded-2xl p-6 space-y-5">
                    <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="edit-3" class="w-4 h-4 text-violet-400"></i> Trainer Profile Details</h3>
                    <form class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Full Name *</label>
                            <input type="text" value="<?php echo htmlspecialchars($user_name); ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Professional Email *</label>
                            <input type="email" placeholder="trainer@company.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Phone Number</label>
                            <input type="tel" placeholder="+91 98765 43210" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Specialization *</label>
                            <select class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500">
                                <option>Web Development</option>
                                <option>Data Science & AI</option>
                                <option>Cybersecurity</option>
                                <option>Cloud Computing</option>
                                <option>Project Management</option>
                                <option>Leadership & Soft Skills</option>
                                <option>Digital Marketing</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Years of Experience</label>
                            <input type="number" min="0" max="40" value="5" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Skills (comma-separated) *</label>
                            <input type="text" placeholder="Python, Machine Learning, Deep Learning, TensorFlow" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Certifications *</label>
                            <input type="text" placeholder="AWS Certified, Google ML Engineer, PMP Certified" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Professional Bio *</label>
                            <textarea rows="4" placeholder="Describe your experience, teaching style, and areas of expertise..." class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30 resize-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">LinkedIn Profile URL</label>
                            <input type="url" placeholder="https://linkedin.com/in/..." class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Portfolio / GitHub URL</label>
                            <input type="url" placeholder="https://github.com/..." class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30">
                        </div>
                        <div class="sm:col-span-2 flex gap-3">
                            <button type="button" onclick="showToast('Profile saved successfully!')" class="flex-1 py-3 bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-violet-500/10">
                                Save & Submit for Verification
                            </button>
                            <button type="button" class="py-3 px-5 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 font-bold rounded-xl text-sm transition">
                                Save Draft
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right: Status + Checklist -->
                <div class="space-y-4">
                    <div class="glass rounded-2xl p-5 space-y-4">
                        <h4 class="font-bold text-sm text-white">Profile Completion</h4>
                        <div class="space-y-2.5">
                            <?php
                            $checks = [
                                ['label'=>'Basic Information','done'=>true],
                                ['label'=>'Skills Listed','done'=>true],
                                ['label'=>'Certifications Added','done'=>false],
                                ['label'=>'Bio Completed','done'=>false],
                                ['label'=>'Profile Photo','done'=>false],
                                ['label'=>'Verification Submitted','done'=>false],
                            ];
                            foreach($checks as $c): ?>
                            <div class="flex items-center gap-2.5">
                                <div class="w-4 h-4 rounded-full flex items-center justify-center <?php echo $c['done'] ? 'bg-emerald-500' : 'bg-slate-800 border border-slate-700'; ?> shrink-0">
                                    <?php if($c['done']): ?><i data-lucide="check" class="w-2.5 h-2.5 text-white"></i><?php endif; ?>
                                </div>
                                <span class="text-xs <?php echo $c['done'] ? 'text-slate-300' : 'text-slate-500'; ?>"><?php echo $c['label']; ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="bg-slate-900 rounded-xl p-3">
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-400 font-medium">2 of 6 complete</span>
                                <span class="text-violet-400 font-bold">33%</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500 w-1/3"></div>
                            </div>
                        </div>
                    </div>

                    <div class="glass rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="upload-cloud" class="w-4 h-4 text-pink-400"></i> Upload Documents</h4>
                        <?php
                        $docs = ['Resume / CV','Degree Certificate','Experience Letter','ID Proof'];
                        foreach($docs as $d): ?>
                        <div class="flex items-center justify-between bg-slate-900 rounded-xl p-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <i data-lucide="file-text" class="w-3.5 h-3.5 text-slate-500 shrink-0"></i>
                                <span class="text-xs text-slate-300 truncate"><?php echo $d; ?></span>
                            </div>
                            <button class="shrink-0 text-[10px] text-violet-400 border border-violet-500/30 px-2 py-1 rounded-lg hover:bg-violet-500/10 transition font-bold">Upload</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: APPROVAL STATUS (Step 2)
        ══════════════════════════════════════ -->
        <div id="panel-approval" class="tab-panel space-y-6 <?php echo $tab==='approval'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5 text-emerald-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Trainer Approval Status</h2>
                    <p class="text-xs text-slate-400">Track your profile verification and admin approval process.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 glass rounded-2xl p-6">
                    <h3 class="font-bold text-sm text-white mb-6">Approval Timeline</h3>
                    <div class="relative">
                        <div class="absolute left-5 top-0 bottom-0 timeline-line rounded-full"></div>
                        <div class="space-y-0">
                            <?php
                            $timeline = [
                                ['icon'=>'user-plus','title'=>'Registration Submitted','desc'=>'Your trainer registration form has been submitted.','time'=>'Jun 20, 2026 · 10:30 AM','status'=>'done','color'=>'emerald'],
                                ['icon'=>'search','title'=>'Profile Under Review','desc'=>'Admin team is reviewing your credentials and certifications.','time'=>'Jun 21, 2026 · 02:15 PM','status'=>'done','color'=>'emerald'],
                                ['icon'=>'phone','title'=>'Verification Call Scheduled','desc'=>'A 30-minute video call is scheduled for credential verification.','time'=>'Jun 23, 2026 · 11:00 AM','status'=>'current','color'=>'violet'],
                                ['icon'=>'file-check','title'=>'Document Verification','desc'=>'Your uploaded documents will be reviewed by the compliance team.','time'=>'Pending','status'=>'pending','color'=>'slate'],
                                ['icon'=>'check-circle','title'=>'Approval & Onboarding','desc'=>'Once approved, you\'ll receive platform access credentials via email.','time'=>'Pending','status'=>'pending','color'=>'slate'],
                            ];
                            foreach($timeline as $t): ?>
                            <div class="relative flex gap-5 pb-8 last:pb-0">
                                <div class="relative z-10 shrink-0">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-2
                                        <?php echo $t['status']==='done' ? 'bg-emerald-500 border-emerald-400' : ($t['status']==='current' ? 'bg-violet-600 border-violet-400 badge-glow' : 'bg-slate-800 border-slate-700'); ?>">
                                        <i data-lucide="<?php echo $t['icon']; ?>" class="w-4 h-4 text-white"></i>
                                    </div>
                                </div>
                                <div class="pt-1.5">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-sm font-bold text-white"><?php echo $t['title']; ?></h4>
                                        <?php if($t['status']==='current'): ?>
                                        <span class="text-[9px] bg-violet-600/20 border border-violet-500/30 text-violet-400 font-bold px-2 py-0.5 rounded-full">In Progress</span>
                                        <?php elseif($t['status']==='done'): ?>
                                        <span class="text-[9px] bg-emerald-600/20 border border-emerald-500/30 text-emerald-400 font-bold px-2 py-0.5 rounded-full">Completed</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-0.5"><?php echo $t['desc']; ?></p>
                                    <span class="text-[10px] text-slate-600 font-medium mt-1 block"><?php echo $t['time']; ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- Current Status Card -->
                    <div class="glass rounded-2xl p-5 text-center space-y-3">
                        <div class="w-16 h-16 bg-violet-600/15 rounded-2xl flex items-center justify-center mx-auto">
                            <i data-lucide="clock" class="w-8 h-8 text-violet-400"></i>
                        </div>
                        <div>
                            <span class="block text-base font-bold text-white">Under Review</span>
                            <p class="text-xs text-slate-400 mt-1">Your profile is being reviewed. Expected approval within 2 business days.</p>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-2">
                            <div class="h-2 rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500 w-3/5 prog-bar"></div>
                        </div>
                        <span class="text-xs text-slate-400">Step 3 of 5 complete</span>
                    </div>

                    <div class="glass rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white">Requirements Checklist</h4>
                        <?php
                        $reqs = [
                            ['label'=>'Valid ID Proof','done'=>true],
                            ['label'=>'Degree Certificate','done'=>true],
                            ['label'=>'Experience Letter','done'=>false],
                            ['label'=>'Background Check Consent','done'=>false],
                        ];
                        foreach($reqs as $r): ?>
                        <div class="flex items-center gap-2.5">
                            <div class="w-4 h-4 rounded-md flex items-center justify-center <?php echo $r['done'] ? 'bg-emerald-500' : 'bg-slate-800 border border-slate-700'; ?> shrink-0">
                                <?php if($r['done']): ?><i data-lucide="check" class="w-2.5 h-2.5 text-white"></i><?php endif; ?>
                            </div>
                            <span class="text-xs <?php echo $r['done'] ? 'text-slate-300' : 'text-slate-500'; ?>"><?php echo $r['label']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: TRAINING OPPORTUNITIES (Step 3)
        ══════════════════════════════════════ -->
        <div id="panel-opportunities" class="tab-panel space-y-6 <?php echo $tab==='opportunities'?'active':''; ?>">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-cyan-600/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="briefcase" class="w-5 h-5 text-cyan-400"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Training Opportunities</h2>
                        <p class="text-xs text-slate-400">Browse and apply for corporate training requests.</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <input type="text" placeholder="Search opportunities..." class="bg-slate-900 border border-slate-800 rounded-xl py-2 px-3.5 text-xs text-slate-300 focus:outline-none focus:border-cyan-500 w-48">
                    <select class="bg-slate-900 border border-slate-800 rounded-xl py-2 px-3 text-xs text-slate-300 focus:outline-none focus:border-cyan-500">
                        <option>All Categories</option><option>Web Development</option><option>Data Science</option><option>Cloud</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <?php
                $opportunities = [
                    ['company'=>'Infosys Ltd.','title'=>'Full-Stack Development Bootcamp','duration'=>'5 Days','mode'=>'Physical','trainees'=>25,'budget'=>'₹80,000','deadline'=>'Jun 30, 2026','tags'=>['React','Node.js','MongoDB'],'urgent'=>true],
                    ['company'=>'TCS Technologies','title'=>'AI & Machine Learning Workshop','duration'=>'3 Days','mode'=>'Live Online','trainees'=>40,'budget'=>'₹60,000','deadline'=>'Jul 5, 2026','tags'=>['Python','TensorFlow','ML'],'urgent'=>false],
                    ['company'=>'Wipro','title'=>'Cloud Computing Fundamentals','duration'=>'2 Days','mode'=>'On-Demand','trainees'=>60,'budget'=>'₹45,000','deadline'=>'Jul 10, 2026','tags'=>['AWS','Azure','DevOps'],'urgent'=>false],
                    ['company'=>'HCL Group','title'=>'Cybersecurity Awareness Training','duration'=>'1 Day','mode'=>'Physical','trainees'=>50,'budget'=>'₹35,000','deadline'=>'Jun 28, 2026','tags'=>['Security','CompTIA','CEH'],'urgent'=>true],
                    ['company'=>'Accenture','title'=>'Leadership & Communication Skills','duration'=>'4 Days','mode'=>'Live Online','trainees'=>30,'budget'=>'₹55,000','deadline'=>'Jul 15, 2026','tags'=>['Soft Skills','Leadership'],'urgent'=>false],
                    ['company'=>'Cognizant','title'=>'Agile & Scrum Masterclass','duration'=>'2 Days','mode'=>'Physical','trainees'=>20,'budget'=>'₹40,000','deadline'=>'Jul 8, 2026','tags'=>['Agile','Scrum','PMP'],'urgent'=>false],
                ];
                foreach($opportunities as $opp): ?>
                <div class="lift-card glass rounded-2xl p-5 space-y-4 relative overflow-hidden">
                    <?php if($opp['urgent']): ?>
                    <span class="absolute top-3 right-3 text-[9px] bg-red-500/20 border border-red-500/30 text-red-400 font-bold px-2 py-0.5 rounded-full">URGENT</span>
                    <?php endif; ?>
                    <div>
                        <span class="text-[9px] text-cyan-400 font-bold uppercase tracking-wider"><?php echo $opp['company']; ?></span>
                        <h4 class="text-sm font-bold text-white mt-0.5"><?php echo $opp['title']; ?></h4>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-[10px]">
                        <div class="bg-slate-900/60 rounded-lg p-2">
                            <span class="text-slate-500 block">Duration</span>
                            <span class="text-slate-200 font-bold"><?php echo $opp['duration']; ?></span>
                        </div>
                        <div class="bg-slate-900/60 rounded-lg p-2">
                            <span class="text-slate-500 block">Mode</span>
                            <span class="text-slate-200 font-bold"><?php echo $opp['mode']; ?></span>
                        </div>
                        <div class="bg-slate-900/60 rounded-lg p-2">
                            <span class="text-slate-500 block">Trainees</span>
                            <span class="text-slate-200 font-bold"><?php echo $opp['trainees']; ?></span>
                        </div>
                        <div class="bg-slate-900/60 rounded-lg p-2">
                            <span class="text-slate-500 block">Budget</span>
                            <span class="text-emerald-400 font-bold"><?php echo $opp['budget']; ?></span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <?php foreach($opp['tags'] as $tag): ?>
                        <span class="text-[9px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-md font-medium"><?php echo $tag; ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] text-slate-500">Deadline: <?php echo $opp['deadline']; ?></span>
                        <button onclick="showToast('Application submitted for <?php echo addslashes($opp['title']); ?>!')" class="text-[10px] font-bold bg-cyan-600/20 border border-cyan-500/30 hover:bg-cyan-500/20 text-cyan-400 px-3 py-1.5 rounded-lg transition">
                            Apply Now
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: COURSE CREATION (Step 4)
        ══════════════════════════════════════ -->
        <div id="panel-course_creation" class="tab-panel space-y-6 <?php echo $tab==='course_creation'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-pink-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="book-open" class="w-5 h-5 text-pink-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Course Creation</h2>
                    <p class="text-xs text-slate-400">Create training programs, upload materials, and organize modules.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Create Course Form -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="glass rounded-2xl p-5 space-y-4">
                        <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="plus-circle" class="w-4 h-4 text-pink-400"></i> Create Training Program</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Program Title *</label>
                                <input type="text" placeholder="e.g. Corporate Python Bootcamp – Beginner to Advanced" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Category</label>
                                <select class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-300 focus:outline-none focus:border-pink-500">
                                    <option>Web Development</option><option>Data Science</option><option>Cloud</option><option>Cybersecurity</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Duration (Hours)</label>
                                <input type="number" value="16" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Description *</label>
                                <textarea rows="3" placeholder="What will trainees learn? What are the outcomes?" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30 resize-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Mode of Training</label>
                                <select class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-300 focus:outline-none focus:border-pink-500">
                                    <option>Physical / Classroom</option><option>Live Online</option><option>On-Demand / Recorded</option><option>Hybrid</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Max Trainees</label>
                                <input type="number" value="30" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30">
                            </div>
                            <div class="sm:col-span-2">
                                <button onclick="showToast('Training program created!')" class="w-full py-3 bg-gradient-to-r from-pink-600 to-fuchsia-600 hover:from-pink-500 hover:to-fuchsia-500 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-pink-500/10">
                                    Create Program
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Material Upload Zone -->
                    <div class="glass rounded-2xl p-5 space-y-4">
                        <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="upload-cloud" class="w-4 h-4 text-amber-400"></i> Upload Study Materials</h3>
                        <div class="border-2 border-dashed border-slate-700 hover:border-violet-500/50 rounded-xl p-8 text-center transition cursor-pointer" onclick="showToast('File browser opened!')">
                            <i data-lucide="cloud-upload" class="w-10 h-10 text-slate-600 mx-auto mb-3"></i>
                            <p class="text-sm font-bold text-slate-300">Drag & Drop or Click to Upload</p>
                            <p class="text-xs text-slate-500 mt-1">Supports: MP4, PDF, PPT, PPTX, DOCX, ZIP (max 500MB)</p>
                            <div class="flex gap-2 justify-center mt-4">
                                <span class="text-[10px] bg-red-900/30 border border-red-500/20 text-red-400 px-2.5 py-1 rounded-lg font-bold">PDF</span>
                                <span class="text-[10px] bg-blue-900/30 border border-blue-500/20 text-blue-400 px-2.5 py-1 rounded-lg font-bold">PPT</span>
                                <span class="text-[10px] bg-violet-900/30 border border-violet-500/20 text-violet-400 px-2.5 py-1 rounded-lg font-bold">MP4</span>
                                <span class="text-[10px] bg-emerald-900/30 border border-emerald-500/20 text-emerald-400 px-2.5 py-1 rounded-lg font-bold">DOCX</span>
                            </div>
                        </div>

                        <!-- Uploaded Materials List -->
                        <div class="space-y-2">
                            <?php
                            $materials = [
                                ['name'=>'Module 1 – Introduction.pdf','type'=>'PDF','size'=>'2.4 MB','status'=>'complete','color'=>'red'],
                                ['name'=>'Week 1 Slides.pptx','type'=>'PPT','size'=>'8.1 MB','status'=>'complete','color'=>'blue'],
                                ['name'=>'Lecture 3 – Hands-on Lab.mp4','type'=>'Video','size'=>'245 MB','status'=>'uploading','color'=>'violet'],
                                ['name'=>'Assessment Sheet.docx','type'=>'Doc','size'=>'0.9 MB','status'=>'complete','color'=>'emerald'],
                            ];
                            foreach($materials as $m): ?>
                            <div class="flex items-center gap-3 bg-slate-900/60 rounded-xl p-3">
                                <div class="w-9 h-9 bg-<?php echo $m['color']; ?>-900/40 border border-<?php echo $m['color']; ?>-500/20 rounded-lg flex items-center justify-center shrink-0">
                                    <span class="text-[8px] font-black text-<?php echo $m['color']; ?>-400"><?php echo $m['type']; ?></span>
                                </div>
                                <div class="flex-grow min-w-0">
                                    <span class="text-xs font-medium text-slate-200 block truncate"><?php echo $m['name']; ?></span>
                                    <span class="text-[10px] text-slate-500"><?php echo $m['size']; ?></span>
                                </div>
                                <?php if($m['status']==='uploading'): ?>
                                <div class="shrink-0 w-20">
                                    <div class="bg-slate-800 rounded-full h-1.5"><div class="h-1.5 rounded-full bg-violet-500 w-2/3 animate-pulse"></div></div>
                                    <span class="text-[9px] text-slate-500">Uploading...</span>
                                </div>
                                <?php else: ?>
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Module Organizer -->
                <div class="glass rounded-2xl p-5 space-y-4">
                    <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="layout-template" class="w-4 h-4 text-violet-400"></i> Module Structure</h3>
                    <div class="space-y-2">
                        <?php
                        $modules = [
                            ['title'=>'Module 1: Fundamentals','lessons'=>4,'done'=>true],
                            ['title'=>'Module 2: Core Concepts','lessons'=>6,'done'=>true],
                            ['title'=>'Module 3: Hands-on Lab','lessons'=>3,'done'=>false],
                            ['title'=>'Module 4: Advanced Topics','lessons'=>5,'done'=>false],
                            ['title'=>'Module 5: Final Project','lessons'=>2,'done'=>false],
                        ];
                        foreach($modules as $i => $mod): ?>
                        <div class="bg-slate-900 rounded-xl p-3 flex items-center gap-3 cursor-grab active:cursor-grabbing hover:border-violet-500/30 border border-slate-800 transition">
                            <i data-lucide="grip-vertical" class="w-4 h-4 text-slate-600 shrink-0"></i>
                            <div class="flex-grow min-w-0">
                                <span class="text-xs font-bold text-slate-200 block"><?php echo $mod['title']; ?></span>
                                <span class="text-[10px] text-slate-500"><?php echo $mod['lessons']; ?> lessons</span>
                            </div>
                            <div class="w-5 h-5 rounded-full flex items-center justify-center <?php echo $mod['done'] ? 'bg-emerald-500' : 'bg-slate-800 border border-slate-700'; ?> shrink-0">
                                <?php if($mod['done']): ?><i data-lucide="check" class="w-3 h-3 text-white"></i><?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button onclick="showToast('New module added!')" class="w-full py-2 border border-dashed border-slate-700 hover:border-violet-500/50 hover:text-violet-400 text-slate-500 text-xs font-bold rounded-xl transition flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add New Module
                    </button>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: TRAINING SCHEDULING (Step 5)
        ══════════════════════════════════════ -->
        <div id="panel-scheduling" class="tab-panel space-y-6 <?php echo $tab==='scheduling'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5 text-amber-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Training Scheduling</h2>
                    <p class="text-xs text-slate-400">Schedule Physical, Live Online, and On-Demand sessions.</p>
                </div>
            </div>

            <!-- Session Type Tabs -->
            <div class="flex gap-2 p-1 bg-slate-900 rounded-xl w-fit">
                <button onclick="setSessType('physical')" id="sess-physical" class="px-4 py-2 text-xs font-bold rounded-lg bg-amber-600/20 border border-amber-500/30 text-amber-400 transition">🏫 Physical</button>
                <button onclick="setSessType('online')" id="sess-online" class="px-4 py-2 text-xs font-bold rounded-lg text-slate-500 hover:text-white transition">💻 Live Online</button>
                <button onclick="setSessType('ondemand')" id="sess-ondemand" class="px-4 py-2 text-xs font-bold rounded-lg text-slate-500 hover:text-white transition">🎬 On-Demand</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Schedule Form -->
                <div class="lg:col-span-2 glass rounded-2xl p-6 space-y-4">
                    <h3 class="font-bold text-sm text-white">Schedule New Session</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Session Title *</label>
                            <input type="text" placeholder="e.g. Python Day 1 – Variables & Data Types" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Date *</label>
                            <input type="date" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Time *</label>
                            <input type="time" value="10:00" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Duration</label>
                            <select class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-300 focus:outline-none focus:border-amber-500">
                                <option>1 Hour</option><option>2 Hours</option><option>3 Hours</option><option>4 Hours</option><option>Full Day</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Venue / Meeting Link *</label>
                            <input type="text" placeholder="Hall A / https://meet.google.com/..." class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-sm text-slate-100 focus:outline-none focus:border-amber-500">
                        </div>
                        <div class="sm:col-span-2">
                            <button onclick="showToast('Session scheduled successfully!')" class="w-full py-3 bg-gradient-to-r from-amber-600 to-orange-500 hover:from-amber-500 hover:to-orange-400 text-white font-bold rounded-xl text-sm transition">
                                Schedule Session
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Sessions -->
                <div class="glass rounded-2xl p-5 space-y-3">
                    <h3 class="font-bold text-sm text-white">Upcoming Sessions</h3>
                    <?php
                    $sessions = [
                        ['title'=>'Python Bootcamp – Day 1','date'=>'Jun 25','time'=>'10:00 AM','mode'=>'Physical','color'=>'amber'],
                        ['title'=>'AI Workshop – Live','date'=>'Jun 27','time'=>'02:00 PM','mode'=>'Online','color'=>'cyan'],
                        ['title'=>'Cloud Computing','date'=>'Jun 30','time'=>'09:00 AM','mode'=>'Physical','color'=>'amber'],
                        ['title'=>'React Deep Dive','date'=>'Jul 2','time'=>'11:00 AM','mode'=>'Online','color'=>'cyan'],
                    ];
                    foreach($sessions as $s): ?>
                    <div class="bg-slate-900 rounded-xl p-3 flex items-center gap-3 lift-card">
                        <div class="w-10 h-10 bg-<?php echo $s['color']; ?>-900/30 border border-<?php echo $s['color']; ?>-500/20 rounded-xl flex flex-col items-center justify-center shrink-0">
                            <span class="text-[8px] font-bold text-<?php echo $s['color']; ?>-400"><?php echo explode(' ', $s['date'])[0]; ?></span>
                            <span class="text-xs font-black text-white"><?php echo explode(' ', $s['date'])[1]; ?></span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-xs font-bold text-slate-200 block truncate"><?php echo $s['title']; ?></span>
                            <span class="text-[10px] text-slate-500"><?php echo $s['time']; ?> · <?php echo $s['mode']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: CONDUCT TRAINING (Step 6)
        ══════════════════════════════════════ -->
        <div id="panel-conduct" class="tab-panel space-y-6 <?php echo $tab==='conduct'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="video" class="w-5 h-5 text-blue-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Conduct Training</h2>
                    <p class="text-xs text-slate-400">Manage and deliver training sessions — classroom, online, and recorded.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php
                $session_cards = [
                    ['type'=>'Physical Classroom','icon'=>'users','color'=>'violet','students'=>25,'active'=>true,'room'=>'Hall B, Block 3'],
                    ['type'=>'Live Online','icon'=>'monitor','color'=>'cyan','students'=>40,'active'=>true,'room'=>'Zoom Meeting #842-931'],
                    ['type'=>'On-Demand','icon'=>'play-circle','color'=>'pink','students'=>60,'active'=>false,'room'=>'Recorded – Available 24/7'],
                ];
                foreach($session_cards as $sc): ?>
                <div class="glass rounded-2xl p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 bg-<?php echo $sc['color']; ?>-600/15 rounded-xl flex items-center justify-center">
                            <i data-lucide="<?php echo $sc['icon']; ?>" class="w-5 h-5 text-<?php echo $sc['color']; ?>-400"></i>
                        </div>
                        <?php if($sc['active']): ?>
                        <span class="inline-flex items-center gap-1 text-[9px] bg-emerald-600/20 border border-emerald-500/30 text-emerald-400 font-bold px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span> LIVE
                        </span>
                        <?php else: ?>
                        <span class="text-[9px] bg-slate-800 text-slate-500 font-bold px-2 py-0.5 rounded-full">Recorded</span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white"><?php echo $sc['type']; ?></h4>
                        <p class="text-[10px] text-slate-500 mt-0.5"><?php echo $sc['room']; ?></p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <span><?php echo $sc['students']; ?> trainees</span>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="showToast('Joining <?php echo $sc['type']; ?> session...')" class="flex-1 py-2 bg-<?php echo $sc['color']; ?>-600/20 border border-<?php echo $sc['color']; ?>-500/30 hover:bg-<?php echo $sc['color']; ?>-500/20 text-<?php echo $sc['color']; ?>-400 font-bold text-xs rounded-lg transition">
                            <?php echo $sc['active'] ? 'Join Session' : 'View Recording'; ?>
                        </button>
                        <button onclick="showToast('Interaction panel opened!')" class="py-2 px-3 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-400 font-bold text-xs rounded-lg transition">
                            <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Doubts & Interactions Panel -->
            <div class="glass rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="message-circle" class="w-4 h-4 text-blue-400"></i> Student Interactions & Doubts</h3>
                <div class="space-y-3">
                    <?php
                    $doubts = [
                        ['name'=>'Arjun M.','question'=>'Can you explain the difference between synchronous and asynchronous functions?','time'=>'2 min ago','answered'=>false],
                        ['name'=>'Priya K.','question'=>'How does React\'s virtual DOM improve performance over standard DOM?','time'=>'5 min ago','answered'=>true],
                        ['name'=>'Ravi S.','question'=>'What\'s the best practice for error handling in Node.js?','time'=>'12 min ago','answered'=>false],
                    ];
                    foreach($doubts as $d): ?>
                    <div class="flex items-start gap-3 bg-slate-900/60 rounded-xl p-3.5">
                        <div class="w-8 h-8 bg-gradient-to-tr from-violet-500 to-fuchsia-500 rounded-lg flex items-center justify-center text-[10px] font-bold text-white shrink-0 uppercase">
                            <?php echo substr($d['name'],0,1); ?>
                        </div>
                        <div class="flex-grow min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-200"><?php echo $d['name']; ?></span>
                                <span class="text-[9px] text-slate-600"><?php echo $d['time']; ?></span>
                                <?php if($d['answered']): ?>
                                <span class="text-[9px] bg-emerald-600/20 border border-emerald-500/30 text-emerald-400 font-bold px-1.5 py-0.5 rounded-full">Answered</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5"><?php echo $d['question']; ?></p>
                        </div>
                        <?php if(!$d['answered']): ?>
                        <button onclick="showToast('Reply panel opened!')" class="shrink-0 text-[10px] font-bold bg-blue-600/20 border border-blue-500/30 hover:bg-blue-500/20 text-blue-400 px-2.5 py-1.5 rounded-lg transition">Reply</button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: ATTENDANCE MANAGEMENT (Step 7)
        ══════════════════════════════════════ -->
        <div id="panel-attendance" class="tab-panel space-y-6 <?php echo $tab==='attendance'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-teal-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="check-square" class="w-5 h-5 text-teal-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Attendance Management</h2>
                    <p class="text-xs text-slate-400">Mark attendance manually or via QR code. Monitor participation.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Attendance Table -->
                <div class="lg:col-span-2 glass rounded-2xl overflow-hidden">
                    <div class="p-5 border-b border-slate-800 flex items-center justify-between gap-3 flex-wrap">
                        <h3 class="font-bold text-sm text-white">Today's Session – Python Bootcamp</h3>
                        <div class="flex gap-2">
                            <button onclick="showToast('All marked present!')" class="text-[10px] font-bold bg-emerald-600/20 border border-emerald-500/30 hover:bg-emerald-500/20 text-emerald-400 px-3 py-1.5 rounded-lg transition">Mark All Present</button>
                            <button onclick="showToast('Attendance saved!')" class="text-[10px] font-bold bg-violet-600/20 border border-violet-500/30 hover:bg-violet-500/20 text-violet-400 px-3 py-1.5 rounded-lg transition">Save</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-slate-950/60">
                                <tr>
                                    <th class="px-4 py-3 text-left text-slate-500 font-bold uppercase">#</th>
                                    <th class="px-4 py-3 text-left text-slate-500 font-bold uppercase">Name</th>
                                    <th class="px-4 py-3 text-left text-slate-500 font-bold uppercase">ID</th>
                                    <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Today</th>
                                    <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">% Attend</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/40">
                                <?php
                                $students_att = [
                                    ['name'=>'Aarav Shah','id'=>'TRN001','present'=>true,'pct'=>92],
                                    ['name'=>'Bhavna Mehta','id'=>'TRN002','present'=>true,'pct'=>88],
                                    ['name'=>'Chirag Joshi','id'=>'TRN003','present'=>false,'pct'=>74],
                                    ['name'=>'Devika Rao','id'=>'TRN004','present'=>true,'pct'=>96],
                                    ['name'=>'Eshan Patel','id'=>'TRN005','present'=>false,'pct'=>65],
                                    ['name'=>'Farah Ahmed','id'=>'TRN006','present'=>true,'pct'=>100],
                                ];
                                foreach($students_att as $i => $s): ?>
                                <tr class="hover:bg-slate-900/30 transition">
                                    <td class="px-4 py-3 text-slate-500"><?php echo $i+1; ?></td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 bg-gradient-to-tr from-violet-500/50 to-fuchsia-500/50 rounded-lg flex items-center justify-center text-[10px] font-bold text-white uppercase"><?php echo substr($s['name'],0,1); ?></div>
                                            <span class="text-slate-200 font-medium"><?php echo $s['name']; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-500 font-mono"><?php echo $s['id']; ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <button onclick="toggleAttendance(this)" data-present="<?php echo $s['present'] ? '1' : '0'; ?>"
                                                class="w-8 h-5 rounded-full transition-all duration-200 <?php echo $s['present'] ? 'bg-emerald-500' : 'bg-slate-700'; ?> relative">
                                            <span class="absolute top-0.5 <?php echo $s['present'] ? 'right-0.5' : 'left-0.5'; ?> w-4 h-4 rounded-full bg-white transition-all duration-200 shadow"></span>
                                        </button>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <div class="w-12 bg-slate-800 rounded-full h-1.5">
                                                <div class="h-1.5 rounded-full <?php echo $s['pct'] >= 90 ? 'bg-emerald-500' : ($s['pct'] >= 75 ? 'bg-amber-500' : 'bg-red-500'); ?>" style="width:<?php echo $s['pct']; ?>%"></div>
                                            </div>
                                            <span class="<?php echo $s['pct'] >= 90 ? 'text-emerald-400' : ($s['pct'] >= 75 ? 'text-amber-400' : 'text-red-400'); ?> font-bold"><?php echo $s['pct']; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- QR Code Generator -->
                <div class="space-y-4">
                    <div class="glass rounded-2xl p-5 space-y-4 text-center">
                        <h3 class="font-bold text-sm text-white">QR Code Attendance</h3>
                        <div class="w-40 h-40 mx-auto bg-white rounded-xl p-3 qr-pulse flex items-center justify-center">
                            <svg viewBox="0 0 100 100" class="w-full h-full">
                                <!-- Simulated QR code pattern -->
                                <rect width="100" height="100" fill="white"/>
                                <rect x="5" y="5" width="30" height="30" fill="none" stroke="black" stroke-width="4"/>
                                <rect x="10" y="10" width="20" height="20" fill="black"/>
                                <rect x="65" y="5" width="30" height="30" fill="none" stroke="black" stroke-width="4"/>
                                <rect x="70" y="10" width="20" height="20" fill="black"/>
                                <rect x="5" y="65" width="30" height="30" fill="none" stroke="black" stroke-width="4"/>
                                <rect x="10" y="70" width="20" height="20" fill="black"/>
                                <rect x="42" y="5" width="8" height="8" fill="black"/><rect x="52" y="5" width="8" height="8" fill="black"/>
                                <rect x="42" y="15" width="8" height="8" fill="black"/><rect x="42" y="25" width="8" height="8" fill="black"/>
                                <rect x="52" y="22" width="8" height="8" fill="black"/>
                                <rect x="42" y="42" width="15" height="8" fill="black"/><rect x="65" y="42" width="8" height="8" fill="black"/>
                                <rect x="80" y="42" width="15" height="8" fill="black"/>
                                <rect x="42" y="55" width="8" height="8" fill="black"/><rect x="57" y="55" width="15" height="8" fill="black"/>
                                <rect x="80" y="55" width="15" height="8" fill="black"/>
                                <rect x="42" y="68" width="8" height="8" fill="black"/><rect x="57" y="68" width="15" height="8" fill="black"/>
                                <rect x="80" y="68" width="15" height="8" fill="black"/>
                                <rect x="42" y="80" width="8" height="8" fill="black"/><rect x="57" y="80" width="30" height="8" fill="black"/>
                            </svg>
                        </div>
                        <p class="text-xs text-slate-400">Trainees scan to mark attendance</p>
                        <div class="space-y-2">
                            <button onclick="showToast('New QR generated!')" class="w-full py-2 bg-teal-600/20 border border-teal-500/30 hover:bg-teal-500/20 text-teal-400 text-xs font-bold rounded-xl transition">
                                Regenerate QR Code
                            </button>
                            <button onclick="showToast('QR downloaded!')" class="w-full py-2 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 text-xs font-bold rounded-xl transition">
                                Download QR
                            </button>
                        </div>
                    </div>

                    <div class="glass rounded-2xl p-5 space-y-3">
                        <h4 class="font-bold text-sm text-white">Session Stats</h4>
                        <?php
                        $astats = [['label'=>'Present Today','val'=>'4/6','color'=>'emerald'],['label'=>'Avg Attendance','val'=>'85.8%','color'=>'violet'],['label'=>'Defaulters','val'=>'1','color'=>'red']];
                        foreach($astats as $as): ?>
                        <div class="flex items-center justify-between bg-slate-900 rounded-xl px-3 py-2.5">
                            <span class="text-xs text-slate-400"><?php echo $as['label']; ?></span>
                            <span class="text-sm font-bold text-<?php echo $as['color']; ?>-400"><?php echo $as['val']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: ASSESSMENT & EVALUATION (Step 8)
        ══════════════════════════════════════ -->
        <div id="panel-assessment" class="tab-panel space-y-6 <?php echo $tab==='assessment'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-5 h-5 text-orange-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Assessment & Evaluation</h2>
                    <p class="text-xs text-slate-400">Create quizzes, evaluate performance, and provide feedback.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quiz Creator -->
                <div class="glass rounded-2xl p-5 space-y-4">
                    <h3 class="font-bold text-sm text-white flex items-center gap-2"><i data-lucide="file-plus" class="w-4 h-4 text-orange-400"></i> Create Assessment</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Assessment Title</label>
                            <input type="text" placeholder="e.g. Module 2 Quiz" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-xs text-slate-100 focus:outline-none focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Type</label>
                            <select class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-xs text-slate-300 focus:outline-none focus:border-orange-500">
                                <option>Multiple Choice Quiz</option><option>Written Assignment</option><option>Practical Test</option><option>Project Submission</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Duration (Minutes)</label>
                            <input type="number" value="30" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-xs text-slate-100 focus:outline-none focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Passing Score (%)</label>
                            <input type="number" value="60" class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-xs text-slate-100 focus:outline-none focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5">Add Question</label>
                            <textarea rows="3" placeholder="Type your question here..." class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 px-3.5 text-xs text-slate-100 focus:outline-none focus:border-orange-500 resize-none"></textarea>
                        </div>
                        <button onclick="showToast('Assessment created!')" class="w-full py-2.5 bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-500 hover:to-amber-400 text-white font-bold rounded-xl text-xs transition">
                            Create & Publish
                        </button>
                    </div>
                </div>

                <!-- Student Scores Table -->
                <div class="lg:col-span-2 glass rounded-2xl overflow-hidden">
                    <div class="p-5 border-b border-slate-800">
                        <h3 class="font-bold text-sm text-white">Student Scores – Module 2 Quiz</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-slate-950/60">
                                <tr>
                                    <th class="px-4 py-3 text-left text-slate-500 font-bold uppercase">Trainee</th>
                                    <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Score</th>
                                    <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Status</th>
                                    <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Feedback</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/40">
                                <?php
                                $scores = [
                                    ['name'=>'Aarav Shah','score'=>92,'pass'=>true,'fb'=>'Excellent work! Minor errors in Q7.'],
                                    ['name'=>'Bhavna Mehta','score'=>78,'pass'=>true,'fb'=>'Good effort. Review async/await concepts.'],
                                    ['name'=>'Chirag Joshi','score'=>55,'pass'=>false,'fb'=>'Needs improvement. Please revisit Module 2.'],
                                    ['name'=>'Devika Rao','score'=>98,'pass'=>true,'fb'=>'Outstanding! Perfect score on fundamentals.'],
                                    ['name'=>'Eshan Patel','score'=>62,'pass'=>true,'fb'=>'Passed. More practice recommended.'],
                                ];
                                foreach($scores as $s): ?>
                                <tr class="hover:bg-slate-900/30 transition">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 bg-gradient-to-tr from-violet-500/50 to-fuchsia-500/50 rounded-lg flex items-center justify-center text-[10px] font-bold text-white"><?php echo substr($s['name'],0,1); ?></div>
                                            <span class="text-slate-200 font-medium"><?php echo $s['name']; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-base font-black <?php echo $s['score'] >= 90 ? 'text-emerald-400' : ($s['score'] >= 60 ? 'text-amber-400' : 'text-red-400'); ?>"><?php echo $s['score']; ?>/100</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-[10px] font-bold px-2 py-1 rounded-full <?php echo $s['pass'] ? 'bg-emerald-600/20 border border-emerald-500/30 text-emerald-400' : 'bg-red-600/20 border border-red-500/30 text-red-400'; ?>">
                                            <?php echo $s['pass'] ? 'PASS' : 'FAIL'; ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-slate-400 max-w-48 text-[10px]"><?php echo $s['fb']; ?></p>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: PROGRESS MONITORING (Step 9)
        ══════════════════════════════════════ -->
        <div id="panel-progress" class="tab-panel space-y-6 <?php echo $tab==='progress'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-lime-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5 text-lime-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Progress Monitoring</h2>
                    <p class="text-xs text-slate-400">Track completion rates, attendance stats, and learner engagement.</p>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                $pstats = [
                    ['label'=>'Avg Completion Rate','val'=>'76%','icon'=>'check-circle','color'=>'emerald','sub'=>'+8% this week'],
                    ['label'=>'Avg Attendance','val'=>'85%','icon'=>'users','color'=>'violet','sub'=>'4.2/5 sessions'],
                    ['label'=>'Engagement Score','val'=>'82/100','icon'=>'activity','color'=>'cyan','sub'=>'High engagement'],
                    ['label'=>'Assessments Taken','val'=>'94%','icon'=>'clipboard-check','color'=>'amber','sub'=>'47 of 50'],
                ];
                foreach($pstats as $ps): ?>
                <div class="glass rounded-2xl p-5 space-y-2 lift-card">
                    <div class="w-9 h-9 bg-<?php echo $ps['color']; ?>-600/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="<?php echo $ps['icon']; ?>" class="w-4 h-4 text-<?php echo $ps['color']; ?>-400"></i>
                    </div>
                    <span class="block text-xl font-black text-white"><?php echo $ps['val']; ?></span>
                    <span class="block text-[10px] text-slate-400 font-medium leading-tight"><?php echo $ps['label']; ?></span>
                    <span class="block text-[9px] text-<?php echo $ps['color']; ?>-400 font-bold"><?php echo $ps['sub']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Trainee Progress Bars -->
            <div class="glass rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-sm text-white">Individual Learner Progress</h3>
                <div class="space-y-4">
                    <?php
                    $learners = [
                        ['name'=>'Aarav Shah','pct'=>92,'badge'=>'🏆 Top Learner'],
                        ['name'=>'Bhavna Mehta','pct'=>78,'badge'=>''],
                        ['name'=>'Chirag Joshi','pct'=>45,'badge'=>'⚠️ At Risk'],
                        ['name'=>'Devika Rao','pct'=>100,'badge'=>'🏆 Top Learner'],
                        ['name'=>'Eshan Patel','pct'=>61,'badge'=>''],
                        ['name'=>'Farah Ahmed','pct'=>88,'badge'=>''],
                    ];
                    foreach($learners as $l): ?>
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 bg-gradient-to-tr from-violet-500/50 to-fuchsia-500/50 rounded-lg flex items-center justify-center text-[10px] font-bold text-white shrink-0"><?php echo substr($l['name'],0,1); ?></div>
                        <div class="flex-grow">
                            <div class="flex justify-between mb-1">
                                <span class="text-xs font-bold text-slate-300"><?php echo $l['name']; ?> <?php echo $l['badge']; ?></span>
                                <span class="text-xs font-bold <?php echo $l['pct'] >= 80 ? 'text-emerald-400' : ($l['pct'] >= 60 ? 'text-amber-400' : 'text-red-400'); ?>"><?php echo $l['pct']; ?>%</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-2">
                                <div class="prog-bar h-2 rounded-full <?php echo $l['pct'] >= 80 ? 'bg-gradient-to-r from-emerald-500 to-teal-400' : ($l['pct'] >= 60 ? 'bg-gradient-to-r from-amber-500 to-orange-400' : 'bg-gradient-to-r from-red-500 to-pink-500'); ?>"
                                     style="width:<?php echo $l['pct']; ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: CERTIFICATION APPROVAL (Step 10)
        ══════════════════════════════════════ -->
        <div id="panel-certification" class="tab-panel space-y-6 <?php echo $tab==='certification'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="award" class="w-5 h-5 text-amber-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Certification Approval</h2>
                    <p class="text-xs text-slate-400">Verify completion and approve certificate generation for eligible trainees.</p>
                </div>
            </div>

            <div class="glass rounded-2xl overflow-hidden">
                <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="font-bold text-sm text-white">Eligible Trainees for Certificate</h3>
                    <button onclick="showToast('All eligible certificates approved!')" class="text-[10px] font-bold bg-amber-600/20 border border-amber-500/30 hover:bg-amber-500/20 text-amber-400 px-3 py-1.5 rounded-lg transition">Approve All Eligible</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-950/60">
                            <tr>
                                <th class="px-4 py-3 text-left text-slate-500 font-bold uppercase">Trainee</th>
                                <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Completion</th>
                                <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Attendance</th>
                                <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Assessment</th>
                                <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Eligible</th>
                                <th class="px-4 py-3 text-center text-slate-500 font-bold uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/40">
                            <?php
                            $cert_students = [
                                ['name'=>'Aarav Shah','comp'=>100,'att'=>92,'score'=>92,'elig'=>true],
                                ['name'=>'Bhavna Mehta','comp'=>90,'att'=>88,'score'=>78,'elig'=>true],
                                ['name'=>'Chirag Joshi','comp'=>60,'att'=>74,'score'=>55,'elig'=>false],
                                ['name'=>'Devika Rao','comp'=>100,'att'=>96,'score'=>98,'elig'=>true],
                                ['name'=>'Eshan Patel','comp'=>75,'att'=>65,'score'=>62,'elig'=>false],
                                ['name'=>'Farah Ahmed','comp'=>100,'att'=>100,'score'=>88,'elig'=>true],
                            ];
                            foreach($cert_students as $cs): ?>
                            <tr class="hover:bg-slate-900/30 transition">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 bg-gradient-to-tr from-amber-500/50 to-orange-500/50 rounded-lg flex items-center justify-center text-[10px] font-bold text-white"><?php echo substr($cs['name'],0,1); ?></div>
                                        <span class="text-slate-200 font-medium"><?php echo $cs['name']; ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="<?php echo $cs['comp'] >= 90 ? 'text-emerald-400' : ($cs['comp'] >= 75 ? 'text-amber-400' : 'text-red-400'); ?> font-bold"><?php echo $cs['comp']; ?>%</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="<?php echo $cs['att'] >= 85 ? 'text-emerald-400' : ($cs['att'] >= 75 ? 'text-amber-400' : 'text-red-400'); ?> font-bold"><?php echo $cs['att']; ?>%</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="<?php echo $cs['score'] >= 75 ? 'text-emerald-400' : ($cs['score'] >= 60 ? 'text-amber-400' : 'text-red-400'); ?> font-bold"><?php echo $cs['score']; ?>/100</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php if($cs['elig']): ?>
                                    <span class="inline-flex items-center gap-1 text-[10px] bg-emerald-600/20 border border-emerald-500/30 text-emerald-400 font-bold px-2 py-0.5 rounded-full">
                                        <i data-lucide="check" class="w-2.5 h-2.5"></i> Yes
                                    </span>
                                    <?php else: ?>
                                    <span class="text-[10px] bg-red-600/20 border border-red-500/30 text-red-400 font-bold px-2 py-0.5 rounded-full">No</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php if($cs['elig']): ?>
                                    <button onclick="showToast('Certificate approved for <?php echo addslashes($cs['name']); ?>!')" class="text-[10px] font-bold bg-amber-600/20 border border-amber-500/30 hover:bg-amber-500/20 text-amber-400 px-2.5 py-1 rounded-lg transition flex items-center gap-1 mx-auto">
                                        <i data-lucide="award" class="w-3 h-3"></i> Approve
                                    </button>
                                    <?php else: ?>
                                    <span class="text-[10px] text-slate-600">Not eligible</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: FEEDBACK & RATINGS (Step 11)
        ══════════════════════════════════════ -->
        <div id="panel-feedback" class="tab-panel space-y-6 <?php echo $tab==='feedback'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="star" class="w-5 h-5 text-yellow-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Feedback & Ratings</h2>
                    <p class="text-xs text-slate-400">View student feedback, ratings and improve training quality.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Rating Summary -->
                <div class="glass rounded-2xl p-6 space-y-5 text-center">
                    <h3 class="font-bold text-sm text-white">Overall Rating</h3>
                    <div>
                        <span class="text-6xl font-black text-white">4.8</span>
                        <div class="flex justify-center gap-1 mt-2">
                            <?php for($i=1;$i<=5;$i++): ?>
                            <i data-lucide="star" class="w-5 h-5 <?php echo $i<=4 ? 'fill-amber-400 text-amber-400' : 'text-amber-400'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-xs text-slate-400 mt-2">Based on 48 reviews</p>
                    </div>
                    <div class="space-y-2.5">
                        <?php
                        $rating_bars = [['stars'=>5,'pct'=>75],['stars'=>4,'pct'=>18],['stars'=>3,'pct'=>5],['stars'=>2,'pct'=>1],['stars'=>1,'pct'=>1]];
                        foreach($rating_bars as $rb): ?>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-slate-400 w-3 shrink-0"><?php echo $rb['stars']; ?></span>
                            <i data-lucide="star" class="w-3 h-3 text-amber-400 fill-amber-400 shrink-0"></i>
                            <div class="flex-grow bg-slate-800 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full bg-amber-400" style="width:<?php echo $rb['pct']; ?>%"></div>
                            </div>
                            <span class="text-slate-500 w-7 shrink-0 text-right"><?php echo $rb['pct']; ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Reviews -->
                <div class="lg:col-span-2 space-y-4">
                    <?php
                    $reviews = [
                        ['name'=>'Aarav Shah','rating'=>5,'review'=>'The trainer explained complex Python concepts in a very clear and practical way. Highly recommend!','time'=>'3 days ago','replied'=>false],
                        ['name'=>'Devika Rao','rating'=>5,'review'=>'Excellent delivery! The hands-on labs were incredibly useful. Loved the interactive Q&A sessions.','time'=>'5 days ago','replied'=>true],
                        ['name'=>'Eshan Patel','rating'=>4,'review'=>'Very good course. Some topics could have been covered more deeply, but overall great experience.','time'=>'1 week ago','replied'=>false],
                        ['name'=>'Bhavna Mehta','rating'=>4,'review'=>'Good trainer with solid knowledge. The pacing was perfect and materials were well-organized.','time'=>'1 week ago','replied'=>true],
                    ];
                    foreach($reviews as $r): ?>
                    <div class="glass rounded-2xl p-5 space-y-3 lift-card">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gradient-to-tr from-amber-500 to-orange-400 rounded-xl flex items-center justify-center text-sm font-bold text-white"><?php echo substr($r['name'],0,1); ?></div>
                                <div>
                                    <span class="text-sm font-bold text-white block"><?php echo $r['name']; ?></span>
                                    <div class="flex gap-0.5">
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <i data-lucide="star" class="w-3 h-3 <?php echo $i<=$r['rating'] ? 'text-amber-400 fill-amber-400' : 'text-slate-700'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>
                            <span class="text-[10px] text-slate-600"><?php echo $r['time']; ?></span>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed"><?php echo $r['review']; ?></p>
                        <?php if($r['replied']): ?>
                        <div class="bg-violet-900/20 border border-violet-500/20 rounded-xl p-3">
                            <span class="text-[9px] font-bold text-violet-400 uppercase">Your Response:</span>
                            <p class="text-xs text-slate-300 mt-0.5">Thank you for your kind words! I'm glad the session was helpful. Keep practicing!</p>
                        </div>
                        <?php else: ?>
                        <button onclick="showToast('Reply modal opened!')" class="text-[10px] font-bold bg-violet-600/10 border border-violet-500/20 hover:bg-violet-500/20 text-violet-400 px-3 py-1.5 rounded-lg transition">Reply to Review</button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════
             TAB: EARNINGS & ANALYTICS (Step 12)
        ══════════════════════════════════════ -->
        <div id="panel-earnings" class="tab-panel space-y-6 <?php echo $tab==='earnings'?'active':''; ?>">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-600/15 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-emerald-400"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Earnings & Analytics</h2>
                    <p class="text-xs text-slate-400">Track payments, view performance reports, and monitor your portfolio growth.</p>
                </div>
            </div>

            <!-- Earnings Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                $earning_stats = [
                    ['label'=>'Total Earnings','val'=>'₹1,24,500','icon'=>'indian-rupee','color'=>'emerald','sub'=>'Lifetime earnings'],
                    ['label'=>'This Month','val'=>'₹48,000','icon'=>'calendar','color'=>'violet','sub'=>'+₹8,000 vs last month'],
                    ['label'=>'Sessions Completed','val'=>'42','icon'=>'video','color'=>'cyan','sub'=>'6 this month'],
                    ['label'=>'Trainees Trained','val'=>'285','icon'=>'users','color'=>'amber','sub'=>'Across all programs'],
                ];
                foreach($earning_stats as $es): ?>
                <div class="glass rounded-2xl p-5 space-y-2 lift-card">
                    <div class="w-9 h-9 bg-<?php echo $es['color']; ?>-600/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="<?php echo $es['icon']; ?>" class="w-4 h-4 text-<?php echo $es['color']; ?>-400"></i>
                    </div>
                    <span class="block text-xl font-black text-white"><?php echo $es['val']; ?></span>
                    <span class="block text-[10px] text-slate-400"><?php echo $es['label']; ?></span>
                    <span class="block text-[9px] text-<?php echo $es['color']; ?>-400 font-bold"><?php echo $es['sub']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Revenue Chart (CSS-based bar chart) + Payment History -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 glass rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-sm text-white">Monthly Revenue</h3>
                        <span class="text-[10px] text-slate-400 font-bold">Last 6 Months</span>
                    </div>
                    <!-- Bar chart -->
                    <div class="flex items-end gap-3 h-36 px-2">
                        <?php
                        $monthly = [
                            ['month'=>'Jan','val'=>18000,'max'=>80000],
                            ['month'=>'Feb','val'=>32000,'max'=>80000],
                            ['month'=>'Mar','val'=>25000,'max'=>80000],
                            ['month'=>'Apr','val'=>40000,'max'=>80000],
                            ['month'=>'May','val'=>55000,'max'=>80000],
                            ['month'=>'Jun','val'=>48000,'max'=>80000],
                        ];
                        foreach($monthly as $m): ?>
                        <div class="flex-1 flex flex-col items-center gap-1.5">
                            <span class="text-[9px] text-emerald-400 font-bold">₹<?php echo number_format($m['val']/1000); ?>K</span>
                            <div class="w-full bg-slate-800 rounded-t-lg overflow-hidden" style="height:<?php echo round(($m['val']/$m['max'])*100); ?>px">
                                <div class="w-full h-full bg-gradient-to-t from-emerald-600 to-emerald-400 hover:from-emerald-500 hover:to-teal-300 transition-colors duration-200 cursor-pointer rounded-t-lg"></div>
                            </div>
                            <span class="text-[9px] text-slate-500"><?php echo $m['month']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Payment History -->
                <div class="glass rounded-2xl p-5 space-y-3">
                    <h3 class="font-bold text-sm text-white">Payment History</h3>
                    <div class="space-y-2.5">
                        <?php
                        $payments = [
                            ['company'=>'Infosys Ltd.','amount'=>'₹80,000','date'=>'Jun 15','status'=>'paid'],
                            ['company'=>'TCS Technologies','amount'=>'₹60,000','date'=>'Jun 8','status'=>'paid'],
                            ['company'=>'HCL Group','amount'=>'₹35,000','date'=>'Jun 1','status'=>'paid'],
                            ['company'=>'Wipro','amount'=>'₹45,000','date'=>'May 22','status'=>'paid'],
                            ['company'=>'Cognizant','amount'=>'₹40,000','date'=>'Pending','status'=>'pending'],
                        ];
                        foreach($payments as $p): ?>
                        <div class="flex items-center justify-between bg-slate-900 rounded-xl px-3 py-2.5">
                            <div class="min-w-0">
                                <span class="text-xs font-bold text-slate-200 block truncate"><?php echo $p['company']; ?></span>
                                <span class="text-[9px] text-slate-500"><?php echo $p['date']; ?></span>
                            </div>
                            <div class="text-right shrink-0 ml-2">
                                <span class="block text-sm font-black text-emerald-400"><?php echo $p['amount']; ?></span>
                                <span class="text-[9px] <?php echo $p['status']==='paid' ? 'text-emerald-500' : 'text-amber-400'; ?> font-bold uppercase"><?php echo $p['status']; ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Performance Report -->
            <div class="glass rounded-2xl p-6 space-y-4">
                <h3 class="font-bold text-sm text-white">Trainer Performance Report</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php
                    $perf = [
                        ['label'=>'Trainer Rating','val'=>'4.8/5.0','pct'=>96,'color'=>'amber'],
                        ['label'=>'Session Delivery','val'=>'98%','pct'=>98,'color'=>'emerald'],
                        ['label'=>'Trainee Satisfaction','val'=>'94%','pct'=>94,'color'=>'violet'],
                        ['label'=>'Material Quality','val'=>'91%','pct'=>91,'color'=>'cyan'],
                        ['label'=>'Punctuality','val'=>'100%','pct'=>100,'color'=>'emerald'],
                        ['label'=>'Response Rate','val'=>'87%','pct'=>87,'color'=>'pink'],
                    ];
                    foreach($perf as $pf): ?>
                    <div class="bg-slate-900/60 rounded-xl p-4 space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-400 font-medium"><?php echo $pf['label']; ?></span>
                            <span class="text-sm font-black text-<?php echo $pf['color']; ?>-400"><?php echo $pf['val']; ?></span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-1.5">
                            <div class="prog-bar h-1.5 rounded-full bg-gradient-to-r from-<?php echo $pf['color']; ?>-600 to-<?php echo $pf['color']; ?>-400" style="width:<?php echo $pf['pct']; ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ═══════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════ -->
<footer class="bg-slate-950/80 border-t border-slate-900 py-5 shrink-0">
    <div class="max-w-7xl mx-auto px-5 flex items-center justify-between flex-wrap gap-3">
        <p class="text-xs text-slate-600">© 2026 Udemy Clone – Smart Corporate Training Platform · Built for University College of Engineering</p>
        <div class="flex gap-4 text-[10px] text-slate-600">
            <a href="udemy.php" class="hover:text-slate-400 transition">Home</a>
            <a href="udemy_instructor.php" class="hover:text-slate-400 transition">Instructor Portal</a>
            <a href="udemy_auth.php?action=logout" class="hover:text-red-400 transition">Logout</a>
        </div>
    </div>
</footer>

<!-- ═══════════════════════════════════════════
     TOAST NOTIFICATION
═══════════════════════════════════════════ -->
<div id="toast" class="fixed bottom-6 right-6 z-[999] pointer-events-none">
    <div id="toast-inner" class="flex items-center gap-3 bg-slate-900 border border-slate-700 rounded-2xl px-5 py-3.5 shadow-2xl opacity-0 translate-y-4 transition-all duration-300">
        <div class="w-7 h-7 bg-violet-600/20 rounded-xl flex items-center justify-center shrink-0">
            <i data-lucide="check" class="w-4 h-4 text-violet-400"></i>
        </div>
        <span id="toast-msg" class="text-sm font-medium text-slate-200"></span>
    </div>
</div>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // ── TAB SWITCHING ──
    const currentTab = '<?php echo $tab; ?>';

    function switchTab(tabKey) {
        // Hide all panels
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('active'));

        // Show target panel
        const panel = document.getElementById('panel-' + tabKey);
        if (panel) panel.classList.add('active');

        // Highlight sidebar link
        const links = document.querySelectorAll('.tab-link');
        links.forEach(l => {
            if (l.getAttribute('href') === '?tab=' + tabKey) {
                l.classList.add('active');
            }
        });

        // Update URL without reload
        history.pushState(null, '', '?tab=' + tabKey);

        // Trigger progress bar animation
        setTimeout(() => {
            document.querySelectorAll('.prog-bar').forEach(b => {
                const w = b.style.width;
                b.style.width = '0%';
                setTimeout(() => b.style.width = w, 50);
            });
        }, 100);
    }

    // ── TOAST ──
    function showToast(msg) {
        const toast = document.getElementById('toast-inner');
        document.getElementById('toast-msg').textContent = msg;
        toast.classList.remove('opacity-0', 'translate-y-4');
        toast.classList.add('opacity-100', 'translate-y-0');
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-4');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 3000);
    }

    // ── ATTENDANCE TOGGLE ──
    function toggleAttendance(btn) {
        const isPresent = btn.dataset.present === '1';
        btn.dataset.present = isPresent ? '0' : '1';
        const dot = btn.querySelector('span');
        if (!isPresent) {
            btn.className = btn.className.replace('bg-slate-700', 'bg-emerald-500');
            dot.className = dot.className.replace('left-0.5', 'right-0.5');
        } else {
            btn.className = btn.className.replace('bg-emerald-500', 'bg-slate-700');
            dot.className = dot.className.replace('right-0.5', 'left-0.5');
        }
    }

    // ── SESSION TYPE TABS ──
    function setSessType(type) {
        ['physical','online','ondemand'].forEach(t => {
            const btn = document.getElementById('sess-' + t);
            if (!btn) return;
            if (t === type) {
                btn.className = 'px-4 py-2 text-xs font-bold rounded-lg bg-amber-600/20 border border-amber-500/30 text-amber-400 transition';
            } else {
                btn.className = 'px-4 py-2 text-xs font-bold rounded-lg text-slate-500 hover:text-white transition';
            }
        });
        showToast(type.charAt(0).toUpperCase() + type.slice(1) + ' session type selected!');
    }

    // ── Animate progress bars on load ──
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.querySelectorAll('.prog-bar').forEach(b => {
                const target = b.style.width;
                b.style.width = '0%';
                setTimeout(() => b.style.width = target, 100);
            });
        }, 300);
    });
</script>
</body>
</html>
