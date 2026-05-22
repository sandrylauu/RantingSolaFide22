<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Super Admin - Sistem Kas Keuangan'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .card-hover:hover { transform: translateY(-5px); transition: all 0.3s ease; }
        .sidebar-item { transition: all 0.3s ease; }
        .sidebar-item:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar-active { background: rgba(220, 38, 38, 0.5); border-left: 3px solid #dc2626; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        @media print {
            .sidebar-fixed, nav.fixed, .no-print { display: none !important; }
            .ml-64 { margin-left: 0 !important; }
            body { background: white; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gradient-to-br from-red-50 via-rose-50 to-red-100">
    
    <!-- Sidebar Fixed -->
    <div class="sidebar-fixed fixed left-0 top-0 w-64 h-full bg-gradient-to-b from-red-800 to-rose-900 shadow-2xl z-20 overflow-y-auto">
        <div class="p-6">
            <!-- Logo -->
            <div class="flex items-center space-x-3 mb-8">
                <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-wallet text-xl text-white"></i>
                </div>
                <div>
                    <span class="text-white text-xl font-bold">Sistem Kas</span>
                    <p class="text-red-200 text-[10px]">Super Admin</p>
                </div>
            </div>
            
            <!-- User Profile -->
            <div class="mb-6 pb-4 border-b border-red-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-white text-sm font-semibold truncate"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-red-300 text-xs">Ketua / Super Admin</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="space-y-1">
                <a href="<?php echo e(route('superadmin.dashboard')); ?>" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-white transition sidebar-item <?php echo $__env->yieldContent('active_dashboard'); ?>">
                    <i class="fas fa-chart-pie w-5 text-red-300"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="<?php echo e(route('superadmin.pengajuan')); ?>" class="flex items-center space-x-3 px-4 py-3 text-red-200 hover:bg-red-700 rounded-xl transition sidebar-item <?php echo $__env->yieldContent('active_pengajuan'); ?>">
                    <i class="fas fa-file-invoice w-5"></i>
                    <span>Validasi Transaksi</span>
                </a>
                
                <a href="<?php echo e(route('superadmin.budget-vs-actual')); ?>" class="flex items-center space-x-3 px-4 py-3 text-red-200 hover:bg-red-700 rounded-xl transition sidebar-item <?php echo $__env->yieldContent('active_budget'); ?>">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Budget vs Actual</span>
                </a>

                <div class="pt-2 mt-2 border-t border-red-700">
                    <p class="text-red-400 text-xs px-4 py-2 uppercase tracking-wider">LAPORAN</p>
                </div>
                
                <a href="<?php echo e(route('superadmin.arsip')); ?>" class="flex items-center space-x-3 px-4 py-3 text-red-200 hover:bg-red-700 rounded-xl transition sidebar-item <?php echo $__env->yieldContent('active_arsip'); ?>">
                    <i class="fas fa-history w-5"></i>
                    <span>Laporan Keuangan Harian</span>
                </a>
                
                <a href="<?php echo e(route('superadmin.arsip.laporan')); ?>" class="flex items-center space-x-3 px-4 py-3 text-red-200 hover:bg-red-700 rounded-xl transition sidebar-item <?php echo $__env->yieldContent('active_arsip_laporan'); ?>">
                    <i class="fas fa-folder-open w-5"></i>
                    <span>Arsip Laporan Keuangan</span>
                </a>

                <div class="pt-2 mt-2 border-t border-red-700">
                    <p class="text-red-400 text-xs px-4 py-2 uppercase tracking-wider">PENGELOLAAN</p>
                </div>
                
                <a href="<?php echo e(route('user-approval.index')); ?>" class="flex items-center space-x-3 px-4 py-3 text-red-200 hover:bg-red-700 rounded-xl transition sidebar-item <?php echo $__env->yieldContent('active_user_approval'); ?>">
                    <i class="fas fa-users-cog w-5"></i>
                    <span>Manajemen User</span>
                </a>
            </nav>
            
            <!-- Logout Button -->
            <div class="absolute bottom-6 left-0 right-0 px-6">
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center space-x-3 px-4 py-3 text-red-300 hover:bg-red-900/30 rounded-xl w-full transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content - Scrollable -->
    <div class="ml-64 min-h-screen overflow-y-auto">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Mobile Menu Toggle (Hidden on desktop) -->
    <button id="mobile-menu-toggle" class="fixed bottom-4 right-4 bg-red-600 text-white p-3 rounded-full shadow-lg md:hidden z-30">
        <i class="fas fa-bars"></i>
    </button>

    <script>
        // Mobile menu toggle
        const sidebar = document.querySelector('.sidebar-fixed');
        const toggleBtn = document.getElementById('mobile-menu-toggle');
        
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('-translate-x-full');
            });
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 768) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.add('-translate-x-full');
                }
            }
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/layouts/superadmin.blade.php ENDPATH**/ ?>