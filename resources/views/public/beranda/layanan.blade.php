@php
    $paketMini = $semuaPaket->take(3);
    $hargaDasarMini = (float) ($paketUnggulan?->harga_paket ?? 0);
@endphp

<section id="layanan" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.layanan.label')"
            :before="__('site.layanan.title_before')"
            :accent="__('site.layanan.title_accent')"
            :subtitle="__('site.layanan.subtitle')"
        >
            <x-slot:icon>
                <x-icons.compass class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        {{-- Bento 3 Kartu Sejajar (DESIGN.md bagian 3.5) --}}
        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
            {{-- Kartu 1: Paket dan Jadwal (3 baris nyata dari tabel paket) --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-ink">{{ __('site.layanan.items.paket.title') }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ __('site.layanan.items.paket.description') }}</p>
                </div>

                <div class="mt-6 space-y-2.5 rounded-mini border border-border bg-surface-2 p-3.5">
                    @foreach ($paketMini as $item)
                        <div class="rounded-micro border border-border bg-surface px-3 py-2.5">
                            <div class="flex items-start gap-2.5">
                                <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                    <x-icons.kaaba class="h-3.5 w-3.5" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold leading-snug text-ink">{{ $item->nama_paket }}</p>
                                    <div class="mt-1 flex items-center justify-between gap-2 text-[11px]">
                                        <span class="text-muted">{{ __('site.paket.durasi', ['hari' => $item->durasi_hari]) }}</span>
                                        <span class="font-bold text-brand-600 tabular-nums">{{ rupiah($item->harga_paket) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Kartu 2: Daftar Online (Mini-UI pilih kamar dengan kalkulasi harga nyata) --}}
            <x-card
                class="flex flex-col justify-between"
                x-data="{
                    kamar: 'Quad',
                    hargaDasar: {{ Js::from($hargaDasarMini) }},
                    surcharge: {{ Js::from($biayaKamar) }},
                    formatRupiah(n) {
                        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
                    }
                }"
            >
                <div>
                    <h3 class="text-xl font-semibold text-ink">{{ __('site.layanan.items.daftar.title') }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ __('site.layanan.items.daftar.description') }}</p>
                </div>

                <div class="mt-6 rounded-mini border border-border bg-surface-2 p-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-muted">{{ __('site.mini_ui.langkah_2_label') }}</span>
                        <span class="font-semibold text-brand-600">{{ $paketUnggulan?->kode_paket }}</span>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-1.5 rounded-micro border border-border bg-surface p-1">
                        @foreach (array_keys($biayaKamar) as $tipe)
                            <button
                                type="button"
                                @click="kamar = '{{ $tipe }}'"
                                :class="kamar === '{{ $tipe }}' ? 'bg-ink text-surface font-semibold' : 'text-muted hover:text-ink'"
                                class="min-h-[36px] rounded-[6px] px-2 text-xs transition"
                            >
                                {{ $tipe }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3 flex items-baseline justify-between rounded-micro border border-border bg-surface px-3 py-2.5">
                        <span class="text-xs text-muted">{{ __('site.jamaah.daftar.total_biaya') }}</span>
                        <span class="text-sm font-bold text-ink tabular-nums" x-text="formatRupiah(hargaDasar + (surcharge[kamar] || 0))"></span>
                    </div>

                    <a href="#jadwal" class="mt-3 flex min-h-[44px] w-full items-center justify-center rounded-pill bg-ink px-4 text-xs font-semibold text-surface transition hover:bg-ink/90">
                        {{ __('site.paket.daftar_paket') }}
                    </a>
                </div>
            </x-card>

            {{-- Kartu 3: Pantau Pembayaran (Grafik garis progres pembayaran & total transaksi Sah DB) --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-ink">{{ __('site.layanan.items.pembayaran.title') }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ __('site.layanan.items.pembayaran.description') }}</p>
                </div>

                <div class="mt-6 rounded-mini border border-border bg-surface-2 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-ink">{{ __('site.mini_ui.transaksi_sah', ['jumlah' => $jumlahPembayaranSah]) }}</span>
                        <x-badge-status status="Lunas" />
                    </div>

                    <div class="mt-3 rounded-micro border border-border bg-surface p-3">
                        <svg viewBox="0 0 240 84" class="h-20 w-full" fill="none" aria-hidden="true">
                            <line x1="0" y1="20" x2="240" y2="20" stroke="var(--border)" stroke-width="1" />
                            <line x1="0" y1="46" x2="240" y2="46" stroke="var(--border)" stroke-width="1" />
                            <line x1="0" y1="72" x2="240" y2="72" stroke="var(--border)" stroke-width="1" />
                            <path d="M8 68 C 52 64, 82 54, 122 44 C 162 34, 196 30, 232 22" stroke="var(--blue-400)" stroke-width="2" stroke-dasharray="4 4" />
                            <path d="M8 70 C 48 66, 78 44, 120 38 C 162 32, 188 18, 232 12" stroke="var(--blue-500)" stroke-width="2.5" stroke-linecap="round" />
                            <circle cx="120" cy="38" r="3.5" fill="var(--surface)" stroke="var(--blue-500)" stroke-width="2" />
                            <circle cx="232" cy="12" r="4" fill="var(--blue-600)" />
                        </svg>
                        <div class="mt-2 flex items-center justify-between text-[11px] font-medium text-muted">
                            <span>{{ __('site.mini_ui.status.menunggu_dp') }}</span>
                            <span>{{ __('site.mini_ui.status.cicilan') }}</span>
                            <span class="font-semibold text-brand-600">{{ __('site.mini_ui.status.lunas') }}</span>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</section>
