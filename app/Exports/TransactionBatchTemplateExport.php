<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class TransactionBatchTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithColumnFormatting
{
    public function array(): array
    {
        $categories = Category::whereNotNull('budget_item_code')
            ->orderBy('transaction_type')
            ->orderBy('budget_item_code')
            ->get();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'Isi uraian transaksi di sini', // URAIAN - panduan untuk diisi
                $category->budget_item_code, // KODE_KATEGORI
                $category->name, // NAMA_KATEGORI
                ucfirst($category->transaction_type), // TIPE
                '', // NOMINAL - kosong untuk diisi
                'yyyy-mm-dd (contoh: 2026-01-15)', // TRANSACTION_DATE - panduan format
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'URAIAN',
            'KODE_KATEGORI',
            'NAMA_KATEGORI',
            'TIPE',
            'NOMINAL',
            'TRANSACTION_DATE',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_TEXT,
        ];
    }
}
