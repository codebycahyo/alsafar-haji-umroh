<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $pageTitle }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-bg font-sans text-ink antialiased">
    @php
        $brandName = config('brand.name');
        $user = auth()->user();
        $navLinks = [
            ['label' => __('site.jamaah.nav.dashboard'), 'href' => route('jamaah.dashboard'), 'active' => request()->routeIs('jamaah.dashboard', 'jamaah.pendaftaran.*', 'jamaah.daftar.*')],
            ['label' => __('site.jamaah.nav.dokumen'), 'href' => route('jamaah.dokumen.index'), 'active' => request()->routeIs('jamaah.dokumen.*')],
            ['label' => __('site.jamaah.nav.pembayaran'), 'href' => route('jamaah.pembayaran.index'), 'active' => request()->routeIs('jamaah.pembayaran.*')],
            ['label' => __('site.jamaah.nav.profil'), 'href' => route('jamaah.profil.edit'), 'active' => request()->routeIs('jamaah.profil.*')],
            ['label' => __('site.jamaah.nav.jelajah_paket'), 'href' => route('paket.index'), 'active' => false],
        ];
    @endphp

    <a href="#konten-jamaah" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-pill focus:bg-ink focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-surface">
        {{ __('site.global.skip_to_content') }}
    </a>

    <header
        x-data="{ mobileOpen: false }"
        @keydown.escape.window="mobileOpen = false"
        class="sticky top-4 z-50 px-4 sm:px-6"
    >
        <nav
            aria-label="{{ __('site.jamaah.area_label') }}"
            class="mx-auto flex max-w-container items-center justify-between gap-3 rounded-pill border border-border bg-surface/95 px-4 py-2 shadow-nav backdrop-blur-md sm:px-5"
        >
            <div class="flex items-center gap-2.5">
                <a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-2.5 whitespace-nowrap rounded-pill px-1 text-base font-bold tracking-tight text-ink">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-brand-500 text-surface shadow-sm" aria-hidden="true">
                        <x-icons.kaaba class="h-4 w-4" />
                    </span>
                    <span>{{ $brandName }}</span>
                </a>
                <span class="hidden rounded-pill bg-brand-50 px-2.5 py-0.5 text-[11px] font-semibold text-brand-600 sm:inline-block">
                    {{ __('site.jamaah.area_label') }}
                </span>
            </div>

            <ul class="hidden items-center gap-0.5 lg:flex">
                @foreach ($navLinks as $link)
                    <li>
                        <a
                            href="{{ $link['href'] }}"
                            @if ($link['active']) aria-current="page" @endif
                            class="relative inline-flex min-h-[44px] flex-col items-center justify-center whitespace-nowrap rounded-pill px-3.5 text-sm transition {{ $link['active'] ? 'font-semibold text-ink' : 'font-medium text-muted hover:text-ink' }}"
                        >
                            <span>{{ $link['label'] }}</span>
                            @if ($link['active'])
                                <span class="mt-0.5 h-1 w-1 rounded-pill bg-brand-600" aria-hidden="true"></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="hidden items-center gap-2.5 lg:flex">
                @if ($user?->id_jamaah)
                    <span class="rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-semibold text-muted tabular-nums">
                        {{ $user->id_jamaah }}
                    </span>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button type="submit" variant="ghost" size="sm">
                        <x-icons.log-out class="h-4 w-4" />
                        <span>{{ __('site.global.nav.keluar') }}</span>
                    </x-button>
                </form>
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="panel-jamaah-mobile"
                aria-label="{{ __('site.global.toggle_menu') }}"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-pill border border-border bg-surface text-ink transition hover:bg-surface-2 lg:hidden"
            >
                <x-icons.menu x-show="!mobileOpen" class="h-5 w-5" />
                <x-icons.x x-show="mobileOpen" x-cloak class="h-5 w-5" />
            </button>
        </nav>

        <div
            id="panel-jamaah-mobile"
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-smooth duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mx-auto mt-2 max-w-container rounded-card border border-border bg-surface p-4 shadow-nav lg:hidden"
        >
            <ul class="flex flex-col gap-1">
                @foreach ($navLinks as $link)
                    <li>
                        <a
                            href="{{ $link['href'] }}"
                            class="flex min-h-[44px] items-center rounded-input px-3.5 text-sm {{ $link['active'] ? 'bg-brand-50 font-semibold text-brand-600' : 'font-medium text-ink hover:bg-surface-2' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 border-t border-border pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button type="submit" variant="ghost" class="w-full">
                        <x-icons.log-out class="h-4 w-4" />
                        <span>{{ __('site.global.nav.keluar') }}</span>
                    </x-button>
                </form>
            </div>
        </div>
    </header>

    <main id="konten-jamaah" class="mx-auto w-full max-w-container flex-1 px-4 pt-10 pb-16 sm:px-6 lg:px-8">
        @if (session('success'))
            <div role="status" class="mb-6 flex items-center gap-3 rounded-mini border border-status-ok/25 bg-status-ok-bg px-4 py-3.5 text-sm font-semibold text-status-ok">
                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-pill bg-status-ok text-surface">
                    <x-icons.check class="h-3.5 w-3.5" />
                </span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mb-6 flex items-center gap-3 rounded-mini border border-status-bad/25 bg-status-bad-bg px-4 py-3.5 text-sm font-semibold text-status-bad">
                <x-icons.alert-circle class="h-5 w-5 shrink-0" />
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-border bg-surface py-6">
        <div class="mx-auto flex max-w-container flex-col items-start justify-between gap-2 px-4 text-xs text-muted sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <p>{{ __('site.footer.copyright', ['tahun' => now()->format('Y'), 'brand' => $brandName]) }}</p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('privasi') }}" class="hover:text-ink">{{ __('site.footer.privasi') }}</a>
                <span>{{ __('site.global.disclaimer') }}</span>
            </div>
        </div>
    </footer>
</body>
</html>
