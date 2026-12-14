@extends('layouts.auth')

@section('title', 'Daftar Akun Anggota — Perpustakaan Umum')
@section('header_subtitle', 'Pendaftaran Anggota Baru')

@section('header_action')
    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-dark-navy hover:text-gold-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-md px-2 py-1">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali ke Beranda</span>
    </a>
@endsection

@section('content')
    <div class="w-full max-w-lg bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-lg">

        <div class="flex flex-col gap-gutter-xs text-center">
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-md text-dark-navy">
                Daftar Akun Anggota
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Buat akun anggota Perpustakaan Umum untuk meminjam buku dan memantau riwayat bacaan Anda.
            </p>
        </div>

        @if ($errors->any())
            <div id="register-error-alert" role="alert" class="rounded-lg bg-error/10 border border-error p-4 flex items-start gap-gutter-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 text-error shrink-0 mt-0.5" aria-hidden="true"></i>
                <div class="flex-1">
                    <p class="font-label text-label-lg text-error">Pendaftaran Belum Berhasil</p>
                    <p class="font-body text-body-sm text-dark-navy mt-0.5">
                        {{ $errors->first() }}
                    </p>
                </div>
                <button type="button" id="dismiss-register-error-btn" aria-label="Tutup pesan galat" class="text-error hover:opacity-75 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error rounded-sm">
                    <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
                </button>
            </div>
        @endif

        <form id="register-form" method="POST" action="{{ route('register.store') }}" novalidate class="flex flex-col gap-gutter-md">
            @csrf

            <!-- Nama Lengkap -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="name-input" class="font-label text-label-lg text-dark-navy">Nama Lengkap</label>
                <div class="relative">
                    <input
                        id="name-input"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        autofocus
                        required
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                        @if ($errors->has('name')) aria-describedby="name-error" @endif
                        class="w-full rounded-md border {{ $errors->has('name') ? 'border-error' : 'border-outline-variant' }} bg-surface-card pl-10 pr-4 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                    >
                    <i data-lucide="user" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                </div>
                @error('name')
                    <p id="name-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email & Telepon -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="email-input" class="font-label text-label-lg text-dark-navy">Alamat Surel</label>
                    <div class="relative">
                        <input
                            id="email-input"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@surel.id"
                            autocomplete="email"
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

                <div class="flex flex-col gap-gutter-xs">
                    <label for="phone-input" class="font-label text-label-lg text-dark-navy">Nomor Telepon</label>
                    <div class="relative">
                        <input
                            id="phone-input"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            required
                            aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                            @if ($errors->has('phone')) aria-describedby="phone-error" @endif
                            class="w-full rounded-md border {{ $errors->has('phone') ? 'border-error' : 'border-outline-variant' }} bg-surface-card pl-10 pr-4 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                        >
                        <i data-lucide="phone" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                    </div>
                    @error('phone')
                        <p id="phone-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alamat Lengkap -->
            <div class="flex flex-col gap-gutter-xs">
                <label for="address-input" class="font-label text-label-lg text-dark-navy">Alamat Lengkap</label>
                <div class="relative">
                    <textarea
                        id="address-input"
                        name="address"
                        rows="2"
                        placeholder="Masukkan alamat tempat tinggal"
                        autocomplete="street-address"
                        required
                        aria-invalid="{{ $errors->has('address') ? 'true' : 'false' }}"
                        @if ($errors->has('address')) aria-describedby="address-error" @endif
                        class="w-full rounded-md border {{ $errors->has('address') ? 'border-error' : 'border-outline-variant' }} bg-surface-card pl-10 pr-4 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                    >{{ old('address') }}</textarea>
                    <i data-lucide="map-pin" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                </div>
                @error('address')
                    <p id="address-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kata Sandi & Konfirmasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="password-input" class="font-label text-label-lg text-dark-navy">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="password-input"
                            name="password"
                            type="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            @if ($errors->has('password')) aria-describedby="password-error" @endif
                            class="w-full rounded-md border {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }} bg-surface-card pl-10 pr-11 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                        >
                        <i data-lucide="lock" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                        <button
                            type="button"
                            data-toggle-password="password-input"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            aria-pressed="false"
                            class="absolute right-3 top-2.5 w-7 h-7 rounded-sm text-on-surface-variant hover:text-dark-navy flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            <span data-eye-show>
                                <i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                            <span data-eye-hide hidden>
                                <i data-lucide="eye-off" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="password-confirmation-input" class="font-label text-label-lg text-dark-navy">Konfirmasi Sandi</label>
                    <div class="relative">
                        <input
                            id="password-confirmation-input"
                            name="password_confirmation"
                            type="password"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            required
                            class="w-full rounded-md border border-outline-variant bg-surface-card pl-10 pr-11 py-2.5 font-body text-body-md text-dark-navy placeholder:text-on-surface-variant/60 focus:border-gold focus:ring-gold"
                        >
                        <i data-lucide="lock" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-3.5 pointer-events-none" aria-hidden="true"></i>
                        <button
                            type="button"
                            data-toggle-password="password-confirmation-input"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                            aria-pressed="false"
                            class="absolute right-3 top-2.5 w-7 h-7 rounded-sm text-on-surface-variant hover:text-dark-navy flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            <span data-eye-show>
                                <i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                            <span data-eye-hide hidden>
                                <i data-lucide="eye-off" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Register Button -->
            <button
                type="submit"
                class="mt-2 w-full inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-navy focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer"
            >
                <i data-lucide="user-plus" class="w-4 h-4" aria-hidden="true"></i>
                <span>Daftar Sekarang</span>
            </button>
        </form>

        <div class="pt-4 border-t border-outline-variant/50 text-center">
            <p class="font-body text-body-sm text-on-surface-variant">
                Sudah memiliki kartu anggota?
                <a href="{{ route('login') }}" class="font-label text-label-md text-dark-navy hover:text-gold-hover underline underline-offset-4 ml-1">
                    Masuk di sini
                </a>
            </p>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-toggle-password]').forEach((button) => {
                button.addEventListener('click', () => {
                    const targetId = button.getAttribute('data-toggle-password');
                    const input = targetId ? document.getElementById(targetId) : null;
                    if (!input) return;

                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');

                    const showIcon = button.querySelector('[data-eye-show]');
                    const hideIcon = button.querySelector('[data-eye-hide]');
                    if (showIcon && hideIcon) {
                        showIcon.hidden = isPassword;
                        hideIcon.hidden = !isPassword;
                    }
                });
            });

            const dismissBtn = document.getElementById('dismiss-register-error-btn');
            const errorAlert = document.getElementById('register-error-alert');
            if (dismissBtn && errorAlert) {
                dismissBtn.addEventListener('click', () => {
                    errorAlert.hidden = true;
                });
            }
        });
    </script>
@endpush
