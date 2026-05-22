<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $totalPemasukan = Transaction::where('status', 'approved')->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = Transaction::where('status', 'approved')->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $totalTransaksi = Transaction::where('status', 'approved')->count();
        $approvedCount = Transaction::where('status', 'approved')->count();
        
        $recentTransactions = Transaction::where('status', 'approved')
            ->with('category')
            ->latest()
            ->limit(10)
            ->get();
        
        return view('user.dashboard', compact(
            'totalPemasukan', 
            'totalPengeluaran', 
            'saldo',
            'totalTransaksi', 
            'approvedCount', 
            'recentTransactions'
        ));
    }
    
    public function infoKas()
    {
        $totalPemasukan = Transaction::where('status', 'approved')->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = Transaction::where('status', 'approved')->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $totalTransaksi = Transaction::where('status', 'approved')->count();
        
        return view('user.info_kas', compact('totalPemasukan', 'totalPengeluaran', 'saldo', 'totalTransaksi'));
    }
}