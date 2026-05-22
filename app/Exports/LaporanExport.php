<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Transaction::where('status', 'approved')
            ->with('category')
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Transaksi',
            'Deskripsi',
            'Kategori',
            'Jumlah',
            'Tipe',
            'Status'
        ];
    }

    public function map($transaction): array
    {
        static $rowNumber = 0;
        $rowNumber++;
        
        return [
            $rowNumber,
            $transaction->transaction_date,
            $transaction->description,
            $transaction->category->name ?? '-',
            $transaction->amount,
            $transaction->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran',
            $transaction->status
        ];
    }
}