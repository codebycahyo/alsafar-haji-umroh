@php
    $brandName = config('brand.name');
    $jamaah = $pendaftaran?->jamaah;
    $jadwal = $pendaftaran?->jadwal;
    $paket = $jadwal?->paket;
@endphp

<x-admin-layout :title="__('site.admin.kuitansi.title') . ' ' . $pembayaran->no_kuitansi">
    <div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3">
        <a
            href="{{ route('admin.laporan.pembayaran') }}"
            class="inline-flex min-h-[40px] items-center gap-2 text-xs font-semibold text-muted hover:text-ink"
        >
            <span aria-hidden="true">←</span>
            <span>{{ __('site.admin.kuitansi.kembali') }}</span>
        </a>

        <x-button type="button" variant="blue" onclick="window.print()">
            <x-icons.printer class="h-4 w-4" />
            <span>{{ __('site.admin.kuitansi.cetak_tombol') }}</span>
        </x-button>
    </div>

    {{-- Lembar Kuitansi Resmi (Print CSS) --}}
    <x-card padding="p-6 sm:p-10" class="print-sheet mx-auto max-w-3xl">
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-start">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-mini bg-brand-500 text-surface">
                    <x-icons.kaaba class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-lg font-bold tracking-tight text-ink">{{ $brandName }}</p>
                    <p class="text-xs text-muted">{{ __('site.admin.kuitansi.title') }}</p>
                </div>
            </div>

            <div class="sm:text-right">
                <p class="text-base font-bold text-ink tabular-nums">{{ $pembayaran->no_kuitansi }}</p>
                <div class="mt-1">
                    <x-badge-status :status="$pembayaran->status_pembayaran" />
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-mini border border-border bg-surface-2 p-5">
            <p class="text-xs font-medium text-muted">{{ __('site.admin.kuitansi.nominal_dibayar') }}</p>
            <p class="mt-1 text-3xl font-bold text-ink tabular-nums">{{ rupiah($pembayaran->nominal_bayar) }}</p>
        </div>

        <dl class="mt-6 divide-y divide-border text-sm">
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.diterima_dari') }}</dt>
                <dd class="font-semibold text-ink">{{ $jamaah?->nama_lengkap }} ({{ $jamaah?->id_jamaah }})</dd>
            </div>
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.no_pendaftaran') }}</dt>
                <dd class="font-semibold text-ink tabular-nums">{{ $pembayaran->no_pendaftaran }}</dd>
            </div>
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.paket_kloter') }}</dt>
                <dd class="font-semibold text-ink">
                    {{ $paket?->nama_paket }}
                    @if ($jadwal)
                        ({{ $jadwal->kode_kloter }} · {{ $jadwal->tgl_berangkat?->translatedFormat('d M Y') }})
                    @endif
                </dd>
            </div>
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.tipe_kamar') }}</dt>
                <dd class="font-semibold text-ink">{{ $pendaftaran?->tipe_kamar }}</dd>
            </div>
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.metode_bayar') }}</dt>
                <dd class="font-semibold text-ink">{{ $pembayaran->metode }}</dd>
            </div>
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.waktu_bayar') }}</dt>
                <dd class="font-semibold text-ink tabular-nums">{{ $pembayaran->tgl_bayar?->translatedFormat('d F Y, H:i') }}</dd>
            </div>
            @if ($pendaftaran)
                <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                    <dt class="text-muted">{{ __('site.admin.kuitansi.total_biaya') }}</dt>
                    <dd class="font-semibold text-ink tabular-nums">{{ rupiah($pendaftaran->total_biaya) }}</dd>
                </div>
                <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                    <dt class="text-muted">{{ __('site.admin.kuitansi.total_terbayar_sah') }}</dt>
                    <dd class="font-semibold text-status-ok tabular-nums">{{ rupiah($totalDibayarSah) }}</dd>
                </div>
                <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                    <dt class="text-muted">{{ __('site.admin.kuitansi.sisa_tagihan') }}</dt>
                    <dd class="font-bold text-brand-600 tabular-nums">{{ rupiah($sisaTagihan) }}</dd>
                </div>
                <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                    <dt class="text-muted">{{ __('site.admin.kuitansi.status_pendaftaran') }}</dt>
                    <dd><x-badge-status :status="$pendaftaran->status_pendaftaran" /></dd>
                </div>
            @endif
            <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row">
                <dt class="text-muted">{{ __('site.admin.kuitansi.petugas_penerima') }}</dt>
                <dd class="font-semibold text-ink">{{ $pembayaran->staff?->nama_staff }}</dd>
            </div>
        </dl>

        <div class="mt-8 border-t border-border pt-4 text-center text-xs text-muted">
            <p>{{ __('site.admin.kuitansi.catatan_kaki', ['brand' => $brandName]) }}</p>
            <p class="mt-0.5">{{ __('site.global.disclaimer') }}</p>
        </div>
    </x-card>
</x-admin-layout>
