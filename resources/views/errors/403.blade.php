@extends('layouts.auth')

@section('title', '403 Akses Ditolak — Perpustakaan Umum')
@section('header_subtitle', 'Akses Dibatasi')

@section('header_action')
    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-dark-navy hover:text-gold-hover transition-colors duration-state-change">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali ke Beranda</span>
    </a>
@endsection

@section('content')
    <div class="w-full max-w-md bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-md text-center">
        <div class="w-12 h-12 rounded-full bg-error/10 text-error flex items-center justify-center mx-auto">
            <i data-lucide="alert-circle" class="w-6 h-6" aria-hidden="true"></i>
        </div>
        <h1 class="font-headline text-headline-md text-dark-navy">403 — Akses Ditolak</h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Anda tidak memiliki hak akses untuk membuka halaman ini.
        </p>
        <div class="pt-2">
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
                    Kembali ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
                    Masuk ke Akun
                </a>
            @endauth
        </div>
    </div>
@endsection
