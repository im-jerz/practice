<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'TaskKo'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FDF6F0',
                        peach: '#fddcb5',
                        'peach-dark': '#f5c08a',
                        terracotta: '#D97757',
                        'terracotta-dark': '#C25E3E',
                        coral: '#e8836a',
                        sage: '#8fb996',
                        'sage-dark': '#6DA376',
                        'sage-light': '#d4edda',
                        charcoal: '#2d2a26',
                        'warm-gray': '#6b6560',
                        'light-gray': '#f5f0eb',
                        blush: '#fce4e0',
                        'warm-white': '#FFFCF8',
                        'warm-border': '#F0E6DD',
                    },
                    fontFamily: {
                        nunito: ['Nunito', 'sans-serif'],
                        caveat: ['Caveat', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Nunito', -apple-system, sans-serif;
            min-height: 100vh;
            background: #FDF6F0;
            color: #2d2a26;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatIllust {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .float-animation {
            animation: floatIllust 4s ease-in-out infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .spin-slow {
            animation: spin 12s linear infinite;
        }

        .spin-slower {
            animation: spin 15s linear infinite reverse;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .slide-in {
            animation: slideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        .shake {
            animation: shake 0.3s ease;
        }

        /* Modal overlay - HIGHEST z-index */
        .modal-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-overlay.active .modal-content {
            transform: scale(1) translateY(0);
        }

        .modal-content {
            transform: scale(0.95) translateY(10px);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Toast notification */
        .toast-notification {
            animation: toastSlide 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes toastSlide {
            from { opacity: 0; transform: translateX(100px) scale(0.9); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }

        /* Decorative corner elements - ALL STARS */
        .corner-decoration {
            position: fixed;
            pointer-events: none;
            z-index: 5;
        }

        /* Star shape using clip-path */
        .star-shape {
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #FDF6F0;
        }

        ::-webkit-scrollbar-thumb {
            background: #F0E6DD;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #D97757;
        }

        /* Grouped task sections */
        .task-group-header {
            position: relative;
            padding-left: 16px;
        }
        .task-group-header::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            border-radius: 4px;
        }
        .task-group-pending::before { background: #D97757; }
        .task-group-in_progress::before { background: #e8836a; }
        .task-group-completed::before { background: #8fb996; }
        .task-group-high::before { background: #dc2626; }
        .task-group-medium::before { background: #D97757; }
        .task-group-low::before { background: #8fb996; }
    </style>
</head>
<body class="font-nunito">
    <?php if(auth()->guard()->check()): ?>
    <aside class="fixed left-0 top-0 h-full w-64 bg-warm-white/95 backdrop-blur-sm border-r border-warm-border z-[70] flex flex-col">
        <div class="p-4 border-b border-warm-border">
            <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-[#FDF2EC] flex items-center justify-center float-animation overflow-hidden border border-[#F0E6DD]">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="TaskKo" class="w-7 h-7 object-contain">
                </div>
                <span class="text-xl font-black text-charcoal tracking-tight">TaskKo</span>
            </a>
        </div>

        <div class="px-3 pt-4">
            <a href="<?php echo e(route('tasks.create')); ?>" class="flex items-center justify-center gap-2 w-full bg-terracotta hover:bg-terracotta-dark text-white px-4 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Task
            </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 <?php echo e(request()->routeIs('dashboard') ? 'bg-terracotta text-white shadow-sm' : 'text-warm-gray hover:bg-[#FDF2EC] hover:text-terracotta'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm12 0a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                </svg>
                Dashboard
            </a>
            <a href="<?php echo e(route('tasks.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 <?php echo e(request()->routeIs('tasks.*') ? 'bg-terracotta text-white shadow-sm' : 'text-warm-gray hover:bg-[#FDF2EC] hover:text-terracotta'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                Tasks
            </a>
            <a href="<?php echo e(route('calendar')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 <?php echo e(request()->routeIs('calendar') ? 'bg-terracotta text-white shadow-sm' : 'text-warm-gray hover:bg-[#FDF2EC] hover:text-terracotta'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Calendar
            </a>
            <a href="<?php echo e(route('collab')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 <?php echo e(request()->routeIs('collab') ? 'bg-terracotta text-white shadow-sm' : 'text-warm-gray hover:bg-[#FDF2EC] hover:text-terracotta'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Collab
            </a>

            <div class="pt-4 pb-2">
                <div class="border-t border-warm-border"></div>
            </div>

            <a href="<?php echo e(route('settings')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 <?php echo e(request()->routeIs('settings') ? 'bg-terracotta text-white shadow-sm' : 'text-warm-gray hover:bg-[#FDF2EC] hover:text-terracotta'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Settings
            </a>
            <a href="<?php echo e(route('profile')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 <?php echo e(request()->routeIs('profile') ? 'bg-terracotta text-white shadow-sm' : 'text-warm-gray hover:bg-[#FDF2EC] hover:text-terracotta'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profile
            </a>
        </nav>

        <div class="p-3 border-t border-warm-border">
            <div class="flex items-center gap-3 bg-[#FDF2EC] rounded-xl px-3 py-2.5">
                <div class="w-9 h-9 rounded-full bg-terracotta flex items-center justify-center text-white text-sm font-black flex-shrink-0">
                    <?php echo e(strtoupper(substr(Auth::user()->username, 0, 1))); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-charcoal truncate"><?php echo e(Auth::user()->username); ?></p>
                    <p class="text-xs text-warm-gray font-semibold truncate"><?php echo e(Auth::user()->email); ?></p>
                </div>
                <button type="button" onclick="showLogoutConfirm()" class="p-2 rounded-lg text-warm-gray hover:text-red-500 hover:bg-red-50 transition" title="Log Out">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </div>
        </div>
    </aside>

    <?php endif; ?>

    <!-- Logout Confirmation Modal -->
    <div class="modal-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex items-center justify-center" id="logoutModal">
        <div class="modal-content bg-white rounded-2xl shadow-xl border border-warm-border p-6 max-w-sm w-full mx-4">
            <div class="text-center">
                <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <h3 class="text-lg font-black text-charcoal mb-2">Log Out?</h3>
                <p class="text-warm-gray text-sm font-semibold mb-6">Are you sure you want to log out of your account?</p>
                <div class="flex gap-3 justify-center">
                    <button onclick="hideLogoutConfirm()" class="px-5 py-2.5 text-sm font-bold text-warm-gray bg-light-gray hover:bg-[#ebe5de] rounded-xl transition">
                        Cancel
                    </button>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-red-500 hover:bg-red-600 rounded-xl transition shadow-sm hover:shadow-md">
                            Yes, Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Change Toast Container -->
    <div id="toastContainer" class="fixed top-24 right-4 z-[90] space-y-3 pointer-events-none"></div>

    <!-- Decorative floating stars - ALL CONSISTENT STAR SHAPE -->
    <!-- Top-right cluster -->
    <div class="corner-decoration" style="top: 90px; right: 50px;">
        <div class="spin-slow star-shape" style="width: 22px; height: 22px; background: #D97757; opacity: 0.8;"></div>
    </div>
    <div class="corner-decoration" style="top: 160px; right: 25px;">
        <div class="spin-slower star-shape" style="width: 16px; height: 16px; background: #fddcb5; opacity: 0.9;"></div>
    </div>
    <div class="corner-decoration" style="top: 50px; right: 110px;">
        <div class="spin-slow star-shape" style="width: 12px; height: 12px; background: #e8836a; opacity: 0.75; animation-duration: 20s;"></div>
    </div>
    <div class="corner-decoration" style="top: 130px; right: 90px;">
        <div class="spin-slower star-shape" style="width: 8px; height: 8px; background: #D97757; opacity: 0.85; animation-duration: 10s;"></div>
    </div>
    <div class="corner-decoration" style="top: 70px; right: 160px;">
        <div class="spin-slow star-shape" style="width: 14px; height: 14px; background: #c45a3f; opacity: 0.7; animation-duration: 16s;"></div>
    </div>

    <!-- Bottom-left cluster -->
    <div class="corner-decoration" style="bottom: 70px; left: 40px;">
        <div class="spin-slower star-shape" style="width: 20px; height: 20px; background: #8fb996; opacity: 0.85;"></div>
    </div>
    <div class="corner-decoration" style="bottom: 140px; left: 15px;">
        <div class="spin-slow star-shape" style="width: 14px; height: 14px; background: #fddcb5; opacity: 0.8; animation-duration: 18s;"></div>
    </div>
    <div class="corner-decoration" style="bottom: 30px; left: 90px;">
        <div class="spin-slower star-shape" style="width: 18px; height: 18px; background: #D97757; opacity: 0.75; animation-duration: 25s;"></div>
    </div>
    <div class="corner-decoration" style="bottom: 100px; left: 70px;">
        <div class="spin-slow star-shape" style="width: 10px; height: 10px; background: #8fb996; opacity: 0.9; animation-duration: 14s;"></div>
    </div>
    <div class="corner-decoration" style="bottom: 180px; left: 45px;">
        <div class="spin-slower star-shape" style="width: 6px; height: 6px; background: #e8836a; opacity: 0.85; animation-duration: 12s;"></div>
    </div>

    <!-- Edge floaters -->
    <div class="corner-decoration" style="top: 45%; right: 12px;">
        <div class="spin-slow star-shape" style="width: 10px; height: 10px; background: #e8836a; opacity: 0.8; animation-duration: 15s;"></div>
    </div>
    <div class="corner-decoration" style="top: 60%; right: 25px;">
        <div class="spin-slower star-shape" style="width: 7px; height: 7px; background: #fddcb5; opacity: 0.85; animation-duration: 11s;"></div>
    </div>
    <div class="corner-decoration" style="top: 35%; left: 8px;">
        <div class="spin-slow star-shape" style="width: 12px; height: 12px; background: #8fb996; opacity: 0.75; animation-duration: 22s;"></div>
    </div>
    <div class="corner-decoration" style="top: 55%; left: 18px;">
        <div class="spin-slower star-shape" style="width: 9px; height: 9px; background: #D97757; opacity: 0.8; animation-duration: 17s;"></div>
    </div>
    <div class="corner-decoration" style="top: 25%; left: 25px;">
        <div class="spin-slow star-shape" style="width: 6px; height: 6px; background: #c45a3f; opacity: 0.7; animation-duration: 13s;"></div>
    </div>

    <main class="ml-64 px-4 sm:px-6 lg:px-8 py-8 relative z-10" id="mainContent">
        <?php if(auth()->guard()->check()): ?>
        <?php if(!Auth::user()->hasVerifiedEmail()): ?>
        <div class="mb-6 p-4 bg-[#FEF6E9] border border-[#F5DEB3] text-[#B8860B] rounded-xl fade-in flex items-center justify-between">
            <span class="text-sm font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Your email is not verified yet. Please verify to secure your account.
            </span>
            <a href="<?php echo e(route('verify.dashboard')); ?>" class="text-sm font-semibold text-terracotta hover:text-terracotta-dark underline underline-offset-2 transition">Verify Email</a>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="mb-6 p-4 bg-[#EDF7ED] border border-[#C8E6C9] text-[#2E7D32] rounded-xl fade-in flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm font-bold"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(session('warning')): ?>
            <div class="mb-6 p-4 bg-[#FEF6E9] border border-[#F5DEB3] text-[#B8860B] rounded-xl fade-in flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span class="text-sm font-bold"><?php echo e(session('warning')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(session('status_changed')): ?>
            <div class="mb-6 p-4 bg-[#E8F5E9] border border-[#A5D6A7] text-[#1B5E20] rounded-xl fade-in flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span class="text-sm font-bold"><?php echo e(session('status_changed')); ?></span>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script>
        // Logout Modal
        function showLogoutConfirm() {
            document.getElementById('logoutModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function hideLogoutConfirm() {
            document.getElementById('logoutModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close modal on backdrop click
        document.getElementById('logoutModal').addEventListener('click', function(e) {
            if (e.target === this) hideLogoutConfirm();
        });

        // Toast Notification System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');

            const colors = {
                success: 'bg-[#EDF7ED] border-[#C8E6C9] text-[#2E7D32]',
                warning: 'bg-[#FEF6E9] border-[#F5DEB3] text-[#B8860B]',
                info: 'bg-[#E3F2FD] border-[#90CAF9] text-[#1565C0]',
                status: 'bg-[#E8F5E9] border-[#A5D6A7] text-[#1B5E20]'
            };

            const icons = {
                success: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                warning: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
                info: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                status: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>'
            };

            toast.className = `toast-notification pointer-events-auto flex items-center gap-3 px-5 py-4 rounded-xl border shadow-lg max-w-sm ${colors[type] || colors.success}`;
            toast.innerHTML = `
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">${icons[type] || icons.success}</svg>
                <span class="text-sm font-bold">${message}</span>
            `;

            container.appendChild(toast);

            // Auto remove after 3 seconds
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100px) scale(0.9)';
                toast.style.transition = 'all 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Form confirmation helper
        function confirmAction(message, formElement) {
            if (confirm(message)) {
                formElement.submit();
                return true;
            }
            return false;
        }
    </script>
</body>
</html><?php /**PATH /var/www/resources/views/layouts/app.blade.php ENDPATH**/ ?>