<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ArsipTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function array(): array
    {
        return [
            [
                'I.1.01',
                'Contoh Pendapatan Kas',
                'I.1',
                'Pemasukan',
                1000000,
                '2026-01-01',
                'Keterangan tambahan'
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'KODE',
            'URAIAN',
            'KODE_KATEGORI',
            'TIPE',
            'NOMINAL',
            'TRANSACTION_DATE',
            'KETERANGAN'
        ];
    }
}
