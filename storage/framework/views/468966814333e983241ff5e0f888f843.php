<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100">
    <nav class="bg-gradient-to-r from-blue-700 to-indigo-700 shadow-lg fixed w-full top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-white text-xl font-bold">Laporan Keuangan</h1>
                <div class="space-x-4">
                    <span class="text-white"><?php echo e(Auth::user()->name); ?></span>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-white hover:text-blue-200">Dashboard</a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-white hover:text-blue-200">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 pt-24 pb-8">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Laporan Keuangan</h2>
            
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
                    <i class="fas fa-arrow-up text-3xl mb-2"></i>
                    <p class="text-sm opacity-90">Total Pemasukan</p>
                    <p class="text-2xl font-bold">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></p>
                </div>
                <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-6 text-white">
                    <i class="fas fa-arrow-down text-3xl mb-2"></i>
                    <p class="text-sm opacity-90">Total Pengeluaran</p>
                    <p class="text-2xl font-bold">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></p>
                </div>
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-6 text-white">
                    <i class="fas fa-wallet text-3xl mb-2"></i>
                    <p class="text-sm opacity-90">Saldo Kas</p>
                    <p class="text-2xl font-bold">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></p>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mb-6 flex gap-3">
                <a href="<?php echo e(route('admin.laporan.pdf')); ?>" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                    <i class="fas fa-file-pdf mr-2"></i>Export PDF
                </a>
                <a href="<?php echo e(route('admin.laporan.excel')); ?>" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-file-excel mr-2"></i>Export Excel
                </a>
                <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                    <i class="fas fa-print mr-2"></i>Cetak
                </button>
            </div>

            <!-- Transactions Table -->
            <div class="overflow-x-auto">
                <table class="w-full" id="laporan-table">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Deskripsi</th>
                            <th class="p-3 text-left">Kategori</th>
                            <th class="p-3 text-left">Jumlah</th>
                            <th class="p-3 text-left">Tipe</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3"><?php echo e($trx->transaction_date); ?></td>
                            <td class="p-3"><?php echo e($trx->description); ?></td>
                            <td class="p-3"><?php echo e($trx->category->name ?? '-'); ?></td>
                            <td class="p-3">Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?></td>
                            <td class="p-3">
                                <?php if($trx->type == 'pemasukan'): ?>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Pemasukan</span>
                                <?php else: ?>
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Pengeluaran</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs"><?php echo e($trx->status); ?></span>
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
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            nav, .bg-indigo-600, .mb-6, .bg-gradient-to-r, .flex.gap-3 {
                display: none;
            }
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .rounded-xl {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            .container {
                padding: 0;
                margin: 0;
                width: 100%;
            }
        }
    </style>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\laporan\index.blade.php ENDPATH**/ ?>