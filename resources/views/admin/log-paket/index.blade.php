<x-admin-layout :title="__('site.admin.log_paket.title')">
    <x-card padding="p-5">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm text-muted">{{ __('site.admin.log_paket.subtitle') }}</p>
            </div>

            <form method="GET" action="{{ route('admin.log-paket.index') }}" class="flex items-end gap-2">
                <div>
                    <label for="cari-log" class="block text-xs font-semibold text-ink">
                        {{ __('site.admin.log_paket.cari_label') }}
                    </label>
                    <input
                        id="cari-log"
                        type="search"
                        name="q"
                        value="{{ $kataKunci }}"
                        placeholder="UMR-REG-09"
                        class="mt-1 h-11 rounded-input border-border bg-surface px-3.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                    >
                </div>

                <x-button type="submit" size="sm" variant="blue">
                    {{ __('site.paket.cari_button') }}
                </x-button>

                @if ($kataKunci !== '')
                    <x-button size="sm" variant="ghost" :href="route('admin.log-paket.index')">
                        {{ __('site.admin.actions.reset') }}
                    </x-button>
                @endif
            </form>
        </div>
    </x-card>

    <x-card class="mt-6">
        @if ($daftarLog->isEmpty())
            <x-empty-state :message="__('site.admin.log_paket.empty')">
                <x-slot:icon>
                    <x-icons.clock class="h-5 w-5" />
                </x-slot:icon>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-muted">
                            <th scope="col" class="pb-3 pr-3 font-semibold">{{ __('site.admin.log_paket.col_waktu') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.log_paket.col_kode') }}</th>
                            <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.log_paket.col_nama') }}</th>
                            <th scope="col" class="px-3 pb-3 text-right font-semibold">{{ __('site.admin.log_paket.col_harga_lama') }}</th>
                            <th scope="col" class="px-3 pb-3 text-right font-semibold">{{ __('site.admin.log_paket.col_harga_baru') }}</th>
                            <th scope="col" class="px-3 pb-3 text-right font-semibold">{{ __('site.admin.log_paket.col_selisih') }}</th>
                            <th scope="col" class="pl-3 pb-3 font-semibold">{{ __('site.admin.log_paket.col_keterangan') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($daftarLog as $log)
                            @php
                                $selisih = (float) $log->harga_baru - (float) $log->harga_lama;
                                $naik = $selisih >= 0;
                            @endphp
                            <tr class="transition hover:bg-surface-2">
                                <td class="py-3.5 pr-3 text-muted tabular-nums">{{ $log->waktu_ubah?->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-3 py-3.5 font-bold text-ink tabular-nums">{{ $log->kode_paket }}</td>
                                <td class="px-3 py-3.5 text-ink">{{ $log->paket?->nama_paket ?? $log->kode_paket }}</td>
                                <td class="px-3 py-3.5 text-right text-muted tabular-nums">{{ rupiah($log->harga_lama) }}</td>
                                <td class="px-3 py-3.5 text-right font-bold text-ink tabular-nums">{{ rupiah($log->harga_baru) }}</td>
                                <td class="px-3 py-3.5 text-right font-semibold tabular-nums {{ $naik ? 'text-status-warn' : 'text-status-ok' }}">
                                    {{ $naik ? '+' : '-' }}{{ rupiah(abs($selisih)) }}
                                </td>
                                <td class="py-3.5 pl-3 text-muted">{{ $log->keterangan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($daftarLog->hasPages())
                <div class="mt-6">
                    {{ $daftarLog->links() }}
                </div>
            @endif
        @endif
    </x-card>
</x-admin-layout>
