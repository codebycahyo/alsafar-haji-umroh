@php
    $opsiStatus = [
        null => __('site.admin.konfirmasi.filter_semua'),
        'Menunggu' => 'Menunggu',
        'Disetujui' => 'Disetujui',
        'Ditolak' => 'Ditolak',
    ];
@endphp

<x-admin-layout :title="__('site.admin.konfirmasi.title')">
    <x-card padding="p-5">
        <form method="GET" action="{{ route('admin.konfirmasi.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            @if ($statusAktif)
                <input type="hidden" name="status" value="{{ $statusAktif }}">
            @endif

            <div class="flex-1">
                <label for="cari-konfirmasi" class="block text-xs font-semibold text-ink">
                    {{ __('site.admin.konfirmasi.cari_label') }}
                </label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                        <x-icons.search class="h-4 w-4" />
                    </span>
                    <input
                        id="cari-konfirmasi"
                        type="search"
                        name="q"
                        value="{{ $kataKunci }}"
                        placeholder="REG-2026-..."
                        class="h-11 w-full rounded-input border-border bg-surface pl-10 pr-4 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                    >
                </div>
            </div>

            <div class="flex items-center gap-2">
                <x-button type="submit" size="sm" variant="blue">
                    {{ __('site.paket.cari_button') }}
                </x-button>

                @if ($statusAktif !== null || $kataKunci !== '')
                    <x-button size="sm" variant="ghost" :href="route('admin.konfirmasi.index')">
                        {{ __('site.admin.actions.reset') }}
                    </x-button>
                @endif
            </div>
        </form>

        <div class="mt-4 flex flex-wrap gap-2 border-t border-border pt-4">
            @foreach ($opsiStatus as $nilai => $label)
                @php
                    $aktif = $statusAktif === $nilai;
                    $params = array_filter([
                        'status' => $nilai,
                        'q' => $kataKunci !== '' ? $kataKunci : null,
                    ]);
                @endphp
                <a
                    href="{{ route('admin.konfirmasi.index', $params) }}"
                    class="inline-flex min-h-[38px] items-center rounded-pill px-3.5 text-xs font-semibold transition {{ $aktif ? 'bg-ink text-surface' : 'border border-border bg-surface-2 text-ink hover:bg-surface' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </x-card>

    <x-card class="mt-6">
        @if ($daftarKonfirmasi->isEmpty())
            <x-empty-state :message="__('site.admin.konfirmasi.empty')">
                <x-slot:icon>
                    <x-icons.receipt class="h-5 w-5" />
                </x-slot:icon>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted">
                            <th scope="col" class="pb-3 pr-3 font-semibold">{{ __('site.admin.konfirmasi.col_id') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.konfirmasi.col_pendaftaran') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.konfirmasi.col_tanggal') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.konfirmasi.col_nominal') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.konfirmasi.col_metode') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.konfirmasi.col_status') }}</th>
                            <th scope="col" class="pl-3 pb-3 text-right font-semibold">{{ __('site.admin.konfirmasi.col_aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($daftarKonfirmasi as $item)
                            <tr class="transition hover:bg-surface-2">
                                <td class="py-3.5 pr-3 font-semibold text-muted tabular-nums">#{{ $item->id }}</td>
                                <td class="px-3 py-3.5">
                                    <p class="font-bold text-ink tabular-nums">{{ $item->no_pendaftaran }}</p>
                                    <p class="text-muted">{{ $item->pendaftaran?->jamaah?->nama_lengkap }}</p>
                                </td>
                                <td class="px-3 py-3.5 text-muted tabular-nums">{{ $item->tgl_transfer?->translatedFormat('d M Y') }}</td>
                                <td class="px-3 py-3.5 font-bold text-ink tabular-nums">{{ rupiah($item->nominal) }}</td>
                                <td class="px-3 py-3.5 text-muted">{{ $item->metode }}</td>
                                <td class="px-3 py-3.5">
                                    <x-badge-status :status="$item->status" />
                                </td>
                                <td class="py-3.5 pl-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($item->id_pembayaran)
                                            <a
                                                href="{{ route('admin.pembayaran.kuitansi', $item->id_pembayaran) }}"
                                                class="inline-flex min-h-[36px] items-center gap-1 rounded-pill border border-border bg-surface px-3 text-xs font-semibold text-brand-600 hover:bg-brand-50"
                                            >
                                                <x-icons.printer class="h-3.5 w-3.5" />
                                                <span>{{ __('site.admin.actions.cetak') }}</span>
                                            </a>
                                        @endif

                                        <x-button size="sm" variant="ghost" :href="route('admin.konfirmasi.show', $item)">
                                            {{ __('site.admin.actions.periksa') }}
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($daftarKonfirmasi->hasPages())
                <div class="mt-6">
                    {{ $daftarKonfirmasi->links() }}
                </div>
            @endif
        @endif
    </x-card>
</x-admin-layout>
