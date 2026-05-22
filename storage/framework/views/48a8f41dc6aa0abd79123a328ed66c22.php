

<?php $__env->startSection('title', 'Dashboard - Anggota'); ?>
<?php $__env->startSection('active_dashboard', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Good morning, <?php echo e(Auth::user()->name); ?></h1>
            <p class="text-gray-500 mt-1">Pantau informasi keuangan kas organisasi</p>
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
                    <h3 class="text-2xl font-bold text-green-600 mt-2">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></h3>
                    <p class="text-green-500 text-sm mt-1">Dari transaksi disetujui</p>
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
                    <h3 class="text-2xl font-bold text-red-600 mt-2">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></h3>
                    <p class="text-red-500 text-sm mt-1">Dari transaksi disetujui</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Saldo Kas Saat Ini</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></h3>
                    <p class="text-blue-500 text-sm mt-1">Saldo akhir kas</p>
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
    <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
        <a href="<?php echo e(route('user.info_kas')); ?>" class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
            <i class="fas fa-coins text-3xl mb-2 block"></i>
            <span class="text-sm">Info Kas</span>
        </a>
        <a href="<?php echo e(route('user.laporan')); ?>" class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white text-center hover:shadow-lg transition transform hover:-translate-y-1">
            <i class="fas fa-file-alt text-3xl mb-2 block"></i>
            <span class="text-sm">Laporan Keuangan</span>
        </a>
    </div>
</div>

    <!-- Informasi Kas & Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Informasi Kas Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <i class="fas fa-info-circle text-green-600 text-2xl mr-3"></i>
                <h3 class="font-bold text-gray-800 text-lg">Informasi Kas</h3>
            </div>
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-5">
                <p class="text-gray-700">Selamat datang di Sistem Informasi Keuangan Kas.</p>
                <p class="text-gray-700 mt-2">Anda dapat melihat transaksi keuangan yang telah disetujui oleh Ketua.</p>
                <div class="mt-4 pt-3 border-t border-green-200">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Saldo Kas:</span>
                        <span class="text-2xl font-bold text-green-600">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500">Total Transaksi</p>
                    <p class="text-xl font-bold text-gray-800"><?php echo e($totalTransaksi ?? 0); ?></p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500">Transaksi Disetujui</p>
                    <p class="text-xl font-bold text-green-600"><?php echo e($approvedCount ?? 0); ?></p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Chart Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="font-bold text-gray-800 text-lg mb-4">Komposisi Keuangan</h3>
            <div class="flex items-center justify-center mb-4">
                <div class="relative w-40 h-40">
                    <svg viewBox="0 0 100 100" class="w-full h-full transform -rotate-90">
                        <?php
                            $totalChart = $totalPemasukan + $totalPengeluaran;
                            $pemasukanPercent = $totalChart > 0 ? ($totalPemasukan / $totalChart) * 100 : 0;
                            $pengeluaranPercent = $totalChart > 0 ? ($totalPengeluaran / $totalChart) * 100 : 0;
                            $pemasukanDash = $pemasukanPercent * 2.83;
                            $pengeluaranDash = $pengeluaranPercent * 2.83;
                        ?>
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#22c55e" stroke-width="10" 
                            stroke-dasharray="<?php echo e($pemasukanDash); ?> <?php echo e(283 - $pemasukanDash); ?>"
                            stroke-dashoffset="0"/>
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#ef4444" stroke-width="10" 
                            stroke-dasharray="<?php echo e($pengeluaranDash); ?> <?php echo e(283 - $pengeluaranDash); ?>"
                            stroke-dashoffset="<?php echo e(-$pemasukanDash); ?>"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800"><?php echo e($totalChart > 0 ? round(($totalPemasukan / $totalChart) * 100) : 0); ?>%</p>
                            <p class="text-xs text-gray-500">Pemasukan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-center space-x-6">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-sm text-gray-600">Pemasukan: <?php echo e(round($pemasukanPercent)); ?>%</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                    <span class="text-sm text-gray-600">Pengeluaran: <?php echo e(round($pengeluaranPercent)); ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 text-lg">Transaksi Terbaru</h3>
            <a href="<?php echo e(route('user.laporan')); ?>" class="text-green-600 text-sm hover:underline">Lihat semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Tanggal</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Deskripsi</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">Kategori</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">Jumlah</th>
                        <th class="text-center py-3 text-gray-600 font-semibold text-sm">Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 text-sm"><?php echo e($trx->transaction_date); ?></td>
                        <td class="py-3 text-sm"><?php echo e(\Illuminate\Support\Str::limit($trx->description, 40)); ?></td>
                        <td class="py-3 text-sm"><?php echo e($trx->category->name ?? '-'); ?></td>
                        <td class="py-3 text-sm text-right font-semibold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs <?php echo e($trx->type == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo e($trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'); ?>

                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="border-b">
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                            Belum ada transaksi yang disetujui
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Links Footer -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6 border border-green-200">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-coins text-3xl text-green-600 mb-2"></i>
                    <h3 class="font-bold text-gray-800 text-lg">Info Kas</h3>
                    <p class="text-gray-500 text-sm mt-1">Lihat informasi lengkap kas organisasi</p>
                    <a href="<?php echo e(route('user.info_kas')); ?>" class="inline-block mt-3 text-green-600 hover:text-green-800">
                        Lihat Detail → 
                    </a>
                </div>
                <i class="fas fa-wallet text-6xl text-green-200"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200">
            <div class="flex items-center justify-between">
                <div>
                    <i class="fas fa-file-alt text-3xl text-blue-600 mb-2"></i>
                    <h3 class="font-bold text-gray-800 text-lg">Laporan Keuangan</h3>
                    <p class="text-gray-500 text-sm mt-1">Lihat laporan keuangan lengkap</p>
                    <a href="<?php echo e(route('user.laporan')); ?>" class="inline-block mt-3 text-blue-600 hover:text-blue-800">
                        Lihat Laporan → 
                    </a>
                </div>
                <i class="fas fa-chart-line text-6xl text-blue-200"></i>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/user/dashboard.blade.php ENDPATH**/ ?>