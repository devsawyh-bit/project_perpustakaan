@extends('layouts.auth')

@section('title', 'Masuk — Perpustakaan Umum')
@section('header_subtitle', 'Portal Layanan Perpustakaan')

@section('header_action')
    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-dark-navy hover:text-gold-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-md px-2 py-1">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali ke Beranda</span>
    </a>
@endsection

@section('content')
    <div class="w-full max-w-md bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-lg">

        <div class="flex flex-col gap-gutter-xs text-center">
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-md text-dark-navy">
                Masuk ke Akun
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Akses layanan peminjaman buku, riwayat transaksi, dan pengelolaan perpustakaan.
            </p>
        </div>

        @if ($errors->any())
            <div id="login-error-alert" role="alert" class="rounded-lg bg-error/10 border border-error p-4 flex items-start gap-gutter-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 text-error shrink-0 mt-0.5" aria-hidden="true"></i>
                <div class="flex-1">
                    <p class="font-label text-label-lg text-error">Gagal Masuk</p>
                    <p id="login-error-text" class="font-body text-body-sm text-dark-navy mt-0.5">
                        {{ $errors->first() }}
                    </p>
                </div>
                <button type="button" id="dismiss-error-btn" aria-label="Tutup pesan galat" class="text-error hover:opacity-75 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error rounded-sm">
                    <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
                </button>
            </div>
        @endif

        @if (session('status'))
            <div id="login-status-alert" role="status" class="rounded-lg bg-success/10 border border-success p-4 flex items-start gap-gutter-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-success shrink-0 mt-0.5" aria-hidden="true"></i>
                <div class="flex-1">
                    <p class="font-label text-label-lg text-success">Informasi</p>
                    <p class="font-body text-body-sm text-dark-navy mt-0.5">{{ session('status') }}</p>
                </div>
            </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login.store') }}" novalidate class="flex flex-col gap-gutter-md">
            @csrf

            <!-- Email Field -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="email-input" class="font-label text-label-lg text-dark-navy">Alamat Surel</label>
                <div class="relative">
                    <input
                        id="email-input"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="nama@perpustakaan.id"
                        autocomplete="email"
                        autofocus
                        required
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        @if ($errors->has('email')) aria-describedby="email-error" @endif
                        class="w-full rounded-md border {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }} bg-surface-card pl-10 pr-4 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                    >
                    <i data-lucide="mail" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                </div>
                @error('email')
                    <p id="email-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="password-input" class="font-label text-label-lg text-dark-navy">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password-input"
                        name="password"
                        type="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        @if ($errors->has('password')) aria-describedby="password-error" @endif
                        class="w-full rounded-md border {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }} bg-surface-card pl-10 pr-11 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                    >
                    <i data-lucide="lock" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                    <button
                        type="button"
                        id="toggle-password-btn"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        aria-pressed="false"
                        class="absolute right-3 top-2.5 w-7 h-7 rounded-sm text-on-surface-variant hover:text-dark-navy flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    >
                        <span id="eye-show-icon">
                            <i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                        </span>
                        <span id="eye-hide-icon" hidden>
                            <i data-lucide="eye-off" class="w-4 h-4" aria-hidden="true"></i>
                        </span>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center gap-gutter-sm pt-1">
                <input
                    id="remember-me"
                    name="remember"
                    type="checkbox"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="rounded-sm border-outline-variant text-dark-navy focus:ring-gold"
                >
                <label for="remember-me" class="font-body text-body-sm text-on-surface-variant cursor-pointer">
                    Ingat perangkat ini selama 30 hari
                </label>
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="mt-2 w-full inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-navy focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer"
            >
                <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
                <span>Masuk</span>
            </button>
        </form>

        <div class="pt-4 border-t border-outline-variant/50 text-center">
            <p class="font-body text-body-sm text-on-surface-variant">
                Belum memiliki kartu anggota?
                <a href="{{ route('register') }}" class="font-label text-label-md text-dark-navy hover:text-gold-hover underline underline-offset-4 ml-1">
                    Daftar Gratis
                </a>
            </p>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password-input');
            const togglePasswordBtn = document.getElementById('toggle-password-btn');
            const eyeShowIcon = document.getElementById('eye-show-icon');
            const eyeHideIcon = document.getElementById('eye-hide-icon');

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', () => {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    togglePasswordBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                    if (eyeShowIcon && eyeHideIcon) {
                        eyeShowIcon.hidden = isPassword;
                        eyeHideIcon.hidden = !isPassword;
                    }
                });
            }

            const dismissBtn = document.getElementById('dismiss-error-btn');
            const errorAlert = document.getElementById('login-error-alert');
            if (dismissBtn && errorAlert) {
                dismissBtn.addEventListener('click', () => {
                    errorAlert.hidden = true;
                });
            }
        });
    </script>
@endpush
