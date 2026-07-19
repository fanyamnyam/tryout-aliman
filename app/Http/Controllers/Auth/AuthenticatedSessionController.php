<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function create(Request $request): View
    {
        $role = $request->route('role'); 
        return view('auth.login', compact('role'));
    }

    /**
     * PROSES LOGIN (FINAL STABLE)
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required',
        ]);

        // 🔥 LOGIN LARAVEL (AMAN + HANDLE SESSION)
        if (!Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
        ])) {
            return back()->withErrors([
                'username' => 'Username atau password salah',
            ]);
        }

        // 🔐 REGENERATE SESSION
        $request->session()->regenerate();

        $user = Auth::user();

        // 🔥 VALIDASI ROLE
        if ($user->role !== $request->role) {
            Auth::logout();

            return back()->withErrors([
                'username' => 'Role tidak sesuai',
            ]);
        }

        // 🔥 REDIRECT SESUAI ROLE
        return match ($user->role) {
            'admin' => redirect('/admin/dashboard'),
            'guru'  => redirect('/guru/dashboard'),
            'siswa' => redirect('/siswa/dashboard'),
            'orang_tua'  => redirect('/orang_tua/dashboard'),
            default => redirect('/'),
        };
    }

    /**
     * LOGOUT
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pilih-role');
    }
}