<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica', 'Arial', 'Times New Roman', sans-serif;
            font-size: 11px;
            padding: 20px;
            color: #333;
        }
        
        /* KOP SURAT */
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
            letter-spacing: 2px;
        }
        .kop h2 {
            font-size: 14px;
            margin: 5px 0;
            color: #333;
        }
        .kop p {
            font-size: 9px;
            margin: 2px 0;
            color: #666;
        }
        .garis-bawah {
            border-bottom: 1px solid #000;
            margin-top: 5px;
        }
        
        /* JUDUL LAPORAN */
        .judul-laporan {
            text-align: center;
            margin: 20px 0;
        }
        .judul-laporan h4 {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .judul-laporan p {
            font-size: 10px;
        }
        
        /* INFO PERIODE */
        .info-periode {
            margin: 15px 0;
            font-size: 10px;
        }
        .info-periode table {
            width: 100%;
        }
        
        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 9px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 4px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #1a56db;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-green {
            color: #15803d;
        }
        .text-red {
            color: #b91c1c;
        }
        
        /* RINGKASAN */
        .ringkasan {
            margin: 15px 0;
        }
        .ringkasan table {
            margin: 0;
        }
        .ringkasan td {
            padding: 10px;
            font-weight: bold;
        }
        .box-green {
            background-color: #dcfce7;
            border-left: 4px solid #22c55e;
        }
        .box-red {
            background-color: #fee2e2;
            border-left: 4px solid #ef4444;
        }
        .box-blue {
            background-color: #dbeafe;
            border-left: 4px solid #3b82f6;
        }
        
        /* TANDA TANGAN */
        .ttd {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .ttd-kiri, .ttd-kanan {
            width: 45%;
            text-align: center;
        }
        .ttd p {
            margin: 5px 0;
            font-size: 9px;
        }
        .garis-ttd {
            margin-top: 40px;
            border-top: 1px solid #000;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* FOOTER */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            color: #666;
        }
        
        .badge-pemasukan {
            background-color: #dcfce7;
            color: #15803d;
            padding: 2px 6px;
            border-radius: 10px;
            display: inline-block;
        }
        .badge-pengeluaran {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 2px 6px;
            border-radius: 10px;
            display: inline-block;
        }
        .watermark {
            position: fixed;
            bottom: 100px;
            left: 0;
            right: 0;
            text-align: center;
            opacity: 0.04;
            font-size: 50px;
            transform: rotate(-45deg);
            pointer-events: none;
        }
    </style>
</head>
<body>

<div class="watermark">LAPORAN KEUANGAN</div>

<!-- KOP SURAT -->
<div class="kop">
    <h1>ANGKATAN MUDA GEREJA PROTESTAN MALUKU</h1>
    <h2>RANTING TORSINA</h2>
    <p>Jalan Raya Torsina No. 123, Kota Ambon, Maluku</p>
    <p>Telepon: (0911) 123456 | Email: amgpm@torsina.ac.id</p>
    <div class="garis-bawah"></div>
</div>

<!-- JUDUL LAPORAN -->
<div class="judul-laporan">
    <h4>LAPORAN KEUANGAN</h4>
    <p>Periode: Seluruh Transaksi yang Telah Disetujui</p>
    <p>Tanggal Cetak: <?php echo e(date('d F Y H:i:s')); ?></p>
</div>

<!-- INFO PERIODE -->
<div class="info-periode">
    <table>
        <tr>
            <td width="50%">Dicetak Oleh: <?php echo e(Auth::user()->name); ?> (Bendahara)</td>
            <td width="50%" class="text-right">Status: <strong>Disetujui / Approved</strong></td>
        </tr>
    </table>
</div>

<!-- TABEL RINGKASAN -->
<div class="ringkasan">
    <table>
        <tr>
            <td width="33%" class="box-green">
                📈 TOTAL PEMASUKAN<br>
                <span style="font-size: 16px;">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></span>
            </td>
            <td width="33%" class="box-red">
                📉 TOTAL PENGELUARAN<br>
                <span style="font-size: 16px;">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></span>
            </td>
            <td width="34%" class="box-blue">
                💰 SALDO KAS<br>
                <span style="font-size: 16px;">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></span>
            </td>
        </tr>
    </table>
</div>

<!-- TABEL DETAIL TRANSAKSI -->
<table>
    <thead>
        <tr>
            <th class="text-center" width="5%">No</th>
            <th width="12%">Tanggal</th>
            <th width="35%">Deskripsi / Uraian</th>
            <th width="15%">Kategori</th>
            <th width="15%">Jumlah (Rp)</th>
            <th width="10%">Tipe</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="text-center"><?php echo e($index + 1); ?></td>
            <td><?php echo e(\Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y')); ?></td>
            <td><?php echo e($trx->description); ?></td>
            <td><?php echo e($trx->category->name ?? '-'); ?></td>
            <td class="text-right"><?php echo e(number_format($trx->amount, 0, ',', '.')); ?></td>
            <td class="text-center">
                <?php if($trx->type == 'pemasukan'): ?>
                    <span class="badge-pemasukan">Pemasukan</span>
                <?php else: ?>
                    <span class="badge-pengeluaran">Pengeluaran</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="6" class="text-center">Belum ada transaksi yang disetujui</td>
        </tr>
        <?php endif; ?>
    </tbody>
    <tfoot style="background-color: #f3f4f6; font-weight: bold;">
        <tr>
            <td colspan="4" class="text-right">TOTAL KESELURUHAN</td>
            <td class="text-right">Rp <?php echo e(number_format($totalPemasukan + $totalPengeluaran, 0, ',', '.')); ?></td>
            <td></td>
        </tr>
    </tfoot>
</table>

<!-- CATATAN -->
<div style="margin-top: 15px; font-size: 9px; background-color: #fef3c7; padding: 8px; border-radius: 5px;">
    <strong>📝 Catatan:</strong><br>
    - Laporan ini memuat seluruh transaksi keuangan yang telah disetujui oleh Ketua.<br>
    - Laporan ini dapat digunakan sebagai bukti pertanggungjawaban keuangan.<br>
    - Data diperbarui secara otomatis dari sistem.
</div>

<!-- TANDA TANGAN -->
<div class="ttd">
    <div class="ttd-kiri">
        <p>Mengetahui,</p>
        <p><strong>Ketua AMGPM</strong></p>
        <div class="garis-ttd"></div>
        <p>(_____________________)</p>
        <p>Nama Lengkap</p>
    </div>
    <div class="ttd-kiri">
        <p>Menyetujui,</p>
        <p><strong>Pembina AMGPM</strong></p>
        <div class="garis-ttd"></div>
        <p>(_____________________)</p>
        <p>Nama Lengkap</p>
    </div>
    <div class="ttd-kanan">
        <p>Dicetak oleh,</p>
        <p><strong>Bendahara</strong></p>
        <div class="garis-ttd"></div>
        <p><?php echo e(Auth::user()->name); ?></p>
        <p><?php echo e(date('d/m/Y')); ?></p>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>Dokumen ini dicetak secara elektronik dari Sistem Informasi Keuangan Kas AMGPM Ranting Torsina</p>
    <p>Kode Verifikasi: LAP-<?php echo e(date('YmdHis')); ?></p>
</div>

</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/laporan/pdf.blade.php ENDPATH**/ ?>