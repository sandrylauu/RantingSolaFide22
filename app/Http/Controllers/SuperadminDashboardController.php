<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class SuperadminDashboardController extends Controller
{
    public function index()
    {
        $pendingCount = Transaction::where('status', 'pending')->count();
        $approvedCount = Transaction::where('status', 'approved')->count();
        $totalPemasukan = Transaction::where('status', 'approved')->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = Transaction::where('status', 'approved')->where('type', 'pengeluaran')->sum('amount');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $pendingTransactions = Transaction::where('status', 'pending')
            ->with('user', 'category')
            ->latest()
            ->take(5)
            ->get();
        
        $recentTransactions = Transaction::where('status', 'approved')
            ->with('user', 'category')
            ->latest()
            ->take(10)
            ->get();
        
        return view('superadmin.dashboard', [
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldo' => $saldo,
            'pendingTransactions' => $pendingTransactions,
            'recentTransactions' => $recentTransactions
        ]);
    }
    
    public function ringkasan()
    {
        $pemasukan = Transaction::where('status', 'approved')->where('type', 'pemasukan')->sum('amount');
        $pengeluaran = Transaction::where('status', 'approved')->where('type', 'pengeluaran')->sum('amount');
        $saldo = $pemasukan - $pengeluaran;
        
        $transactions = Transaction::where('status', 'approved')
            ->with('category', 'user')
            ->latest()
            ->get();
        
        return view('superadmin.ringkasan', [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $saldo,
            'transactions' => $transactions
        ]);
    }
}