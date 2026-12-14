@extends('layouts.auth')

@section('title', 'Beranda — Perpustakaan Umum')
@section('header_subtitle', 'Layanan Informasi & Literasi Publik')

@section('header_action')
    @auth
        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md bg-dark-navy text-on-dark-navy font-label text-label-lg hover:bg-primary-soft transition-colors duration-state-change">
            <i data-lucide="user" class="w-4 h-4" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
            <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
            <span>Masuk</span>
        </a>
    @endauth
@endsection

@section('content')
    <div class="w-full max-w-2xl bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-md text-center">
        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-md text-dark-navy">
            Selamat Datang di Perpustakaan Umum
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Sistem informasi manajemen perpustakaan berbasis web. Halaman beranda dan katalog buku lengkap akan dibangun pada tahap berikutnya.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-gutter-sm pt-2">
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
                    <span>Buka Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
                    <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Masuk ke Akun</span>
                </a>
            @endauth
            <a href="{{ route('about') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md border border-outline-variant text-dark-navy font-label text-label-lg hover:bg-surface-muted transition-colors duration-state-change">
                <span>Informasi Layanan</span>
            </a>
        </div>
    </div>
@endsection
