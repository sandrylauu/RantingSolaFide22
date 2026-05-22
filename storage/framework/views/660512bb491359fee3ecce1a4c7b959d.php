<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Anggaran <?php echo e($tahun); ?></title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 14px;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
        }
        .summary {
            margin-bottom: 20px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .summary-table td {
            padding: 5px;
            border: 1px solid #ddd;
        }
        .section-title {
            background-color: #4CAF50;
            color: white;
            padding: 8px;
            margin: 15px 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }
        .section-title-red {
            background-color: #f44336;
            color: white;
            padding: 8px;
            margin: 15px 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .bg-gray {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .indent {
            padding-left: 20px;
        }
        .surplus-box {
            background-color: #9C27B0;
            color: white;
            padding: 10px;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ANGGARAN DAN REALISASI</h1>
        <h2>TAHUN ANGGARAN <?php echo e($tahun); ?></h2>
        <p>Dicetak: <?php echo e(date('d/m/Y H:i:s')); ?></p>
    </div>

    <!-- Summary Cards -->
    <div class="summary">
        <table class="summary-table">
            <tr>
                <td style="background-color: #4CAF50; color: white; font-weight: bold;">Anggaran Pendapatan</td>
                <td style="text-align: right; font-weight: bold;">Rp <?php echo e(number_format($totalBudgetedIncome, 0, ',', '.')); ?></td>
                <td style="background-color: #2196F3; color: white; font-weight: bold;">Realisasi Pendapatan</td>
                <td style="text-align: right; font-weight: bold;">Rp <?php echo e(number_format($totalRealizedIncome, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td style="background-color: #FF9800; color: white; font-weight: bold;">Anggaran Belanja</td>
                <td style="text-align: right; font-weight: bold;">Rp <?php echo e(number_format($totalBudgetedExpense, 0, ',', '.')); ?></td>
                <td style="background-color: #f44336; color: white; font-weight: bold;">Realisasi Belanja</td>
                <td style="text-align: right; font-weight: bold;">Rp <?php echo e(number_format($totalRealizedExpense, 0, ',', '.')); ?></td>
            </tr>
        </table>
    </div>

    <!-- Surplus Box -->
    <div class="surplus-box">
        <strong>SISA LEBIH / KEKURANGAN ANGGARAN TAHUN <?php echo e($tahun); ?></strong><br>
        <span style="font-size: 18px; font-weight: bold;">Rp <?php echo e(number_format($surplus, 0, ',', '.')); ?></span>
    </div>

    <!-- PENDAPATAN Section -->
    <div class="section-title">I. PENDAPATAN</div>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Kode</th>
                <th>Uraian</th>
                <th style="width: 20%;" class="text-right">Dianggarkan (Rp)</th>
                <th style="width: 20%;" class="text-right">Realisasi (Rp)</th>
                <th style="width: 10%;" class="text-center">%</th>
            </tr>
        </thead>
        <tbody>
            <?php $totalB = 0; $totalR = 0; ?>
            <?php $__currentLoopData = $incomeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $catB = $cat->items->sum('budgeted'); $catR = $cat->items->sum('realized'); $totalB += $catB; $totalR += $catR; ?>
                <tr style="background-color: #e8f5e9; font-weight: bold;">
                    <td><?php echo e($cat->code); ?></td>
                    <td><?php echo e($cat->name); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($catB, 0, ',', '.')); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($catR, 0, ',', '.')); ?></td>
                    <td class="text-center"><?php echo e($catB > 0 ? round(($catR / $catB) * 100) : 0); ?>%</td>
                </tr>
                <?php $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="padding-left: 20px;"><?php echo e($item->code); ?></td>
                    <td><?php echo e($item->name); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($item->budgeted, 0, ',', '.')); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($item->realized, 0, ',', '.')); ?></td>
                    <td class="text-center"><?php echo e($item->percentage); ?>%</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot style="background-color: #ddd; font-weight: bold;">
            <tr>
                <td colspan="2">TOTAL PENDAPATAN</td>
                <td class="text-right">Rp <?php echo e(number_format($totalB, 0, ',', '.')); ?></td>
                <td class="text-right">Rp <?php echo e(number_format($totalR, 0, ',', '.')); ?></td>
                <td class="text-center"><?php echo e($totalB > 0 ? round(($totalR / $totalB) * 100) : 0); ?>%</td>
            </tr>
        </tfoot>
    </table>

    <!-- BELANJA Section -->
    <div class="section-title-red">II. BELANJA</div>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Kode</th>
                <th>Uraian</th>
                <th style="width: 20%;" class="text-right">Dianggarkan (Rp)</th>
                <th style="width: 20%;" class="text-right">Realisasi (Rp)</th>
                <th style="width: 10%;" class="text-center">%</th>
            </tr>
        </thead>
        <tbody>
            <?php $totalBExp = 0; $totalRExp = 0; ?>
            <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $catB = $cat->items->sum('budgeted'); $catR = $cat->items->sum('realized'); $totalBExp += $catB; $totalRExp += $catR; ?>
                <tr style="background-color: #ffebee; font-weight: bold;">
                    <td><?php echo e($cat->code); ?></td>
                    <td><?php echo e($cat->name); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($catB, 0, ',', '.')); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($catR, 0, ',', '.')); ?></td>
                    <td class="text-center"><?php echo e($catB > 0 ? round(($catR / $catB) * 100) : 0); ?>%</td>
                </tr>
                <?php $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="padding-left: 20px;"><?php echo e($item->code); ?></td>
                    <td><?php echo e($item->name); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($item->budgeted, 0, ',', '.')); ?></td>
                    <td class="text-right">Rp <?php echo e(number_format($item->realized, 0, ',', '.')); ?></td>
                    <td class="text-center"><?php echo e($item->percentage); ?>%</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot style="background-color: #ddd; font-weight: bold;">
            <tr>
                <td colspan="2">TOTAL BELANJA</td>
                <td class="text-right">Rp <?php echo e(number_format($totalBExp, 0, ',', '.')); ?></td>
                <td class="text-right">Rp <?php echo e(number_format($totalRExp, 0, ',', '.')); ?></td>
                <td class="text-center"><?php echo e($totalBExp > 0 ? round(($totalRExp / $totalBExp) * 100) : 0); ?>%</td>
            </tr>
        </tfoot>
    </table>

    <!-- Perhitungan Surplus/Defisit -->
    <div class="surplus-box" style="margin-top: 20px; background-color: #9C27B0;">
        <strong>RINCIAN PERHITUNGAN SISA LEBIH ANGGARAN (SiLPA)</strong><br>
        <table style="width: 100%; margin-top: 10px; background-color: white; color: black;">
            <tr>
                <td style="width: 60%;">Jumlah Anggaran Pendapatan</td>
                <td style="width: 40%;" class="text-right">Rp <?php echo e(number_format($totalBudgetedIncome, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>Jumlah Realisasi Pendapatan</td>
                <td class="text-right">Rp <?php echo e(number_format($totalRealizedIncome, 0, ',', '.')); ?></td>
            </tr>
            <tr style="background-color: #e8f5e9;">
                <td><strong>SURPLUS/(DEFISIT) PENDAPATAN</strong></td>
                <td class="text-right"><strong>Rp <?php echo e(number_format($totalRealizedIncome - $totalBudgetedIncome, 0, ',', '.')); ?></strong></td>
            </tr>
            <tr><td colspan="2">&nbsp;</td></tr>
            <tr>
                <td>Jumlah Anggaran Belanja</td>
                <td class="text-right">Rp <?php echo e(number_format($totalBudgetedExpense, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>Jumlah Realisasi Belanja</td>
                <td class="text-right">Rp <?php echo e(number_format($totalRealizedExpense, 0, ',', '.')); ?></td>
            </tr>
            <tr style="background-color: #ffebee;">
                <td><strong>SURPLUS/(DEFISIT) BELANJA</strong></td>
                <td class="text-right"><strong>Rp <?php echo e(number_format($totalBudgetedExpense - $totalRealizedExpense, 0, ',', '.')); ?></strong></td>
            </tr>
            <tr><td colspan="2">&nbsp;</td></tr>
            <tr style="background-color: #e1bee7;">
                <td><strong>SISA LEBIH / KEKURANGAN ANGGARAN (SiLPA)</strong></td>
                <td class="text-right"><strong>Rp <?php echo e(number_format($surplus, 0, ',', '.')); ?></strong></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Sistem Informasi Keuangan Kas - Dicetak dari sistem</p>
    </div>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\superadmin\budget-pdf.blade.php ENDPATH**/ ?>