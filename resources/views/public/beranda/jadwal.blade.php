<section id="jadwal" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.jadwal.label')"
            :before="__('site.jadwal.title_before')"
            :accent="__('site.jadwal.title_accent')"
        >
            <x-slot:icon>
                <x-icons.calendar class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        @if ($jadwalMendatang->isEmpty())
            <x-card class="mx-auto mt-12 max-w-xl text-center">
                <span class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-pill bg-surface-2 text-muted">
                    <x-icons.calendar class="h-5 w-5" />
                </span>
                <p class="mt-3 text-sm font-medium text-muted">{{ __('site.jadwal.empty') }}</p>
            </x-card>
        @else
            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($jadwalMendatang as $jadwal)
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
                                <span class="inline-flex items-center rounded-pill bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 tabular-nums">
                                    {{ $jadwal->kode_kloter }}
                                </span>
                                @if ($penuh)
                                    <x-badge-status status="Penuh">{{ __('site.jadwal.penuh') }}</x-badge-status>
                                @else
                                    <span class="text-xs font-semibold text-muted tabular-nums">
                                        {{ $jadwal->tgl_berangkat->translatedFormat('d F Y') }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-lg font-semibold text-ink">
                                {{ $jadwal->paket?->nama_paket }}
                            </h3>

                            @if ($penuh)
                                <p class="mt-0.5 text-xs text-muted tabular-nums">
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
                                    <dd class="truncate font-medium text-ink">{{ $jadwal->hotelMakkah?->nama_hotel }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
                                    <dd class="truncate font-medium text-ink">{{ $jadwal->hotelMadinah?->nama_hotel }}</dd>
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
                                <span class="font-semibold text-ink">{{ rupiah($jadwal->paket?->harga_paket) }}</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-pill bg-surface-2">
                                <div
                                    class="h-full rounded-pill {{ $penuh ? 'bg-status-bad' : 'bg-brand-500' }}"
                                    style="width: {{ max(10, $persenTerisi) }}%"
                                ></div>
                            </div>

                            <div class="mt-4">
                                @if ($penuh)
                                    <x-button size="sm" disabled class="w-full">
                                        {{ __('site.jadwal.penuh') }}
                                    </x-button>
                                @else
                                    <x-button size="sm" :href="$daftarHref" class="w-full">
                                        <span>{{ __('site.jadwal.daftar') }}</span>
                                        <x-icons.arrow-right class="h-4 w-4" />
                                    </x-button>
                                @endif
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </div>
</section>
