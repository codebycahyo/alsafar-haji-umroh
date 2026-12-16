@php
    $brandName = config('brand.name');
@endphp

<x-admin-layout :title="__('site.admin.laporan.title')">
    {{-- Filter & Aksi (Disembunyikan saat cetak) --}}
    <x-card padding="p-5" class="no-print">
        <form method="GET" action="{{ route('admin.laporan.pembayaran') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-3">
                <label for="laporan-dari" class="block text-xs font-semibold text-ink">
                    {{ __('site.admin.laporan.field_dari') }}
                </label>
                <input
                    id="laporan-dari"
                    type="date"
                    name="dari"
                    value="{{ $dari }}"
                    class="mt-1.5 h-11 w-full rounded-input border-border bg-surface px-3 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                >
            </div>

            <div class="lg:col-span-3">
                <label for="laporan-sampai" class="block text-xs font-semibold text-ink">
                    {{ __('site.admin.laporan.field_sampai') }}
                </label>
                <input
                    id="laporan-sampai"
                    type="date"
                    name="sampai"
                    value="{{ $sampai }}"
                    class="mt-1.5 h-11 w-full rounded-input border-border bg-surface px-3 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                >
            </div>

            <div class="lg:col-span-3">
                <label for="laporan-status" class="block text-xs font-semibold text-ink">
                    {{ __('site.admin.laporan.field_status') }}
                </label>
                <select
                    id="laporan-status"
                    name="status"
                    class="mt-1.5 h-11 w-full rounded-input border-border bg-surface px-3 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                >
                    <option value="Sah" @selected($statusAktif === 'Sah')>Sah</option>
                    <option value="Batal" @selected($statusAktif === 'Batal')>Batal</option>
                    <option value="Semua" @selected($statusAktif === 'Semua')>{{ __('site.admin.laporan.semua_status') }}</option>
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-2 lg:col-span-3">
                <x-button type="submit" size="sm" variant="blue">
                    {{ __('site.admin.laporan.terapkan') }}
                </x-button>

                <x-button type="button" size="sm" variant="ghost" onclick="window.print()">
                    <x-icons.printer class="h-4 w-4" />
                    <span>{{ __('site.admin.actions.cetak') }}</span>
                </x-button>

                <x-button
                    size="sm"
                    variant="ghost"
                    :href="route('admin.laporan.pembayaran', ['dari' => $dari, 'sampai' => $sampai, 'status' => $statusAktif, 'export' => 'csv'])"
                >
                    <x-icons.download class="h-4 w-4" />
                    <span>{{ __('site.admin.laporan.ekspor_csv') }}</span>
                </x-button>
            </div>
        </form>
    </x-card>

    {{-- Lembar Laporan Tercetak --}}
    <x-card class="print-sheet mt-6">
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold text-brand-600">{{ $brandName }}</p>
                <h2 class="mt-0.5 text-xl font-bold text-ink">{{ __('site.admin.laporan.title') }}</h2>
                <p class="mt-1 text-xs text-muted tabular-nums">
                    {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s.d. {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}
                </p>
            </div>

            <div class="rounded-mini border border-border bg-surface-2 px-4 py-3 sm:text-right">
                <p class="text-xs text-muted">{{ __('site.admin.laporan.total_sah_periode') }}</p>
                <p class="mt-0.5 text-2xl font-bold text-ink tabular-nums">{{ rupiah($totalPemasukanSah) }}</p>
                <p class="text-[11px] text-muted tabular-nums">
                    {{ __('site.admin.laporan.jumlah_transaksi', ['jumlah' => $daftarPembayaran->count()]) }}
                </p>
            </div>
        </div>

        @if ($daftarPembayaran->isEmpty())
            <x-empty-state class="mt-6" :message="__('site.admin.laporan.empty')" />
        @else
            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted">
                            <th scope="col" class="pb-3 pr-3 font-semibold">{{ __('site.admin.laporan.col_kuitansi') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.laporan.col_waktu') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.laporan.col_pendaftaran') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.laporan.col_jamaah') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.laporan.col_metode') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.laporan.col_petugas') }}</th>
                            <th scope="col" class="px-3 pb-3 text-right font-semibold">{{ __('site.admin.laporan.col_nominal') }}</th>
                            <th scope="col" class="pl-3 pb-3 text-center font-semibold">{{ __('site.admin.laporan.col_status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($daftarPembayaran as $row)
                            <tr class="transition hover:bg-surface-2">
                                <td class="py-3 pr-3 font-bold text-brand-600 tabular-nums">
                                    <a href="{{ route('admin.pembayaran.kuitansi', $row) }}" class="hover:underline">
                                        {{ $row->no_kuitansi }}
                                    </a>
                                </td>
                                <td class="px-3 py-3 text-muted tabular-nums">{{ $row->tgl_bayar?->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-3 py-3 font-semibold text-ink tabular-nums">{{ $row->no_pendaftaran }}</td>
                                <td class="px-3 py-3 text-ink">{{ $row->pendaftaran?->jamaah?->nama_lengkap }}</td>
                                <td class="px-3 py-3 text-muted">{{ $row->metode }}</td>
                                <td class="px-3 py-3 text-muted">{{ $row->staff?->nama_staff }}</td>
                                <td class="px-3 py-3 text-right font-bold text-ink tabular-nums">{{ rupiah($row->nominal_bayar) }}</td>
                                <td class="py-3 pl-3 text-center">
                                    <x-badge-status :status="$row->status_pembayaran" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-admin-layout>
