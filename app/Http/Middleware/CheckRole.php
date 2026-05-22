<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();
        
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Redirect berdasarkan role
        if ($user->isSuperadmin()) {
            return redirect('/superadmin/dashboard');
        } elseif ($user->isAdmin()) {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/user/dashboard');
        }
    }
}