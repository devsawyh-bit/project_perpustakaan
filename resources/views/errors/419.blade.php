@extends('layouts.error')

@section('title', '419 Sesi Kedaluwarsa — Perpustakaan Umum')

@section('content')
    <div class="w-12 h-12 rounded-full bg-gold-soft text-dark-navy flex items-center justify-center mx-auto">
        <i data-lucide="clock" class="w-6 h-6" aria-hidden="true"></i>
    </div>
    <h1 class="font-headline text-headline-md text-dark-navy">419 — Sesi Kedaluwarsa</h1>
    <p class="font-body text-body-md text-on-surface-variant">
        Halaman ini sudah terlalu lama dibuka sehingga token keamanannya tidak berlaku lagi. Muat ulang halaman, lalu coba kembali.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-gutter-sm pt-2">
        <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change cursor-pointer">
            <i data-lucide="refresh-cw" class="w-4 h-4" aria-hidden="true"></i>
            <span>Muat Ulang</span>
        </button>
        <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md border border-outline-variant text-dark-navy font-label text-label-lg hover:bg-surface-muted transition-colors duration-state-change">
            <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
            <span>Masuk Kembali</span>
        </a>
    </div>
@endsection
