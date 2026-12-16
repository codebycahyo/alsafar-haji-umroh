@php
    $brandName = config('brand.name');
    $opsiFilter = [
        null => __('site.paket.filters.semua'),
        'Umrah Reguler' => __('site.paket.filters.umrah_reguler'),
        'Umrah Plus' => __('site.paket.filters.umrah_plus'),
        'Haji Khusus' => __('site.paket.filters.haji_khusus'),
        'Haji Reguler' => __('site.paket.filters.haji_reguler'),
    ];
@endphp

<x-public-layout
    :title="__('site.paket.page_title', ['brand' => $brandName])"
    :description="__('site.paket.page_description')"
>
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-12 sm:pt-36 sm:pb-16">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            <x-section-heading
                as="h1"
                :label="__('site.paket.label')"
                :before="__('site.paket.title_before')"
                :accent="__('site.paket.title_accent')"
                :subtitle="__('site.paket.page_description')"
            >
                <x-slot:icon>
                    <x-icons.kaaba class="h-5 w-5 sm:h-6 sm:w-6" />
                </x-slot:icon>
            </x-section-heading>

            {{-- Panel Filter Jenis & Pencarian --}}
            <x-card padding="p-4 sm:p-5" class="mx-auto mt-10 max-w-4xl">
                <form method="GET" action="{{ route('paket.index') }}" class="flex flex-col gap-4 md:flex-row md:items-end">
                    @if ($jenisAktif)
                        <input type="hidden" name="jenis" value="{{ $jenisAktif }}">
                    @endif

                    <div class="flex-1">
                        <label for="cari-paket" class="block text-xs font-semibold text-ink">
                            {{ __('site.paket.cari_label') }}
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                                <x-icons.search class="h-4 w-4" />
                            </span>
                            <input
                                id="cari-paket"
                                type="search"
                                name="q"
                                value="{{ $kataKunci }}"
                                placeholder="{{ __('site.paket.cari_placeholder') }}"
                                class="h-12 w-full rounded-input border-border bg-surface pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-brand-500 focus:ring-brand-500"
                            >
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <x-button type="submit" variant="blue">
                            {{ __('site.paket.cari_button') }}
                        </x-button>

                        @if ($jenisAktif !== null || $kataKunci !== '')
                            <x-button variant="ghost" :href="route('paket.index')">
                                {{ __('site.paket.reset_filter') }}
                            </x-button>
                        @endif
                    </div>
                </form>

                <nav aria-label="{{ __('site.paket.label') }}" class="mt-4 flex flex-wrap gap-2 border-t border-border pt-4">
                    @foreach ($opsiFilter as $nilai => $label)
                        @php
                            $aktif = $jenisAktif === $nilai;
                            $queryParams = array_filter([
                                'jenis' => $nilai,
                                'q' => $kataKunci !== '' ? $kataKunci : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('paket.index', $queryParams) }}"
                            @if ($aktif) aria-current="page" @endif
                            class="inline-flex min-h-[44px] items-center rounded-pill px-4 text-xs font-semibold transition {{ $aktif ? 'bg-ink text-surface shadow-sm' : 'border border-border bg-surface-2 text-ink hover:bg-surface' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            </x-card>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            @if ($daftarPaket->isEmpty())
                <x-card class="mx-auto max-w-xl py-12 text-center">
                    <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-pill bg-surface-2 text-muted">
                        <x-icons.search class="h-5 w-5" />
                    </span>
                    <p class="mt-4 text-sm font-medium text-muted">{{ __('site.paket.empty') }}</p>
                    <div class="mt-5">
                        <x-button variant="ghost" size="sm" :href="route('paket.index')">
                            {{ __('site.paket.reset_filter') }}
                        </x-button>
                    </div>
                </x-card>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($daftarPaket as $paket)
                        @php
                            $fasilitasTiga = array_slice($paket->daftarFasilitas(), 0, 3);
                        @endphp
                        <x-card padding="p-6" class="flex flex-col justify-between transition duration-200 ease-smooth hover:-translate-y-0.5">
                            <div>
                                @if ($paket->gambar)
                                    <div class="mb-5 aspect-[16/10] overflow-hidden rounded-mini border border-border bg-surface-2">
                                        <img
                                            src="{{ Storage::url($paket->gambar) }}"
                                            alt="{{ $paket->nama_paket }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover"
                                        >
                                    </div>
                                @else
                                    <div class="mb-5 flex h-28 items-center justify-between rounded-mini border border-border bg-gradient-to-br from-brand-50 via-surface to-hero-lavender/50 px-5">
                                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-micro bg-surface text-brand-600 shadow-sm">
                                            <x-icons.kaaba class="h-5 w-5" />
                                        </span>
                                        <div class="text-right">
                                            <span class="block text-[11px] font-semibold text-muted tabular-nums">{{ $paket->kode_paket }}</span>
                                            <span class="mt-1 inline-block rounded-pill border border-border bg-surface px-3 py-0.5 text-xs font-semibold text-ink tabular-nums">
                                                {{ __('site.paket.durasi', ['hari' => $paket->durasi_hari]) }}
                                            </span>
                                        </div>
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-badge-status :status="$paket->jenis_paket" />
                                    <span class="text-xs font-medium text-muted tabular-nums">
                                        {{ __('site.paket.jadwal_mendatang_badge', ['jumlah' => $paket->jadwal_mendatang_count]) }}
                                    </span>
                                </div>

                                <h2 class="mt-3 text-xl font-semibold leading-snug text-ink">
                                    <a href="{{ route('paket.show', $paket) }}" class="hover:text-brand-600">
                                        {{ $paket->nama_paket }}
                                    </a>
                                </h2>

                                <ul class="mt-4 space-y-2 text-xs text-muted">
                                    @foreach ($fasilitasTiga as $fasilitas)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                                                <x-icons.check class="h-2.5 w-2.5" />
                                            </span>
                                            <span>{{ $fasilitas }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-6 border-t border-border pt-4">
                                <p class="text-xs text-muted">{{ __('site.mini_ui.per_jamaah') }}</p>
                                <p class="mt-0.5 text-2xl font-bold text-ink tabular-nums">{{ rupiah($paket->harga_paket) }}</p>

                                <x-button :href="route('paket.show', $paket)" class="mt-4 w-full">
                                    <span>{{ __('site.paket.lihat_detail') }}</span>
                                    <x-icons.arrow-right class="h-4 w-4" />
                                </x-button>
                            </div>
                        </x-card>
                    @endforeach
                </div>

                @if ($daftarPaket->hasPages())
                    <div class="mt-10">
                        {{ $daftarPaket->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-public-layout>
