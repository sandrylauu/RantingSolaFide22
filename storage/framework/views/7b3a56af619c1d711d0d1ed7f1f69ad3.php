

<?php $__env->startSection('title', 'Arsip Keuangan - Admin'); ?>
<?php $__env->startSection('active_arsip', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Arsip Keuangan</h1>
                    <p class="text-gray-500 mt-1">Daftar transaksi yang telah disetujui</p>
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo e(route('admin.arsip.create')); ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
                        <i class="fas fa-plus-circle"></i>
                        <span>Ajukan Arsip</span>
                    </a>
                    <a href="<?php echo e(route('admin.arsip.pdf')); ?>" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center space-x-2">
                        <i class="fas fa-file-pdf"></i>
                        <span>Export PDF</span>
                    </a>
                    <button onclick="window.print()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center space-x-2">
                        <i class="fas fa-print"></i>
                        <span>Cetak</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Total Pemasukan</p>
                <p class="text-xl font-bold">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></p>
            </div>
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Total Pengeluaran</p>
                <p class="text-xl font-bold">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></p>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Saldo Kas</p>
                <p class="text-xl font-bold">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></p>
            </div>
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white">
                <p class="text-sm opacity-90">Pengajuan Arsip</p>
                <p class="text-xl font-bold"><?php echo e($pendingTransactions->count()); ?> item</p>
                <p class="text-xs opacity-90 mt-1">Menunggu persetujuan superadmin</p>
            </div>
        </div>

        <?php if($pendingTransactions->count()): ?>
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                <div class="flex justify-between items-center gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-yellow-800">Pengajuan arsip menunggu persetujuan</h2>
                        <p class="text-sm text-yellow-700 mt-1"><?php echo e($pendingTransactions->count()); ?> arsip Anda sedang diajukan.</p>
                    </div>
                    <a href="<?php echo e(route('admin.arsip.create')); ?>" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Ajukan arsip baru</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-right">Jumlah</th>
                        <th class="p-3 text-center">Tipe</th>
                        <th class="p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-center"><?php echo e($index + 1); ?></td>
                        <td class="p-3"><?php echo e($trx->transaction_date); ?></td>
                        <td class="p-3"><?php echo e($trx->description); ?></td>
                        <td class="p-3"><?php echo e($trx->category->name ?? '-'); ?></td>
                        <td class="p-3 text-right font-semibold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs <?php echo e($trx->type == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo e($trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'); ?>

                            </span>
                        </td>
                        <td class="p-3 text-center">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs"><?php echo e($trx->status); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <td>
                        <td colspan="7" class="text-center p-8 text-gray-500">
                            <i class="fas fa-archive text-4xl mb-2 block"></i>
                            Belum ada arsip transaksi
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-gray-50 font-semibold">
                    <tr>
                        <td colspan="4" class="p-3 text-right">Total Keseluruhan</td>
                        <td class="p-3 text-right">Rp <?php echo e(number_format($totalPemasukan + $totalPengeluaran, 0, ',', '.')); ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Info Footer -->
        <div class="mt-6 bg-blue-50 rounded-xl p-4">
            <div class="flex items-start space-x-3">
                <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                <div>
                    <p class="text-sm text-blue-800">Total <?php echo e($transactions->count()); ?> transaksi tercatat dalam arsip keuangan</p>
                    <p class="text-xs text-blue-600 mt-1">Data diperbarui secara otomatis saat transaksi disetujui</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-indigo-600, .bg-red-600, .flex.gap-3, .bg-blue-50 {
            display: none !important;
        }
        .ml-64 {
            margin-left: 0 !important;
        }
        body {
            background: white;
        }
        .rounded-2xl {
            box-shadow: none;
            border: 1px solid #ddd;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\admin\arsip.blade.php ENDPATH**/ ?>