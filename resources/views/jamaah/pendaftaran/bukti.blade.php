@extends('layouts.print')

@php
    $jamaah = $pendaftaran->jamaah;
    $jadwal = $pendaftaran->jadwal;
    $paket = $jadwal?->paket;
@endphp

@section('title', __('site.jamaah.pendaftaran_detail.bukti_title') . ' ' . $pendaftaran->no_pendaftaran)
@section('doc_subtitle', __('site.jamaah.pendaftaran_detail.bukti_title'))

@section('toolbar')
    <a
        href="{{ route('jamaah.pendaftaran.show', $pendaftaran) }}"
        class="inline-flex min-h-[44px] items-center gap-2 rounded-pill border border-border bg-surface px-4 text-xs font-semibold text-ink transition hover:bg-surface-2"
    >
        <span aria-hidden="true">←</span>
        <span>{{ __('site.jamaah.pendaftaran_detail.kembali_rincian') }}</span>
    </a>

    <x-button type="button" variant="blue" onclick="window.print()">
        <x-icons.printer class="h-4 w-4" />
        <span>{{ __('site.admin.actions.cetak') }}</span>
    </x-button>
@endsection

@section('doc_meta')
    <p class="text-base font-bold text-ink tabular-nums">{{ $pendaftaran->no_pendaftaran }}</p>
    <div class="mt-1">
        <x-badge-status :status="$pendaftaran->status_pendaftaran" />
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-4 rounded-mini border border-border bg-surface-2 p-5 sm:grid-cols-2">
        <div>
            <p class="text-xs font-medium text-muted">{{ __('site.jamaah.pendaftaran_detail.paket') }}</p>
            <p class="mt-1 text-lg font-bold text-ink">{{ $paket?->nama_paket }}</p>
            <p class="mt-0.5 text-xs text-muted">{{ $paket?->jenis_paket }} · {{ __('site.paket.durasi', ['hari' => $paket?->durasi_hari ?? 0]) }}</p>
        </div>
        <div class="sm:text-right">
            <p class="text-xs font-medium text-muted">{{ __('site.jamaah.pendaftaran_detail.kloter') }}</p>
            <p class="mt-1 text-lg font-bold text-brand-600 tabular-nums">{{ $jadwal?->kode_kloter }}</p>
            <p class="mt-0.5 text-xs font-semibold text-ink tabular-nums">{{ $jadwal?->tgl_berangkat?->translatedFormat('d F Y') }}</p>
        </div>
    </div>

    <h2 class="mt-6 text-xs font-bold tracking-wide text-muted uppercase">{{ __('site.jamaah.pendaftaran_detail.identitas_jamaah') }}</h2>
    <dl class="mt-2 divide-y divide-border text-sm">
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.admin.fields.jamaah.nama_lengkap') }}</dt>
            <dd class="font-semibold text-ink">{{ $jamaah?->nama_lengkap }} ({{ $jamaah?->id_jamaah }})</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.admin.fields.jamaah.nik') }}</dt>
            <dd class="font-semibold text-ink tabular-nums">{{ mask_tengah($jamaah?->nik) }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.admin.fields.jamaah.no_hp') }}</dt>
            <dd class="font-semibold text-ink tabular-nums">{{ $jamaah?->no_hp }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.tgl_daftar') }}</dt>
            <dd class="font-semibold text-ink tabular-nums">{{ $pendaftaran->tgl_daftar?->translatedFormat('d F Y') }}</dd>
        </div>
    </dl>

    <h2 class="mt-6 text-xs font-bold tracking-wide text-muted uppercase">{{ __('site.jamaah.pendaftaran_detail.rincian_perjalanan') }}</h2>
    <dl class="mt-2 divide-y divide-border text-sm">
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.tipe_kamar') }}</dt>
            <dd class="font-semibold text-ink">{{ $pendaftaran->tipe_kamar }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.mini_ui.maskapai_label') }}</dt>
            <dd class="font-semibold text-ink">{{ $jadwal?->maskapai?->nama_maskapai }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</dt>
            <dd class="font-semibold text-ink">{{ $jadwal?->hotelMakkah?->nama_hotel }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
            <dd class="font-semibold text-ink">{{ $jadwal?->hotelMadinah?->nama_hotel }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.mini_ui.muthawwif_label') }}</dt>
            <dd class="font-semibold text-ink">{{ $jadwal?->muthawwif?->nama_muthawwif }}</dd>
        </div>
    </dl>

    <h2 class="mt-6 text-xs font-bold tracking-wide text-muted uppercase">{{ __('site.jamaah.pendaftaran_detail.rincian_biaya') }}</h2>
    <dl class="mt-2 divide-y divide-border text-sm">
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_biaya') }}</dt>
            <dd class="font-semibold text-ink tabular-nums">{{ rupiah($pendaftaran->total_biaya) }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_dibayar') }}</dt>
            <dd class="font-semibold text-status-ok tabular-nums">{{ rupiah($totalDibayarSah) }}</dd>
        </div>
        <div class="flex flex-col justify-between gap-1 py-2.5 sm:flex-row">
            <dt class="text-muted">{{ __('site.jamaah.cards.sisa_tagihan') }}</dt>
            <dd class="font-bold text-brand-600 tabular-nums">{{ rupiah($sisaTagihan) }}</dd>
        </div>
    </dl>
@endsection
