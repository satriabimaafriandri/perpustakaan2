<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekRole {
    public function handle(Request $request, Closure $next, ...$roles)
{
    if (in_array(Auth::user()->role, $roles)) {
        return $next($request);
    }

    // Jika mencoba akses yang bukan haknya, lempar ke halaman yang sesuai rolenya
    if (Auth::user()->role == 'peminjam') {
        return redirect('/home')->with('error', 'Anda tidak memiliki akses ke halaman Admin.');
    }
    
    return redirect('/dashboard');
}
}