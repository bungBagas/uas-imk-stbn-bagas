<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan form login admin.
     */
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    /**
     * Memproses login admin memakai session guard bawaan Laravel.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi kredensial dengan pesan error berbahasa Indonesia
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Auth::attempt mencocokkan email & password dengan hash di tabel users
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        // Regenerasi session untuk mencegah session fixation setelah login
        $request->session()->regenerate();

        return redirect()
            ->intended(route('admin.startups.index'))
            ->with('success', 'Selamat datang, '.Auth::user()->name.'! Anda berhasil masuk.');
    }

    /**
     * Mengakhiri sesi login admin.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Bersihkan session lama dan buat ulang token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Anda telah keluar dari panel admin.');
    }
}
