<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles (Menerima satu atau banyak role sekaligus)
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('pilih-role');
        }

        $user = Auth::user();

        // 🔥 DEBUG (WAJIB COBA)
        // dd($user->role, $roles);

        // ❌ Kalau role tidak sesuai
        if (!in_array($user->role, $roles)) {
            abort(403); // ❗ JANGAN redirect ke siswa
        }

        return $next($request);
    }
}