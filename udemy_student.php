<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_student.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Tab routing logic
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

// Define the workflow tabs
$tabs = [
    'dashboard' => ['icon' => 'layout-dashboard', 'title' => 'Dashboard', 'desc' => 'Overview & upcoming sessions'],
    'enrollment' => ['icon' => 'book-open', 'title' => 'Course Enrollment', 'desc' => 'Browse and enroll'],
    'training' => ['icon' => 'video', 'title' => 'Attend Training', 'desc' => 'Physical, Live, or On-Demand'],
    'learning' => ['icon' => 'brain-circuit', 'title' => 'Learning Activities', 'desc' => 'Notes, AI assist & discussions'],
    'assessment' => ['icon' => 'file-check-2', 'title' => 'Assessment & Quiz', 'desc' => 'Assignments & scores'],
    'progress' => ['icon' => 'trending-up', 'title' => 'Progress Tracking', 'desc' => 'Hours & completion %'],
    'certification' => ['icon' => 'award', 'title' => 'Certification', 'desc' => 'Download QR certificates'],
    'feedback' => ['icon' => 'star', 'title' => 'Feedback & Rating', 'desc' => 'Rate trainers & courses']
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | Udemy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-200 min-h-screen flex hero-bg overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-72 glass-panel border-r border-slate-800/80 flex flex-col h-screen shrink-0 z-20">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800/80 shrink-0">
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white hover:opacity-80 transition">
                <span class="w-8 h-8 bg-gradient-to-tr from-cyan-600 to-blue-600 rounded-lg flex items-center justify-center font-bold text-sm shadow-lg shadow-cyan-500/20">U</span>
                <span>udemy</span>
            </a>
            <span class="ml-2 px-2 py-0.5 rounded-full bg-cyan-500/10 text-cyan-400 text-[10px] font-bold uppercase tracking-wider border border-cyan-500/20">Student</span>
        </div>

        <!-- User Profile snippet -->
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
            <!-- Progress Mini -->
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

        <!-- Navigation Tabs -->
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
        
        <!-- Bottom Action -->
        <div class="p-4 border-t border-slate-800/80 shrink-0">
            <a href="udemy_auth.php?action=logout" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition">
                <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Topbar -->
        <header class="h-20 glass-panel border-b border-slate-800/80 flex items-center justify-between px-8 shrink-0 z-10">
            <div>
                <h1 class="text-xl font-bold text-white"><?php echo $tabs[$tab]['title']; ?></h1>
                <p class="text-xs text-slate-400 mt-0.5"><?php echo $tabs[$tab]['desc']; ?></p>
            </div>
            <div class="flex items-center gap-4">
                <button class="w-10 h-10 rounded-full bg-slate-800/80 hover:bg-slate-700 border border-slate-700/50 flex items-center justify-center text-slate-400 hover:text-white transition relative">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    <span class="absolute top-2 right-2.5 w-2 h-2 bg-pink-500 rounded-full shadow-[0_0_8px_rgba(236,72,153,0.8)]"></span>
                </button>
            </div>
        </header>

        <!-- Dynamic Tab Content -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-6xl mx-auto">
                
                <?php if ($tab === 'dashboard'): ?>
                    <!-- 2️⃣ Dashboard Access -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-cyan-500">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-400">Active Courses</h3>
                                <div class="w-8 h-8 rounded-full bg-cyan-500/10 flex items-center justify-center text-cyan-400"><i data-lucide="book-open" class="w-4 h-4"></i></div>
                            </div>
                            <p class="text-3xl font-bold text-white mt-4">3</p>
                        </div>
                        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-amber-500">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-400">Upcoming Sessions</h3>
                                <div class="w-8 h-8 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400"><i data-lucide="calendar" class="w-4 h-4"></i></div>
                            </div>
                            <p class="text-3xl font-bold text-white mt-4">2</p>
                        </div>
                        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-emerald-500">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-400">Certificates Earned</h3>
                                <div class="w-8 h-8 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400"><i data-lucide="award" class="w-4 h-4"></i></div>
                            </div>
                            <p class="text-3xl font-bold text-white mt-4">1</p>
                        </div>
                    </div>

                    <h2 class="text-lg font-bold text-white mb-4">Continue Learning</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Enrolled Course Card -->
                        <div class="glass-panel rounded-2xl overflow-hidden border border-slate-700/50 flex flex-col md:flex-row">
                            <div class="w-full md:w-48 h-32 md:h-auto bg-slate-800 relative">
                                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&q=80" class="w-full h-full object-cover opacity-60">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <button class="w-12 h-12 bg-cyan-600/90 hover:bg-cyan-500 text-white rounded-full flex items-center justify-center backdrop-blur-md transition shadow-[0_0_15px_rgba(8,145,178,0.5)]">
                                        <i data-lucide="play" class="w-5 h-5 ml-1"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-white line-clamp-2">Full-Stack Web Development Bootcamp</h3>
                                    <p class="text-xs text-slate-400 mt-1">Instructor: Dr. Sarah Jenkins</p>
                                </div>
                                <div class="mt-4">
                                    <div class="flex justify-between text-[10px] mb-1 font-medium">
                                        <span class="text-slate-400">60% Complete</span>
                                        <span class="text-cyan-400">12/20 Modules</span>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-1.5">
                                        <div class="bg-cyan-500 h-1.5 rounded-full w-[60%]"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Upcoming Session Card -->
                        <div class="glass-panel p-5 rounded-2xl border border-slate-700/50">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="px-2 py-1 bg-red-500/10 text-red-400 text-[10px] font-bold rounded uppercase tracking-wider border border-red-500/20">Live Online</span>
                                    <h3 class="font-bold text-white mt-2 text-lg">Cyber Security Q&A Live</h3>
                                </div>
                                <div class="bg-slate-800 p-2 rounded-lg text-center min-w-[60px]">
                                    <div class="text-[10px] text-slate-400 font-semibold uppercase">OCT</div>
                                    <div class="text-xl font-bold text-white">24</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-slate-400 mb-4">
                                <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5"></i> 10:00 AM - 11:30 AM</span>
                                <span class="flex items-center gap-1.5"><i data-lucide="video" class="w-3.5 h-3.5"></i> Zoom Meeting</span>
                            </div>
                            <button class="w-full py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition border border-slate-700">Join Session</button>
                        </div>
                    </div>
                
                <?php elseif ($tab === 'enrollment'): ?>
                    <!-- 3️⃣ Course Enrollment -->
                    <div class="mb-6 flex justify-between items-center">
                        <div class="relative w-64">
                            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-2.5 text-slate-500"></i>
                            <input type="text" placeholder="Browse courses..." class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2 pl-9 pr-4 text-sm text-white focus:border-cyan-500 outline-none">
                        </div>
                        <div class="flex gap-2">
                            <button class="px-3 py-1.5 bg-cyan-600/20 text-cyan-400 text-xs font-semibold rounded-lg border border-cyan-500/30">All</button>
                            <button class="px-3 py-1.5 bg-slate-800 text-slate-300 text-xs font-semibold rounded-lg hover:bg-slate-700 transition">Physical</button>
                            <button class="px-3 py-1.5 bg-slate-800 text-slate-300 text-xs font-semibold rounded-lg hover:bg-slate-700 transition">Online</button>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Course Catalog Card -->
                        <div class="glass-panel rounded-2xl overflow-hidden border border-slate-700/50 hover:border-cyan-500/50 transition duration-300 group">
                            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400&q=80" class="w-full h-40 object-cover opacity-80 group-hover:opacity-100 transition duration-300">
                            <div class="p-5">
                                <div class="flex gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-cyan-500/10 text-cyan-400 text-[9px] font-bold uppercase rounded border border-cyan-500/20">On-Demand</span>
                                    <span class="px-2 py-0.5 bg-amber-500/10 text-amber-400 text-[9px] font-bold uppercase rounded border border-amber-500/20">Live Sync</span>
                                </div>
                                <h3 class="font-bold text-white mb-1 line-clamp-1">Ethical Hacking Masterclass</h3>
                                <p class="text-xs text-slate-400 mb-3">Learn to secure networks and identify vulnerabilities.</p>
                                <div class="flex items-center justify-between border-t border-slate-800 pt-3">
                                    <span class="text-sm font-bold text-white">$49.99</span>
                                    <button class="px-4 py-1.5 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold rounded-lg transition shadow-lg shadow-cyan-500/20">Enroll Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="glass-panel rounded-2xl overflow-hidden border border-slate-700/50 hover:border-cyan-500/50 transition duration-300 group">
                            <img src="https://images.unsplash.com/photo-1561070791-26c113006238?w=400&q=80" class="w-full h-40 object-cover opacity-80 group-hover:opacity-100 transition duration-300">
                            <div class="p-5">
                                <div class="flex gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 text-[9px] font-bold uppercase rounded border border-emerald-500/20">Physical</span>
                                </div>
                                <h3 class="font-bold text-white mb-1 line-clamp-1">Corporate Leadership Training</h3>
                                <p class="text-xs text-slate-400 mb-3">On-site training at UCER main campus.</p>
                                <div class="flex items-center justify-between border-t border-slate-800 pt-3">
                                    <span class="text-sm font-bold text-white">Company Paid</span>
                                    <button class="px-4 py-1.5 bg-slate-700 hover:bg-slate-600 text-white text-xs font-bold rounded-lg transition">Request Seat</button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($tab === 'training'): ?>
                    <!-- 4️⃣ Attend Training -->
                    <div class="space-y-6">
                        <!-- Physical -->
                        <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center"><i data-lucide="map-pin" class="w-6 h-6 text-emerald-400"></i></div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Physical Training</h3>
                                    <p class="text-sm text-slate-400">Check venues and mark attendance</p>
                                </div>
                            </div>
                            <div class="bg-slate-900 rounded-xl p-4 flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-white">Leadership Workshop</p>
                                    <p class="text-xs text-slate-400">Hall B, Main Campus • Today, 2:00 PM</p>
                                </div>
                                <button class="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold rounded-lg transition shadow-lg shadow-emerald-500/20">
                                    <i data-lucide="qr-code" class="w-4 h-4"></i> Scan QR
                                </button>
                            </div>
                        </div>

                        <!-- Live Online -->
                        <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-red-500/10 rounded-xl flex items-center justify-center"><i data-lucide="video" class="w-6 h-6 text-red-400"></i></div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Live Online Training</h3>
                                    <p class="text-sm text-slate-400">Join real-time sessions and Q&A</p>
                                </div>
                            </div>
                            <div class="bg-slate-900 rounded-xl p-4 flex items-center justify-between border border-red-500/30">
                                <div class="flex items-center gap-3">
                                    <span class="relative flex h-3 w-3">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-white">React Server Components</p>
                                        <p class="text-xs text-red-400 font-medium">Live Now</p>
                                    </div>
                                </div>
                                <button class="flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-bold rounded-lg transition shadow-lg shadow-red-500/20">
                                    Join Zoom <i data-lucide="external-link" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <!-- On-Demand -->
                        <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center"><i data-lucide="play-circle" class="w-6 h-6 text-cyan-400"></i></div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">On-Demand Learning</h3>
                                    <p class="text-sm text-slate-400">Watch recorded videos & download materials</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-slate-900 rounded-xl p-4 flex gap-3 hover:bg-slate-800 transition cursor-pointer">
                                    <div class="w-20 h-14 bg-slate-800 rounded flex items-center justify-center relative">
                                        <i data-lucide="play" class="w-5 h-5 text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-white">CSS Grid Layouts</p>
                                        <p class="text-xs text-slate-400">14 mins • Lesson 4</p>
                                    </div>
                                </div>
                                <div class="bg-slate-900 rounded-xl p-4 flex items-center justify-between hover:bg-slate-800 transition cursor-pointer border border-dashed border-slate-700">
                                    <div class="flex items-center gap-3">
                                        <i data-lucide="file-text" class="w-8 h-8 text-slate-500"></i>
                                        <div>
                                            <p class="text-sm font-semibold text-white">Study Guide PDF</p>
                                            <p class="text-xs text-slate-400">2.4 MB</p>
                                        </div>
                                    </div>
                                    <i data-lucide="download" class="w-4 h-4 text-cyan-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($tab === 'learning'): ?>
                    <!-- 5️⃣ Learning Activities -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Notes & Bookmarks -->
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

                            <!-- Discussions -->
                            <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                                <h3 class="text-lg font-bold text-white mb-4">Q&A Discussions</h3>
                                <div class="space-y-4">
                                    <div class="bg-slate-900 p-4 rounded-xl border border-slate-800">
                                        <div class="flex justify-between items-start mb-2">
                                            <div class="flex items-center gap-2">
                                                <div class="w-6 h-6 bg-violet-600 rounded-full flex items-center justify-center text-[10px] font-bold">MK</div>
                                                <span class="text-sm font-bold text-slate-300">Mike K.</span>
                                            </div>
                                            <span class="text-xs text-slate-500">2h ago</span>
                                        </div>
                                        <p class="text-sm text-slate-400">Can someone explain how the useEffect dependency array works internally?</p>
                                        <div class="mt-3 pl-4 border-l-2 border-slate-700">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-xs font-bold text-cyan-400">Dr. Sarah (Instructor)</span>
                                            </div>
                                            <p class="text-xs text-slate-400">It compares the current array values with the previous render using Object.is() equality...</p>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <input type="text" placeholder="Ask a question..." class="w-full bg-slate-900 border border-slate-700 rounded-lg py-3 pl-4 pr-12 text-sm text-white focus:outline-none focus:border-cyan-500">
                                        <button class="absolute right-2 top-2 w-8 h-8 flex items-center justify-center text-cyan-400 hover:bg-cyan-500/20 rounded-md transition"><i data-lucide="send" class="w-4 h-4"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- AI Assistant -->
                        <div class="glass-panel p-6 rounded-2xl border border-indigo-500/30 bg-gradient-to-b from-indigo-900/20 to-transparent flex flex-col">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20"><i data-lucide="bot" class="w-5 h-5 text-white"></i></div>
                                <div>
                                    <h3 class="font-bold text-white">AI Learning Assistant</h3>
                                    <p class="text-[10px] text-indigo-300">Powered by Gemini</p>
                                </div>
                            </div>
                            <div class="flex-1 bg-slate-900/50 rounded-xl p-4 border border-slate-800 mb-4 h-64 overflow-y-auto">
                                <div class="text-center text-xs text-slate-500 mt-10">
                                    <i data-lucide="sparkles" class="w-6 h-6 mx-auto mb-2 opacity-50"></i>
                                    Ask me to summarize a lecture,<br>generate quiz questions, or explain a concept.
                                </div>
                            </div>
                            <input type="text" placeholder="Message AI Assistant..." class="w-full bg-slate-900 border border-slate-700 rounded-lg py-2.5 px-3 text-sm text-white focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                <?php elseif ($tab === 'assessment'): ?>
                    <!-- 6️⃣ Assessment & Quiz -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Pending -->
                        <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2"><i data-lucide="clock" class="w-5 h-5 text-amber-400"></i> Pending Assessments</h3>
                            <div class="space-y-4">
                                <div class="bg-slate-900 p-4 rounded-xl border border-amber-500/20">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-semibold text-white">Module 3 Quiz: Advanced CSS</h4>
                                        <span class="px-2 py-0.5 bg-amber-500/10 text-amber-400 text-[10px] font-bold rounded">Due Tomorrow</span>
                                    </div>
                                    <p class="text-xs text-slate-400 mb-3">15 Questions • 20 Mins</p>
                                    <button class="w-full py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-sm font-semibold rounded-lg transition">Start Quiz</button>
                                </div>
                                <div class="bg-slate-900 p-4 rounded-xl border border-slate-800">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-semibold text-white">Final Project Submission</h4>
                                        <span class="px-2 py-0.5 bg-slate-800 text-slate-400 text-[10px] font-bold rounded">Due Oct 30</span>
                                    </div>
                                    <p class="text-xs text-slate-400 mb-3">Build a full-stack e-commerce app.</p>
                                    <button class="w-full py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition border border-slate-700">Upload Assignment</button>
                                </div>
                            </div>
                        </div>

                        <!-- Completed -->
                        <div class="glass-panel p-6 rounded-2xl border border-slate-700/50">
                            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2"><i data-lucide="check-circle" class="w-5 h-5 text-emerald-400"></i> Completed & Scores</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between bg-slate-900 p-4 rounded-xl border border-slate-800">
                                    <div>
                                        <h4 class="font-semibold text-white text-sm">Module 1 Quiz</h4>
                                        <p class="text-xs text-slate-500">Completed Oct 10</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-emerald-400">95%</div>
                                        <a href="#" class="text-[10px] text-cyan-400 hover:underline">View Feedback</a>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between bg-slate-900 p-4 rounded-xl border border-slate-800">
                                    <div>
                                        <h4 class="font-semibold text-white text-sm">Module 2 Assignment</h4>
                                        <p class="text-xs text-slate-500">Completed Oct 15</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-emerald-400">88%</div>
                                        <a href="#" class="text-[10px] text-cyan-400 hover:underline">View Feedback</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($tab === 'progress'): ?>
                    <!-- 7️⃣ Progress Tracking -->
                    <div class="glass-panel p-8 rounded-2xl border border-slate-700/50">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h2 class="text-2xl font-bold text-white">Performance Overview</h2>
                                <p class="text-sm text-slate-400 mt-1">Track your learning hours and milestones.</p>
                            </div>
                            <button class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition border border-slate-700 flex items-center gap-2">
                                <i data-lucide="download" class="w-4 h-4"></i> Download Report
                            </button>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 text-center">
                            <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-800">
                                <div class="text-3xl font-bold text-white mb-1">45h</div>
                                <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">Learning Time</div>
                            </div>
                            <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-800">
                                <div class="text-3xl font-bold text-cyan-400 mb-1">12</div>
                                <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">Modules Done</div>
                            </div>
                            <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-800">
                                <div class="text-3xl font-bold text-emerald-400 mb-1">92%</div>
                                <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">Avg Score</div>
                            </div>
                            <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-800">
                                <div class="text-3xl font-bold text-amber-400 mb-1">8</div>
                                <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">Day Streak</div>
                            </div>
                        </div>

                        <!-- Progress Bars -->
                        <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-wider">Course Completion</h3>
                        <div class="space-y-5">
                            <div>
                                <div class="flex justify-between text-sm mb-2 font-medium">
                                    <span class="text-white">Full-Stack Web Development Bootcamp</span>
                                    <span class="text-cyan-400">60%</span>
                                </div>
                                <div class="w-full bg-slate-800 rounded-full h-2.5">
                                    <div class="bg-gradient-to-r from-cyan-500 to-blue-500 h-2.5 rounded-full w-[60%] shadow-[0_0_10px_rgba(6,182,212,0.5)]"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm mb-2 font-medium">
                                    <span class="text-white">Cyber Security Masterclass</span>
                                    <span class="text-emerald-400">100%</span>
                                </div>
                                <div class="w-full bg-slate-800 rounded-full h-2.5">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2.5 rounded-full w-[100%] shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($tab === 'certification'): ?>
                    <!-- 8️⃣ Certification -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="glass-panel p-6 rounded-2xl border border-emerald-500/30 bg-gradient-to-br from-emerald-900/10 to-transparent relative overflow-hidden">
                            <!-- decoration -->
                            <div class="absolute -right-10 -bottom-10 opacity-10 rotate-[-15deg]">
                                <i data-lucide="award" class="w-48 h-48 text-emerald-400"></i>
                            </div>
                            
                            <h3 class="text-xl font-bold text-white mb-2 relative z-10">Cyber Security Masterclass</h3>
                            <p class="text-sm text-emerald-400 mb-6 relative z-10">Completed: Oct 01, 2026</p>
                            
                            <div class="flex flex-wrap gap-3 relative z-10">
                                <button class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                                    <i data-lucide="download" class="w-4 h-4"></i> Download PDF
                                </button>
                                <button class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-bold rounded-xl transition border border-slate-700 flex items-center gap-2">
                                    <i data-lucide="linkedin" class="w-4 h-4"></i> Add to Profile
                                </button>
                            </div>
                            
                            <div class="mt-6 pt-4 border-t border-slate-700/50 flex items-center justify-between relative z-10">
                                <span class="text-xs text-slate-400">Credential ID: UCER-2026-CS948</span>
                                <div class="w-8 h-8 bg-white p-1 rounded">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=UCER-2026-CS948" class="w-full h-full opacity-80">
                                </div>
                            </div>
                        </div>

                        <div class="glass-panel p-6 rounded-2xl border border-slate-700/50 flex flex-col justify-center items-center text-center opacity-70">
                            <div class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center mb-4"><i data-lucide="lock" class="w-6 h-6 text-slate-500"></i></div>
                            <h3 class="text-lg font-bold text-white mb-2">Full-Stack Web Development</h3>
                            <p class="text-sm text-slate-400 max-w-xs">Complete the remaining 40% of the course and pass the final exam to unlock your certificate.</p>
                            <div class="mt-4 w-full max-w-xs bg-slate-800 rounded-full h-1">
                                <div class="bg-slate-600 h-1 rounded-full w-[60%]"></div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($tab === 'feedback'): ?>
                    <!-- 9️⃣ Feedback & Rating -->
                    <div class="max-w-2xl mx-auto glass-panel p-8 rounded-2xl border border-slate-700/50">
                        <h2 class="text-2xl font-bold text-white mb-2">Rate Your Experience</h2>
                        <p class="text-sm text-slate-400 mb-8">Help us improve. Your feedback on completed courses is vital.</p>
                        
                        <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 mb-6">
                            <h3 class="font-semibold text-white mb-1">Cyber Security Masterclass</h3>
                            <p class="text-xs text-slate-500 mb-4">Instructor: Alex Rivers</p>
                            
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-slate-300 mb-2">Overall Rating</label>
                                <div class="flex gap-1">
                                    <i data-lucide="star" class="w-8 h-8 text-amber-400 fill-amber-400 cursor-pointer"></i>
                                    <i data-lucide="star" class="w-8 h-8 text-amber-400 fill-amber-400 cursor-pointer"></i>
                                    <i data-lucide="star" class="w-8 h-8 text-amber-400 fill-amber-400 cursor-pointer"></i>
                                    <i data-lucide="star" class="w-8 h-8 text-amber-400 fill-amber-400 cursor-pointer"></i>
                                    <i data-lucide="star" class="w-8 h-8 text-slate-700 hover:text-amber-400 transition cursor-pointer"></i>
                                </div>
                            </div>
                            
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-slate-300 mb-2">Written Feedback</label>
                                <textarea class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-sm text-slate-200 focus:outline-none focus:border-cyan-500 resize-none h-24" placeholder="What did you like? What could be improved?"></textarea>
                            </div>
                            
                            <button class="px-6 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-lg transition w-full shadow-lg shadow-cyan-500/20">Submit Review</button>
                        </div>
                    </div>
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

        // Optional: Function to show toast (can be triggered by specific actions)
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').innerText = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }
    </script>
</body>
</html>
