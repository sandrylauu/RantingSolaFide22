<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            padding: 20px;
            color: #333;
        }
        .kop {
            text-align: center;
            border-bottom: 3px solid #1a56db;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .kop h1 {
            font-size: 18px;
            margin: 0;
            color: #1a56db;
        }
        .kop h2 {
            font-size: 14px;
            margin: 5px 0;
        }
        .kop p {
            font-size: 9px;
            margin: 2px 0;
        }
        .judul {
            text-align: center;
            margin: 20px 0;
        }
        .judul h4 {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px;
        }
        th {
            background-color: #1a56db;
            color: white;
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .ringkasan {
            margin: 15px 0;
        }
        .ringkasan td {
            padding: 10px;
            font-weight: bold;
            text-align: center;
        }
        .bg-green { background-color: #dcfce7; }
        .bg-red { background-color: #fee2e2; }
        .bg-blue { background-color: #dbeafe; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .ttd {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .ttd div {
            width: 30%;
            text-align: center;
        }
        .garis {
            margin-top: 50px;
            border-top: 1px solid #000;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body>

<div class="kop">
    <h1>ANGKATAN MUDA GEREJA PROTESTAN MALUKU</h1>
    <h2>RANTING TORSINA</h2>
    <p>Jalan Raya Torsina No. 123, Kota Ambon, Maluku</p>
</div>

<div class="judul">
    <h4>LAPORAN KEUANGAN</h4>
    <p>Periode: Semua Transaksi yang Disetujui</p>
    <p>Tanggal Cetak: <?php echo e(date('d/m/Y H:i:s')); ?></p>
</div>

<div class="ringkasan">
    <table>
        <tr>
            <td width="33%" class="bg-green">Total Pemasukan<br><strong>Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></strong></td>
            <td width="33%" class="bg-red">Total Pengeluaran<br><strong>Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></strong></td>
            <td width="34%" class="bg-blue">Saldo Kas<br><strong>Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></strong></td>
        </tr>
    </table>
</div>

<table>
    <thead>
        <tr><th>No</th><th>Tanggal</th><th>Deskripsi</th><th>Kategori</th><th class="text-right">Jumlah</th><th>Tipe</th></tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="text-center"><?php echo e($index + 1); ?></td>
            <td><?php echo e($trx->transaction_date); ?></td>
            <td><?php echo e($trx->description); ?></td>
            <td><?php echo e($trx->category->name ?? '-'); ?></td>
            <td class="text-right">Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?></td>
            <td class="text-center"><?php echo e($trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<div class="ttd">
    <div><p>Mengetahui,<br>Ketua</p><div class="garis"></div></div>
    <div><p>Menyetujui,<br>Pembina</p><div class="garis"></div></div>
    <div><p>Dicetak oleh,<br>Bendahara</p><div class="garis"></div><p><?php echo e(Auth::user()->name); ?></p></div>
</div>

<div class="footer">
    <p>Sistem Informasi Keuangan Kas AMGPM - <?php echo e(date('Y')); ?></p>
</div>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\admin\laporan\pdf.blade.php ENDPATH**/ ?>