<?php

namespace App\Http\Controllers;

use App\Models\TransactionCategory;
use App\Models\BudgetItem;
use Illuminate\Http\Request;
use App\Exports\BudgetTemplateExport;
use App\Imports\BudgetImport;
use Maatwebsite\Excel\Facades\Excel;

class BudgetInputController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        
        // Ambil semua tahun yang tersedia
        $availableYears = BudgetItem::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');
        if ($availableYears->isEmpty()) {
            $availableYears = collect([date('Y') - 1, date('Y'), date('Y') + 1]);
        }
        
        // Pastikan tahun yang dipilih ada
        if (!$availableYears->contains($tahun) && $availableYears->isNotEmpty()) {
            $tahun = $availableYears->first();
        }
        
        // Data PENDAPATAN
        $incomeCategories = TransactionCategory::with(['items' => function($q) use ($tahun) {
            $q->where('year', $tahun);
        }])->where('type', 'PENDAPATAN')->orderBy('code')->get();
        
        // Data BELANJA
        $expenseCategories = TransactionCategory::with(['items' => function($q) use ($tahun) {
            $q->where('year', $tahun);
        }])->where('type', 'BELANJA')->orderBy('code')->get();
        
        // Pastikan setiap kategori memiliki minimal item template
        foreach ($incomeCategories as $cat) {
            if ($cat->items->isEmpty()) {
                // Buat item default jika belum ada
                $defaultItem = new BudgetItem();
                $defaultItem->code = $cat->code . '.01';
                $defaultItem->name = 'Item ' . $cat->name;
                $defaultItem->budgeted = 0;
                $defaultItem->realized = 0;
                $defaultItem->budget_category_id = $cat->id;
                $defaultItem->year = $tahun;
                $defaultItem->description = '';
                $cat->items = collect([$defaultItem]);
            }
        }
        
        foreach ($expenseCategories as $cat) {
            if ($cat->items->isEmpty()) {
                $defaultItem = new BudgetItem();
                $defaultItem->code = $cat->code . '.01';
                $defaultItem->name = 'Item ' . $cat->name;
                $defaultItem->budgeted = 0;
                $defaultItem->realized = 0;
                $defaultItem->budget_category_id = $cat->id;
                $defaultItem->year = $tahun;
                $defaultItem->description = '';
                $cat->items = collect([$defaultItem]);
            }
        }
        
        return view('superadmin.budget-input', compact('incomeCategories', 'expenseCategories', 'tahun', 'availableYears'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'items' => 'required|array',
            'items.*.category_code' => 'required|string',
            'items.*.name' => 'required|string',
        ]);

        $tahun = $request->tahun;
        $items = $request->items;
        
        foreach ($items as $code => $data) {
            $category = TransactionCategory::where('code', $data['category_code'])->first();
            
            if ($category) {
                $budgeted = (int) str_replace(['.', ','], '', $data['budgeted'] ?? '0');
                $realized = (int) str_replace(['.', ','], '', $data['realized'] ?? '0');
                
                BudgetItem::updateOrCreate(
                    ['code' => $code, 'year' => $tahun],
                    [
                        'budget_category_id' => $category->id,
                        'name' => $data['name'],
                        'budgeted' => $budgeted,
                        'realized' => $realized,
                        'description' => $data['description'] ?? '',
                    ]
                );
            }
        }
        
        return redirect()->route('superadmin.budget.input', ['tahun' => $tahun])
            ->with('success', 'Data anggaran tahun ' . $tahun . ' berhasil disimpan!');
    }
    
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'tahun' => 'required|numeric'
        ]);
        
        $tahun = $request->tahun;
        
        try {
            BudgetItem::where('year', $tahun)->delete();
            
            $import = new BudgetImport($tahun);
            Excel::import($import, $request->file('file'));
            
            $errors = $import->getErrors();
            if (!empty($errors)) {
                return redirect()->route('superadmin.budget.input', ['tahun' => $tahun])
                    ->with('import_errors', $errors)
                    ->with('warning', 'Import selesai dengan beberapa peringatan.');
            }
            
            return redirect()->route('superadmin.budget.input', ['tahun' => $tahun])
                ->with('success', 'Data anggaran tahun ' . $tahun . ' berhasil diimport!');
                
        } catch (\Exception $e) {
            return redirect()->route('superadmin.budget.input', ['tahun' => $tahun])
                ->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplate()
    {
        $tahun = request()->get('tahun', date('Y'));
        return Excel::download(new BudgetTemplateExport($tahun), 'template_anggaran_' . $tahun . '.xlsx');
    }
    
    public function addYear(Request $request)
    {
        $tahunBaru = $request->tahun;
        
        if (!$tahunBaru) {
            return redirect()->back()->with('error', 'Tahun tidak boleh kosong');
        }
        
        $exists = BudgetItem::where('year', $tahunBaru)->exists();
        if ($exists) {
            return redirect()->route('superadmin.budget.input', ['tahun' => $tahunBaru])
                ->with('info', 'Tahun ' . $tahunBaru . ' sudah ada!');
        }
        
        // Copy data dari tahun terakhir
        $lastYearItem = BudgetItem::select('year')->distinct()->orderBy('year', 'desc')->first();
        
        if ($lastYearItem) {
            $lastYearItems = BudgetItem::where('year', $lastYearItem->year)->get();
            foreach ($lastYearItems as $item) {
                BudgetItem::create([
                    'budget_category_id' => $item->budget_category_id,
                    'code' => $item->code,
                    'name' => $item->name,
                    'budgeted' => 0,
                    'realized' => 0,
                    'year' => $tahunBaru,
                    'description' => '',
                ]);
            }
        } else {
            // Buat item default dari kategori
            $categories = TransactionCategory::all();
            foreach ($categories as $cat) {
                BudgetItem::create([
                    'budget_category_id' => $cat->id,
                    'code' => $cat->code . '.01',
                    'name' => 'Item ' . $cat->name,
                    'budgeted' => 0,
                    'realized' => 0,
                    'year' => $tahunBaru,
                    'description' => '',
                ]);
            }
        }
        
        return redirect()->route('superadmin.budget.input', ['tahun' => $tahunBaru])
            ->with('success', 'Tahun ' . $tahunBaru . ' berhasil ditambahkan!');
    }

    public function copyYear(Request $request)
    {
        $request->validate([
            'from_year' => 'required|integer|min:2000',
            'to_year' => 'required|integer|min:2000|max:2100',
        ]);

        $fromYear = (int) $request->from_year;
        $toYear = (int) $request->to_year;

        if ($fromYear === $toYear) {
            return redirect()->back()->with('error', 'Tahun sumber dan tujuan tidak boleh sama.');
        }

        if (BudgetItem::where('year', $toYear)->exists()) {
            return redirect()->route('superadmin.budget.input', ['tahun' => $toYear])
                ->with('info', 'Tahun ' . $toYear . ' sudah memiliki data.');
        }

        $sourceItems = BudgetItem::where('year', $fromYear)->get();

        if ($sourceItems->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data anggaran untuk tahun ' . $fromYear . '.');
        }

        foreach ($sourceItems as $item) {
            BudgetItem::create([
                'budget_category_id' => $item->budget_category_id,
                'code' => $item->code,
                'name' => $item->name,
                'budgeted' => 0,
                'realized' => 0,
                'year' => $toYear,
                'description' => $item->description ?? '',
            ]);
        }

        return redirect()->route('superadmin.budget.input', ['tahun' => $toYear])
            ->with('success', 'Berhasil menyalin ' . $sourceItems->count() . ' item dari tahun ' . $fromYear . ' ke ' . $toYear . '.');
    }
}