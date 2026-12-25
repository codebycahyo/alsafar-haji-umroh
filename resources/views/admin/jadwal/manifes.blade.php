@extends('layouts.print')

@section('title', __('site.admin.crud.manifes_title') . ' ' . $jadwal->kode_kloter)
@section('doc_subtitle', __('site.admin.crud.manifes_title'))

@section('toolbar')
    <a
        href="{{ route('admin.jadwal.show', $jadwal) }}"
        class="inline-flex min-h-[44px] items-center gap-2 rounded-pill border border-border bg-surface px-4 text-xs font-semibold text-ink transition hover:bg-surface-2"
    >
        <span aria-hidden="true">←</span>
        <span>{{ __('site.admin.crud.kembali') }}</span>
    </a>

    <x-button type="button" variant="blue" onclick="window.print()">
        <x-icons.printer class="h-4 w-4" />
        <span>{{ __('site.admin.actions.cetak') }}</span>
    </x-button>
@endsection

@section('doc_meta')
    <p class="text-base font-bold text-ink tabular-nums">{{ $jadwal->kode_kloter }}</p>
    <p class="text-xs text-muted tabular-nums">{{ $jadwal->tgl_berangkat?->translatedFormat('d F Y') }}</p>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-3 rounded-mini border border-border bg-surface-2 p-4 text-xs sm:grid-cols-2">
        <div>
            <p class="text-muted">{{ __('site.admin.fields.jadwal.id_paket') }}</p>
            <p class="mt-0.5 font-bold text-ink">{{ $jadwal->paket?->nama_paket }}</p>
        </div>
        <div>
            <p class="text-muted">{{ __('site.mini_ui.maskapai_label') }} & {{ __('site.mini_ui.muthawwif_label') }}</p>
            <p class="mt-0.5 font-bold text-ink">{{ $jadwal->maskapai?->nama_maskapai }} · {{ $jadwal->muthawwif?->nama_muthawwif }}</p>
        </div>
        <div>
            <p class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</p>
            <p class="mt-0.5 font-semibold text-ink">{{ $jadwal->hotelMakkah?->nama_hotel }}</p>
        </div>
        <div>
            <p class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</p>
            <p class="mt-0.5 font-semibold text-ink">{{ $jadwal->hotelMadinah?->nama_hotel }}</p>
        </div>
    </div>

    @if ($manifes->isEmpty())
        <p class="mt-6 text-center text-sm text-muted">{{ __('site.admin.crud.belum_ada_jamaah_kloter') }}</p>
    @else
        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-border text-muted">
                        <th scope="col" class="pb-2.5 pr-2 font-semibold">No</th>
                        <th scope="col" class="px-2 pb-2.5 font-semibold">{{ __('site.admin.fields.pendaftaran.no_pendaftaran') }}</th>
                        <th scope="col" class="px-2 pb-2.5 font-semibold">{{ __('site.admin.fields.jamaah.nama_lengkap') }}</th>
                        <th scope="col" class="px-2 pb-2.5 font-semibold">{{ __('site.admin.fields.jamaah.no_paspor') }}</th>
                        <th scope="col" class="px-2 pb-2.5 font-semibold">{{ __('site.admin.fields.pendaftaran.tipe_kamar') }}</th>
                        <th scope="col" class="px-2 pb-2.5 font-semibold">{{ __('site.admin.entitas.dokumen') }}</th>
                        <th scope="col" class="pl-2 pb-2.5 font-semibold">{{ __('site.admin.fields.pendaftaran.status_pendaftaran') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($manifes as $idx => $pend)
                        @php
                            $validDok = $pend->jamaah?->dokumen?->where('status_verifikasi', 'Valid')->count() ?? 0;
                        @endphp
                        <tr>
                            <td class="py-2.5 pr-2 tabular-nums">{{ $idx + 1 }}</td>
                            <td class="px-2 py-2.5 font-semibold text-ink tabular-nums">{{ $pend->no_pendaftaran }}</td>
                            <td class="px-2 py-2.5 font-semibold text-ink">
                                {{ $pend->jamaah?->nama_lengkap }}
                                <span class="block text-[11px] font-normal text-muted tabular-nums">{{ $pend->jamaah?->no_hp }}</span>
                            </td>
                            <td class="px-2 py-2.5 text-muted tabular-nums">{{ $pend->jamaah?->no_paspor ? mask_tengah($pend->jamaah->no_paspor) : '-' }}</td>
                            <td class="px-2 py-2.5 text-ink">{{ $pend->tipe_kamar }}</td>
                            <td class="px-2 py-2.5 tabular-nums">{{ __('site.admin.crud.dokumen_valid_ringkas', ['valid' => $validDok]) }}</td>
                            <td class="py-2.5 pl-2"><x-badge-status :status="$pend->status_pendaftaran" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
