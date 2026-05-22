<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        // Superadmin hanya melihat transaksi pending
        $transactions = Transaction::where('status', 'pending')
            ->with('user', 'category')
            ->latest()
            ->get();
        
        // Statistik untuk superadmin
        $stats = [
            'pending' => Transaction::where('status', 'pending')->count(),
            'approved' => Transaction::where('status', 'approved')->count(),
            'rejected' => Transaction::where('status', 'rejected')->count(),
        ];

        return view('superadmin.pengajuan', compact('transactions', 'stats'));
    }

    public function approve(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('superadmin.pengajuan')
                ->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $transaction->update([
            'status' => 'approved',
            'approved_by' => Auth::id()
        ]);
        
        // Optional: kirim notifikasi ke admin
        // Notification::send($transaction->user, new TransactionApproved($transaction));
        
        return redirect()->route('superadmin.pengajuan')
            ->with('success', 'Transaksi "' . $transaction->description . '" berhasil DISETUJUI!');
    }

    public function reject(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('superadmin.pengajuan')
                ->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $transaction->update([
            'status' => 'rejected',
            'approved_by' => Auth::id()
        ]);
        
        return redirect()->route('superadmin.pengajuan')
            ->with('error', 'Transaksi "' . $transaction->description . '" DITOLAK.');
    }

}