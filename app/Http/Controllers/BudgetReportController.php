<?php

namespace App\Http\Controllers;

use App\Services\BudgetReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BudgetReportController extends Controller
{
    public function __construct(private BudgetReportService $budgetReport)
    {
    }

    public function index(Request $request)
    {
        $data = $this->budgetReport->buildReportData($request->integer('tahun') ?: null);

        return view('admin.budget.index', $data);
    }

    public function exportPDF(Request $request)
    {
        $data = $this->budgetReport->buildReportData($request->integer('tahun') ?: null);

        $pdf = Pdf::loadView('admin.budget-pdf', array_merge($data, [
            'surplus' => $data['saldoAkhir'],
        ]));

        return $pdf->download('laporan-anggaran-' . $data['tahun'] . '.pdf');
    }
}
