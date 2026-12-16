@php
    $jadwalMini = $jadwalMendatang->take(2);
@endphp

<section id="keunggulan" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.keunggulan.label')"
            :before="__('site.keunggulan.title_before')"
            :accent="__('site.keunggulan.title_accent')"
            :subtitle="__('site.keunggulan.subtitle')"
        >
            <x-slot:icon>
                <x-icons.sparkles class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        {{-- Bento 3 Kolom x 7 Kartu mengikuti referensi Apptics & CONTENT.md bagian 3 --}}
        <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Kolom 1: Kuota Terlihat Langsung + Hotel & Maskapai --}}
            <div class="flex flex-col gap-6">
                <x-card class="flex flex-1 flex-col justify-between">
                    <div class="rounded-mini border border-border bg-surface-2 p-4">
                        <div class="space-y-3">
                            @foreach ($jadwalMini as $j)
                                @php
                                    $terisi = max(0, $j->kuota_total - $j->kuota_tersedia);
                                    $persen = $j->kuota_total > 0 ? min(100, (int) round(($terisi / $j->kuota_total) * 100)) : 0;
                                @endphp
                                <div class="rounded-micro border border-border bg-surface p-3">
                                    <div class="flex items-center justify-between text-xs font-semibold text-ink tabular-nums">
                                        <span>{{ $j->kode_kloter }}</span>
                                        <span class="text-brand-600">
                                            {{ __('site.mini_ui.kursi_tersisa', ['tersedia' => $j->kuota_tersedia, 'total' => $j->kuota_total]) }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate text-[11px] text-muted">{{ $j->paket?->nama_paket }}</p>
                                    <div class="mt-2 h-2 w-full overflow-hidden rounded-pill bg-surface-2">
                                        <div class="h-full rounded-pill bg-brand-500" style="width: {{ max(16, $persen) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-ink">{{ __('site.keunggulan.items.kuota.title') }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ __('site.keunggulan.items.kuota.description') }}</p>
                    </div>
                </x-card>

                <x-card class="flex flex-col justify-between">
                    <div class="rounded-mini border border-border bg-surface-2 p-4">
                        <div class="space-y-2">
                            @foreach (array_filter([$hotelMakkahContoh, $hotelMadinahContoh]) as $hotel)
                                <div class="flex items-center justify-between gap-2 rounded-micro border border-border bg-surface px-3 py-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-ink">{{ $hotel->nama_hotel }}</p>
                                        <p class="text-[11px] text-muted tabular-nums">
                                            {{ $hotel->kota }} · {{ __('site.mini_ui.bintang', ['n' => $hotel->bintang]) }} · {{ __('site.mini_ui.jarak_masjid', ['meter' => $hotel->jarak_masjid]) }}
                                        </p>
                                    </div>
                                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                        <x-icons.building class="h-3.5 w-3.5" />
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-2.5 flex flex-wrap gap-1.5">
                            @foreach ($maskapaiList as $maskapai)
                                <span class="inline-flex items-center gap-1 rounded-pill border border-border bg-surface px-2.5 py-1 text-[11px] font-medium text-ink">
                                    <x-icons.plane class="h-3 w-3 text-brand-600" />
                                    <span>{{ $maskapai->kode_iata }} · {{ $maskapai->nama_maskapai }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5">
                        <h3 class="text-lg font-semibold text-ink">{{ __('site.keunggulan.items.hotel_maskapai.title') }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ __('site.keunggulan.items.hotel_maskapai.description') }}</p>
                    </div>
                </x-card>
            </div>

            {{-- Kolom 2: Dokumen Terpantau + Muthawwif Pendamping + Status Perlengkapan --}}
            <div class="flex flex-col gap-6">
                <x-card>
                    <div class="rounded-mini border border-border bg-surface-2 p-4">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($jenisDokumen as $index => $jenis)
                                <x-badge-status :status="$index < 3 ? 'Valid' : 'Menunggu Cek'">
                                    {{ $jenis }}
                                </x-badge-status>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5">
                        <h3 class="text-lg font-semibold text-ink">{{ __('site.keunggulan.items.dokumen.title') }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ __('site.keunggulan.items.dokumen.description') }}</p>
                    </div>
                </x-card>

                <x-card>
                    <div class="space-y-2 rounded-mini border border-border bg-surface-2 p-3.5">
                        @foreach ($muthawwifList as $ustadz)
                            <div class="flex items-center gap-3 rounded-micro border border-border bg-surface px-3 py-2">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                                    <x-icons.users class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-ink">{{ $ustadz->nama_muthawwif }}</p>
                                    <p class="truncate text-[11px] text-muted">{{ __('site.mini_ui.muthawwif_bahasa', ['bahasa' => $ustadz->bahasa]) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5">
                        <h3 class="text-lg font-semibold text-ink">{{ __('site.keunggulan.items.muthawwif.title') }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ __('site.keunggulan.items.muthawwif.description') }}</p>
                    </div>
                </x-card>

                <x-card class="flex-1">
                    <div class="grid grid-cols-3 gap-2 rounded-mini border border-border bg-surface-2 p-3">
                        @foreach (['koper', 'ihram', 'buku'] as $itemKey)
                            <div class="rounded-micro border border-border bg-surface p-2.5 text-center">
                                <span class="mx-auto inline-flex h-6 w-6 items-center justify-center rounded-pill bg-status-ok-bg text-status-ok">
                                    <x-icons.check class="h-3.5 w-3.5" />
                                </span>
                                <p class="mt-1.5 text-[11px] font-semibold text-ink">{{ __("site.jamaah.perlengkapan.{$itemKey}") }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5">
                        <h3 class="text-lg font-semibold text-ink">{{ __('site.keunggulan.items.perlengkapan.title') }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ __('site.keunggulan.items.perlengkapan.description') }}</p>
                    </div>
                </x-card>
            </div>

            {{-- Kolom 3: Riwayat & Kuitansi + Kartu CTA Bergradient --}}
            <div class="flex flex-col gap-6">
                <x-card class="flex flex-col justify-between">
                    <div class="rounded-mini border border-border bg-surface-2 p-4">
                        <div class="mb-2.5 flex items-center justify-between">
                            <span class="text-xs font-medium text-muted">{{ __('site.mini_ui.kuitansi_terakhir') }}</span>
                            <span class="inline-flex h-6 items-center rounded-pill bg-brand-500 px-2.5 text-[11px] font-semibold text-surface">
                                {{ config('brand.name') }}
                            </span>
                        </div>

                        <div class="space-y-2">
                            @foreach ($pembayaranSahTerbaru->take(2) as $bayar)
                                <div class="flex items-center justify-between gap-2 rounded-micro border border-border bg-surface px-3 py-2.5">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-ink tabular-nums">{{ $bayar->no_kuitansi }}</p>
                                        <p class="text-[11px] text-muted tabular-nums">{{ rupiah($bayar->nominal_bayar) }}</p>
                                    </div>
                                    <x-badge-status status="Sah" />
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5">
                        <h3 class="text-lg font-semibold text-ink">{{ __('site.keunggulan.items.kuitansi.title') }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ __('site.keunggulan.items.kuitansi.description') }}</p>
                    </div>
                </x-card>

                <x-card variant="gradient" class="flex flex-1 flex-col justify-between">
                    <div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-mini bg-brand-500 text-surface shadow-sm">
                            <x-icons.sparkles class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 text-xl font-bold text-ink">{{ __('site.keunggulan.cta_card.title') }}</h3>
                        <p class="mt-2 text-sm text-muted">{{ __('site.keunggulan.cta_card.description') }}</p>
                    </div>

                    <div class="mt-6">
                        <x-button href="#paket">
                            <span>{{ __('site.keunggulan.cta_card.button') }}</span>
                            <x-icons.arrow-right class="h-4 w-4" />
                        </x-button>
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</section>
