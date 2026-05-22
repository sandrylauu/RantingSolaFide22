<?php

namespace App\Http\Controllers;

use App\Models\TransactionCategory;
use App\Models\BudgetItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Imports\BudgetImport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SuperadminBudgetController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tahun dari request, default ke tahun berjalan
        $tahun = $request->get('tahun', date('Y'));
        
        // Ambil semua tahun yang tersedia dari database
        $availableYears = BudgetItem::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        
        // Jika tidak ada data, beri tahun default 2024, 2025
        if ($availableYears->isEmpty()) {
            $availableYears = collect([date('Y') - 1, date('Y'), date('Y') + 1]);
        }
        
        // Pastikan tahun yang dipilih ada di availableYears
        if (!$availableYears->contains($tahun) && $availableYears->isNotEmpty()) {
            $tahun = $availableYears->first();
        }
        
        // Ambil data PENDAPATAN berdasarkan tahun
        $incomeCategories = TransactionCategory::with(['items' => function($q) use ($tahun) {
            $q->where('year', $tahun);
        }])->where('type', 'PENDAPATAN')
          ->orderBy('code')
          ->get();
        
        // Ambil data BELANJA berdasarkan tahun
        $expenseCategories = TransactionCategory::with(['items' => function($q) use ($tahun) {
            $q->where('year', $tahun);
        }])->where('type', 'BELANJA')
          ->orderBy('code')
          ->get();
        
        // Hitung total
        $totalPendapatanAnggaran = $incomeCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalPendapatanRealisasi = $incomeCategories->sum(fn($c) => $c->items->sum('realized'));
        $totalBelanjaAnggaran = $expenseCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalBelanjaRealisasi = $expenseCategories->sum(fn($c) => $c->items->sum('realized'));
        $saldoAkhir = $totalPendapatanRealisasi - $totalBelanjaRealisasi;
        
        return view('superadmin.budget', compact(
            'incomeCategories', 'expenseCategories',
            'tahun', 'availableYears',
            'totalPendapatanAnggaran', 'totalPendapatanRealisasi',
            'totalBelanjaAnggaran', 'totalBelanjaRealisasi',
            'saldoAkhir'
        ));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'tahun' => 'required|numeric|min:2000|max:2100'
        ]);
        
        $tahun = $request->tahun;
        
        try {
            BudgetItem::where('year', $tahun)->delete();
            
            $import = new BudgetImport($tahun);
            Excel::import($import, $request->file('file'));
            
            $errors = $import->getErrors();
            if (!empty($errors)) {
                return redirect()->route('superadmin.budget.report', ['tahun' => $tahun])
                    ->with('import_errors', $errors)
                    ->with('warning', 'Import selesai dengan beberapa peringatan.');
            }
            
            return redirect()->route('superadmin.budget.report', ['tahun' => $tahun])
                ->with('success', 'Data anggaran tahun ' . $tahun . ' berhasil diimport!');
                
        } catch (\Exception $e) {
            return redirect()->route('superadmin.budget.report', ['tahun' => $tahun])
                ->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
    
    public function addYear(Request $request)
    {
        $tahunBaru = $request->input('tahun');
        
        if (!$tahunBaru) {
            return redirect()->back()->with('error', 'Tahun tidak boleh kosong');
        }
        
        $exists = BudgetItem::where('year', $tahunBaru)->exists();
        
        if ($exists) {
            return redirect()->route('superadmin.budget.report', ['tahun' => $tahunBaru])
                ->with('info', 'Tahun ' . $tahunBaru . ' sudah ada!');
        }
        
        $lastYearItem = BudgetItem::select('year')->distinct()->orderBy('year', 'desc')->first();
        
        if ($lastYearItem) {
            $lastYearItems = BudgetItem::where('year', $lastYearItem->year)->get();
            $copiedCount = 0;
            
            foreach ($lastYearItems as $item) {
                BudgetItem::create([
                    'budget_category_id' => $item->budget_category_id,
                    'code' => $item->code,
                    'name' => $item->name,
                    'budgeted' => 0,
                    'realized' => 0,
                    'year' => $tahunBaru,
                    'description' => $item->description,
                ]);
                $copiedCount++;
            }
            
            return redirect()->route('superadmin.budget.report', ['tahun' => $tahunBaru])
                ->with('success', 'Tahun ' . $tahunBaru . ' berhasil ditambahkan! ' . $copiedCount . ' item siap diisi.');
        }
        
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

        return redirect()->route('superadmin.budget.report', ['tahun' => $tahunBaru])
            ->with('success', 'Tahun ' . $tahunBaru . ' berhasil ditambahkan dari kategori master.');
    }
    
    public function exportPDF(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        
        $incomeCategories = TransactionCategory::with(['items' => function($q) use ($tahun) {
            $q->where('year', $tahun);
        }])->where('type', 'PENDAPATAN')->orderBy('code')->get();
        
        $expenseCategories = TransactionCategory::with(['items' => function($q) use ($tahun) {
            $q->where('year', $tahun);
        }])->where('type', 'BELANJA')->orderBy('code')->get();
        
        $totalBudgetedIncome = $incomeCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalRealizedIncome = $incomeCategories->sum(fn($c) => $c->items->sum('realized'));
        $totalBudgetedExpense = $expenseCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalRealizedExpense = $expenseCategories->sum(fn($c) => $c->items->sum('realized'));
        
        $surplus = ($totalRealizedIncome - $totalBudgetedIncome) - ($totalRealizedExpense - $totalBudgetedExpense);
        
        $pdf = Pdf::loadView('superadmin.budget-pdf', compact(
            'incomeCategories', 'expenseCategories',
            'totalBudgetedIncome', 'totalRealizedIncome',
            'totalBudgetedExpense', 'totalRealizedExpense',
            'surplus', 'tahun'
        ));
        
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('LAPORAN_ANGGARAN_' . $tahun . '.pdf');
    }
    
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = ['KODE', 'URAIAN', 'KODE_KATEGORI', 'DIANGGARKAN (Rp)', 'REALISASI (Rp)', 'KETERANGAN'];
        $columnLetters = ['A', 'B', 'C', 'D', 'E', 'F'];
        
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        
        foreach ($columnLetters as $index => $letter) {
            $sheet->setCellValue($letter . '1', $headers[$index]);
            $sheet->getStyle($letter . '1')->applyFromArray($headerStyle);
            $sheet->getColumnDimension($letter)->setWidth(20);
        }
        
        $row = 2;
        
        $incomeCategories = TransactionCategory::where('type', 'PENDAPATAN')->orderBy('code')->get();
        
        foreach ($incomeCategories as $cat) {
            $sheet->setCellValue('A' . $row, $cat->code);
            $sheet->setCellValue('B' . $row, $cat->name);
            $sheet->setCellValue('C' . $row, $cat->code);
            $sheet->setCellValue('D' . $row, 'TOTAL KATEGORI');
            $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':F' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D9E1F2');
            $row++;
            
            $sheet->setCellValue('A' . $row, $cat->code . '.01');
            $sheet->setCellValue('B' . $row, 'Contoh ' . $cat->name);
            $sheet->setCellValue('C' . $row, $cat->code);
            $sheet->setCellValue('D' . $row, 0);
            $sheet->setCellValue('E' . $row, 0);
            $sheet->setCellValue('F' . $row, 'Isi dengan data sebenarnya');
            $row++;
            $row++;
        }
        
        $expenseCategories = TransactionCategory::where('type', 'BELANJA')->orderBy('code')->get();
        
        foreach ($expenseCategories as $cat) {
            $sheet->setCellValue('A' . $row, $cat->code);
            $sheet->setCellValue('B' . $row, $cat->name);
            $sheet->setCellValue('C' . $row, $cat->code);
            $sheet->setCellValue('D' . $row, 'TOTAL KATEGORI');
            $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':F' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FCE4D6');
            $row++;
            
            $sheet->setCellValue('A' . $row, $cat->code . '.01');
            $sheet->setCellValue('B' . $row, 'Contoh ' . $cat->name);
            $sheet->setCellValue('C' . $row, $cat->code);
            $sheet->setCellValue('D' . $row, 0);
            $sheet->setCellValue('E' . $row, 0);
            $sheet->setCellValue('F' . $row, 'Isi dengan data sebenarnya');
            $row++;
            $row++;
        }
        
        $highestRow = $sheet->getHighestRow();
        $range = 'A1:F' . $highestRow;
        $sheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'template_anggaran.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit();
    }

    // LAPORAN TAHUN LALU (dengan dropdown tahun)
    public function yearReport($tahun)
    {
        $tahunLalu = $tahun;
        
        // Ambil semua tahun yang tersedia untuk dropdown
        $allAvailableYears = BudgetItem::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        
        if ($allAvailableYears->isEmpty()) {
            $allAvailableYears = collect([date('Y') - 1, date('Y'), date('Y') + 1]);
        }
        
        $incomeCategories = TransactionCategory::with(['items' => function($q) use ($tahunLalu) {
            $q->where('year', $tahunLalu);
        }])->where('type', 'PENDAPATAN')->orderBy('code')->get();
        
        $expenseCategories = TransactionCategory::with(['items' => function($q) use ($tahunLalu) {
            $q->where('year', $tahunLalu);
        }])->where('type', 'BELANJA')->orderBy('code')->get();
        
        $totalPendapatanAnggaran = $incomeCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalPendapatanRealisasi = $incomeCategories->sum(fn($c) => $c->items->sum('realized'));
        $totalBelanjaAnggaran = $expenseCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalBelanjaRealisasi = $expenseCategories->sum(fn($c) => $c->items->sum('realized'));
        $saldoAkhir = $totalPendapatanRealisasi - $totalBelanjaRealisasi;
        
        return view('superadmin.budget-year-report', compact(
            'incomeCategories', 'expenseCategories',
            'totalPendapatanAnggaran', 'totalPendapatanRealisasi',
            'totalBelanjaAnggaran', 'totalBelanjaRealisasi',
            'saldoAkhir', 'tahunLalu', 'allAvailableYears'
        ));
    }

    public function yearReportPDF($tahun)
    {
        $tahunLalu = $tahun;
        
        $incomeCategories = TransactionCategory::with(['items' => function($q) use ($tahunLalu) {
            $q->where('year', $tahunLalu);
        }])->where('type', 'PENDAPATAN')->orderBy('code')->get();
        
        $expenseCategories = TransactionCategory::with(['items' => function($q) use ($tahunLalu) {
            $q->where('year', $tahunLalu);
        }])->where('type', 'BELANJA')->orderBy('code')->get();
        
        $totalPendapatanAnggaran = $incomeCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalPendapatanRealisasi = $incomeCategories->sum(fn($c) => $c->items->sum('realized'));
        $totalBelanjaAnggaran = $expenseCategories->sum(fn($c) => $c->items->sum('budgeted'));
        $totalBelanjaRealisasi = $expenseCategories->sum(fn($c) => $c->items->sum('realized'));
        $saldoAkhir = $totalPendapatanRealisasi - $totalBelanjaRealisasi;
        $tahun = $tahunLalu;
        $totalBudgetedIncome = $totalPendapatanAnggaran;
        $totalRealizedIncome = $totalPendapatanRealisasi;
        $totalBudgetedExpense = $totalBelanjaAnggaran;
        $totalRealizedExpense = $totalBelanjaRealisasi;
        $surplus = $saldoAkhir;
        
        $pdf = Pdf::loadView('superadmin.budget-pdf', compact(
            'incomeCategories', 'expenseCategories',
            'totalBudgetedIncome', 'totalRealizedIncome',
            'totalBudgetedExpense', 'totalRealizedExpense',
            'surplus', 'tahun'
        ));
        
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('LAPORAN_REALISASI_ANGGARAN_TAHUN_' . $tahunLalu . '.pdf');
    }
}