<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Arsip Keuangan - Superadmin</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: 'Times New Roman', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 3px 0;
            font-size: 11px;
        }
        .title {
            text-align: center;
            margin: 20px 0;
        }
        .title h2 {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
        }
        .title p {
            margin: 5px 0;
            font-size: 11px;
        }
        .info-row {
            margin: 10px 0;
            font-size: 11px;
        }
        .info-row table {
            width: 100%;
        }
        .summary {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }
        .summary table {
            width: 100%;
        }
        .summary td {
            padding: 5px;
        }
        .summary .label {
            font-weight: bold;
            width: 40%;
        }
        .summary .value {
            width: 60%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }
        th {
            background-color: #1e3a5f;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
        }
        td {
            font-size: 11px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .notes {
            margin: 20px 0;
            font-size: 10px;
        }
        .notes ul {
            margin: 5px 0;
            padding-left: 20px;
        }
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 30%;
            text-align: center;
            font-size: 10px;
        }
        .signature-line {
            margin-top: 40px;
            padding-top: 5px;
            border-top: 1px solid #000;
        }
        .watermark {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #999;
        }
        .badge-status {
            font-weight: bold;
            color: #1e3a5f;
        }
        .negative {
            color: red;
        }
        .role-badge {
            background-color: #1e3a5f;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>ANGKATAN MUDA GEREJA PROTESTAN MALUKU</h1>
        <h2>RANTING TORSINA</h2>
        <p>Jalan Raya Torsina No. 123, Kota Ambon, Maluku</p>
        <p>Telepon: (0911) 123456 | Email: amgpm.torsina@gmail.com</p>
    </div>

    <div class="title">
        <h2>LAPORAN KEUANGAN</h2>
        <p>Periode: Seluruh Transaksi yang Telah Disetujui</p>
        <p>Tanggal Cetak: <?php echo e(date('d F Y H:i:s')); ?></p>
    </div>

    <div class="info-row">
        <table>
            <tr>
                <td style="width: 50%;">
                    Dicetak Oleh: <strong><?php echo e(auth()->user()->name); ?></strong> 
                    <span class="role-badge">KETUA / SUPER ADMIN</span>
                </td>
                <td style="width: 50%; text-align: right;">
                    Status: <strong class="badge-status">DISETUJUI / APPROVED</strong>
                </td>
            </tr>
        </table>
    </div>

    <!-- Summary Cards -->
    <div class="summary">
        <table>
            <tr>
                <td class="label">TOTAL PEMASUKAN:</td>
                <td class="value">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td class="label">TOTAL PENGELUARAN:</td>
                <td class="value <?php if($totalPengeluaran > 0): ?> negative <?php endif; ?>">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></td>
            </tr>
            <tr style="border-top: 1px solid #ddd;">
                <td class="label" style="font-size: 13px;">SALDO KAS:</td>
                <td class="value" style="font-size: 13px; font-weight: bold; <?php if($saldo < 0): ?> color: red; <?php endif; ?>">
                    Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?>

                </td>
            </tr>
        </table>
    </div>

    <!-- Transactions Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 35%;">Deskripsi / Urusan</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 15%;">Jumlah (Rp)</th>
                <th style="width: 13%;">Tipe</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-center"><?php echo e($index + 1); ?></td>
                <td class="text-center"><?php echo e(\Carbon\Carbon::parse($trx->transaction_date ?? $trx->created_at)->format('d/m/Y')); ?></td>
                <td><?php echo e($trx->description); ?></td>
                <td><?php echo e($trx->category->name ?? '-'); ?></td>
                <td class="text-right">Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?></td>
                <td class="text-center"><?php echo e($trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="text-center">Tidak ada data transaksi</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <?php if($transactions->count() > 0): ?>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right"><strong>TOTAL KESELURUHAN:</strong></td>
                <td class="text-right"><strong>Rp <?php echo e(number_format($transactions->sum('amount'), 0, ',', '.')); ?></strong></td>
                <td></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

    <!-- Notes -->
    <div class="notes">
        <p><strong>Catatan:</strong></p>
        <ul>
            <li>Laporan ini merupakan seluruh transaksi keuangan yang telah disetujui oleh Ketua.</li>
            <li>Laporan ini dapat digunakan sebagai bukti pertanggungjawaban keuangan.</li>
            <li>Data dihasilkan secara otomatis dari sistem.</li>
            <li><strong>Laporan ini diverifikasi oleh Super Admin / Ketua.</strong></li>
        </ul>
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p>Mengetahui,</p>
            <p><strong>Ketua AMGPM</strong></p>
            <br><br><br>
            <div class="signature-line"></div>
            <p>(<?php echo e(auth()->user()->name); ?>)</p>
            <p><strong>Super Admin</strong></p>
        </div>
        <div class="signature-box">
            <p>Menyetujui,</p>
            <p><strong>Pembina AMGPM</strong></p>
            <br><br><br>
            <div class="signature-line"></div>
            <p>(_____________________)</p>
        </div>
        <div class="signature-box">
            <p>Dicetak oleh,</p>
            <p><strong>Bendahara</strong></p>
            <br><br><br>
            <div class="signature-line"></div>
            <p><?php echo e(auth()->user()->name); ?></p>
            <p><?php echo e(date('d/m/Y')); ?></p>
        </div>
    </div>

    <!-- Watermark / Footer -->
    <div class="watermark">
        Dokumen ini dibuat secara elektronik dari Sistem Informasi Keuangan Kas AMGPM Ranting Torsina<br>
        Kode Verifikasi: SA-<?php echo e(date('Ymd')); ?>-<?php echo e(strtoupper(substr(md5(rand()), 0, 8))); ?>

    </div>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\arsip\pdf-superadmin.blade.php ENDPATH**/ ?>