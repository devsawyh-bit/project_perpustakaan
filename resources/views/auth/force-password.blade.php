@extends('layouts.auth')

@section('title', 'Ganti Kata Sandi Sementara — Perpustakaan Umum')
@section('header_subtitle', 'Keamanan Akun')

@section('header_action')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-dark-navy hover:text-gold-hover transition-colors duration-state-change ease-state-change cursor-pointer">
            <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
            <span>Keluar</span>
        </button>
    </form>
@endsection

@section('content')
    <div class="w-full max-w-md bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-lg">

        <div class="flex flex-col gap-gutter-xs text-center">
            <div class="w-12 h-12 rounded-full bg-gold-soft text-dark-navy flex items-center justify-center mx-auto mb-1">
                <i data-lucide="key-round" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-md text-dark-navy">
                Ganti Kata Sandi Sementara
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Akun Anda menggunakan kata sandi sementara. Buat kata sandi baru sebelum mengakses layanan.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-lg bg-error/10 border border-error p-4 flex items-start gap-gutter-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 text-error shrink-0 mt-0.5" aria-hidden="true"></i>
                <div class="flex-1">
                    <p class="font-label text-label-lg text-error">Gagal Memperbarui Kata Sandi</p>
                    <p class="font-body text-body-sm text-dark-navy mt-0.5">{{ $errors->first() }}</p>
                </div>
            </div>
        @endif

        @if (session('status'))
            <div role="status" class="rounded-lg bg-soft-blue/70 border border-primary-soft/20 p-4 flex items-start gap-gutter-sm">
                <i data-lucide="info" class="w-5 h-5 text-dark-navy shrink-0 mt-0.5" aria-hidden="true"></i>
                <p class="font-body text-body-sm text-dark-navy">{{ session('status') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('password.force.update') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-gutter-xs">
                <label for="current-password-input" class="font-label text-label-lg text-dark-navy">Kata Sandi Saat Ini</label>
                <input
                    id="current-password-input"
                    name="current_password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-md border {{ $errors->has('current_password') ? 'border-error' : 'border-outline-variant' }} bg-surface-card px-4 py-2.5 font-body text-body-md text-dark-navy focus:border-gold focus:ring-gold"
                >
                @error('current_password')
                    <p class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="new-password-input" class="font-label text-label-lg text-dark-navy">Kata Sandi Baru</label>
                <input
                    id="new-password-input"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="w-full rounded-md border {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }} bg-surface-card px-4 py-2.5 font-body text-body-md text-dark-navy focus:border-gold focus:ring-gold"
                >
                @error('password')
                    <p class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="confirm-password-input" class="font-label text-label-lg text-dark-navy">Konfirmasi Kata Sandi Baru</label>
                <input
                    id="confirm-password-input"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-md border border-outline-variant bg-surface-card px-4 py-2.5 font-body text-body-md text-dark-navy focus:border-gold focus:ring-gold"
                >
            </div>

            <button
                type="submit"
                class="mt-2 w-full inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-navy focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer"
            >
                <i data-lucide="shield-check" class="w-4 h-4" aria-hidden="true"></i>
                <span>Simpan Kata Sandi Baru</span>
            </button>
        </form>

    </div>
@endsection
