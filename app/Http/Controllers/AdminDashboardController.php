<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPemasukan = Transaction::where('status', 'approved')->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = Transaction::where('status', 'approved')->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        $pendingCount = Transaction::where('status', 'pending')->count();
        $totalTransaksi = Transaction::count();
        
        $totalPemasukanCount = Transaction::where('type', 'pemasukan')->count();
        $totalPengeluaranCount = Transaction::where('type', 'pengeluaran')->count();
        
        $topCategories = Transaction::select('category_id', DB::raw('count(*) as total'))
            ->where('status', 'approved')
            ->groupBy('category_id')
            ->with('category')
            ->limit(5)
            ->get();
        
        $recentTransactions = Transaction::with('category')->latest()->limit(10)->get();
        
        return view('admin.dashboard', compact(
            'totalPemasukan', 'totalPengeluaran', 'saldo', 'pendingCount',
            'totalTransaksi', 'totalPemasukanCount', 'totalPengeluaranCount',
            'topCategories', 'recentTransactions'
        ));
    }
}