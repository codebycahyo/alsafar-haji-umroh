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
    :title="__('site.jadwal.page_title', ['brand' => $brandName])"
    :description="__('site.jadwal.page_description')"
>
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-12 sm:pt-36 sm:pb-16">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            <x-section-heading
                as="h1"
                :label="__('site.jadwal.label')"
                :before="__('site.jadwal.title_before')"
                :accent="__('site.jadwal.title_accent')"
                :subtitle="__('site.jadwal.subtitle')"
            >
                <x-slot:icon>
                    <x-icons.calendar class="h-5 w-5 sm:h-6 sm:w-6" />
                </x-slot:icon>
            </x-section-heading>

            <nav aria-label="{{ __('site.jadwal.label') }}" class="mt-8 flex flex-wrap justify-center gap-2">
                @foreach ($opsiFilter as $nilai => $label)
                    @php
                        $aktif = $jenisAktif === $nilai;
                        $params = $nilai ? ['jenis' => $nilai] : [];
                    @endphp
                    <a
                        href="{{ route('jadwal.index', $params) }}"
                        @if ($aktif) aria-current="page" @endif
                        class="inline-flex min-h-[44px] items-center rounded-pill px-4 text-xs font-semibold transition {{ $aktif ? 'bg-ink text-surface shadow-sm' : 'border border-border bg-surface text-ink hover:bg-surface-2' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            @if ($daftarJadwal->isEmpty())
                <x-card class="mx-auto max-w-xl py-12 text-center">
                    <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-pill bg-surface-2 text-muted">
                        <x-icons.calendar class="h-5 w-5" />
                    </span>
                    <p class="mt-4 text-sm font-medium text-muted">{{ __('site.jadwal.empty') }}</p>
                    @if ($jenisAktif !== null)
                        <div class="mt-5">
                            <x-button variant="ghost" size="sm" :href="route('jadwal.index')">
                                {{ __('site.paket.reset_filter') }}
                            </x-button>
                        </div>
                    @endif
                </x-card>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($daftarJadwal as $jadwal)
                        @php
                            $penuh = $jadwal->kuota_tersedia <= 0;
                            $terisi = max(0, $jadwal->kuota_total - $jadwal->kuota_tersedia);
                            $persenTerisi = $jadwal->kuota_total > 0
                                ? min(100, (int) round(($terisi / $jadwal->kuota_total) * 100))
                                : 100;
                            $daftarHref = Route::has('jamaah.daftar.create')
                                ? route('jamaah.daftar.create', $jadwal)
                                : route('register');
                        @endphp
                        <x-card padding="p-6" class="flex flex-col justify-between transition duration-200 ease-smooth hover:-translate-y-0.5">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-pill bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 tabular-nums">
                                        {{ $jadwal->kode_kloter }}
                                    </span>
                                    @if ($penuh)
                                        <x-badge-status status="Penuh">{{ __('site.jadwal.penuh') }}</x-badge-status>
                                    @else
                                        <span class="text-xs font-semibold text-ink tabular-nums">
                                            {{ $jadwal->tgl_berangkat->translatedFormat('d F Y') }}
                                        </span>
                                    @endif
                                </div>

                                @if ($jadwal->paket)
                                    <div class="mt-3">
                                        <x-badge-status :status="$jadwal->paket->jenis_paket" />
                                    </div>
                                    <h2 class="mt-2.5 text-lg font-semibold leading-snug text-ink">
                                        <a href="{{ route('paket.show', $jadwal->paket) }}" class="hover:text-brand-600">
                                            {{ $jadwal->paket->nama_paket }}
                                        </a>
                                    </h2>
                                @endif

                                @if ($penuh)
                                    <p class="mt-1 text-xs text-muted tabular-nums">
                                        {{ $jadwal->tgl_berangkat->translatedFormat('d F Y') }}
                                    </p>
                                @endif

                                <dl class="mt-4 space-y-2 rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.maskapai_label') }}</dt>
                                        <dd class="font-medium text-ink">{{ $jadwal->maskapai?->nama_maskapai }} ({{ $jadwal->maskapai?->kode_iata }})</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</dt>
                                        <dd class="truncate font-medium text-ink">
                                            {{ $jadwal->hotelMakkah?->nama_hotel }}
                                            @if ($jadwal->hotelMakkah)
                                                ({{ $jadwal->hotelMakkah->jarak_masjid }}m)
                                            @endif
                                        </dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
                                        <dd class="truncate font-medium text-ink">
                                            {{ $jadwal->hotelMadinah?->nama_hotel }}
                                            @if ($jadwal->hotelMadinah)
                                                ({{ $jadwal->hotelMadinah->jarak_masjid }}m)
                                            @endif
                                        </dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.muthawwif_label') }}</dt>
                                        <dd class="truncate font-medium text-ink">{{ $jadwal->muthawwif?->nama_muthawwif }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="mt-5">
                                <div class="flex items-center justify-between text-xs font-medium text-muted tabular-nums">
                                    <span>{{ __('site.jadwal.kuota_bar', ['tersedia' => $jadwal->kuota_tersedia, 'total' => $jadwal->kuota_total]) }}</span>
                                    @if ($jadwal->paket)
                                        <span class="font-bold text-ink">{{ rupiah($jadwal->paket->harga_paket) }}</span>
                                    @endif
                                </div>

                                <div class="mt-2 h-2 w-full overflow-hidden rounded-pill bg-surface-2">
                                    <div
                                        class="h-full rounded-pill {{ $penuh ? 'bg-status-bad' : 'bg-brand-500' }}"
                                        style="width: {{ max(10, $persenTerisi) }}%"
                                    ></div>
                                </div>

                                <div class="mt-4 flex items-center gap-2">
                                    @if ($jadwal->paket)
                                        <x-button variant="ghost" size="sm" :href="route('paket.show', $jadwal->paket)" class="flex-1">
                                            {{ __('site.jadwal.lihat_paket') }}
                                        </x-button>
                                    @endif

                                    @if ($penuh)
                                        <x-button size="sm" disabled class="flex-1">
                                            {{ __('site.jadwal.penuh') }}
                                        </x-button>
                                    @else
                                        <x-button size="sm" :href="$daftarHref" class="flex-1">
                                            <span>{{ __('site.jadwal.daftar') }}</span>
                                            <x-icons.arrow-right class="h-4 w-4" />
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>

                @if ($daftarJadwal->hasPages())
                    <div class="mt-10">
                        {{ $daftarJadwal->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-public-layout>
