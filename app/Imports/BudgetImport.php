<?php

namespace App\Imports;

use App\Models\BudgetItem;
use App\Models\TransactionCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BudgetImport implements ToCollection, WithHeadingRow
{
    protected $tahun;
    protected $errors = [];
    protected $successCount = 0;
    protected $failedCount = 0;

    public function __construct($tahun)
    {
        $this->tahun = $tahun;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $kode = trim($row['kode'] ?? '');
            $uraian = trim($row['uraian'] ?? '');
            $kodeKategori = trim($row['kode_kategori'] ?? '');
            $dianggarkan = $this->parseNumber($row['dianggarkan'] ?? 0);
            $realisasi = $this->parseNumber($row['realisasi'] ?? 0);
            $keterangan = $row['keterangan'] ?? '';

            // Lewati baris kosong atau header kategori
            if (empty($kode) || empty($uraian) || $kodeKategori == 'TOTAL KATEGORI' || $dianggarkan == 'TOTAL KATEGORI') {
                continue;
            }

            // Lewati baris yang tidak memiliki kode kategori valid
            if (empty($kodeKategori)) {
                $this->failedCount++;
                $this->errors[] = "Baris " . ($index + 2) . ": Kode kategori kosong";
                continue;
            }

            // Cari kategori berdasarkan kode
            $category = TransactionCategory::where('code', $kodeKategori)->first();
            if (!$category) {
                $this->failedCount++;
                $this->errors[] = "Baris " . ($index + 2) . ": Kode kategori '{$kodeKategori}' tidak ditemukan";
                continue;
            }

            // Simpan data
            BudgetItem::updateOrCreate(
                [
                    'code' => $kode,
                    'year' => $this->tahun,
                ],
                [
                    'budget_category_id' => $category->id,
                    'name' => $uraian,
                    'budgeted' => $dianggarkan,
                    'realized' => $realisasi,
                    'description' => $keterangan,
                ]
            );

            $this->successCount++;
        }
    }

    private function parseNumber($value)
    {
        if (is_numeric($value)) {
            return (int) $value;
        }
        
        // Hapus titik (pemisah ribuan) dan ganti koma (desimal)
        $value = preg_replace('/\./', '', (string) $value);
        $value = str_replace(',', '.', $value);
        return (int) $value;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailedCount()
    {
        return $this->failedCount;
    }
}