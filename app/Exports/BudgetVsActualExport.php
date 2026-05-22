<?php

namespace App\Exports;

use App\Models\BudgetItem;
use App\Models\Transaction;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BudgetVsActualExport implements FromArray, WithHeadings, ShouldAutoSize, WithColumnFormatting
{
    protected $year;

    public function __construct($year)
    {
        $this->year = $year;
    }

    public function array(): array
    {
        $budgetItems = BudgetItem::where('year', $this->year)
            ->with('category')
            ->orderBy('code')
            ->get();
        
        // Get all approved transactions for the selected year
        $transactions = Transaction::where('status', 'approved')
            ->whereYear('transaction_date', $this->year)
            ->with('category')
            ->get();
        
        // Calculate realization by budget_item_code
        $realizationByCode = [];
        foreach ($transactions as $trx) {
            if ($trx->category && $trx->category->budget_item_code) {
                $code = $trx->category->budget_item_code;
                if (!isset($realizationByCode[$code])) {
                    $realizationByCode[$code] = 0;
                }
                $realizationByCode[$code] += $trx->amount;
            }
        }
        
        $data = [];
        foreach ($budgetItems as $item) {
            $budgeted = $item->budgeted ?? 0;
            $realized = $realizationByCode[$item->code] ?? 0;
            $selisih = $realized - $budgeted;
            $percentage = $budgeted > 0 ? round(($realized / $budgeted) * 100, 2) : 0;
            
            // Determine status
            if ($percentage < 80) {
                $status = 'Kurang target';
            } elseif ($percentage < 100) {
                $status = 'Underspending';
            } elseif ($percentage == 100) {
                $status = 'Tepat target';
            } else {
                $status = 'Overspending';
            }
            
            $data[] = [
                $item->code,
                $item->name,
                $budgeted,
                $realized,
                $selisih,
                $percentage . '%',
                $status,
            ];
        }
        
        return $data;
    }

    public function headings(): array
    {
        return [
            'KODE',
            'URAIAN',
            'ANGGARAN',
            'REALISASI',
            'SELISIH',
            '% REALISASI',
            'STATUS',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_00,
            'D' => NumberFormat::FORMAT_NUMBER_00,
            'E' => NumberFormat::FORMAT_NUMBER_00,
            'F' => NumberFormat::FORMAT_PERCENTAGE_00,
        ];
    }
}
