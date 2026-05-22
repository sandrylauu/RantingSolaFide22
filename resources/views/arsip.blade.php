<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Arsip Keuangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .summary {
            margin-bottom: 20px;
            padding: 10px;
            background: #f5f5f5;
        }
        .summary table {
            width: 100%;
        }
        .summary td {
            padding: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            padding: 10px;
            border-top: 1px solid #ddd;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ARSIP KEUANGAN</h1>
        <h3>Sistem Informasi Keuangan Kas</h3>
        <p>Periode: Semua Transaksi</p>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <table style="width: 100%;">
            <tr>
                <td style="width: 33%;"><strong>Total Pemasukan:</strong></td>
                <td style="width: 66%;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Pengeluaran:</strong></td>
                <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Saldo Akhir:</strong></td>
                <td><strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Total Transaksi:</strong></td>
                <td>{{ $transactions->count() }} transaksi</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 35%;">Deskripsi</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 15%;">User</th>
                <th style="width: 15%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->transaction_date ?? $trx->created_at)->format('d/m/Y') }}</td>
                <td>{{ $trx->description }}</td>
                <td>{{ $trx->category->name ?? '-' }}</td>
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td class="text-right">
                    @if($trx->type == 'pemasukan')
                        <span style="color: green;">+</span>
                    @else
                        <span style="color: red;">-</span>
                    @endif
                    Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td colspan="5" class="text-right"><strong>Total Keseluruhan:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($transactions->sum('amount'), 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name }} | Sistem Informasi Keuangan Kas</p>
    </div>
</body>
</html>