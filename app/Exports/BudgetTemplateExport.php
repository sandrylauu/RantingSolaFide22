<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BudgetTemplateExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected $tahun;
    protected $rowCounter;
    
    public function __construct($tahun = null)
    {
        $this->tahun = $tahun ?? date('Y');
        $this->rowCounter = 2;
    }
    
    public function collection()
    {
        $data = [];
        
        // ==================== PENDAPATAN ====================
        // I.1 SISA PERHITUNGAN LEBIH TAHUN LALU
        $data[] = ['', 'PENDAPATAN', '', '', '', ''];
        $data[] = ['I.1', 'SISA PERHITUNGAN LEBIH TAHUN LALU', 'I.1', 'TOTAL KATEGORI', '', ''];
        $data[] = ['I.1.01', 'Sisa Lebih Perhitungan Tahun Lalu', 'I.1', 0, 0, ''];
        $data[] = ['', 'TOTAL SISA PERHITUNGAN LEBIH TAHUN LALU', 'I.1', '=SUM(D4:D4)', '=SUM(E4:E4)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // I.2 PENDAPATAN TETAP
        $data[] = ['I.2', 'PENDAPATAN TETAP', 'I.2', 'TOTAL KATEGORI', '', ''];
        $data[] = ['I.2.01', 'Kolekta Ibadah', 'I.2', 0, 0, ''];
        $data[] = ['I.2.02', 'Iuran Anggota', 'I.2', 0, 0, ''];
        $data[] = ['I.2.03', 'Iuran Pengurus', 'I.2', 0, 0, ''];
        $data[] = ['I.2.04', 'Iuran Pembina', 'I.2', 0, 0, ''];
        $data[] = ['I.2.05', 'Tunggakan Iuran Anggota', 'I.2', 0, 0, ''];
        $data[] = ['I.2.06', 'Subsidi Jemaat', 'I.2', 0, 0, ''];
        $data[] = ['', 'TOTAL PENDAPATAN TETAP', 'I.2', '=SUM(D7:D12)', '=SUM(E7:E12)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // I.3 PENDAPATAN BIDANG-BIDANG
        $data[] = ['I.3', 'PENDAPATAN BIDANG-BIDANG', 'I.3', 'TOTAL KATEGORI', '', ''];
        $data[] = ['I.3.01', 'Bidang I', 'I.3', 0, 0, ''];
        $data[] = ['I.3.02', 'Bidang II', 'I.3', 0, 0, ''];
        $data[] = ['I.3.03', 'Bidang III', 'I.3', 0, 0, ''];
        $data[] = ['I.3.04', 'Bidang IV', 'I.3', 0, 0, ''];
        $data[] = ['I.3.05', 'Bidang V', 'I.3', 0, 0, ''];
        $data[] = ['', 'TOTAL PENDAPATAN BIDANG-BIDANG', 'I.3', '=SUM(D16:D20)', '=SUM(E16:E20)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // I.4 PERSEPULUHAN DAN PERSEMBAHAN SYUKUR LAINNYA
        $data[] = ['I.4', 'PERSEPULUHAN DAN PERSEMBAHAN SYUKUR LAINNYA', 'I.4', 'TOTAL KATEGORI', '', ''];
        $data[] = ['I.4.01', 'Persepuluhan', 'I.4', 0, 0, ''];
        $data[] = ['I.4.02', 'Persembahan Syukur Lainnya', 'I.4', 0, 0, ''];
        $data[] = ['', 'TOTAL PERSEPULUHAN DAN PERSEMBAHAN SYUKUR LAINNYA', 'I.4', '=SUM(D23:D24)', '=SUM(E23:E24)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // I.5 PENDAPATAN LAIN-LAIN
        $data[] = ['I.5', 'PENDAPATAN LAIN-LAIN', 'I.5', 'TOTAL KATEGORI', '', ''];
        $data[] = ['I.5.01', 'Sumbangan-sumbangan', 'I.5', 0, 0, ''];
        $data[] = ['I.5.02', 'Lain-lain', 'I.5', 0, 0, ''];
        $data[] = ['', 'TOTAL PENDAPATAN LAIN-LAIN', 'I.5', '=SUM(D28:D29)', '=SUM(E28:E29)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // I.6 URUSAN KAS DAN PERHITUNGAN
        $data[] = ['I.6', 'URUSAN KAS DAN PERHITUNGAN', 'I.6', 'TOTAL KATEGORI', '', ''];
        $data[] = ['I.6.01', 'Urusan kas dan perhitungan', 'I.6', 0, 0, ''];
        $data[] = ['', 'TOTAL URUSAN KAS DAN PERHITUNGAN', 'I.6', '=SUM(D33:D33)', '=SUM(E33:E33)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // TOTAL PENDAPATAN
        $data[] = ['', 'TOTAL PENDAPATAN', '', '=SUM(D4,D7,D16,D23,D28,D33)', '=SUM(E4,E7,E16,E23,E28,E33)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // ==================== BELANJA ====================
        $data[] = ['', 'BELANJA', '', '', '', ''];
        
        // II.1 SISA KURANG PERHITUNGAN TAHUN LALU
        $data[] = ['II.1', 'SISA KURANG PERHITUNGAN TAHUN LALU', 'II.1', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.1.01', 'Sisa Kurang Perhitungan Tahun Lalu', 'II.1', 0, 0, ''];
        $data[] = ['', 'TOTAL SISA KURANG PERHITUNGAN TAHUN LALU', 'II.1', '=SUM(D41:D41)', '=SUM(E41:E41)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.2 BELANJA TETAP
        $data[] = ['II.2', 'BELANJA TETAP', 'II.2', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.2.01', 'Belanja Pegawai/Honorium', 'II.2', 0, 0, ''];
        $data[] = ['II.2.02', 'Iuran Ranting ke Cabang', 'II.2', 0, 0, ''];
        $data[] = ['II.2.03', 'Kontribusi MPPC', 'II.2', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA TETAP', 'II.2', '=SUM(D46:D48)', '=SUM(E46:E48)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.3 BELANJA BARANG
        $data[] = ['II.3', 'BELANJA BARANG', 'II.3', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.3.01', 'Belanja ATK', 'II.3', 0, 0, ''];
        $data[] = ['II.3.02', 'Belanja Inventaris', 'II.3', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA BARANG', 'II.3', '=SUM(D52:D53)', '=SUM(E52:E53)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.4 BELANJA PEMELIHARAAN
        $data[] = ['II.4', 'BELANJA PEMELIHARAAN', 'II.4', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.4.01', 'Belanja Pemeliharaan Inventaris', 'II.4', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA PEMELIHARAAN', 'II.4', '=SUM(D57:D57)', '=SUM(E57:E57)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.5 BELANJA PERJALANAN DINAS
        $data[] = ['II.5', 'BELANJA PERJALANAN DINAS', 'II.5', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.5.01', 'Belanja Perjalanan Dinas', 'II.5', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA PERJALANAN DINAS', 'II.5', '=SUM(D61:D61)', '=SUM(E61:E61)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.6 BELANJA RAPAT-RAPAT
        $data[] = ['II.6', 'BELANJA RAPAT-RAPAT', 'II.6', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.6.01', 'Belanja Rapat Koordinasi', 'II.6', 0, 0, ''];
        $data[] = ['II.6.02', 'Belanja Rapat Konsultasi', 'II.6', 0, 0, ''];
        $data[] = ['II.6.03', 'Belanja Rapat Kerja Ranting', 'II.6', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA RAPAT-RAPAT', 'II.6', '=SUM(D65:D67)', '=SUM(E65:E67)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.7 BELANJA BIDANG-BIDANG
        $data[] = ['II.7', 'BELANJA BIDANG-BIDANG', 'II.7', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.7.01', 'Bidang I', 'II.7', 0, 0, ''];
        $data[] = ['II.7.02', 'Bidang II', 'II.7', 0, 0, ''];
        $data[] = ['II.7.03', 'Bidang III', 'II.7', 0, 0, ''];
        $data[] = ['II.7.04', 'Bidang IV', 'II.7', 0, 0, ''];
        $data[] = ['II.7.05', 'Bidang V', 'II.7', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA BIDANG-BIDANG', 'II.7', '=SUM(D71:D75)', '=SUM(E71:E75)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.8 BELANJA LAIN-LAIN
        $data[] = ['II.8', 'BELANJA LAIN-LAIN', 'II.8', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.8.01', 'Sumbangan-sumbangan', 'II.8', 0, 0, ''];
        $data[] = ['II.8.02', 'Lain-lain', 'II.8', 0, 0, ''];
        $data[] = ['', 'TOTAL BELANJA LAIN-LAIN', 'II.8', '=SUM(D79:D80)', '=SUM(E79:E80)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // II.9 URUSAN KAS DAN PERHITUNGAN
        $data[] = ['II.9', 'URUSAN KAS DAN PERHITUNGAN', 'II.9', 'TOTAL KATEGORI', '', ''];
        $data[] = ['II.9.01', 'Urusan kas dan Perhitungan', 'II.9', 0, 0, ''];
        $data[] = ['', 'TOTAL URUSAN KAS DAN PERHITUNGAN', 'II.9', '=SUM(D84:D84)', '=SUM(E84:E84)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // TOTAL BELANJA
        $data[] = ['', 'TOTAL BELANJA', '', '=SUM(D41,D46,D52,D57,D61,D65,D71,D79,D84)', '=SUM(E41,E46,E52,E57,E61,E65,E71,E79,E84)', ''];
        $data[] = ['', '', '', '', '', ''];
        
        // SURPLUS/DEFISIT
        $data[] = ['', 'SURPLUS / (DEFISIT)', '', '=D38-D89', '=E38-E89', ''];
        
        return collect($data);
    }
    
    public function headings(): array
    {
        return [
            'KODE',
            'URAIAN',
            'KODE_KATEGORI',
            'DIANGGARKAN',
            'REALISASI',
            'KETERANGAN'
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2E75B6']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        
        // Warna untuk baris PENDAPATAN dan BELANJA (header section)
        $highestRow = $sheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $uraian = $sheet->getCell('B' . $row)->getValue();
            $kode = $sheet->getCell('A' . $row)->getValue();
            
            // Baris kategori utama (I.1, I.2, dll)
            if (!empty($kode) && preg_match('/^[I|II]\.[0-9]+$/', $kode)) {
                $sheet->getStyle($row)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D9E1F2']],
                    'font' => ['bold' => true],
                ]);
            }
            
            // Baris TOTAL
            if (strpos($uraian, 'TOTAL') === 0) {
                $sheet->getStyle($row)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E6E6E6']],
                    'font' => ['bold' => true],
                ]);
            }
            
            // Baris header PENDAPATAN/BELANJA
            if ($uraian == 'PENDAPATAN' || $uraian == 'BELANJA') {
                $sheet->getStyle($row)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                ]);
            }
            
            // Baris SURPLUS/DEFISIT
            if (strpos($uraian, 'SURPLUS') === 0) {
                $sheet->getStyle($row)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFC000']],
                    'font' => ['bold' => true],
                ]);
            }
        }
        
        // Border untuk semua data
        $sheet->getStyle('A1:F' . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']],
            ],
        ]);
        
        // Format angka
        $sheet->getStyle('D2:E' . $highestRow)->getNumberFormat()->setFormatCode('#,##0');
        
        return [];
    }
    
    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}