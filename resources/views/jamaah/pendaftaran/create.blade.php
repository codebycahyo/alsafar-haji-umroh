@php
    $hargaDasar = (float) ($jadwal->paket?->harga_paket ?? 0);
    $tipeAwal = old('tipe_kamar', 'Quad');
@endphp

<x-jamaah-layout :title="__('site.jamaah.daftar.page_title', ['kloter' => $jadwal->kode_kloter])">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('jadwal.index') }}" class="inline-flex min-h-[44px] items-center gap-2 text-sm font-medium text-muted transition hover:text-ink">
            <span aria-hidden="true">←</span>
            <span>{{ __('site.jamaah.cta_lihat_jadwal') }}</span>
        </a>

        <h1 class="mt-2 text-2xl font-bold text-ink sm:text-3xl">
            {{ __('site.jamaah.daftar.page_title', ['kloter' => $jadwal->kode_kloter]) }}
        </h1>
        <p class="mt-1 text-sm text-muted">{{ __('site.jamaah.daftar.subtitle') }}</p>

        @if ($errors->any())
            <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-mini border border-status-bad/30 bg-status-bad-bg px-4 py-3 text-xs font-semibold text-status-bad">
                <x-icons.alert-circle class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div
            x-data="{
                tipeKamar: {{ Js::from($tipeAwal) }},
                hargaPaket: {{ Js::from($hargaDasar) }},
                daftarSurcharge: {{ Js::from($biayaKamar) }},
                get tambahan() {
                    return Number(this.daftarSurcharge[this.tipeKamar] || 0);
                },
                get total() {
                    return this.hargaPaket + this.tambahan;
                },
                rupiah(n) {
                    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
                }
            }"
            class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12"
        >
            {{-- Informasi Jadwal & Paket --}}
            <div class="lg:col-span-6">
                <x-card class="h-full">
                    <div class="flex items-center justify-between gap-2">
                        <x-badge-status :status="$jadwal->paket?->jenis_paket ?? 'info'" />
                        <span class="rounded-pill bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 tabular-nums">
                            {{ $jadwal->kode_kloter }}
                        </span>
                    </div>

                    <h2 class="mt-3 text-xl font-bold text-ink">
                        {{ $jadwal->paket?->nama_paket }}
                    </h2>

                    <dl class="mt-5 space-y-2.5 rounded-mini border border-border bg-surface-2 p-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jadwal.label') }}</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ $jadwal->tgl_berangkat->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.paket.durasi_label') }}</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ __('site.paket.durasi', ['hari' => $jadwal->paket?->durasi_hari]) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.mini_ui.maskapai_label') }}</dt>
                            <dd class="font-semibold text-ink">{{ $jadwal->maskapai?->nama_maskapai }} ({{ $jadwal->maskapai?->kode_iata }})</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</dt>
                            <dd class="font-semibold text-ink">{{ $jadwal->hotelMakkah?->nama_hotel }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
                            <dd class="font-semibold text-ink">{{ $jadwal->hotelMadinah?->nama_hotel }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.mini_ui.muthawwif_label') }}</dt>
                            <dd class="font-semibold text-ink">{{ $jadwal->muthawwif?->nama_muthawwif }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-t border-border pt-2">
                            <dt class="text-muted">{{ __('site.keunggulan.items.kuota.title') }}</dt>
                            <dd class="font-bold text-brand-600 tabular-nums">
                                {{ __('site.jadwal.kuota_bar', ['tersedia' => $jadwal->kuota_tersedia, 'total' => $jadwal->kuota_total]) }}
                            </dd>
                        </div>
                    </dl>
                </x-card>
            </div>

            {{-- Form Pilih Tipe Kamar & Kalkulasi Total Biaya --}}
            <div class="lg:col-span-6">
                <x-card>
                    <form method="POST" action="{{ route('jamaah.daftar.store', $jadwal) }}" class="space-y-5">
                        @csrf

                        <fieldset>
                            <legend class="text-sm font-semibold text-ink">
                                {{ __('site.jamaah.daftar.pilih_kamar') }}
                            </legend>

                            <div class="mt-3 space-y-2.5">
                                @foreach ($biayaKamar as $tipe => $nominalTambahan)
                                    <label
                                        class="flex min-h-12 cursor-pointer items-center justify-between rounded-input border px-4 py-3 transition"
                                        :class="tipeKamar === '{{ $tipe }}' ? 'border-brand-600 bg-brand-50/70' : 'border-border bg-surface hover:bg-surface-2'"
                                    >
                                        <span class="flex items-center gap-3">
                                            <input
                                                type="radio"
                                                name="tipe_kamar"
                                                value="{{ $tipe }}"
                                                x-model="tipeKamar"
                                                class="h-4 w-4 border-border text-brand-600 focus:ring-brand-500"
                                            >
                                            <span class="text-sm font-semibold text-ink">{{ $tipe }}</span>
                                        </span>
                                        <span class="text-xs font-semibold text-muted tabular-nums">
                                            +{{ rupiah($nominalTambahan) }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div class="space-y-2 rounded-mini border border-border bg-surface-2 p-4 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-muted">{{ __('site.jamaah.daftar.harga_paket') }}</span>
                                <span class="font-semibold text-ink tabular-nums" x-text="rupiah(hargaPaket)"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-muted">{{ __('site.jamaah.daftar.biaya_kamar') }}</span>
                                <span class="font-semibold text-ink tabular-nums" x-text="rupiah(tambahan)"></span>
                            </div>
                            <div class="flex items-center justify-between border-t border-border pt-2.5 text-base">
                                <span class="font-bold text-ink">{{ __('site.jamaah.daftar.total_biaya') }}</span>
                                <span class="font-bold text-brand-600 tabular-nums" x-text="rupiah(total)"></span>
                            </div>
                        </div>

                        <x-button type="submit" size="lg" class="w-full">
                            <span>{{ __('site.jamaah.daftar.submit') }}</span>
                            <x-icons.arrow-right class="h-4 w-4" />
                        </x-button>
                    </form>
                </x-card>
            </div>
        </div>
    </div>
</x-jamaah-layout>
