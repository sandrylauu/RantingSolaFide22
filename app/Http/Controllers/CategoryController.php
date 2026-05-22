<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TransactionCategory;
use App\Services\BudgetReportService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(private BudgetReportService $budgetReport)
    {
    }

    public function index()
    {
        $categories = Category::orderBy('transaction_type')->orderBy('name')->get();
        $budgetLines = TransactionCategory::orderBy('code')->get();

        return view('admin.categories.index', compact('categories', 'budgetLines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2',
            'budget_item_code' => 'required|exists:transaction_categories,code',
            'transaction_type' => 'required|in:pemasukan,pengeluaran',
        ]);

        $exists = Category::where('budget_item_code', $request->budget_item_code)
            ->where('transaction_type', $request->transaction_type)
            ->exists();

        if ($exists) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori untuk pos anggaran ini sudah ada.');
        }

        Category::create([
            'name' => $request->name,
            'budget_item_code' => $request->budget_item_code,
            'transaction_type' => $request->transaction_type,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function syncFromBudget()
    {
        $created = $this->budgetReport->syncCategoriesFromBudget();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Sinkronisasi selesai. ' . $created . ' kategori baru ditambahkan dari master anggaran.');
    }

    public function destroy(Category $category)
    {
        if ($category->transactions()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori memiliki transaksi, tidak bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
