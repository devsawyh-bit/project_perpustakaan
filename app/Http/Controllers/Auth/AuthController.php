<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View
    {
        return view('public.login');
    }

    /**
     * Proses permintaan login dan arahkan sesuai peran.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        if ($user->must_change_password) {
            return redirect()
                ->route('password.force.edit')
                ->with('status', 'Demi keamanan, silakan ganti kata sandi sementara Anda sebelum melanjutkan.');
        }

        return redirect()->intended(route($user->dashboardRouteName()));
    }

    /**
     * Keluarkan pengguna dan hapus sesi aktif.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah berhasil keluar dari akun.');
    }
}
