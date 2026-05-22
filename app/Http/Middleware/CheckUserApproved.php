<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserApproved
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Superadmin dan admin tidak perlu approval
            if ($user->isSuperadmin() || $user->isAdmin()) {
                return $next($request);
            }
            
            // User biasa harus approved dulu
            if ($user->status == 'pending') {
                Auth::logout();
                return redirect('/login')->with('error', 'Akun Anda sedang menunggu persetujuan admin. Silakan tunggu konfirmasi.');
            }
            
            if ($user->status == 'rejected') {
                Auth::logout();
                return redirect('/login')->with('error', 'Akun Anda ditolak. Silakan hubungi admin.');
            }
        }
        
        return $next($request);
    }
}