@php
    $persenTerisi = $jadwal->kuota_total > 0
        ? min(100, (int) round(($terisi / $jadwal->kuota_total) * 100))
        : 0;
@endphp

<x-admin-layout :title="__('site.admin.crud.manifes_title') . ' · ' . $jadwal->kode_kloter">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a
            href="{{ route('admin.jadwal.index') }}"
            class="inline-flex min-h-[40px] items-center gap-2 text-xs font-semibold text-muted hover:text-ink"
        >
            <span aria-hidden="true">←</span>
            <span>{{ __('site.admin.entitas.jadwal') }}</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <x-button size="sm" variant="ghost" :href="route('admin.jadwal.edit', $jadwal)">
                <x-icons.edit class="h-4 w-4" />
                <span>{{ __('site.admin.actions.ubah') }}</span>
            </x-button>
            <x-button size="sm" variant="blue" :href="route('admin.jadwal.manifes', $jadwal)">
                <x-icons.printer class="h-4 w-4" />
                <span>{{ __('site.admin.crud.cetak_manifes') }}</span>
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Ringkasan Kloter --}}
        <x-card class="lg:col-span-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <span class="inline-flex items-center rounded-pill bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 tabular-nums">
                        {{ $jadwal->kode_kloter }}
                    </span>
                    <h2 class="mt-2.5 text-xl font-bold text-ink">{{ $jadwal->paket?->nama_paket }}</h2>
                    <p class="mt-1 text-xs text-muted tabular-nums">
                        {{ __('site.admin.fields.jadwal.tgl_berangkat') }}:
                        <strong class="text-ink">{{ $jadwal->tgl_berangkat?->translatedFormat('d F Y') }}</strong>
                        · {{ __('site.paket.durasi', ['hari' => $jadwal->paket?->durasi_hari ?? 0]) }}
                    </p>
                </div>
                <x-badge-status :status="$jadwal->paket?->jenis_paket ?? 'Umrah Reguler'" />
            </div>

            <dl class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                    <dt class="text-muted">{{ __('site.mini_ui.maskapai_label') }}</dt>
                    <dd class="mt-1 font-bold text-ink">{{ $jadwal->maskapai?->nama_maskapai }} ({{ $jadwal->maskapai?->kode_iata }})</dd>
                </div>
                <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                    <dt class="text-muted">{{ __('site.mini_ui.muthawwif_label') }}</dt>
                    <dd class="mt-1 font-bold text-ink">{{ $jadwal->muthawwif?->nama_muthawwif }}</dd>
                    @if ($jadwal->muthawwif?->bahasa)
                        <dd class="text-[11px] text-muted">{{ $jadwal->muthawwif->bahasa }}</dd>
                    @endif
                </div>
                <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                    <dt class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</dt>
                    <dd class="mt-1 font-bold text-ink">{{ $jadwal->hotelMakkah?->nama_hotel }}</dd>
                    @if ($jadwal->hotelMakkah)
                        <dd class="text-[11px] text-muted tabular-nums">★ {{ $jadwal->hotelMakkah->bintang }} · {{ $jadwal->hotelMakkah->jarak_masjid }} m</dd>
                    @endif
                </div>
                <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                    <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
                    <dd class="mt-1 font-bold text-ink">{{ $jadwal->hotelMadinah?->nama_hotel }}</dd>
                    @if ($jadwal->hotelMadinah)
                        <dd class="text-[11px] text-muted tabular-nums">★ {{ $jadwal->hotelMadinah->bintang }} · {{ $jadwal->hotelMadinah->jarak_masjid }} m</dd>
                    @endif
                </div>
            </dl>
        </x-card>

        {{-- Kartu Kuota Kloter --}}
        <x-card class="flex flex-col justify-between lg:col-span-4">
            <div>
                <h2 class="text-base font-bold text-ink">{{ __('site.admin.fields.jadwal.kuota_tersedia') }}</h2>
                <p class="mt-3 text-3xl font-bold text-ink tabular-nums">
                    {{ $jadwal->kuota_tersedia }}
                    <span class="text-base font-semibold text-muted">/ {{ $jadwal->kuota_total }}</span>
                </p>
                <div class="mt-4 h-2.5 w-full overflow-hidden rounded-pill bg-surface-2">
                    <div class="h-full rounded-pill bg-brand-500 transition-all" style="width: {{ $persenTerisi }}%"></div>
                </div>
                <p class="mt-2 text-xs text-muted tabular-nums">
                    {{ $terisi }} terisi ({{ $persenTerisi }}%) · {{ $pendaftaranAktif->count() }} pendaftaran aktif
                </p>
            </div>

            <div class="mt-6 border-t border-border pt-4 text-xs text-muted">
                {{ __('site.admin.fields.jadwal.kuota_help') }}
            </div>
        </x-card>
    </div>

    {{-- Tabel Manifes Jamaah --}}
    <x-card class="mt-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-ink">{{ __('site.admin.crud.manifes_title') }} ({{ $pendaftaranAktif->count() }})</h2>
        </div>

        @if ($pendaftaranAktif->isEmpty())
            <x-empty-state class="mt-4" :message="__('site.admin.crud.belum_ada_jamaah_kloter')" />
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted">
                            <th scope="col" class="pb-3 pr-3 font-semibold">{{ __('site.admin.fields.pendaftaran.no_pendaftaran') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.fields.pendaftaran.id_jamaah') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.fields.pendaftaran.tipe_kamar') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.entitas.dokumen') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.fields.pendaftaran.status_pendaftaran') }}</th>
                            <th scope="col" class="pl-3 pb-3 text-right font-semibold">{{ __('site.admin.crud.kolom_aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($pendaftaranAktif as $pend)
                            @php
                                $validDok = $pend->jamaah?->dokumen?->where('status_verifikasi', 'Valid')->count() ?? 0;
                            @endphp
                            <tr class="transition hover:bg-surface-2">
                                <td class="py-3 pr-3 font-bold text-ink tabular-nums">{{ $pend->no_pendaftaran }}</td>
                                <td class="px-3 py-3">
                                    <p class="font-semibold text-ink">{{ $pend->jamaah?->nama_lengkap }}</p>
                                    <p class="text-[11px] text-muted tabular-nums">{{ $pend->id_jamaah }} · {{ $pend->jamaah?->no_hp }}</p>
                                </td>
                                <td class="px-3 py-3 text-ink">{{ $pend->tipe_kamar }}</td>
                                <td class="px-3 py-3 font-semibold text-ink tabular-nums">
                                    {{ __('site.admin.crud.dokumen_valid_ringkas', ['valid' => $validDok]) }}
                                </td>
                                <td class="px-3 py-3">
                                    <x-badge-status :status="$pend->status_pendaftaran" />
                                </td>
                                <td class="py-3 pl-3 text-right">
                                    <a
                                        href="{{ route('admin.pendaftaran.show', $pend) }}"
                                        class="inline-flex min-h-[36px] items-center rounded-pill border border-border bg-surface px-3 font-semibold text-brand-600 transition hover:bg-brand-50"
                                    >
                                        {{ __('site.admin.actions.lihat') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-admin-layout>
