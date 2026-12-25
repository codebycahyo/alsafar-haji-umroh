<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title') | {{ config('brand.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg font-sans text-ink antialiased">
    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-10">
        {{-- Bilah aksi di atas dokumen (disembunyikan saat dicetak) --}}
        <div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3">
            @yield('toolbar')
        </div>

        {{-- Lembar Dokumen Resmi Siap Cetak --}}
        <article class="print-sheet rounded-card border border-border bg-surface p-6 shadow-card sm:p-10">
            @include('layouts.partials._print_header')

            <div class="mt-6">
                @yield('content')
            </div>

            @include('layouts.partials._print_footer')
        </article>
    </div>
</body>
</html>
