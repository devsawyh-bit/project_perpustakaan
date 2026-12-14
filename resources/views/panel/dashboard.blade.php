@extends('layouts.auth')

@section('title', 'Panel Perpustakaan — Perpustakaan Umum')
@section('header_subtitle', 'Panel Pengelola')

@section('header_action')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-md border border-outline-variant text-dark-navy font-label text-label-lg hover:bg-surface-muted transition-colors duration-state-change cursor-pointer">
            <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
            <span>Keluar</span>
        </button>
    </form>
@endsection

@section('content')
    <div class="w-full max-w-xl bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-md">
        @if (session('status'))
            <div role="status" class="rounded-lg bg-success/10 border border-success p-4 text-body-sm text-dark-navy">
                {{ session('status') }}
            </div>
        @endif

        <span class="inline-flex w-fit items-center gap-gutter-xs px-3 py-1 rounded-full bg-gold-soft text-dark-navy font-label text-label-md">
            Peran: {{ auth()->user()->role->name }}
        </span>
        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-md text-dark-navy">
            Halo, {{ auth()->user()->name }}
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Anda berhasil masuk ke Panel Pengelola Perpustakaan Umum. Sidebar, manajemen buku, transaksi peminjaman/pengembalian, dan laporan akan dibangun pada tahap berikutnya.
        </p>
    </div>
@endsection
