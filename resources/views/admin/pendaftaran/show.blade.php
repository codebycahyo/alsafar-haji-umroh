<x-admin-layout :title="__('site.admin.crud.detail_pendaftaran_title') . ' · ' . $pendaftaran->no_pendaftaran">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a
            href="{{ route('admin.pendaftaran.index') }}"
            class="inline-flex min-h-[40px] items-center gap-2 text-xs font-semibold text-muted hover:text-ink"
        >
            <span aria-hidden="true">←</span>
            <span>{{ __('site.admin.entitas.pendaftaran') }}</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <x-button size="sm" variant="ghost" :href="route('admin.pendaftaran.edit', $pendaftaran)">
                <x-icons.edit class="h-4 w-4" />
                <span>{{ __('site.admin.actions.ubah') }}</span>
            </x-button>
            @if ($pendaftaran->jadwal)
                <x-button size="sm" variant="ghost" :href="route('admin.jadwal.show', $pendaftaran->jadwal)">
                    <x-icons.calendar class="h-4 w-4" />
                    <span>{{ $pendaftaran->jadwal->kode_kloter }}</span>
                </x-button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Info Pendaftaran, Riwayat Pembayaran, & Dokumen --}}
        <div class="space-y-6 lg:col-span-8">
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold text-brand-600 tabular-nums">{{ $pendaftaran->no_pendaftaran }}</p>
                        <h2 class="mt-0.5 text-xl font-bold text-ink">{{ $pendaftaran->jamaah?->nama_lengkap }}</h2>
                        <p class="text-xs text-muted tabular-nums">{{ $pendaftaran->id_jamaah }} · {{ $pendaftaran->jamaah?->no_hp }}</p>
                    </div>
                    <x-badge-status :status="$pendaftaran->status_pendaftaran" />
                </div>

                <dl class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                        <dt class="text-muted">{{ __('site.admin.fields.jadwal.id_paket') }}</dt>
                        <dd class="mt-1 font-bold text-ink">{{ $pendaftaran->jadwal?->paket?->nama_paket }}</dd>
                        <dd class="text-[11px] text-muted tabular-nums">{{ $pendaftaran->jadwal?->kode_kloter }} · {{ $pendaftaran->jadwal?->tgl_berangkat?->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                        <dt class="text-muted">{{ __('site.admin.fields.pendaftaran.tipe_kamar') }} & {{ __('site.admin.fields.pendaftaran.sumber_lead') }}</dt>
                        <dd class="mt-1 font-bold text-ink">{{ $pendaftaran->tipe_kamar }} · {{ $pendaftaran->sumber_lead }}</dd>
                        <dd class="text-[11px] text-muted">{{ __('site.admin.fields.pendaftaran.id_staff') }}: {{ $pendaftaran->staff?->nama_staff ?? '-' }}</dd>
                    </div>
                </dl>
            </x-card>

            {{-- Riwayat Pembayaran --}}
            <x-card>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-ink">{{ __('site.admin.entitas.pembayaran') }} ({{ $pendaftaran->pembayaran->count() }})</h2>
                    <x-button size="sm" variant="blue" :href="route('admin.pembayaran.create')">
                        <x-icons.plus class="h-4 w-4" />
                        <span>{{ __('site.admin.actions.tambah') }}</span>
                    </x-button>
                </div>

                @if ($pendaftaran->pembayaran->isEmpty())
                    <x-empty-state class="mt-4" :message="__('site.jamaah.pembayaran.empty_pembayaran')" />
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-border text-muted">
                                    <th scope="col" class="pb-2.5 pr-3 font-semibold">{{ __('site.admin.fields.pembayaran.no_kuitansi') }}</th>
                                    <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.admin.fields.pembayaran.tgl_bayar') }}</th>
                                    <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.admin.fields.pembayaran.nominal_bayar') }}</th>
                                    <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.admin.fields.pembayaran.status_pembayaran') }}</th>
                                    <th scope="col" class="pl-3 pb-2.5 text-right font-semibold">{{ __('site.admin.crud.kolom_aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                @foreach ($pendaftaran->pembayaran as $bayar)
                                    <tr>
                                        <td class="py-3 pr-3 font-bold text-ink tabular-nums">{{ $bayar->no_kuitansi }}</td>
                                        <td class="px-3 py-3 text-muted tabular-nums">{{ $bayar->tgl_bayar?->translatedFormat('d M Y, H:i') }}</td>
                                        <td class="px-3 py-3 font-semibold text-ink tabular-nums">{{ rupiah($bayar->nominal_bayar) }}</td>
                                        <td class="px-3 py-3"><x-badge-status :status="$bayar->status_pembayaran" /></td>
                                        <td class="py-3 pl-3 text-right">
                                            <a
                                                href="{{ route('admin.pembayaran.kuitansi', $bayar) }}"
                                                class="font-semibold text-brand-600 hover:underline"
                                            >
                                                {{ __('site.admin.crud.kuitansi') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>

            {{-- Status 5 Dokumen Jamaah --}}
            <x-card>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-ink">{{ __('site.admin.crud.dokumen_jamaah') }}</h2>
                    <a href="{{ route('admin.dokumen.index', ['q' => $pendaftaran->id_jamaah]) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                        {{ __('site.admin.entitas.dokumen') }}
                    </a>
                </div>

                <ul class="mt-4 divide-y divide-border text-xs">
                    @foreach ($dokumenList as $dok)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <div>
                                <p class="font-semibold text-ink">{{ $dok->jenis_dokumen }}</p>
                                @if ($dok->catatan_verifikasi)
                                    <p class="text-[11px] text-muted">{{ $dok->catatan_verifikasi }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <x-badge-status :status="$dok->status_verifikasi" />
                                @if ($dok->exists && $dok->file_path)
                                    <a
                                        href="{{ route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen]) }}"
                                        target="_blank"
                                        class="font-semibold text-brand-600 hover:underline"
                                    >
                                        {{ __('site.admin.actions.lihat') }}
                                    </a>
                                    <a
                                        href="{{ route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen, 'download' => 1]) }}"
                                        class="font-semibold text-ink hover:underline"
                                    >
                                        {{ __('site.admin.actions.unduh') }}
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-card>
        </div>

        {{-- Kolom Kanan: Ringkasan Tagihan & Perlengkapan --}}
        <div class="space-y-6 lg:col-span-4">
            <x-card>
                <h2 class="text-base font-bold text-ink">{{ __('site.jamaah.cards.sisa_tagihan') }}</h2>
                <p class="mt-2 text-3xl font-bold text-ink tabular-nums">{{ rupiah($sisaTagihan) }}</p>

                <dl class="mt-4 space-y-2 rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_biaya') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ rupiah($pendaftaran->total_biaya) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_dibayar') }}</dt>
                        <dd class="font-semibold text-status-ok tabular-nums">{{ rupiah($totalDibayarSah) }}</dd>
                    </div>
                </dl>

                @if ($pendaftaran->jamaah)
                    <div class="mt-4">
                        <x-button size="sm" variant="ghost" :href="route('admin.jamaah.show', $pendaftaran->jamaah)" class="w-full">
                            {{ __('site.admin.entitas.jamaah') }}: {{ $pendaftaran->jamaah->id_jamaah }}
                        </x-button>
                    </div>
                @endif
            </x-card>

            <x-card>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-ink">{{ __('site.admin.entitas.perlengkapan') }}</h2>
                    @if ($pendaftaran->perlengkapan)
                        <a href="{{ route('admin.perlengkapan.edit', $pendaftaran->perlengkapan) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                            {{ __('site.admin.actions.ubah') }}
                        </a>
                    @endif
                </div>

                @if (! $pendaftaran->perlengkapan)
                    <p class="mt-3 text-xs text-muted">{{ __('site.jamaah.perlengkapan.empty') }}</p>
                @else
                    <ul class="mt-4 space-y-2 text-xs">
                        <li class="flex items-center justify-between rounded-micro border border-border bg-surface-2 px-3 py-2">
                            <span class="font-semibold text-ink">{{ __('site.jamaah.perlengkapan.koper') }}</span>
                            <x-badge-status :status="$pendaftaran->perlengkapan->status_koper" />
                        </li>
                        <li class="flex items-center justify-between rounded-micro border border-border bg-surface-2 px-3 py-2">
                            <span class="font-semibold text-ink">{{ __('site.jamaah.perlengkapan.ihram') }}</span>
                            <x-badge-status :status="$pendaftaran->perlengkapan->status_ihram" />
                        </li>
                        <li class="flex items-center justify-between rounded-micro border border-border bg-surface-2 px-3 py-2">
                            <span class="font-semibold text-ink">{{ __('site.jamaah.perlengkapan.buku') }}</span>
                            <x-badge-status :status="$pendaftaran->perlengkapan->status_buku" />
                        </li>
                    </ul>
                    @if ($pendaftaran->perlengkapan->tgl_ambil)
                        <p class="mt-3 text-xs text-muted tabular-nums">
                            {{ __('site.jamaah.perlengkapan.tgl_ambil', ['tanggal' => $pendaftaran->perlengkapan->tgl_ambil->translatedFormat('d F Y')]) }}
                        </p>
                    @endif
                @endif
            </x-card>
        </div>
    </div>
</x-admin-layout>
