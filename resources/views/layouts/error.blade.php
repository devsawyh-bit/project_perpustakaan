<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Terjadi Kesalahan — Perpustakaan Umum')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-surface text-on-surface font-body antialiased selection:bg-gold-soft selection:text-dark-navy">
    <div class="min-h-screen flex flex-col justify-between">

        <header class="w-full py-6 px-page-margin">
            <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-gutter-md">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-md py-1">
                    <span class="w-10 h-10 rounded-md bg-dark-navy text-gold flex items-center justify-center shrink-0">
                        <i data-lucide="book-open" class="w-5 h-5" aria-hidden="true"></i>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-title-md text-dark-navy">PERPUSTAKAAN UMUM</span>
                        <span class="font-label text-label-md text-on-surface-variant">Portal Layanan Perpustakaan</span>
                    </span>
                </a>

                <a href="{{ url('/') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-dark-navy hover:text-gold-hover transition-colors duration-state-change">
                    <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-page-margin py-8">
            <div class="w-full max-w-md bg-surface-card rounded-xl border border-outline-variant/70 shadow-md p-6 sm:p-8 flex flex-col gap-gutter-md text-center">
                @yield('content')
            </div>
        </main>

        <footer class="w-full py-6 px-page-margin text-center">
            <p class="font-body text-body-sm text-on-surface-variant">
                © {{ date('Y') }} Perpustakaan Umum · Layanan Informasi &amp; Literasi Publik
            </p>
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
