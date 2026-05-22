

<?php $__env->startSection('title', 'Dashboard - Super Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-5 md:p-6">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Good morning, <?php echo e(Auth::user()->name); ?></h1>
        <p class="text-gray-500 mt-1">Kelola keuangan kas dengan mudah dan transparan</p>
    </div>

    <!-- Stat Cards Grid (3 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <!-- Total Pemasukan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-green-600">Rp <?php echo e(number_format($totalPemasukan ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-arrow-up text-green-600 text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-600">Rp <?php echo e(number_format($totalPengeluaran ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-arrow-down text-red-600 text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Saldo Kas -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Saldo Kas</p>
                    <p class="text-2xl font-bold text-blue-600">Rp <?php echo e(number_format($saldo ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-wallet text-blue-600 text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Menu Section -->
    <div class="mb-8">
        <h2 class="text-md font-semibold text-gray-700 mb-4">Menu Cepat</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            <!-- Validasi -->
            <a href="<?php echo e(route('superadmin.pengajuan')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition group">
                <div class="bg-blue-50 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2 group-hover:bg-blue-100 transition">
                    <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Validasi</span>
            </a>

            <!-- Input Anggaran -->
            <a href="<?php echo e(route('superadmin.budget.input')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition group">
                <div class="bg-indigo-50 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2 group-hover:bg-indigo-100 transition">
                    <i class="fas fa-chart-line text-indigo-600 text-xl"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Input Anggaran</span>
            </a>

            <!-- Lap. Anggaran -->
            <a href="<?php echo e(route('superadmin.budget.report')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition group">
                <div class="bg-purple-50 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2 group-hover:bg-purple-100 transition">
                    <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Lap. Anggaran</span>
            </a>

            <!-- Arsip -->
            <a href="<?php echo e(route('superadmin.arsip')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition group">
                <div class="bg-teal-50 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2 group-hover:bg-teal-100 transition">
                    <i class="fas fa-archive text-teal-600 text-xl"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Arsip</span>
            </a>

            <!-- User App -->
            <a href="<?php echo e(route('user-approval.index')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition group">
                <div class="bg-pink-50 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2 group-hover:bg-pink-100 transition">
                    <i class="fas fa-user-check text-pink-600 text-xl"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">User App</span>
            </a>
        </div>
    </div>

    <!-- Transaksi Terbaru Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">
                <i class="fas fa-history text-blue-500 mr-2"></i>
                Transaksi Terbaru
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <?php echo e(\Carbon\Carbon::parse($trx->created_at)->format('d/m/Y')); ?>

                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800">
                            <?php echo e($trx->description); ?>

                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo e($trx->category->name ?? '-'); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <?php
                                $statusText = $trx->status == 'approved' ? 'Disetujui' : ($trx->status == 'pending' ? 'Menunggu' : ucfirst($trx->status));
                                $statusClass = $trx->status == 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
                            ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($statusClass); ?>">
                                <?php echo e($statusText); ?>

                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p class="text-sm">Belum ada transaksi</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\superadmin\dashboard.blade.php ENDPATH**/ ?>