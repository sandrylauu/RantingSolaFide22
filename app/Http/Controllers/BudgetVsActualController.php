<?php

namespace App\Http\Controllers;

use App\Models\BudgetItem;
use App\Models\Transaction;
use App\Models\Category;
use App\Exports\BudgetVsActualExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class BudgetVsActualController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        // Get all budget items for the selected year
        $budgetItems = BudgetItem::where('year', $year)
            ->with('category')
            ->orderBy('code')
            ->get();
        
        // Get all categories with budget_item_code
        $categories = Category::whereNotNull('budget_item_code')
            ->get()
            ->keyBy('budget_item_code');
        
        // Get all approved transactions for the selected year
        $transactions = Transaction::where('status', 'approved')
            ->whereYear('transaction_date', $year)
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
            if ($budgeted == 0 && $realized > 0) {
                $status = '🔴 Melebihi target';
                $statusClass = 'text-red-600 bg-red-50';
            } elseif ($budgeted == 0 && $realized == 0) {
                $status = '⚪ Tidak ada anggaran';
                $statusClass = 'text-gray-600 bg-gray-50';
            } elseif ($percentage < 80) {
                $status = '🔴 Kurang target';
                $statusClass = 'text-red-600 bg-red-50';
            } elseif ($percentage < 100) {
                $status = '⚠️ Underspending';
                $statusClass = 'text-yellow-600 bg-yellow-50';
            } elseif ($percentage == 100) {
                $status = '✅ Tepat target';
                $statusClass = 'text-green-600 bg-green-50';
            } else {
                $status = '🟢 Overspending';
                $statusClass = 'text-blue-600 bg-blue-50';
            }
            
            $data[] = [
                'code' => $item->code,
                'name' => $item->name,
                'budgeted' => $budgeted,
                'realized' => $realized,
                'selisih' => $selisih,
                'percentage' => $percentage,
                'status' => $status,
                'status_class' => $statusClass,
            ];
        }
        
        // Calculate totals
        $totalBudgeted = $budgetItems->sum('budgeted');
        $totalRealized = array_sum($realizationByCode);
        $totalSelisih = $totalRealized - $totalBudgeted;
        $totalPercentage = $totalBudgeted > 0 ? round(($totalRealized / $totalBudgeted) * 100, 2) : 0;
        
        // Get available years from budget items
        $availableYears = BudgetItem::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        // Also add years from transactions if they exist
        $transactionYears = Transaction::where('status', 'approved')
            ->selectRaw('YEAR(transaction_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        $availableYears = array_unique(array_merge($availableYears, $transactionYears));
        sort($availableYears);
        $availableYears = array_reverse($availableYears);
        
        return view('superadmin.budget-vs-actual', compact(
            'data',
            'year',
            'availableYears',
            'totalBudgeted',
            'totalRealized',
            'totalSelisih',
            'totalPercentage'
        ));
    }
    
    public function exportExcel(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        return Excel::download(
            new BudgetVsActualExport($year),
            "budget_vs_actual_{$year}.xlsx"
        );
    }
}
