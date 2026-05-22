<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard Super Admin'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50/50 min-h-screen antialiased">

    <div class="flex min-h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-gray-400 hidden md:flex flex-col justify-between border-r border-slate-800 shrink-0 h-screen sticky top-0 z-20">
            <div>
                <div class="p-6 border-b border-slate-800 flex items-center gap-3">
                    <div class="bg-red-600 p-2 rounded-lg shadow-md shadow-red-600/20">
                        <i class="fas fa-wallet text-white text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-xs font-bold text-white tracking-wider uppercase">KAS KEUANGAN</h2>
                        <span class="text-[10px] text-gray-500">Super Admin Mode</span>
                    </div>
                </div>

                <nav class="p-4 space-y-1">
                    <a href="<?php echo e(route('superadmin.dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all duration-200 <?php echo e(Request::routeIs('superadmin.dashboard') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'text-gray-400 hover:bg-slate-800 hover:text-white'); ?>">
                        <i class="fas fa-th-large text-sm"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <div class="pt-4 pb-1.5 px-4 text-[10px] font-bold text-slate-500 tracking-wider uppercase">Menu Utama</div>
                    
                    <a href="<?php echo e(route('superadmin.pengajuan')); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all duration-200 <?php echo e(Request::routeIs('superadmin.pengajuan') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'text-gray-400 hover:bg-slate-800 hover:text-white'); ?>">
                        <i class="fas fa-file-invoice text-sm"></i>
                        <span>Validasi Arsip</span>
                    </a>
                    
                    <a href="/budget-items" class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all duration-200 <?php echo e(Request::is('budget-items*') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'text-gray-400 hover:bg-slate-800 hover:text-white'); ?>">
                        <i class="fas fa-sliders-h text-sm"></i>
                        <span>Input Anggaran</span>
                    </a>
                    
                    
                    <a href="<?php echo e(route('superadmin.arsip')); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all duration-200 <?php echo e(Request::routeIs('superadmin.arsip') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'text-gray-400 hover:bg-slate-800 hover:text-white'); ?>">
                        <i class="fas fa-history text-sm"></i>
                        <span>Laporan Keuangan Harian</span>
                    </a>
                    <a href="<?php echo e(route('superadmin.budget.report')); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all duration-200 <?php echo e(Request::routeIs('superadmin.budget.report') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'text-gray-400 hover:bg-slate-800 hover:text-white'); ?>">
                        <i class="fas fa-folder-open text-sm"></i>
                        <span>Arsip Laporan Keuangan</span>
                    </a>

                    
                    <a href="<?php echo e(route('user-approval.index')); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all duration-200 <?php echo e(Request::routeIs('user-approval.index') ? 'bg-red-600 text-white shadow-md shadow-red-600/10' : 'text-gray-400 hover:bg-slate-800 hover:text-white'); ?>">
                        <i class="fas fa-users-cog text-sm"></i>
                        <span>Manajemen User</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800/60 bg-slate-950/20 flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-8 h-8 rounded-full bg-red-600/10 flex items-center justify-center border border-red-600/20 shrink-0">
                        <span class="text-xs font-bold text-red-500"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 2))); ?></span>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-medium text-white truncate"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-[10px] text-gray-500 truncate">Super Admin</p>
                    </div>
                </div>
                
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="shrink-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-gray-500 hover:text-red-500 p-1.5 rounded-lg hover:bg-slate-800/50 transition duration-200">
                        <i class="fas fa-power-off text-xs"></i>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 md:p-8 min-w-0 h-screen overflow-y-auto flex flex-col">
            <div class="flex-1 flex flex-col">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>

    </div>

</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\layouts\superadmin.blade.php ENDPATH**/ ?>