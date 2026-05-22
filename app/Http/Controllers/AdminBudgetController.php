<?php

namespace App\Http\Controllers;

use App\Models\BudgetItem;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminBudgetController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        // Get all categories with budget_item_code
        $categories = Category::whereNotNull('budget_item_code')
            ->orderBy('transaction_type')
            ->orderBy('budget_item_code')
            ->get();
        
        // Get or create budget items for the selected year
        $budgetItems = [];
        foreach ($categories as $category) {
            $budgetItem = BudgetItem::where('year', $year)
                ->where('code', $category->budget_item_code)
                ->first();
            
            if (!$budgetItem) {
                $budgetItem = BudgetItem::create([
                    'year' => $year,
                    'code' => $category->budget_item_code,
                    'name' => $category->name,
                    'budgeted' => 0,
                    'realized' => 0,
                ]);
            }
            
            $budgetItems[] = [
                'category' => $category,
                'budget_item' => $budgetItem,
            ];
        }
        
        // Get available years
        $availableYears = BudgetItem::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        if (empty($availableYears)) {
            $availableYears = [date('Y')];
        }
        
        return view('admin.budget.input', compact(
            'budgetItems',
            'year',
            'availableYears'
        ));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'year' => 'required|integer',
            'budgets' => 'required|array',
            'budgets.*' => 'required|numeric|min:0',
        ]);
        
        $year = $request->year;
        $budgets = $request->budgets;
        
        foreach ($budgets as $code => $amount) {
            $budgetItem = BudgetItem::where('year', $year)
                ->where('code', $code)
                ->first();
            
            if ($budgetItem) {
                $budgetItem->update([
                    'budgeted' => $amount,
                ]);
            }
        }
        
        return redirect()->route('admin.budget.input', ['year' => $year])
            ->with('success', 'Anggaran berhasil diperbarui.');
    }
}
