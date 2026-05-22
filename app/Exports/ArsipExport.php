<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ArsipExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $transactions;
    
    public function __construct($transactions = null)
    {
        $this->transactions = $transactions;
    }
    
    public function collection()
    {
        if ($this->transactions) {
            return $this->transactions;
        }
        
        return Transaction::where('status', 'approved')
            ->with('category', 'user')
            ->latest()
            ->get();
    }
    
    public function headings(): array
    {
        return [
            'NO',
            'TANGGAL TRANSAKSI',
            'DESKRIPSI / URAIAN',
            'KATEGORI',
            'JUMLAH (Rp)',
            'TIPE',
            'STATUS',
            'DIINPUT OLEH',
            'DISETUJUI OLEH'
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
            $transaction->status,
            $transaction->user->name ?? '-',
            $transaction->approver->name ?? '-'
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            'A1:I1' => ['fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '1a56db']]],
        ];
    }
}