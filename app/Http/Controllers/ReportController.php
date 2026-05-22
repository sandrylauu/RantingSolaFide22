<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class ReportController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('status', 'approved')->latest()->get();
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        return view('admin.laporan.index', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    public function exportPDF()
    {
        $transactions = Transaction::where('status', 'approved')->latest()->get();
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $pdf = Pdf::loadView('laporan.pdf', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
        return $pdf->download('laporan-keuangan-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new LaporanExport, 'laporan-keuangan-' . date('Y-m-d') . '.xlsx');
    }

    public function userLaporan()
    {
        $transactions = Transaction::where('status', 'approved')->latest()->get();
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        return view('user.laporan', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }
    public function userLaporanPDF()
    {
        $transactions = Transaction::where('status', 'approved')->latest()->get();
        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $pdf = Pdf::loadView('laporan.pdf', compact('transactions', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
        return $pdf->download('laporan-keuangan-' . date('Y-m-d') . '.pdf');
    }

    public function print()
    {
        return $this->index();
    }
}