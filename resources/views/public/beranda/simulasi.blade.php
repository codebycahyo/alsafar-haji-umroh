@php
    $paketSimulasi = $semuaPaket->map(fn ($p) => [
        'id' => $p->id_paket,
        'kode' => $p->kode_paket,
        'nama' => $p->nama_paket,
        'harga' => (float) $p->harga_paket,
        'durasi' => $p->durasi_hari,
    ])->values();
    $defaultIdPaket = $paketUnggulan?->id_paket ?? ($paketSimulasi[0]['id'] ?? 1);
@endphp

<section id="simulasi" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.simulasi.label')"
            :before="__('site.simulasi.title_before')"
            :accent="__('site.simulasi.title_accent')"
        >
            <x-slot:icon>
                <x-icons.calculator class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        {{-- Kartu Simulasi Cicilan Interaktif (DESIGN.md bagian 3.7) --}}
        <x-card
            padding="p-6 sm:p-9"
            class="mx-auto mt-12 max-w-5xl"
            x-data="{
                daftarPaket: {{ Js::from($paketSimulasi) }},
                surchargeKamar: {{ Js::from($biayaKamar) }},
                paketId: {{ Js::from($defaultIdPaket) }},
                tipeKamar: 'Quad',
                tenor: 6,
                get paketAktif() {
                    return this.daftarPaket.find(p => Number(p.id) === Number(this.paketId)) || this.daftarPaket[0] || { harga: 0, nama: '' };
                },
                get tambahanKamar() {
                    return Number(this.surchargeKamar[this.tipeKamar] || 0);
                },
                get totalBiaya() {
                    return Number(this.paketAktif.harga || 0) + this.tambahanKamar;
                },
                get cicilanBulanan() {
                    return this.tenor > 0 ? Math.round(this.totalBiaya / this.tenor) : this.totalBiaya;
                },
                get arcOffset() {
                    const maxArc = 251.2;
                    const porsi = this.tenor === 3 ? 0.82 : (this.tenor === 6 ? 0.56 : 0.34);
                    return maxArc * (1 - porsi);
                },
                rupiah(nilai) {
                    return 'Rp ' + Math.round(nilai).toLocaleString('id-ID');
                }
            }"
        >
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                {{-- Kolom Kiri: Kontrol Input --}}
                <div class="space-y-6 lg:col-span-6">
                    <div>
                        <label for="simulasi-paket" class="block text-sm font-semibold text-ink">
                            {{ __('site.simulasi.field_paket') }}
                        </label>
                        <select
                            id="simulasi-paket"
                            x-model.number="paketId"
                            class="mt-2 h-12 w-full rounded-input border-border bg-surface px-3.5 text-sm font-medium text-ink focus:border-brand-500 focus:ring-brand-500"
                        >
                            @foreach ($semuaPaket as $p)
                                <option value="{{ $p->id_paket }}">
                                    {{ $p->nama_paket }} ({{ rupiah($p->harga_paket) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-ink">
                            {{ __('site.simulasi.field_kamar') }}
                        </span>
                        <div class="mt-2 grid grid-cols-3 gap-2" role="group" aria-label="{{ __('site.simulasi.field_kamar') }}">
                            @foreach ($biayaKamar as $tipe => $tambahan)
                                <button
                                    type="button"
                                    @click="tipeKamar = '{{ $tipe }}'"
                                    :aria-pressed="(tipeKamar === '{{ $tipe }}').toString()"
                                    :class="tipeKamar === '{{ $tipe }}'
                                        ? 'border-brand-600 bg-brand-50 text-brand-600 font-semibold'
                                        : 'border-border bg-surface text-ink hover:bg-surface-2'"
                                    class="flex min-h-12 flex-col items-center justify-center rounded-input border px-2 py-2 text-xs transition"
                                >
                                    <span>{{ $tipe }}</span>
                                    <span class="text-[11px] text-muted tabular-nums">+{{ rupiah($tambahan) }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="simulasi-tenor-range" class="text-sm font-semibold text-ink">
                                {{ __('site.simulasi.field_tenor') }}
                            </label>
                            <span class="rounded-pill bg-brand-50 px-3 py-0.5 text-xs font-semibold text-brand-600 tabular-nums" x-text="tenor + ' ' + {{ Js::from(trim(__('site.simulasi.bulan', ['bulan' => '']))) }}"></span>
                        </div>

                        <div class="mt-2 grid grid-cols-3 gap-2">
                            @foreach ([3, 6, 12] as $opsiBulan)
                                <button
                                    type="button"
                                    @click="tenor = {{ $opsiBulan }}"
                                    :aria-pressed="(tenor === {{ $opsiBulan }}).toString()"
                                    :class="tenor === {{ $opsiBulan }}
                                        ? 'bg-ink text-surface font-semibold'
                                        : 'border border-border bg-surface text-ink hover:bg-surface-2'"
                                    class="min-h-[44px] rounded-pill px-4 text-xs transition tabular-nums"
                                >
                                    {{ __('site.simulasi.bulan', ['bulan' => $opsiBulan]) }}
                                </button>
                            @endforeach
                        </div>

                        <input
                            id="simulasi-tenor-range"
                            type="range"
                            min="0"
                            max="2"
                            step="1"
                            :value="tenor === 3 ? 0 : (tenor === 6 ? 1 : 2)"
                            @input="tenor = [3, 6, 12][$event.target.value]"
                            class="mt-4 h-2 w-full cursor-pointer accent-brand-600"
                        >
                    </div>
                </div>

                {{-- Kolom Kanan: Indikator Setengah Lingkaran & Rincian Hasil --}}
                <div class="rounded-card border border-border bg-surface-2 p-6 sm:p-7 lg:col-span-6">
                    <div class="flex flex-col items-center text-center">
                        {{-- Indikator Busur Setengah Lingkaran (meniru ROI Gauge Apptics) --}}
                        <div class="relative w-52">
                            <svg viewBox="0 0 200 112" class="w-full" fill="none" aria-hidden="true">
                                <path
                                    d="M 20 100 A 80 80 0 0 1 180 100"
                                    stroke="var(--border)"
                                    stroke-width="14"
                                    stroke-linecap="round"
                                />
                                <path
                                    d="M 20 100 A 80 80 0 0 1 180 100"
                                    stroke="var(--blue-500)"
                                    stroke-width="14"
                                    stroke-linecap="round"
                                    stroke-dasharray="251.2"
                                    :stroke-dashoffset="arcOffset"
                                    class="transition-all duration-300 ease-smooth"
                                />
                            </svg>
                            <div class="-mt-10">
                                <p class="text-xs font-medium text-muted">{{ __('site.simulasi.cicilan_per_bulan') }}</p>
                                <p class="mt-0.5 text-2xl font-bold text-ink tabular-nums sm:text-3xl" x-text="rupiah(cicilanBulanan)"></p>
                            </div>
                        </div>

                        <div class="mt-6 grid w-full grid-cols-2 gap-3 text-left">
                            <div class="rounded-mini border border-border bg-surface p-3.5">
                                <p class="text-xs text-muted">{{ __('site.jamaah.daftar.harga_paket') }}</p>
                                <p class="mt-1 text-sm font-semibold text-ink tabular-nums" x-text="rupiah(paketAktif.harga)"></p>
                            </div>
                            <div class="rounded-mini border border-border bg-surface p-3.5">
                                <p class="text-xs text-muted">{{ __('site.jamaah.daftar.biaya_kamar') }}</p>
                                <p class="mt-1 text-sm font-semibold text-ink tabular-nums" x-text="rupiah(tambahanKamar)"></p>
                            </div>
                            <div class="col-span-2 flex items-center justify-between rounded-mini border border-border bg-surface px-4 py-3">
                                <span class="text-xs font-medium text-muted">{{ __('site.simulasi.total_biaya') }}</span>
                                <span class="text-base font-bold text-brand-600 tabular-nums" x-text="rupiah(totalBiaya)"></span>
                            </div>
                        </div>
                    </div>

                    <p class="mt-5 text-center text-xs leading-relaxed text-muted">
                        {{ __('site.simulasi.catatan') }}
                    </p>
                </div>
            </div>
        </x-card>
    </div>
</section>
