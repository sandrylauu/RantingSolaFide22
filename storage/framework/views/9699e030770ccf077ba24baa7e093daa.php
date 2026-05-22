<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Arsip Keuangan - <?php echo e(date('Y')); ?></title>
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
        
        /* Kop Surat */
        .kop {
            text-align: center;
            border-bottom: 3px solid #1a56db;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .kop h1 {
            font-size: 24px;
            margin: 0;
            color: #1a56db;
            letter-spacing: 2px;
        }
        .kop h2 {
            font-size: 16px;
            margin: 5px 0;
            color: #333;
        }
        .kop h3 {
            font-size: 14px;
            margin: 3px 0;
            color: #555;
        }
        .kop p {
            font-size: 10px;
            margin: 2px 0;
            color: #666;
        }
        .garis-bawah {
            border-bottom: 1px solid #000;
            margin-top: 5px;
        }
        
        /* Judul Laporan */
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
        
        /* Info Periode */
        .info-periode {
            margin: 15px 0;
            font-size: 10px;
        }
        .info-periode table {
            width: 100%;
        }
        
        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 6px;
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
        
        /* Ringkasan */
        .ringkasan {
            margin: 15px 0;
            padding: 10px;
            background-color: #f3f4f6;
            border-radius: 5px;
        }
        .ringkasan table {
            margin: 0;
            background: transparent;
        }
        .ringkasan td {
            border: none;
            padding: 5px;
        }
        
        /* Tanda Tangan */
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
            font-size: 10px;
        }
        .ttd .garis {
            margin-top: 40px;
            border-top: 1px solid #000;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            color: #666;
        }
        
        /* Badge */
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
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="kop">
        <h1>LEMBAGA KAS KEUSKUPAN</h1>
        <h2>SEKRETARIAT KAS KEHANGAN</h2>
        <h3>Jl. Contoh Alamat No. 123, Kota Contoh, Provinsi Contoh</h3>
        <p>Telepon: (021) 12345678 | Email: info@kaskeuangan.com | Website: www.kaskeuangan.com</p>
        <div class="garis-bawah"></div>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        <h4>ARSIP KEUANGAN</h4>
        <p>Periode: Seluruh Transaksi yang Telah Disetujui</p>
        <p>Tanggal Cetak: <?php echo e(date('d F Y H:i:s')); ?></p>
    </div>

    <!-- INFO PERIODE -->
    <div class="info-periode">
        <table>
            <tr>
                <td width="50%">Dicetak Oleh: <?php echo e(Auth::user()->name); ?></td>
                <td width="50%" class="text-right">Status: <strong>Disetujui / Approved</strong></td>
            </tr>
        </table>
    </div>

    <!-- TABEL RINGKASAN -->
    <div class="ringkasan">
        <table>
            <tr style="background-color: #e5e7eb;">
                <td width="33%"><strong>Total Pemasukan</strong></td>
                <td width="33%"><strong>Total Pengeluaran</strong></td>
                <td width="34%"><strong>Saldo Kas</strong></td>
            </tr>
            <tr>
                <td class="text-green" style="font-size: 14px;"><strong>Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></strong></td>
                <td class="text-red" style="font-size: 14px;"><strong>Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></strong></td>
                <td style="font-size: 14px; color: #1a56db;"><strong>Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></strong></td>
            </tr>
        </table>
    </div>

    <!-- TABEL DETAIL TRANSAKSI -->
    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="30%">Deskripsi / Uraian</th>
                <th width="15%">Kategori</th>
                <th width="15%">Jumlah (Rp)</th>
                <th width="10%">Tipe</th>
                <th width="8%">Status</th>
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
                <td class="text-center"><?php echo e($trx->status); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="text-center">Belum ada transaksi yang disetujui</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <tfoot style="background-color: #f3f4f6; font-weight: bold;">
            <tr>
                <td colspan="4" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right">Rp <?php echo e(number_format($totalPemasukan + $totalPengeluaran, 0, ',', '.')); ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <!-- CATATAN -->
    <div style="margin-top: 15px; font-size: 9px; background-color: #fef3c7; padding: 8px; border-radius: 5px;">
        <strong><i class="fa-regular fa-note-sticky"></i> Catatan:</strong><br>
        - Arsip ini memuat seluruh transaksi keuangan yang telah disetujui oleh Ketua.<br>
        - Laporan ini dapat digunakan sebagai bukti pertanggungjawaban keuangan.<br>
        - Data diperbarui secara otomatis dari sistem.
    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        <div class="ttd-kiri">
            <p>Mengetahui,</p>
            <p><strong>Ketua Lembaga</strong></p>
            <br><br><br>
            <div class="garis" style="width: 70%;"></div>
            <p>(_____________________)</p>
            <p>Nama Lengkap</p>
        </div>
        <div class="ttd-kanan">
            <p>Dicetak oleh,</p>
            <p><strong>Administrator</strong></p>
            <br><br><br>
            <div class="garis" style="width: 70%;"></div>
            <p><?php echo e(Auth::user()->name); ?></p>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Dokumen ini dicetak secara elektronik dari Sistem Informasi Keuangan Kas - <?php echo e(date('Y')); ?></p>
        <p>Dokumen sah tanpa tanda tangan basah</p>
    </div>

</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\arsip\pdf.blade.php ENDPATH**/ ?>