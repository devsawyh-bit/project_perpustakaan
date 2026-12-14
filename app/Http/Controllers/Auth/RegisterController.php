<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan formulir pendaftaran anggota mandiri.
     */
    public function create(): View
    {
        return view('public.register');
    }

    /**
     * Daftarkan akun anggota baru beserta data keanggotaannya.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request): User {
            $memberRole = Role::query()->firstOrCreate(
                ['slug' => Role::ANGGOTA],
                ['name' => 'Anggota']
            );

            $user = User::query()->create([
                'role_id' => $memberRole->id,
                'name' => $request->string('name')->toString(),
                'email' => $request->string('email')->toString(),
                'password' => $request->string('password')->toString(),
                'is_active' => true,
                'must_change_password' => false,
            ]);

            $joinedAt = now()->toDateString();

            Member::query()->create([
                'user_id' => $user->id,
                'member_code' => Member::generateUniqueCode(),
                'phone' => $request->string('phone')->toString(),
                'address' => $request->string('address')->toString(),
                'status' => Member::STATUS_ACTIVE,
                'joined_at' => $joinedAt,
                'expires_at' => now()->addYear()->toDateString(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('member.dashboard')
            ->with('status', 'Pendaftaran berhasil. Selamat datang di Perpustakaan Umum!');
    }
}
