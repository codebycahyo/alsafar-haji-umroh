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
<body class="min-h-screen bg-bg font-sans text-ink antialiased">
    @php
        $brandName = config('brand.name');
        $user = auth()->user();

        $menuGroups = [
            null => [
                ['label' => __('site.admin.menu.dashboard'), 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'badge' => null],
            ],
            __('site.admin.groups.operasional') => [
                ['label' => __('site.admin.menu.pendaftaran'), 'route' => 'admin.pendaftaran.index', 'pattern' => 'admin.pendaftaran.*', 'badge' => null],
                ['label' => __('site.admin.menu.pembayaran'), 'route' => 'admin.pembayaran.index', 'pattern' => 'admin.pembayaran.*', 'badge' => null],
                ['label' => __('site.admin.menu.konfirmasi'), 'route' => 'admin.konfirmasi.index', 'pattern' => 'admin.konfirmasi.*', 'badge' => $konfirmasiMenunggu > 0 ? $konfirmasiMenunggu : null],
                ['label' => __('site.admin.menu.dokumen'), 'route' => 'admin.dokumen.index', 'pattern' => 'admin.dokumen.*', 'badge' => $dokumenMenunggu > 0 ? $dokumenMenunggu : null],
                ['label' => __('site.admin.menu.perlengkapan'), 'route' => 'admin.perlengkapan.index', 'pattern' => 'admin.perlengkapan.*', 'badge' => null],
            ],
            __('site.admin.groups.master') => [
                ['label' => __('site.admin.menu.paket'), 'route' => 'admin.paket.index', 'pattern' => 'admin.paket.*', 'badge' => null],
                ['label' => __('site.admin.menu.jadwal'), 'route' => 'admin.jadwal.index', 'pattern' => 'admin.jadwal.*', 'badge' => null],
                ['label' => __('site.admin.menu.hotel'), 'route' => 'admin.hotel.index', 'pattern' => 'admin.hotel.*', 'badge' => null],
                ['label' => __('site.admin.menu.maskapai'), 'route' => 'admin.maskapai.index', 'pattern' => 'admin.maskapai.*', 'badge' => null],
                ['label' => __('site.admin.menu.muthawwif'), 'route' => 'admin.muthawwif.index', 'pattern' => 'admin.muthawwif.*', 'badge' => null],
                ['label' => __('site.admin.menu.jamaah'), 'route' => 'admin.jamaah.index', 'pattern' => 'admin.jamaah.*', 'badge' => null],
                ['label' => __('site.admin.menu.cabang'), 'route' => 'admin.cabang.index', 'pattern' => 'admin.cabang.*', 'badge' => null],
                ['label' => __('site.admin.menu.staff'), 'route' => 'admin.staff.index', 'pattern' => 'admin.staff.*', 'badge' => null],
            ],
            __('site.admin.groups.laporan') => [
                ['label' => __('site.admin.menu.laporan_pembayaran'), 'route' => 'admin.laporan.pembayaran', 'pattern' => 'admin.laporan.*', 'badge' => null],
                ['label' => __('site.admin.menu.log_paket'), 'route' => 'admin.log-paket.index', 'pattern' => 'admin.log-paket.*', 'badge' => null],
            ],
        ];
    @endphp

    <a href="#konten-admin" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-pill focus:bg-ink focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-surface">
        {{ __('site.global.skip_to_content') }}
    </a>

    <div
        x-data="{ drawerOpen: false }"
        @keydown.escape.window="drawerOpen = false"
        class="mx-auto flex min-h-screen max-w-[1440px] gap-6 p-4 sm:p-6"
    >
        {{-- Backdrop Drawer Mobile --}}
        <div
            x-show="drawerOpen"
            x-cloak
            @click="drawerOpen = false"
            x-transition.opacity.duration.200ms
            class="no-print fixed inset-0 z-40 bg-ink/45 backdrop-blur-xs lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar Putih Radius 24px (Desktop tetap, Mobile menjadi Drawer) --}}
        <aside
            :class="drawerOpen ? 'translate-x-0' : '-translate-x-[120%] lg:translate-x-0'"
            aria-label="{{ __('site.admin.brand_badge') }}"
            class="no-print fixed inset-y-4 left-4 z-50 flex w-72 shrink-0 flex-col justify-between overflow-y-auto rounded-card border border-border bg-surface p-5 shadow-nav transition-transform duration-200 ease-smooth lg:static lg:inset-auto lg:h-[calc(100vh-3rem)] lg:w-64 lg:sticky lg:top-6 lg:shadow-card"
        >
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-border">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap text-base font-bold tracking-tight text-ink">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-[10px] bg-brand-500 text-surface shadow-sm" aria-hidden="true">
                            <x-icons.kaaba class="h-4 w-4" />
                        </span>
                        <span>{{ $brandName }}</span>
                    </a>

                    <span class="whitespace-nowrap rounded-pill bg-brand-50 px-2.5 py-0.5 text-[11px] font-semibold text-brand-600">
                        {{ __('site.admin.brand_badge') }}
                    </span>

                    <button
                        type="button"
                        @click="drawerOpen = false"
                        aria-label="{{ __('site.global.toggle_menu') }}"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-pill text-muted hover:bg-surface-2 hover:text-ink lg:hidden"
                    >
                        <x-icons.x class="h-4 w-4" />
                    </button>
                </div>

                <nav class="mt-4 space-y-5">
                    @foreach ($menuGroups as $groupLabel => $items)
                        <div>
                            @if ($groupLabel)
                                <p class="mb-1.5 px-3 text-[11px] font-semibold tracking-wide text-muted">
                                    {{ $groupLabel }}
                                </p>
                            @endif

                            <ul class="space-y-0.5">
                                @foreach ($items as $item)
                                    @php
                                        $tersedia = Route::has($item['route']);
                                        $aktif = $tersedia && request()->routeIs($item['pattern']);
                                    @endphp
                                    <li>
                                        @if ($tersedia)
                                            <a
                                                href="{{ route($item['route']) }}"
                                                @if ($aktif) aria-current="page" @endif
                                                class="flex min-h-[44px] items-center justify-between gap-2 rounded-input px-3 py-2 text-xs font-semibold transition {{ $aktif ? 'bg-brand-600 text-surface shadow-sm' : 'text-ink hover:bg-surface-2' }}"
                                            >
                                                <span class="truncate">{{ $item['label'] }}</span>
                                                @if ($item['badge'])
                                                    <span class="rounded-pill px-2 py-0.5 text-[11px] font-bold tabular-nums {{ $aktif ? 'bg-surface text-brand-600' : 'border status-pill status-pill-warn' }}">
                                                        {{ $item['badge'] }}
                                                    </span>
                                                @endif
                                            </a>
                                        @else
                                            <span class="flex min-h-[38px] items-center justify-between gap-2 rounded-input px-3 py-1.5 text-xs font-medium text-muted/65">
                                                <span class="truncate">{{ $item['label'] }}</span>
                                                <span class="rounded-pill bg-surface-2 px-2 py-0.5 text-[10px] text-muted">
                                                    {{ __('site.admin.segera_hadir_fase7') }}
                                                </span>
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>
            </div>

            <div class="mt-6 border-t border-border pt-4 space-y-2">
                <a
                    href="{{ url('/') }}"
                    class="flex min-h-[44px] items-center justify-center rounded-pill border border-border bg-surface-2 px-3 text-xs font-semibold text-ink transition hover:bg-surface"
                >
                    {{ __('site.admin.lihat_situs') }}
                </a>
            </div>
        </aside>

        {{-- Kolom Konten Utama Admin --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="no-print mb-6 flex items-center justify-between gap-3 rounded-card border border-border bg-surface px-4 py-3 shadow-card sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="drawerOpen = true"
                        aria-label="{{ __('site.global.toggle_menu') }}"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-pill border border-border bg-surface text-ink transition hover:bg-surface-2 lg:hidden"
                    >
                        <x-icons.menu class="h-5 w-5" />
                    </button>

                    <h1 class="truncate text-lg font-bold text-ink sm:text-xl">
                        {{ $heading }}
                    </h1>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <span class="hidden text-xs font-semibold text-muted sm:inline-block">
                        {{ $user?->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-button type="submit" variant="ghost" size="sm">
                            <x-icons.log-out class="h-4 w-4" />
                            <span class="hidden sm:inline">{{ __('site.global.nav.keluar') }}</span>
                        </x-button>
                    </form>
                </div>
            </header>

            <main id="konten-admin" class="flex-1">
                @if (session('success'))
                    <div role="status" class="no-print mb-6 flex items-center gap-3 rounded-mini border border-status-ok/25 bg-status-ok-bg px-4 py-3.5 text-sm font-semibold text-status-ok">
                        <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-pill bg-status-ok text-surface">
                            <x-icons.check class="h-3.5 w-3.5" />
                        </span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="no-print mb-6 flex items-center gap-3 rounded-mini border border-status-bad/25 bg-status-bad-bg px-4 py-3.5 text-sm font-semibold text-status-bad">
                        <x-icons.alert-circle class="h-5 w-5 shrink-0" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
