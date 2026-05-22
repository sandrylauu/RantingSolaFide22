

<?php $__env->startSection('title', 'Dashboard - Super Admin'); ?>
<?php $__env->startSection('active_dashboard', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Good morning, <?php echo e(Auth::user()->name); ?></h1>
            <p class="text-gray-500 mt-1">Kelola keuangan kas dengan mudah dan transparan</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="bg-white rounded-full p-2 shadow-md">
                <i class="fas fa-bell text-gray-500 text-xl"></i>
            </div>
            <div class="bg-white rounded-full p-2 shadow-md">
                <i class="fas fa-user-circle text-gray-500 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pemasukan</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">Rp <?php echo e(number_format($totalPemasukan ?? 0, 0, ',', '.')); ?></h3>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Pengeluaran</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-2">Rp <?php echo e(number_format($totalPengeluaran ?? 0, 0, ',', '.')); ?></h3>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Saldo Kas</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">Rp <?php echo e(number_format($saldo ?? 0, 0, ',', '.')); ?></h3>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Menu -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Menu Cepat</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="<?php echo e(route('superadmin.pengajuan')); ?>" class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-file-invoice text-3xl mb-2 block"></i>
                <span class="text-sm">Validasi Transaksi</span>
            </a>
            <a href="<?php echo e(route('superadmin.budget-vs-actual')); ?>" class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-chart-bar text-3xl mb-2 block"></i>
                <span class="text-sm">Budget vs Actual</span>
            </a>
            <a href="<?php echo e(route('superadmin.arsip.laporan')); ?>" class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-folder-open text-3xl mb-2 block"></i>
                <span class="text-sm">Arsip Laporan</span>
            </a>
            <a href="<?php echo e(route('superadmin.arsip')); ?>" class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-history text-3xl mb-2 block"></i>
                <span class="text-sm">Laporan Harian</span>
            </a>
            <a href="<?php echo e(route('user-approval.index')); ?>" class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-users-cog text-3xl mb-2 block"></i>
                <span class="text-sm">Manajemen User</span>
            </a>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 text-lg">Transaksi Terbaru</h3>
            <div class="flex space-x-3">
                <a href="<?php echo e(route('superadmin.pengajuan')); ?>" class="text-blue-600 text-sm hover:underline">Lihat semua →</a>
                <a href="<?php echo e(route('superadmin.arsip')); ?>" class="text-gray-600 text-sm hover:underline">Arsip →</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Tanggal</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Deskripsi</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Kategori</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">Jumlah</th>
                        <th class="text-center py-3 text-gray-600 font-semibold text-sm">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 text-sm"><?php echo e(\Carbon\Carbon::parse($trx->created_at)->format('d/m/Y')); ?></td>
                        <td class="py-3 text-sm"><?php echo e($trx->description); ?></td>
                        <td class="py-3 text-sm"><?php echo e($trx->category->name ?? '-'); ?></td>
                        <td class="py-3 text-sm text-right font-semibold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="py-3 text-center">
                            <?php if($trx->status == 'pending'): ?>
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Menunggu</span>
                            <?php elseif($trx->status == 'approved'): ?>
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Disetujui</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Ditolak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada transaksi</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/superadmin/dashboard.blade.php ENDPATH**/ ?>