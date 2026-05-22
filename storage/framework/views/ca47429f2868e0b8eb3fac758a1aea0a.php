

<?php $__env->startSection('title', 'Ringkasan Keuangan - Superadmin'); ?>
<?php $__env->startSection('active_ringkasan', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Ringkasan Keuangan</h1>
                    <p class="text-gray-500 mt-1">Periode: Semua Transaksi yang Telah Disetujui</p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="window.print()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Total Pemasukan</p>
                        <p class="text-3xl font-bold mt-2">Rp <?php echo e(number_format($pemasukan, 0, ',', '.')); ?></p>
                    </div>
                    <i class="fas fa-arrow-up text-4xl opacity-50"></i>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Total Pengeluaran</p>
                        <p class="text-3xl font-bold mt-2">Rp <?php echo e(number_format($pengeluaran, 0, ',', '.')); ?></p>
                    </div>
                    <i class="fas fa-arrow-down text-4xl opacity-50"></i>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Saldo Kas</p>
                        <p class="text-3xl font-bold mt-2">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></p>
                    </div>
                    <i class="fas fa-wallet text-4xl opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Pie Chart Card -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="font-bold text-gray-800 mb-4">Komposisi Pemasukan vs Pengeluaran</h3>
                <div class="relative h-48 flex items-center justify-center">
                    <div class="relative w-40 h-40">
                        <svg viewBox="0 0 100 100" class="w-full h-full transform -rotate-90">
                            <?php
                                $totalChart = $pemasukan + $pengeluaran;
                                $pemasukanPercent = $totalChart > 0 ? ($pemasukan / $totalChart) * 100 : 0;
                                $pengeluaranPercent = $totalChart > 0 ? ($pengeluaran / $totalChart) * 100 : 0;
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
                                <p class="text-2xl font-bold text-gray-800"><?php echo e($totalChart > 0 ? round(($pemasukan / $totalChart) * 100) : 0); ?>%</p>
                                <p class="text-xs text-gray-500">Pemasukan</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center space-x-6 mt-4">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        <span class="text-sm">Pemasukan: <?php echo e(round($pemasukanPercent)); ?>%</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                        <span class="text-sm">Pengeluaran: <?php echo e(round($pengeluaranPercent)); ?>%</span>
                    </div>
                </div>
            </div>

            <!-- Summary Details -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="font-bold text-gray-800 mb-4">Ringkasan Detail</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Realisasi Pemasukan</span>
                            <span class="font-semibold text-green-600">Rp <?php echo e(number_format($pemasukan, 0, ',', '.')); ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 rounded-full h-2" style="width: <?php echo e($pemasukan + $pengeluaran > 0 ? min(100, ($pemasukan / ($pemasukan + $pengeluaran)) * 100) : 0); ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Realisasi Pengeluaran</span>
                            <span class="font-semibold text-red-600">Rp <?php echo e(number_format($pengeluaran, 0, ',', '.')); ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 rounded-full h-2" style="width: <?php echo e($pemasukan + $pengeluaran > 0 ? min(100, ($pengeluaran / ($pemasukan + $pengeluaran)) * 100) : 0); ?>%"></div>
                        </div>
                    </div>
                    <div class="pt-3 border-t">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-700">Saldo Akhir</span>
                            <span class="font-bold text-xl <?php echo e($saldo >= 0 ? 'text-blue-600' : 'text-red-600'); ?>">
                                Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?>

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-3 border-b">
                <h3 class="font-bold text-gray-800">Detail Transaksi yang Telah Disetujui</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">No</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Deskripsi</th>
                            <th class="p-3 text-left">Kategori</th>
                            <th class="p-3 text-right">Jumlah</th>
                            <th class="p-3 text-center">Tipe</th>
                        </table>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-center"><?php echo e($index + 1); ?></td>
                            <td class="p-3"><?php echo e(\Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y')); ?></td>
                            <td class="p-3"><?php echo e($trx->description); ?></td>
                            <td class="p-3"><?php echo e($trx->category->name ?? '-'); ?></td>
                            <td class="p-3 text-right font-semibold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                                Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                            </td>
                            <td class="p-3 text-center">
                                <?php if($trx->type == 'pemasukan'): ?>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Pemasukan</span>
                                <?php else: ?>
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Pengeluaran</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center p-6 text-gray-500">
                                <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                                Belum ada transaksi yang disetujui
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td colspan="4" class="p-3 text-right">Total Keseluruhan</td>
                            <td class="p-3 text-right">Rp <?php echo e(number_format($pemasukan + $pengeluaran, 0, ',', '.')); ?></td>
                            <td class="p-3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 bg-blue-50 rounded-xl p-4">
            <div class="flex items-start space-x-3">
                <i class="fas fa-info-circle text-blue-500 text-xl mt-0.5"></i>
                <div>
                    <p class="text-sm text-blue-800 font-semibold">Informasi</p>
                    <p class="text-xs text-blue-600 mt-1">
                        Ringkasan ini hanya menampilkan transaksi yang telah disetujui oleh Superadmin.
                        Total <?php echo e($transactions->count()); ?> transaksi tercatat dalam sistem.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-indigo-600, .flex.space-x-3, .bg-blue-50 {
            display: none !important;
        }
        .ml-64 {
            margin-left: 0 !important;
        }
        body {
            background: white;
            padding: 0;
            margin: 0;
        }
        .rounded-2xl, .rounded-xl {
            box-shadow: none;
            border: 1px solid #ddd;
        }
        .bg-gradient-to-r {
            background: #f3f4f6 !important;
            color: #1f2937 !important;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\superadmin\ringkasan.blade.php ENDPATH**/ ?>