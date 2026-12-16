@php
    $kuitansiContoh = $pembayaranSahTerbaru->first();
@endphp

<section id="beranda" class="hero-gradient islamic-pattern relative -mt-20 overflow-hidden pt-28 pb-16 sm:pt-36 sm:pb-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <div class="animate-hero-enter">
            <x-section-heading
                as="h1"
                :label="__('site.hero.label')"
                :before="__('site.hero.title_before')"
                :accent="__('site.hero.title_accent')"
                :after="__('site.hero.title_after')"
                :subtitle="__('site.hero.subtitle')"
            >
                <x-slot:icon>
                    <x-icons.kaaba class="h-5 w-5 sm:h-6 sm:w-6" />
                </x-slot:icon>
            </x-section-heading>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <x-button size="lg" href="#paket">
                    <span>{{ __('site.hero.cta_primary') }}</span>
                    <x-icons.sparkles class="h-4 w-4" />
                </x-button>

                <x-button variant="ghost" size="lg" href="#langkah">
                    <span>{{ __('site.hero.cta_secondary') }}</span>
                </x-button>
            </div>
        </div>

        {{-- Panggung Dekoratif: Kartu UI Mengambang & Poros Garis Vertikal Biru (DESIGN.md bagian 3.4) --}}
        <div class="relative mx-auto mt-12 max-w-4xl sm:mt-16">
            <div class="grid grid-cols-1 items-center gap-4 md:grid-cols-11 md:gap-6">
                {{-- Sayap Kiri: Jadwal & Sisa Kuota Nyata dari DB --}}
                <div class="flex flex-col gap-4 md:col-span-5 md:items-end">
                    @if ($jadwalTerdekat)
                        <div class="animate-hero-float w-full max-w-xs rounded-mini border border-border bg-surface p-4 shadow-float md:-rotate-2">
                            <div class="flex items-start gap-3">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                    <x-icons.calendar class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-muted">{{ $jadwalTerdekat->paket?->nama_paket }}</p>
                                    <p class="mt-0.5 text-sm font-semibold text-ink tabular-nums">
                                        {{ __('site.hero.float_jadwal', [
                                            'kode' => $jadwalTerdekat->kode_kloter,
                                            'tanggal' => $jadwalTerdekat->tgl_berangkat->translatedFormat('d M Y'),
                                        ]) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @php
                            $terisi = max(0, $jadwalTerdekat->kuota_total - $jadwalTerdekat->kuota_tersedia);
                            $persenTerisi = $jadwalTerdekat->kuota_total > 0
                                ? min(100, (int) round(($terisi / $jadwalTerdekat->kuota_total) * 100))
                                : 0;
                        @endphp
                        <div class="w-full max-w-[270px] rounded-mini border border-border bg-surface p-4 shadow-float md:mr-4 md:rotate-1">
                            <div class="flex items-center justify-between gap-2 text-xs font-semibold text-ink tabular-nums">
                                <span>{{ __('site.hero.float_kuota', [
                                    'tersedia' => $jadwalTerdekat->kuota_tersedia,
                                    'total' => $jadwalTerdekat->kuota_total,
                                ]) }}</span>
                                <span class="text-brand-600">{{ $jadwalTerdekat->kode_kloter }}</span>
                            </div>
                            <div class="mt-2.5 h-2 w-full overflow-hidden rounded-pill bg-surface-2">
                                <div class="h-full rounded-pill bg-brand-500" style="width: {{ max(14, $persenTerisi) }}%"></div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Poros Tengah: Garis Vertikal Biru & Titik Ikon --}}
                <div class="hidden flex-col items-center justify-center md:col-span-1 md:flex" aria-hidden="true">
                    <div class="relative flex h-52 w-2.5 items-center justify-center rounded-pill bg-gradient-to-b from-brand-400 via-brand-500 to-brand-600 shadow-float">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-pill bg-brand-500 text-surface ring-4 ring-surface shadow-float">
                            <x-icons.compass class="h-5 w-5" />
                        </span>
                    </div>
                </div>

                {{-- Sayap Kanan: Status Dokumen & Pembayaran Sah --}}
                <div class="flex flex-col gap-4 md:col-span-5 md:items-start">
                    <div class="w-full max-w-[270px] rounded-mini border border-border bg-surface p-4 shadow-float md:ml-4 md:rotate-2">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-micro bg-status-ok-bg text-status-ok">
                                    <x-icons.file-check class="h-4 w-4" />
                                </span>
                                <span class="text-sm font-semibold text-ink">{{ __('site.hero.float_dokumen') }}</span>
                            </div>
                            <x-badge-status status="Valid" />
                        </div>
                    </div>

                    <div class="animate-hero-float w-full max-w-xs rounded-mini border border-border bg-surface p-4 shadow-float md:-rotate-1">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                    <x-icons.receipt class="h-4 w-4" />
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-ink">{{ __('site.hero.float_pembayaran') }}</p>
                                    @if ($kuitansiContoh)
                                        <p class="text-xs text-muted tabular-nums">{{ $kuitansiContoh->no_kuitansi }} · {{ rupiah($kuitansiContoh->nominal_bayar) }}</p>
                                    @endif
                                </div>
                            </div>
                            <x-badge-status status="Sah" />
                        </div>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs font-medium text-muted">
                {{ __('site.hero.float_caption') }}
            </p>
        </div>
    </div>
</section>
