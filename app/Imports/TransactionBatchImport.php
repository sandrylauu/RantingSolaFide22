<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class TransactionBatchImport implements ToCollection, WithHeadingRow
{
    protected int $userId;

    protected array $errors = [];

    protected int $successCount = 0;

    protected array $requiredHeadings = [
        'uraian',
        'kode_kategori',
        'nama_kategori',
        'tipe',
        'nominal',
        'transaction_date',
    ];

    public function __construct(int $userId)
    {
        $this->userId = $userId;
        HeadingRowFormatter::default('slug');
    }

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            $this->errors[] = 'File Excel kosong atau heading tidak terdeteksi.';
            return;
        }

        if (!$this->validateHeadings($rows->first()->keys()->toArray())) {
            return;
        }

        foreach ($rows as $index => $row) {
            $uraian = trim((string) ($row['uraian'] ?? ''));
            $kodeKategori = trim((string) ($row['kode_kategori'] ?? ''));
            $tipe = trim((string) ($row['tipe'] ?? ''));
            $nominal = trim((string) ($row['nominal'] ?? ''));
            $tanggal = trim((string) ($row['transaction_date'] ?? $row['tanggal'] ?? ''));

            if (empty($uraian) && empty($kodeKategori) && empty($nominal) && empty($tanggal)) {
                continue;
            }

            if (empty($kodeKategori)) {
                $this->failedRow($index, 'Kode kategori kosong');
                continue;
            }

            if (empty($uraian)) {
                $this->failedRow($index, 'Uraian/deskripsi kosong');
                continue;
            }

            $category = Category::where('budget_item_code', $kodeKategori)->first();

            if (!$category) {
                $this->failedRow($index, "Kode kategori '$kodeKategori' tidak ditemukan. Sinkronkan kategori di menu Kelola Kategori.");
                continue;
            }

            $typeValue = $this->normalizeType($tipe);
            if (!$typeValue) {
                $this->failedRow($index, "Tipe '$tipe' tidak valid (gunakan Pemasukan atau Pengeluaran)");
                continue;
            }

            if ($category->transaction_type && $category->transaction_type !== $typeValue) {
                $this->failedRow($index, "Tipe transaksi tidak sesuai kategori {$kodeKategori}");
                continue;
            }

            $amount = $this->parseNumber($nominal);
            if ($amount < 1000) {
                $this->failedRow($index, 'Nominal minimal Rp 1.000');
                continue;
            }

            $transactionDate = $this->parseDate($tanggal);
            if (!$transactionDate) {
                $this->failedRow($index, "Tanggal '$tanggal' tidak valid");
                continue;
            }

            Transaction::create([
                'category_id' => $category->id,
                'user_id' => $this->userId,
                'description' => $uraian,
                'amount' => $amount,
                'type' => $typeValue,
                'status' => 'pending',
                'transaction_date' => $transactionDate,
            ]);

            $this->successCount++;
        }
    }

    private function validateHeadings(array $keys): bool
    {
        $available = array_map(fn ($key) => strtolower(trim((string) $key)), $keys);
        $missing = array_diff($this->requiredHeadings, $available);

        if (!empty($missing)) {
            $this->errors[] = 'Header Excel tidak sesuai. Kolom wajib: URAIAN, KODE_KATEGORI, NAMA_KATEGORI, TIPE, NOMINAL, TRANSACTION_DATE. Kolom hilang: ' . implode(', ', $missing);
            return false;
        }

        return true;
    }

    private function normalizeType(string $value): ?string
    {
        $value = strtolower(trim($value));

        if (in_array($value, ['pemasukan', 'income', 'pendapatan', 'masuk'], true)) {
            return 'pemasukan';
        }

        if (in_array($value, ['pengeluaran', 'expense', 'belanja', 'keluar'], true)) {
            return 'pengeluaran';
        }

        return null;
    }

    private function parseNumber(string $value): int
    {
        $value = preg_replace('/[^\d,.-]/', '', $value);
        $value = preg_replace('/\./', '', $value);
        $value = str_replace(',', '.', $value);

        if (!is_numeric($value)) {
            return 0;
        }

        return (int) round((float) $value);
    }

    private function parseDate(string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            if (is_numeric($value) && (int) $value > 0) {
                $excelDate = ExcelDate::excelToDateTimeObject((float) $value);
                return Carbon::instance($excelDate)->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function failedRow(int $index, string $message): void
    {
        $this->errors[] = 'Baris ' . ($index + 2) . ': ' . $message;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }
}
