@extends('layouts.error')

@section('title', '500 Kesalahan Server — Perpustakaan Umum')

@section('content')
    <div class="w-12 h-12 rounded-full bg-error/10 text-error flex items-center justify-center mx-auto">
        <i data-lucide="server-crash" class="w-6 h-6" aria-hidden="true"></i>
    </div>
    <h1 class="font-headline text-headline-md text-dark-navy">500 — Terjadi Kesalahan Server</h1>
    <p class="font-body text-body-md text-on-surface-variant">
        Permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi atau hubungi petugas perpustakaan bila masalah berlanjut.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-gutter-sm pt-2">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
            <i data-lucide="home" class="w-4 h-4" aria-hidden="true"></i>
            <span>Ke Beranda</span>
        </a>
        <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-md border border-outline-variant text-dark-navy font-label text-label-lg hover:bg-surface-muted transition-colors duration-state-change">
            <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
            <span>Masuk ke Akun</span>
        </a>
    </div>
@endsection
