<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ForcePasswordChangeController extends Controller
{
    /**
     * Tampilkan formulir wajib ganti kata sandi sementara.
     */
    public function edit(): View
    {
        return view('auth.force-password');
    }

    /**
     * Simpan kata sandi baru dan buka kunci akses dashboard.
     */
    public function update(ChangePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => $request->string('password')->toString(),
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route($user->dashboardRouteName())
            ->with('status', 'Kata sandi Anda berhasil diperbarui.');
    }
}
