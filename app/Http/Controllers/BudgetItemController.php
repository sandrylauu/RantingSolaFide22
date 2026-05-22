<?php
// app/Http/Controllers/BudgetItemController.php

namespace App\Http\Controllers;

use App\Models\BudgetItem;
use App\Models\TransactionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetItemController extends Controller
{
    // Tampilkan form input budget
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');
        $currentYear = date('Y');
        
        // Ambil semua kategori
        $categories = TransactionCategory::orderBy('code')->get();
        
        // Ambil budget items berdasarkan tahun
        $budgetItems = BudgetItem::where('year', $tahun)
            ->get()
            ->keyBy('budget_category_id');
        
        return view('budget-items.index', compact('tahun', 'currentYear', 'categories', 'budgetItems'));
    }
    
    // Simpan semua budget items
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2020|max:' . date('Y'),
            'items' => 'required|array',
            'items.*.budget_category_id' => 'required|exists:transaction_categories,id',
            'items.*.code' => 'required|string',
            'items.*.name' => 'required|string',
            'items.*.budgeted' => 'nullable|numeric|min:0',
            'items.*.realized' => 'nullable|numeric|min:0',
        ]);
        
        DB::beginTransaction();
        try {
            foreach ($request->items as $itemData) {
                BudgetItem::updateOrCreate(
                    [
                        'code' => $itemData['code'],
                        'year' => $request->tahun,
                    ],
                    [
                        'budget_category_id' => $itemData['budget_category_id'],
                        'name' => $itemData['name'],
                        'budgeted' => $itemData['budgeted'] ?? 0,
                        'realized' => $itemData['realized'] ?? 0,
                        'description' => $itemData['description'] ?? '',
                    ]
                );
            }
            
            DB::commit();
            return redirect()->back()->with('success', 'Data budget berhasil disimpan untuk tahun ' . $request->tahun);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }
    
    // Copy data dari tahun sebelumnya
    public function copyFromPreviousYear(Request $request)
    {
        $request->validate([
            'from_year' => 'required|integer|min:2020',
            'to_year' => 'required|integer|min:2020|max:' . date('Y'),
        ]);
        
        $fromYear = $request->from_year;
        $toYear = $request->to_year;
        
        if ($toYear > date('Y')) {
            return redirect()->back()->with('error', 'Tidak bisa menyalin ke tahun ' . $toYear . ' karena melebihi tahun berjalan (' . date('Y') . ')');
        }
        
        $items = BudgetItem::where('year', $fromYear)->get();
        
        if ($items->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data untuk tahun ' . $fromYear);
        }
        
        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                BudgetItem::updateOrCreate(
                    [
                        'code' => $item->code,
                        'year' => $toYear,
                    ],
                    [
                        'budget_category_id' => $item->budget_category_id,
                        'name' => $item->name,
                        'budgeted' => 0, // Reset ke 0 untuk tahun baru
                        'realized' => 0,
                        'description' => $item->description,
                    ]
                );
            }
            
            DB::commit();
            return redirect()->route('budget-items.index', ['tahun' => $toYear])
                ->with('success', 'Berhasil menyalin ' . $items->count() . ' item dari tahun ' . $fromYear . ' ke tahun ' . $toYear);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyalin data: ' . $e->getMessage());
        }
    }
    
    // Hapus semua data untuk tahun tertentu
    public function deleteYear($tahun)
    {
        if ($tahun > date('Y')) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus data tahun ' . $tahun . ' (masih di atas tahun berjalan)');
        }
        
        $deleted = BudgetItem::where('year', $tahun)->delete();
        
        return redirect()->route('budget-items.index')
            ->with('success', 'Berhasil menghapus ' . $deleted . ' data untuk tahun ' . $tahun);
    }
}