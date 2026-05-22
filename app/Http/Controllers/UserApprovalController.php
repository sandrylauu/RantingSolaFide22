<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserApprovalController extends Controller
{
    public function index()
    {
        $pendingUsers = User::where('status', 'pending')
            ->where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $approvedUsers = User::where('status', 'approved')
            ->where('role', 'user')
            ->orderBy('approved_at', 'desc')
            ->limit(10)
            ->get();
        
        $rejectedUsers = User::where('status', 'rejected')
            ->where('role', 'user')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('user-approval.index', compact('pendingUsers', 'approvedUsers', 'rejectedUsers'));
    }
    
    public function approve(Request $request, User $user)
    {
        if ($user->status !== 'pending') {
            return redirect()->route('user-approval.index')
                ->with('error', 'User ini sudah diproses sebelumnya.');
        }

        $user->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'reason' => $request->notes ?? 'Disetujui oleh ' . Auth::user()->name
        ]);
        
        return redirect()->route('user-approval.index')
            ->with('success', 'User ' . $user->name . ' berhasil disetujui!');
    }
    
    public function reject(Request $request, User $user)
    {
        if ($user->status !== 'pending') {
            return redirect()->route('user-approval.index')
                ->with('error', 'User ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'reason' => 'required|min:5'
        ]);
        
        $user->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'reason' => $request->reason
        ]);
        
        return redirect()->route('user-approval.index')
            ->with('success', 'User ' . $user->name . ' ditolak.');
    }
}