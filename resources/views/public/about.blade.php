@extends('layouts.auth')

@section('title', 'Informasi Layanan — Perpustakaan Umum')
@section('header_subtitle', 'Tentang Perpustakaan')

@section('header_action')
    <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-dark-navy hover:text-gold-hover transition-colors duration-state-change">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali ke Masuk</span>
    </a>
@endsection

@section('content')
    <div class="w-full max-w-xl bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-md">
        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-md text-dark-navy">
            Informasi Pendaftaran &amp; Layanan
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Pendaftaran anggota baru dan pemulihan kata sandi dilakukan langsung melalui meja layanan petugas perpustakaan dengan membawa identitas resmi.
        </p>
        <div class="rounded-lg bg-soft-blue/50 border border-outline-variant/60 p-4 text-body-sm text-dark-navy flex flex-col gap-gutter-xs">
            <p class="font-label text-label-lg">Ketentuan Umum Layanan</p>
            <p>Halaman profil lengkap perpustakaan (visi, misi, jam operasional, dan kontak) akan terhubung dengan pengaturan database pada tahap selanjutnya.</p>
        </div>
        <div class="pt-2">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-sm px-5 py-2.5 rounded-md bg-gold text-on-gold font-label text-label-lg hover:bg-gold-hover transition-colors duration-state-change">
                <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
                <span>Masuk ke Akun</span>
            </a>
        </div>
    </div>
@endsection
