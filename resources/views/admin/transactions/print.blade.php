<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Transaksi #{{ $transaction->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; padding: 24px; }
        h1 { font-size: 18px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td { padding: 8px 4px; border-bottom: 1px solid #ddd; }
        td:first-child { width: 140px; color: #555; }
        .amount { font-size: 20px; font-weight: bold; }
        .pemasukan { color: #15803d; }
        .pengeluaran { color: #b91c1c; }
    </style>
</head>
<body onload="window.print()">
    <h1>Bukti Transaksi Kas</h1>
    <p>AMGPM Ranting Torsina</p>
    <table>
        <tr><td>Tanggal</td><td>{{ $transaction->transaction_date }}</td></tr>
        <tr><td>Deskripsi</td><td>{{ $transaction->description }}</td></tr>
        <tr><td>Kategori</td><td>{{ $transaction->category->name ?? '-' }}</td></tr>
        <tr><td>Tipe</td><td>{{ ucfirst($transaction->type) }}</td></tr>
        <tr><td>Status</td><td>{{ ucfirst($transaction->status) }}</td></tr>
        <tr><td>Dicatat oleh</td><td>{{ $transaction->user->name ?? '-' }}</td></tr>
        <tr>
            <td>Jumlah</td>
            <td class="amount {{ $transaction->type }}">
                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
            </td>
        </tr>
    </table>
</body>
</html>
