

<?php $__env->startSection('title', 'Laporan Realisasi Anggaran'); ?>
<?php $__env->startSection('active_budget_report', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Laporan Realisasi Anggaran</h1>
                    <p class="text-gray-500 mt-1">Perbandingan anggaran dan realisasi tahun <?php echo e($tahun); ?></p>
                </div>
                <div class="flex items-center space-x-3">
                    <select id="tahunSelect" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5">
                        <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year); ?>" <?php echo e($tahun == $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    
                    <a href="<?php echo e(route('superadmin.budget.year.report', ['tahun' => $tahun - 1])); ?>" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center space-x-2">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Tahun Lalu</span>
                    </a>
                    
                    <a href="<?php echo e(route('superadmin.budget.pdf', ['tahun' => $tahun])); ?>" 
                       class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center space-x-2">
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

        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up text-white text-sm"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">PENDAPATAN</h3>
                </div>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                    <?php echo e($incomeCategories->sum(fn($c) => $c->items->count())); ?> item
                </span>
            </div>
            
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-green-50 border-b border-gray-200">
                                <th class="p-3 text-left text-xs font-semibold text-gray-500 uppercase w-24">Kode</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-500 uppercase">Uraian</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-36">Anggaran (Rp)</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-36">Realisasi (Rp)</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-36">Selisih (Rp)</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-24">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalPendapatanAnggaran = 0;
                                $totalPendapatanRealisasi = 0;
                            ?>
                            
                            <?php $__currentLoopData = $incomeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $catBudgeted = $cat->items->sum('budgeted');
                                    $catRealized = $cat->items->sum('realized');
                                    $totalPendapatanAnggaran += $catBudgeted;
                                    $totalPendapatanRealisasi += $catRealized;
                                ?>
                                
                                <tr class="bg-green-50/50 border-t border-green-100">
                                    <td class="p-3 font-semibold text-green-800"><?php echo e($cat->code); ?></td>
                                    <td colspan="5" class="p-3 font-semibold text-green-800">
                                        <?php echo e($cat->name); ?>

                                        <span class="text-xs font-normal text-gray-500 ml-2">
                                            (Anggaran: Rp <?php echo e(number_format($catBudgeted, 0, ',', '.')); ?> | Realisasi: Rp <?php echo e(number_format($catRealized, 0, ',', '.')); ?>)
                                        </span>
                                    </td>
                                </tr>
                                
                                <?php $__empty_1 = true; $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $selisih = $item->realized - $item->budgeted;
                                        $persen = $item->budgeted > 0 ? round(($item->realized / $item->budgeted) * 100) : 0;
                                    ?>
                                    <tr class="border-t border-gray-100 hover:bg-gray-50 transition">
                                        <td class="p-3 pl-8 text-gray-500 text-xs"><?php echo e($item->code); ?></td>
                                        <td class="p-3 text-gray-700"><?php echo e($item->name); ?></td>
                                        <td class="p-3 text-right text-gray-600">Rp <?php echo e(number_format($item->budgeted, 0, ',', '.')); ?></td>
                                        <td class="p-3 text-right text-gray-800 font-medium">Rp <?php echo e(number_format($item->realized, 0, ',', '.')); ?></td>
                                        <td class="p-3 text-right <?php echo e($selisih >= 0 ? 'text-green-600' : 'text-red-500'); ?>">
                                            <?php echo e($selisih >= 0 ? '+' : ''); ?>Rp <?php echo e(number_format(abs($selisih), 0, ',', '.')); ?>

                                        </td>
                                        <td class="p-3 text-right">
                                            <div class="flex items-center justify-end space-x-1">
                                                <div class="w-12 bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                                    <div class="h-full <?php echo e($persen >= 100 ? 'bg-green-500' : 'bg-yellow-500'); ?>" style="width: <?php echo e(min($persen, 100)); ?>%"></div>
                                                </div>
                                                <span class="text-xs <?php echo e($persen >= 100 ? 'text-green-600' : 'text-yellow-600'); ?>"><?php echo e($persen); ?>%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr class="border-t border-gray-100">
                                        <td colspan="6" class="p-4 text-center text-gray-400 italic">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="bg-green-100 border-t-2 border-green-200">
                            <tr>
                                <td colspan="2" class="p-3 font-bold text-gray-800">TOTAL PENDAPATAN</td>
                                <td class="p-3 text-right font-bold text-green-700">Rp <?php echo e(number_format($totalPendapatanAnggaran, 0, ',', '.')); ?></td>
                                <td class="p-3 text-right font-bold text-green-700">Rp <?php echo e(number_format($totalPendapatanRealisasi, 0, ',', '.')); ?></td>
                                <td class="p-3 text-right font-bold <?php echo e(($totalPendapatanRealisasi - $totalPendapatanAnggaran) >= 0 ? 'text-green-700' : 'text-red-700'); ?>">
                                    <?php echo e(($totalPendapatanRealisasi - $totalPendapatanAnggaran) >= 0 ? '+' : ''); ?>

                                    Rp <?php echo e(number_format(abs($totalPendapatanRealisasi - $totalPendapatanAnggaran), 0, ',', '.')); ?>

                                </td>
                                <td class="p-3 text-right font-bold text-green-700">
                                    <?php echo e($totalPendapatanAnggaran > 0 ? round(($totalPendapatanRealisasi / $totalPendapatanAnggaran) * 100) : 0); ?>%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-white text-sm"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">BELANJA</h3>
                </div>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                    <?php echo e($expenseCategories->sum(fn($c) => $c->items->count())); ?> item
                </span>
            </div>
            
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-red-50 border-b border-gray-200">
                                <th class="p-3 text-left text-xs font-semibold text-gray-500 uppercase w-24">Kode</th>
                                <th class="p-3 text-left text-xs font-semibold text-gray-500 uppercase">Uraian</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-36">Anggaran (Rp)</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-36">Realisasi (Rp)</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-36">Selisih (Rp)</th>
                                <th class="p-3 text-right text-xs font-semibold text-gray-500 uppercase w-24">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalBelanjaAnggaran = 0;
                                $totalBelanjaRealisasi = 0;
                            ?>
                            
                            <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $catBudgeted = $cat->items->sum('budgeted');
                                    $catRealized = $cat->items->sum('realized');
                                    $totalBelanjaAnggaran += $catBudgeted;
                                    $totalBelanjaRealisasi += $catRealized;
                                ?>
                                
                                <tr class="bg-red-50/50 border-t border-red-100">
                                    <td class="p-3 font-semibold text-red-800"><?php echo e($cat->code); ?></td>
                                    <td colspan="5" class="p-3 font-semibold text-red-800">
                                        <?php echo e($cat->name); ?>

                                        <span class="text-xs font-normal text-gray-500 ml-2">
                                            (Anggaran: Rp <?php echo e(number_format($catBudgeted, 0, ',', '.')); ?> | Realisasi: Rp <?php echo e(number_format($catRealized, 0, ',', '.')); ?>)
                                        </span>
                                    </td>
                                </tr>
                                
                                <?php $__empty_1 = true; $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $selisih = $item->realized - $item->budgeted;
                                        $persen = $item->budgeted > 0 ? round(($item->realized / $item->budgeted) * 100) : 0;
                                    ?>
                                    <tr class="border-t border-gray-100 hover:bg-gray-50 transition">
                                        <td class="p-3 pl-8 text-gray-500 text-xs"><?php echo e($item->code); ?></td>
                                        <td class="p-3 text-gray-700"><?php echo e($item->name); ?></td>
                                        <td class="p-3 text-right text-gray-600">Rp <?php echo e(number_format($item->budgeted, 0, ',', '.')); ?></td>
                                        <td class="p-3 text-right text-gray-800 font-medium">Rp <?php echo e(number_format($item->realized, 0, ',', '.')); ?></td>
                                        <td class="p-3 text-right <?php echo e($selisih <= 0 ? 'text-green-600' : 'text-red-500'); ?>">
                                            <?php echo e($selisih <= 0 ? '' : '+'); ?>Rp <?php echo e(number_format(abs($selisih), 0, ',', '.')); ?>

                                        </td>
                                        <td class="p-3 text-right">
                                            <div class="flex items-center justify-end space-x-1">
                                                <div class="w-12 bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                                    <div class="h-full <?php echo e($persen <= 100 ? 'bg-green-500' : 'bg-red-500'); ?>" style="width: <?php echo e(min($persen, 100)); ?>%"></div>
                                                </div>
                                                <span class="text-xs <?php echo e($persen <= 100 ? 'text-green-600' : 'text-red-600'); ?>"><?php echo e($persen); ?>%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr class="border-t border-gray-100">
                                        <td colspan="6" class="p-4 text-center text-gray-400 italic">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="bg-red-100 border-t-2 border-red-200">
                            <tr>
                                <td colspan="2" class="p-3 font-bold text-gray-800">TOTAL BELANJA</td>
                                <td class="p-3 text-right font-bold text-red-700">Rp <?php echo e(number_format($totalBelanjaAnggaran, 0, ',', '.')); ?></td>
                                <td class="p-3 text-right font-bold text-red-700">Rp <?php echo e(number_format($totalBelanjaRealisasi, 0, ',', '.')); ?></td>
                                <td class="p-3 text-right font-bold <?php echo e(($totalBelanjaRealisasi - $totalBelanjaAnggaran) <= 0 ? 'text-green-700' : 'text-red-700'); ?>">
                                    <?php echo e(($totalBelanjaRealisasi - $totalBelanjaAnggaran) <= 0 ? '' : '+'); ?>

                                    Rp <?php echo e(number_format(abs($totalBelanjaRealisasi - $totalBelanjaAnggaran), 0, ',', '.')); ?>

                                </td>
                                <td class="p-3 text-right font-bold text-red-700">
                                    <?php echo e($totalBelanjaAnggaran > 0 ? round(($totalBelanjaRealisasi / $totalBelanjaAnggaran) * 100) : 0); ?>%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <?php
            $saldoAkhir = $totalPendapatanRealisasi - $totalBelanjaRealisasi;
            $totalAnggaran = $totalPendapatanAnggaran + $totalBelanjaAnggaran;
            $totalRealisasi = $totalPendapatanRealisasi + $totalBelanjaRealisasi;
            $serapan = $totalAnggaran > 0 ? ($totalRealisasi / $totalAnggaran) * 100 : 0;
        ?>

        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg overflow-hidden mt-4">
            <div class="p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-pie text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">REALISASI ANGGARAN TAHUN <?php echo e($tahun); ?></p>
                        <h2 class="text-2xl md:text-3xl font-bold text-white">
                            Rp <?php echo e(number_format($saldoAkhir, 0, ',', '.')); ?>

                            <span class="text-lg ml-2 <?php echo e($saldoAkhir >= 0 ? 'text-green-300' : 'text-red-300'); ?>">
                                (<?php echo e($saldoAkhir >= 0 ? 'SURPLUS' : 'DEFISIT'); ?>)
                            </span>
                        </h2>
                    </div>
                </div>
                
                <div class="flex flex-col items-end">
                    <div class="flex items-center space-x-4 text-sm">
                        <div>
                            <p class="text-blue-100">Total Anggaran</p>
                            <p class="text-white font-semibold">Rp <?php echo e(number_format($totalAnggaran, 0, ',', '.')); ?></p>
                        </div>
                        <div class="w-px h-8 bg-white/30"></div>
                        <div>
                            <p class="text-blue-100">Total Realisasi</p>
                            <p class="text-white font-semibold">Rp <?php echo e(number_format($totalRealisasi, 0, ',', '.')); ?></p>
                        </div>
                    </div>
                    <div class="mt-2 w-full bg-white/20 rounded-full h-2 overflow-hidden">
                        <div class="bg-white h-full rounded-full" style="width: <?php echo e(min($serapan, 100)); ?>%"></div>
                    </div>
                    <p class="text-xs text-blue-200 mt-1">Serapan anggaran: <?php echo e(round($serapan, 1)); ?>%</p>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center text-xs text-gray-400">
            <p>Laporan Realisasi Anggaran Tahun <?php echo e($tahun); ?> - Dicetak dari Sistem Informasi Keuangan AMGPM Ranting Torsina pada <?php echo e(date('d/m/Y H:i:s')); ?></p>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-gradient-to-r {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        button, .bg-red-600, .bg-indigo-600, #tahunSelect, .bg-gray-600 {
            display: none !important;
        }
        body {
            background: white;
        }
        .shadow-lg, .shadow-sm {
            box-shadow: none !important;
        }
    }
</style>

<script>
    // Script buat nge-handle dropdown ganti tahun
    document.getElementById('tahunSelect').addEventListener('change', function() {
        let selectedYear = this.value;
        let baseRoute = "<?php echo e(route('superadmin.budget.year.report', ['tahun' => '__TAHUN__'])); ?>";
        window.location.href = baseRoute.replace('__TAHUN__', selectedYear);
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/superadmin/budget.blade.php ENDPATH**/ ?>