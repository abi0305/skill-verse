<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teach on Udemy | Smart Corporate Training</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .hero-bg {
            background: radial-gradient(circle at 50% 0%, rgba(139,92,246,0.15) 0%, transparent 60%),
                        radial-gradient(circle at 10% 90%, rgba(6,182,212,0.1) 0%, transparent 50%),
                        #0b0f19;
        }
        .glass-card {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col hero-bg">

    <!-- Header -->
    <header class="bg-[#0f172a]/80 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="udemy.php" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-white">
                <span class="w-10 h-10 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">U</span>
                <span>udemy</span>
            </a>
            <div class="flex items-center gap-4">
                <a href="udemy.php" class="text-sm font-medium text-slate-400 hover:text-white transition">Back to Platform</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Side: Pitch -->
            <div class="space-y-8 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-violet-600/10 border border-violet-500/20 text-violet-400 text-xs font-bold uppercase tracking-widest">
                    <i data-lucide="sparkles" class="w-4 h-4"></i> Corporate Training Platform
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight">
                    Come teach <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-fuchsia-400">with us.</span>
                </h1>
                
                <p class="text-lg text-slate-400 leading-relaxed max-w-lg mx-auto lg:mx-0">
                    Become an instructor and change lives — including your own. Join our network of top-tier corporate trainers, schedule physical or online sessions, and build your professional portfolio.
                </p>

                <div class="pt-4">
                    <a href="udemy_college_trainer_register.php" class="inline-flex items-center justify-center gap-2 px-8 py-4 text-base font-bold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 rounded-xl shadow-xl shadow-violet-500/20 transition-all duration-200 hover:-translate-y-1">
                        Get Started as Trainer <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Right Side: Features -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="glass-card p-6 rounded-2xl space-y-3">
                    <div class="w-12 h-12 bg-emerald-600/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="briefcase" class="w-6 h-6 text-emerald-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Corporate Opportunities</h3>
                    <p class="text-sm text-slate-400">Access exclusive training requests from top multinational companies.</p>
                </div>
                <div class="glass-card p-6 rounded-2xl space-y-3 sm:translate-y-6">
                    <div class="w-12 h-12 bg-amber-600/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="calendar" class="w-6 h-6 text-amber-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Flexible Scheduling</h3>
                    <p class="text-sm text-slate-400">Teach on your own terms. Physical, live online, or recorded sessions.</p>
                </div>
                <div class="glass-card p-6 rounded-2xl space-y-3">
                    <div class="w-12 h-12 bg-cyan-600/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-6 h-6 text-cyan-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Earn & Grow</h3>
                    <p class="text-sm text-slate-400">Track your earnings in real-time and build a top-rated trainer portfolio.</p>
                </div>
                <div class="glass-card p-6 rounded-2xl space-y-3 sm:translate-y-6">
                    <div class="w-12 h-12 bg-pink-600/20 rounded-xl flex items-center justify-center">
                        <i data-lucide="users" class="w-6 h-6 text-pink-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Global Reach</h3>
                    <p class="text-sm text-slate-400">Impact thousands of corporate learners and expand your network.</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500">
            <p>© 2026 Udemy, Inc. All rights reserved. Built for University College of Engineering.</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
