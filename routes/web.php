<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForcePasswordChangeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::view('/tentang', 'public.about')->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/ganti-password', [ForcePasswordChangeController::class, 'edit'])->name('password.force.edit');
    Route::put('/ganti-password', [ForcePasswordChangeController::class, 'update'])->name('password.force.update');

    Route::middleware(['password.changed', 'role:'.Role::ANGGOTA])
        ->prefix('anggota')
        ->name('member.')
        ->group(function () {
            Route::view('/dashboard', 'member.dashboard')->name('dashboard');
        });

    Route::middleware(['password.changed', 'role:'.Role::ADMIN.','.Role::PETUGAS])
        ->prefix('panel')
        ->name('panel.')
        ->group(function () {
            Route::view('/dashboard', 'panel.dashboard')->name('dashboard');
        });
});
