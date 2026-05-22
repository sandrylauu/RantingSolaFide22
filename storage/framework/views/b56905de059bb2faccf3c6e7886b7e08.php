<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Anggaran - Admin</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; padding: 20px; }
        .kop { text-align: center; border-bottom: 3px solid #1a56db; padding-bottom: 15px; margin-bottom: 20px; }
        .kop h1 { font-size: 16px; color: #1a56db; }
        .kop h2 { font-size: 13px; }
        .kop p { font-size: 9px; }
        .judul { text-align: center; margin: 15px 0; }
        .judul h4 { font-size: 13px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ccc; padding: 5px; }
        th { background-color: #1a56db; color: white; text-align: center; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bg-green { background-color: #dcfce7; }
        .bg-red { background-color: #fee2e2; }
        .bg-blue { background-color: #dbeafe; }
        .bg-purple { background-color: #e0e7ff; }
        .footer { margin-top: 20px; text-align: center; font-size: 8px; border-top: 1px solid #ccc; padding-top: 10px; }
        .ttd { margin-top: 30px; display: flex; justify-content: space-between; }
        .ttd div { width: 30%; text-align: center; }
        .garis { margin-top: 40px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto; }
    </style>
</head>
<body>

<div class="kop">
    <h1>ANGKATAN MUDA GEREJA PROTESTAN MALUKU</h1>
    <h2>RANTING TORSINA</h2>
    <p>Jalan Raya Torsina No. 123, Kota Ambon, Maluku</p>
</div>

<div class="judul">
    <h4>LAPORAN ANGGARAN PENDAPATAN DAN BELANJA</h4>
    <p>TAHUN ANGGARAN <?php echo e($tahun); ?></p>
</div>

<table width="100%">
    <tr><td class="bg-green text-center"><strong>Anggaran Pendapatan</strong><br>Rp <?php echo e(number_format($totalBudgetedIncome, 0, ',', '.')); ?></td>
        <td class="bg-blue text-center"><strong>Realisasi Pendapatan</strong><br>Rp <?php echo e(number_format($totalRealizedIncome, 0, ',', '.')); ?></td>
        <td class="bg-red text-center"><strong>Anggaran Belanja</strong><br>Rp <?php echo e(number_format($totalBudgetedExpense, 0, ',', '.')); ?></td>
        <td class="bg-blue text-center"><strong>Realisasi Belanja</strong><br>Rp <?php echo e(number_format($totalRealizedExpense, 0, ',', '.')); ?></td>
    </tr>
    <tr><td colspan="4" class="bg-purple text-center"><strong>Sisa Lebih/Kekurangan</strong><br>Rp <?php echo e(number_format($surplus, 0, ',', '.')); ?></td></tr>
</table>

<h4>I. PENDAPATAN</h4>
<table>
    <thead><tr><th>Kode</th><th>Uraian</th><th class="text-right">Dianggarkan</th><th class="text-right">Realisasi</th><th class="text-center">%</th></tr></thead>
    <tbody>
        <?php $totalB=0; $totalR=0; ?>
        <?php $__currentLoopData = $incomeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $catB=$cat->items->sum('budgeted'); $catR=$cat->items->sum('realized'); $totalB+=$catB; $totalR+=$catR; ?>
            <tr style="background:#f8f9fa;"><td><strong><?php echo e($cat->code); ?></strong></td><td colspan="4"><strong><?php echo e($cat->name); ?></strong> (Total: Rp <?php echo e(number_format($catB,0,',','.')); ?>)</td></tr>
            <?php $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td style="padding-left:15px;"><?php echo e($item->code); ?></td><td><?php echo e($item->name); ?></td><td class="text-right">Rp <?php echo e(number_format($item->budgeted,0,',','.')); ?></td><td class="text-right">Rp <?php echo e(number_format($item->realized,0,',','.')); ?></td><td class="text-center"><?php echo e($item->percentage); ?>%</td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot style="background:#e5e7eb;"><tr><td colspan="2"><strong>TOTAL PENDAPATAN</strong></td><td class="text-right"><strong>Rp <?php echo e(number_format($totalB,0,',','.')); ?></strong></td><td class="text-right"><strong>Rp <?php echo e(number_format($totalR,0,',','.')); ?></strong></td><td class="text-center"><?php echo e($totalB>0?round(($totalR/$totalB)*100):0); ?>%</td></tr></tfoot>
</table>

<h4>II. BELANJA</h4>
<table>
    <thead><tr><th>Kode</th><th>Uraian</th><th class="text-right">Dianggarkan</th><th class="text-right">Realisasi</th><th class="text-center">%</th></tr></thead>
    <tbody>
        <?php $totalBExp=0; $totalRExp=0; ?>
        <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $catB=$cat->items->sum('budgeted'); $catR=$cat->items->sum('realized'); $totalBExp+=$catB; $totalRExp+=$catR; ?>
            <tr style="background:#f8f9fa;"><td><strong><?php echo e($cat->code); ?></strong></td><td colspan="4"><strong><?php echo e($cat->name); ?></strong> (Total: Rp <?php echo e(number_format($catB,0,',','.')); ?>)</td></tr>
            <?php $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td style="padding-left:15px;"><?php echo e($item->code); ?></td><td><?php echo e($item->name); ?></td><td class="text-right">Rp <?php echo e(number_format($item->budgeted,0,',','.')); ?></td><td class="text-right">Rp <?php echo e(number_format($item->realized,0,',','.')); ?></td><td class="text-center"><?php echo e($item->percentage); ?>%</td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot style="background:#e5e7eb;"><tr><td colspan="2"><strong>TOTAL BELANJA</strong></td><td class="text-right"><strong>Rp <?php echo e(number_format($totalBExp,0,',','.')); ?></strong></td><td class="text-right"><strong>Rp <?php echo e(number_format($totalRExp,0,',','.')); ?></strong></td><td class="text-center"><?php echo e($totalBExp>0?round(($totalRExp/$totalBExp)*100):0); ?>%</td></tr></tfoot>
</table>

<div class="ttd">
    <div><p>Mengetahui,<br>Ketua</p><div class="garis"></div></div>
    <div><p>Menyetujui,<br>Pembina</p><div class="garis"></div></div>
    <div><p>Dicetak oleh,<br>Bendahara</p><div class="garis"></div><p><?php echo e(Auth::user()->name); ?></p></div>
</div>

<div class="footer"><p>Sistem Informasi Keuangan Kas AMGPM - <?php echo e(date('Y')); ?></p></div>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\admin\budget-pdf.blade.php ENDPATH**/ ?>