<?php $__env->startSection('title', 'Budget vs Actual - Super Admin'); ?>
<?php $__env->startSection('active_budget', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Budget vs Actual Dashboard</h1>
            <p class="text-gray-500 mt-1">Perbandingan Anggaran vs Realisasi per pos anggaran</p>
        </div>
        <div class="flex items-center space-x-4">
            <select id="yearSelect" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 bg-white">
                <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($y == $year ? 'selected' : ''); ?>>Tahun <?php echo e($y); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <a href="<?php echo e(route('superadmin.budget-vs-actual.export', ['year' => $year])); ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm font-semibold flex items-center gap-2 shadow-md">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Anggaran</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">Rp <?php echo e(number_format($totalBudgeted, 0, ',', '.')); ?></h3>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-calculator text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Total Realisasi</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">Rp <?php echo e(number_format($totalRealized, 0, ',', '.')); ?></h3>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Selisih</p>
                    <h3 class="text-2xl font-bold <?php echo e($totalSelisih >= 0 ? 'text-green-600' : 'text-red-600'); ?> mt-2">
                        Rp <?php echo e(number_format($totalSelisih, 0, ',', '.')); ?>

                    </h3>
                </div>
                <div class="bg-<?php echo e($totalSelisih >= 0 ? 'green' : 'red'); ?>-100 rounded-full p-3">
                    <i class="fas fa-<?php echo e($totalSelisih >= 0 ? 'arrow-up' : 'arrow-down'); ?> text-<?php echo e($totalSelisih >= 0 ? 'green' : 'red'); ?>-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">% Realisasi</p>
                    <h3 class="text-2xl font-bold <?php echo e($totalPercentage >= 80 ? 'text-green-600' : 'text-red-600'); ?> mt-2">
                        <?php echo e($totalPercentage); ?>%
                    </h3>
                </div>
                <div class="bg-<?php echo e($totalPercentage >= 80 ? 'green' : 'red'); ?>-100 rounded-full p-3">
                    <i class="fas fa-percentage text-<?php echo e($totalPercentage >= 80 ? 'green' : 'red'); ?>-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget vs Actual Table -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 text-lg">
                <i class="fas fa-chart-bar text-blue-500 mr-2"></i>
                Detail Budget vs Actual - Tahun <?php echo e($year); ?>

            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">KODE</th>
                        <th class="text-left py-3 text-gray-600 font-semibold text-sm">URAIAN</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">ANGGARAN</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">REALISASI</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">SELISIH</th>
                        <th class="text-right py-3 text-gray-600 font-semibold text-sm">% REALISASI</th>
                        <th class="text-center py-3 text-gray-600 font-semibold text-sm">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 text-sm font-mono text-gray-600"><?php echo e($item['code']); ?></td>
                        <td class="py-3 text-sm text-gray-800"><?php echo e($item['name']); ?></td>
                        <td class="py-3 text-sm text-right text-gray-600">Rp <?php echo e(number_format($item['budgeted'], 0, ',', '.')); ?></td>
                        <td class="py-3 text-sm text-right text-gray-600">Rp <?php echo e(number_format($item['realized'], 0, ',', '.')); ?></td>
                        <td class="py-3 text-sm text-right font-semibold <?php echo e($item['selisih'] >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($item['selisih'], 0, ',', '.')); ?>

                        </td>
                        <td class="py-3 text-sm text-right font-semibold <?php echo e($item['percentage'] >= 80 ? 'text-green-600' : 'text-red-600'); ?>">
                            <?php echo e($item['percentage']); ?>%
                        </td>
                        <td class="py-3 text-center">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($item['status_class']); ?>">
                                <?php echo e($item['status']); ?>

                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p class="text-sm">Belum ada data anggaran untuk tahun <?php echo e($year); ?></p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Section -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-2xl p-4">
        <div class="flex items-start space-x-3">
            <i class="fas fa-info-circle text-blue-500 text-lg mt-0.5"></i>
            <div>
                <p class="text-sm text-blue-800 font-semibold">Informasi Status</p>
                <p class="text-xs text-blue-600 mt-1">
                    🔴 Melebihi target: Target 0, Realisasi > 0 | 
                    🔴 Kurang target: Realisasi < 80% | 
                    ⚠️ Underspending: Realisasi 80-99% | 
                    ✅ Tepat target: Realisasi = 100% | 
                    🟢 Overspending: Realisasi > 100% |
                    ⚪ Tidak ada anggaran: Target 0, Realisasi 0
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('yearSelect').addEventListener('change', function() {
    window.location.href = '<?php echo e(route('superadmin.budget-vs-actual')); ?>?year=' + this.value;
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/superadmin/budget-vs-actual.blade.php ENDPATH**/ ?>