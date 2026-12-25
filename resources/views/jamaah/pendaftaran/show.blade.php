<x-jamaah-layout :title="__('site.jamaah.pendaftaran_detail.title', ['nomor' => $pendaftaran->no_pendaftaran])">
    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('jamaah.dashboard', ['no_pendaftaran' => $pendaftaran->no_pendaftaran]) }}" class="inline-flex min-h-[44px] items-center gap-2 text-sm font-medium text-muted hover:text-ink">
                <span aria-hidden="true">←</span>
                <span>{{ __('site.jamaah.nav.dashboard') }}</span>
            </a>
            <h1 class="mt-1 text-2xl font-bold text-ink sm:text-3xl">
                {{ __('site.jamaah.pendaftaran_detail.title', ['nomor' => $pendaftaran->no_pendaftaran]) }}
            </h1>
        </div>

        <x-badge-status :status="$pendaftaran->status_pendaftaran" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <x-card>
                <h2 class="text-lg font-bold text-ink">
                    {{ $pendaftaran->jadwal?->paket?->nama_paket }}
                </h2>

                <dl class="mt-4 space-y-2.5 rounded-mini border border-border bg-surface-2 p-4 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.no_pendaftaran') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $pendaftaran->no_pendaftaran }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.tgl_daftar') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $pendaftaran->tgl_daftar?->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.kloter') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">
                            {{ $pendaftaran->jadwal?->kode_kloter }} · {{ $pendaftaran->jadwal?->tgl_berangkat?->translatedFormat('d F Y') }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.tipe_kamar') }}</dt>
                        <dd class="font-semibold text-ink">{{ $pendaftaran->tipe_kamar }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.mini_ui.maskapai_label') }}</dt>
                        <dd class="font-semibold text-ink">{{ $pendaftaran->jadwal?->maskapai?->nama_maskapai }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</dt>
                        <dd class="font-semibold text-ink">{{ $pendaftaran->jadwal?->hotelMakkah?->nama_hotel }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
                        <dd class="font-semibold text-ink">{{ $pendaftaran->jadwal?->hotelMadinah?->nama_hotel }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.mini_ui.muthawwif_label') }}</dt>
                        <dd class="font-semibold text-ink">{{ $pendaftaran->jadwal?->muthawwif?->nama_muthawwif }}</dd>
                    </div>
                </dl>
            </x-card>

            {{-- Status Perlengkapan --}}
            <x-card>
                <h2 class="text-base font-semibold text-ink">{{ __('site.jamaah.cards.perlengkapan') }}</h2>
                @if (! $pendaftaran->perlengkapan)
                    <p class="mt-3 text-sm text-muted">{{ __('site.jamaah.perlengkapan.empty') }}</p>
                @else
                    <div class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                        @foreach ([
                            __('site.jamaah.perlengkapan.koper') => $pendaftaran->perlengkapan->status_koper,
                            __('site.jamaah.perlengkapan.ihram') => $pendaftaran->perlengkapan->status_ihram,
                            __('site.jamaah.perlengkapan.buku') => $pendaftaran->perlengkapan->status_buku,
                        ] as $label => $val)
                            <div class="flex items-center justify-between rounded-mini border border-border bg-surface-2 px-3.5 py-3 text-xs sm:flex-col sm:items-start sm:gap-2">
                                <span class="font-semibold text-ink">{{ $label }}</span>
                                <x-badge-status :status="$val" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-6 lg:col-span-5">
            <x-card>
                <h2 class="text-base font-semibold text-ink">{{ __('site.jamaah.cards.sisa_tagihan') }}</h2>
                <p class="mt-2 text-3xl font-bold text-ink tabular-nums">{{ rupiah($sisaTagihan) }}</p>

                <div class="mt-4 space-y-2 rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_biaya') }}</span>
                        <span class="font-semibold text-ink tabular-nums">{{ rupiah($pendaftaran->total_biaya) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_dibayar') }}</span>
                        <span class="font-semibold text-status-ok tabular-nums">{{ rupiah($totalDibayarSah) }}</span>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-2.5">
                    <x-button size="sm" :href="route('jamaah.pembayaran.index', ['no_pendaftaran' => $pendaftaran->no_pendaftaran])" class="w-full">
                        {{ __('site.jamaah.pendaftaran_detail.kelola_pembayaran') }}
                    </x-button>
                    <x-button variant="ghost" size="sm" :href="route('jamaah.pendaftaran.bukti', $pendaftaran)" class="w-full">
                        <x-icons.printer class="h-4 w-4" />
                        <span>{{ __('site.jamaah.pendaftaran_detail.cetak_bukti') }}</span>
                    </x-button>
                    <x-button variant="ghost" size="sm" :href="route('jamaah.dokumen.index')" class="w-full">
                        {{ __('site.jamaah.pendaftaran_detail.kelola_dokumen') }}
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>
</x-jamaah-layout>
