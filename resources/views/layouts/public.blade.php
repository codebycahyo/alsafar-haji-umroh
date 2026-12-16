<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg font-sans text-ink antialiased">
    @php
        $brandName = config('brand.name');
        $isHome = request()->routeIs('beranda') || request()->is('/');
        $anchorPrefix = $isHome ? '' : url('/');
        $initialActive = match (true) {
            request()->routeIs('paket.*') => 'paket',
            request()->routeIs('jadwal.*') => 'jadwal',
            $isHome => 'beranda',
            default => '',
        };
        $navItems = [
            ['id' => 'beranda', 'label' => __('site.global.nav.beranda'), 'href' => $isHome ? '#beranda' : url('/')],
            ['id' => 'paket', 'label' => __('site.global.nav.paket'), 'href' => Route::has('paket.index') && ! $isHome ? route('paket.index') : "{$anchorPrefix}#paket"],
            ['id' => 'jadwal', 'label' => __('site.global.nav.jadwal'), 'href' => Route::has('jadwal.index') && ! $isHome ? route('jadwal.index') : "{$anchorPrefix}#jadwal"],
            ['id' => 'langkah', 'label' => __('site.global.nav.langkah'), 'href' => "{$anchorPrefix}#langkah"],
            ['id' => 'simulasi', 'label' => __('site.global.nav.simulasi'), 'href' => "{$anchorPrefix}#simulasi"],
            ['id' => 'faq', 'label' => __('site.global.nav.faq'), 'href' => "{$anchorPrefix}#faq"],
        ];
        $waPesanUmum = __('site.global.wa_general', ['brand' => $brandName]);
        $privasiHref = Route::has('privasi') ? route('privasi') : "{$anchorPrefix}#kontak";
    @endphp

    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-pill focus:bg-ink focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-surface">
        {{ __('site.global.skip_to_content') }}
    </a>

    {{-- Navbar Pill Melayang (DESIGN.md bagian 3.1) --}}
    <header
        x-data="{ mobileOpen: false, activeSection: '{{ $initialActive }}' }"
        @keydown.escape.window="mobileOpen = false"
        class="sticky top-4 z-50 px-4 sm:px-6"
    >
        <nav
            aria-label="{{ $brandName }}"
            class="mx-auto flex max-w-nav items-center justify-between gap-3 rounded-pill border border-border bg-surface/95 px-4 py-2 shadow-nav backdrop-blur-md sm:px-5"
        >
            <a href="{{ url('/') }}" class="inline-flex min-h-[44px] shrink-0 items-center gap-2.5 whitespace-nowrap rounded-pill px-1 text-base font-bold tracking-tight text-ink">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-brand-500 text-surface shadow-sm" aria-hidden="true">
                    <x-icons.kaaba class="h-4 w-4" />
                </span>
                <span>{{ $brandName }}</span>
            </a>

            <ul class="hidden items-center gap-0.5 lg:flex">
                @foreach ($navItems as $item)
                    <li>
                        <a
                            href="{{ $item['href'] }}"
                            @click="activeSection = '{{ $item['id'] }}'"
                            class="relative inline-flex min-h-[44px] flex-col items-center justify-center whitespace-nowrap rounded-pill px-3 text-sm font-medium transition-colors duration-200 hover:text-ink"
                            :class="activeSection === '{{ $item['id'] }}' ? 'text-ink font-semibold' : 'text-muted'"
                        >
                            <span>{{ $item['label'] }}</span>
                            <span
                                x-show="activeSection === '{{ $item['id'] }}'"
                                x-cloak
                                class="mt-0.5 h-1 w-1 rounded-pill bg-ink"
                                aria-hidden="true"
                            ></span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="hidden shrink-0 items-center gap-2 lg:flex">
                @auth
                    <x-button
                        size="sm"
                        href="{{ auth()->user()->isAdmin() && Route::has('admin.dashboard') ? route('admin.dashboard') : route('dashboard') }}"
                    >
                        {{ auth()->user()->isAdmin() ? __('site.global.nav.admin') : __('site.global.nav.akun') }}
                    </x-button>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center whitespace-nowrap rounded-pill px-3 text-sm font-medium text-muted transition hover:text-ink">
                        {{ __('site.global.nav.masuk') }}
                    </a>
                    <x-button size="sm" href="{{ route('register') }}" class="whitespace-nowrap">
                        {{ __('site.global.nav.cta') }}
                    </x-button>
                @endauth
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="panel-navigasi-mobile"
                aria-label="{{ __('site.global.toggle_menu') }}"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-pill border border-border bg-surface text-ink transition hover:bg-surface-2 lg:hidden"
            >
                <x-icons.menu x-show="!mobileOpen" class="h-5 w-5" />
                <x-icons.x x-show="mobileOpen" x-cloak class="h-5 w-5" />
            </button>
        </nav>

        {{-- Panel Navigasi Mobile & Tablet --}}
        <div
            id="panel-navigasi-mobile"
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-smooth duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mx-auto mt-2 max-w-nav rounded-card border border-border bg-surface p-4 shadow-nav lg:hidden"
        >
            <ul class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <li>
                        <a
                            href="{{ $item['href'] }}"
                            @click="activeSection = '{{ $item['id'] }}'; mobileOpen = false"
                            class="flex min-h-[44px] items-center rounded-input px-3.5 text-sm font-medium text-ink transition hover:bg-surface-2"
                        >
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 flex flex-col gap-2 border-t border-border pt-4">
                @auth
                    <x-button href="{{ auth()->user()->isAdmin() && Route::has('admin.dashboard') ? route('admin.dashboard') : route('dashboard') }}" class="w-full">
                        {{ auth()->user()->isAdmin() ? __('site.global.nav.admin') : __('site.global.nav.akun') }}
                    </x-button>
                @else
                    <x-button variant="ghost" href="{{ route('login') }}" class="w-full">
                        {{ __('site.global.nav.masuk') }}
                    </x-button>
                    <x-button href="{{ route('register') }}" class="w-full">
                        {{ __('site.global.nav.cta') }}
                    </x-button>
                @endauth
            </div>
        </div>
    </header>

    <main id="konten-utama">
        {{ $slot }}
    </main>

    {{-- Footer dengan Wordmark Raksasa Pudar (DESIGN.md bagian 3.11) --}}
    <footer class="islamic-pattern relative mt-16 overflow-hidden border-t border-border bg-surface pt-14">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 pb-12 md:grid-cols-12">
                <div class="md:col-span-4">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-ink">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-brand-500 text-surface" aria-hidden="true">
                            <x-icons.kaaba class="h-4 w-4" />
                        </span>
                        <span>{{ $brandName }}</span>
                    </a>
                    <p class="mt-3 max-w-sm text-sm text-muted">
                        {{ __('site.global.meta_description') }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h2 class="text-xs font-semibold tracking-wide text-ink">{{ __('site.footer.col_jelajahi') }}</h2>
                    <ul class="mt-3 space-y-1 text-sm text-muted">
                        <li><a href="{{ $anchorPrefix }}#paket" class="inline-flex min-h-[44px] items-center transition hover:text-ink">{{ __('site.global.nav.paket') }}</a></li>
                        <li><a href="{{ $anchorPrefix }}#jadwal" class="inline-flex min-h-[44px] items-center transition hover:text-ink">{{ __('site.global.nav.jadwal') }}</a></li>
                        <li><a href="{{ $anchorPrefix }}#langkah" class="inline-flex min-h-[44px] items-center transition hover:text-ink">{{ __('site.global.nav.langkah') }}</a></li>
                        <li><a href="{{ $anchorPrefix }}#simulasi" class="inline-flex min-h-[44px] items-center transition hover:text-ink">{{ __('site.global.nav.simulasi') }}</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h2 class="text-xs font-semibold tracking-wide text-ink">{{ __('site.footer.col_bantuan') }}</h2>
                    <ul class="mt-3 space-y-1 text-sm text-muted">
                        <li><a href="{{ $anchorPrefix }}#faq" class="inline-flex min-h-[44px] items-center transition hover:text-ink">{{ __('site.global.nav.faq') }}</a></li>
                        <li><a href="{{ $privasiHref }}" class="inline-flex min-h-[44px] items-center transition hover:text-ink">{{ __('site.footer.privasi') }}</a></li>
                        <li>
                            <a
                                href="{{ wa_link($waPesanUmum) }}"
                                @if (wa_is_configured()) target="_blank" rel="noopener noreferrer" @endif
                                class="inline-flex min-h-[44px] items-center transition hover:text-ink"
                            >
                                {{ __('site.footer.whatsapp') }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h2 class="text-xs font-semibold tracking-wide text-ink">{{ __('site.footer.col_kantor') }}</h2>
                    <ul class="mt-3 space-y-3 text-sm text-muted">
                        @foreach ($cabangList as $cabang)
                            <li>
                                <p class="font-medium text-ink">{{ $cabang->nama_cabang }}</p>
                                @if ($cabang->alamat)
                                    <p class="text-xs text-muted">{{ $cabang->alamat }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col items-start justify-between gap-2 border-t border-border py-6 text-xs text-muted sm:flex-row sm:items-center">
                <p>{{ __('site.footer.copyright', ['tahun' => now()->format('Y'), 'brand' => $brandName]) }}</p>
                <p>{{ __('site.global.disclaimer') }}</p>
            </div>
        </div>

        {{-- Wordmark raksasa abu sangat pudar terpotong di dasar halaman --}}
        <div aria-hidden="true" class="pointer-events-none select-none overflow-hidden pt-2 text-center">
            <span class="block translate-y-4 text-[clamp(4.5rem,17vw,13.5rem)] font-bold leading-[0.78] tracking-[-0.04em] text-ink/[0.045]">
                {{ $brandName }}
            </span>
        </div>
    </footer>
</body>
</html>
