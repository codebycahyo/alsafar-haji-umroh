@extends('layouts.print')

@section('title', __('site.admin.kuitansi.title') . ' ' . $pembayaran->no_kuitansi)
@section('doc_subtitle', __('site.admin.kuitansi.title'))

@section('toolbar')
    <a
        href="{{ route('jamaah.pembayaran.index', ['no_pendaftaran' => $pembayaran->no_pendaftaran]) }}"
        class="inline-flex min-h-[44px] items-center gap-2 rounded-pill border border-border bg-surface px-4 text-xs font-semibold text-ink transition hover:bg-surface-2"
    >
        <span aria-hidden="true">←</span>
        <span>{{ __('site.jamaah.pembayaran.kembali_pembayaran') }}</span>
    </a>

    <x-button type="button" variant="blue" onclick="window.print()">
        <x-icons.printer class="h-4 w-4" />
        <span>{{ __('site.admin.kuitansi.cetak_tombol') }}</span>
    </x-button>
@endsection

@section('doc_meta')
    <p class="text-base font-bold text-ink tabular-nums">{{ $pembayaran->no_kuitansi }}</p>
    <div class="mt-1">
        <x-badge-status :status="$pembayaran->status_pembayaran" />
    </div>
@endsection

@section('content')
    @include('partials._kuitansi_sheet')
@endsection
