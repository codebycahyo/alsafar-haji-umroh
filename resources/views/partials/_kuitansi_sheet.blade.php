@php
    $jamaah = $pendaftaran?->jamaah;
    $jadwal = $pendaftaran?->jadwal;
    $paket = $jadwal?->paket;
@endphp

<div class="rounded-mini border border-border bg-surface-2 p-5">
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
