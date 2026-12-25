<x-admin-layout :title="__('site.admin.menu.dashboard')">
    {{-- Banner Peringatan Tegas bila ada Konfirmasi Pembayaran Menunggu Verifikasi --}}
    @if ($jumlahKonfirmasiMenunggu > 0)
        <div
            role="alert"
            class="mb-6 flex flex-col justify-between gap-4 rounded-card border border-status-warn/40 border-l-4 border-l-status-warn bg-status-warn-bg p-5 shadow-card sm:flex-row sm:items-center"
        >
            <div class="flex items-start gap-3.5">
                <span class="relative inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-mini bg-status-warn text-surface shadow-sm">
                    <x-icons.bell class="h-5 w-5" />
                    <span class="absolute -top-1 -right-1 flex h-3 w-3" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-pill bg-status-bad opacity-75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-pill bg-status-bad"></span>
                    </span>
                </span>
                <div>
                    <p class="text-sm font-bold text-ink sm:text-base">
                        {{ $jumlahKonfirmasiMenunggu }} Konfirmasi Pembayaran Menunggu Verifikasi!
                    </p>
                    <p class="mt-0.5 text-xs font-medium text-status-warn tabular-nums">
                        Total nominal menunggu pemeriksaan: <strong>{{ rupiah($totalNominalKonfirmasiMenunggu) }}</strong>. Segera periksa bukti transfer agar status pendaftaran jamaah terbarui.
                    </p>
                </div>
            </div>

            <x-button
                size="sm"
                variant="blue"
                :href="route('admin.konfirmasi.index', ['status' => 'Menunggu'])"
                class="shrink-0"
            >
                <span>Periksa Sekarang</span>
                <x-icons.arrow-right class="h-4 w-4" />
            </x-button>
        </div>
    @endif

    {{-- 4 Kartu Statistik Utama (DATABASE.md bagian 7) --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-card padding="p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-muted">{{ __('site.admin.stats.total_jamaah') }}</p>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                    <x-icons.users class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-ink tabular-nums">{{ number_format($totalJamaah, 0, ',', '.') }}</p>
        </x-card>

        <x-card padding="p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-muted">{{ __('site.admin.stats.pendaftaran_aktif') }}</p>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-micro bg-status-ok-bg text-status-ok">
                    <x-icons.file-check class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-ink tabular-nums">{{ number_format($pendaftaranAktif, 0, ',', '.') }}</p>
        </x-card>

        <x-card padding="p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-muted">{{ __('site.admin.stats.total_pemasukan') }}</p>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                    <x-icons.receipt class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-ink tabular-nums sm:text-3xl">{{ rupiah($totalPemasukan) }}</p>
        </x-card>

        <x-card padding="p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-muted">{{ __('site.admin.stats.sisa_kuota') }}</p>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                    <x-icons.calendar class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-ink tabular-nums">{{ number_format($sisaKuota, 0, ',', '.') }}</p>
        </x-card>
    </div>

    {{-- Grafik Pemasukan per Bulan & Distribusi Status Pendaftaran (Chart.js + Ringkasan Teks Terbaca) --}}
    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
        <x-card class="xl:col-span-7">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-ink">{{ __('site.admin.dashboard.chart_pemasukan_title') }}</h2>
                <a href="{{ route('admin.laporan.pembayaran') }}" class="text-xs font-semibold text-brand-600 hover:underline">
                    {{ __('site.admin.menu.laporan_pembayaran') }}
                </a>
            </div>

            @if (empty($chartPemasukan['labels']))
                <x-empty-state class="mt-4" :message="__('site.admin.dashboard.chart_pemasukan_empty')" />
            @else
                <div class="mt-4 h-64">
                    <canvas
                        data-admin-chart="bar"
                        data-chart-payload="{{ json_encode([
                            'labels' => $chartPemasukan['labels'],
                            'values' => $chartPemasukan['values'],
                        ]) }}"
                        aria-label="{{ __('site.admin.dashboard.chart_pemasukan_title') }}"
                        role="img"
                    ></canvas>
                </div>

                <div class="mt-4 flex flex-wrap gap-2 border-t border-border pt-3">
                    @foreach ($chartPemasukan['labels'] as $idx => $bulanLabel)
                        <span class="rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-medium text-ink tabular-nums">
                            {{ $bulanLabel }}: <strong>{{ rupiah($chartPemasukan['values'][$idx]) }}</strong>
                        </span>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card class="xl:col-span-5">
            <h2 class="text-base font-bold text-ink">{{ __('site.admin.dashboard.chart_status_title') }}</h2>

            <div class="mt-4 h-56">
                <canvas
                    data-admin-chart="doughnut"
                    data-chart-payload="{{ json_encode($chartStatus) }}"
                    aria-label="{{ __('site.admin.dashboard.chart_status_title') }}"
                    role="img"
                ></canvas>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-border pt-3 text-xs">
                @foreach ($chartStatus['labels'] as $idx => $statusLabel)
                    <div class="flex items-center justify-between rounded-micro border border-border bg-surface-2 px-3 py-2">
                        <x-badge-status :status="$statusLabel" />
                        <span class="font-bold text-ink tabular-nums">{{ $chartStatus['values'][$idx] }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>

    {{-- Antrean Konfirmasi Pembayaran & Dokumen Menunggu --}}
    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-card class="{{ $jumlahKonfirmasiMenunggu > 0 ? 'ring-2 ring-status-warn/40 border-status-warn/40' : '' }}">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-ink">{{ __('site.admin.dashboard.antrean_konfirmasi_title') }}</h2>
                    @if ($jumlahKonfirmasiMenunggu > 0)
                        <x-badge-status status="Menunggu">{{ $jumlahKonfirmasiMenunggu }} Menunggu</x-badge-status>
                    @endif
                </div>
                <a href="{{ route('admin.konfirmasi.index', ['status' => 'Menunggu']) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                    {{ __('site.admin.dashboard.lihat_semua_konfirmasi') }}
                </a>
            </div>

            @if ($antreanKonfirmasi->isEmpty())
                <x-empty-state class="mt-4" :message="__('site.admin.dashboard.antrean_konfirmasi_empty')">
                    <x-slot:icon>
                        <x-icons.receipt class="h-5 w-5" />
                    </x-slot:icon>
                </x-empty-state>
            @else
                <ul class="mt-4 space-y-2.5">
                    @foreach ($antreanKonfirmasi as $konf)
                        <li class="flex items-center justify-between gap-3 rounded-mini border border-status-warn/25 bg-status-warn-bg/50 px-3.5 py-3 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-ink tabular-nums">
                                    {{ $konf->no_pendaftaran }} · {{ rupiah($konf->nominal) }}
                                </p>
                                <p class="truncate text-muted">
                                    {{ $konf->pendaftaran?->jamaah?->nama_lengkap }} · {{ $konf->tgl_transfer?->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <x-button size="sm" variant="blue" :href="route('admin.konfirmasi.show', $konf)" class="shrink-0">
                                {{ __('site.admin.actions.periksa') }}
                            </x-button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        <x-card>
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-ink">{{ __('site.admin.dashboard.antrean_dokumen_title') }}</h2>
                @if (Route::has('admin.dokumen.index'))
                    <a href="{{ route('admin.dokumen.index', ['status' => 'Menunggu Cek']) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                        {{ __('site.admin.actions.lihat') }}
                    </a>
                @endif
            </div>

            @if ($antreanDokumen->isEmpty())
                <x-empty-state class="mt-4" :message="__('site.admin.dashboard.antrean_dokumen_empty')">
                    <x-slot:icon>
                        <x-icons.file-check class="h-5 w-5" />
                    </x-slot:icon>
                </x-empty-state>
            @else
                <ul class="mt-4 divide-y divide-border">
                    @foreach ($antreanDokumen as $dok)
                        <li class="flex items-center justify-between gap-3 py-3 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-ink">
                                    {{ $dok->jenis_dokumen }} · {{ $dok->jamaah?->nama_lengkap }}
                                </p>
                                <p class="text-muted tabular-nums">{{ $dok->id_jamaah }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-badge-status :status="$dok->status_verifikasi" />
                                @if ($dok->file_path)
                                    <a
                                        href="{{ route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen]) }}"
                                        target="_blank"
                                        aria-label="{{ __('site.admin.actions.lihat') }} {{ $dok->jenis_dokumen }}"
                                        class="inline-flex h-11 w-11 items-center justify-center rounded-pill border border-border bg-surface-2 text-ink hover:bg-surface"
                                    >
                                        <x-icons.eye class="h-4 w-4" />
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>

    {{-- Tabel Pendaftaran Terbaru --}}
    <x-card class="mt-6">
        <h2 class="text-base font-bold text-ink">{{ __('site.admin.dashboard.pendaftaran_terbaru_title') }}</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-border text-muted">
                        <th scope="col" class="pb-3 pr-3 font-semibold">{{ __('site.jamaah.pendaftaran_detail.no_pendaftaran') }}</th>
                        <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.menu.jamaah') }}</th>
                        <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.admin.menu.paket') }}</th>
                        <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.jamaah.pendaftaran_detail.tgl_daftar') }}</th>
                        <th scope="col" class="px-3 pb-3 font-semibold">{{ __('site.jamaah.pendaftaran_detail.total_biaya') }}</th>
                        <th scope="col" class="pl-3 pb-3 font-semibold">{{ __('site.jamaah.pendaftaran_detail.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($pendaftaranTerbaru as $pend)
                        <tr class="transition hover:bg-surface-2">
                            <td class="py-3 pr-3 font-bold text-ink tabular-nums">{{ $pend->no_pendaftaran }}</td>
                            <td class="px-3 py-3 font-medium text-ink">
                                {{ $pend->jamaah?->nama_lengkap }}
                                <span class="block text-[11px] text-muted tabular-nums">{{ $pend->id_jamaah }}</span>
                            </td>
                            <td class="px-3 py-3 text-muted">{{ $pend->jadwal?->paket?->nama_paket }}</td>
                            <td class="px-3 py-3 text-muted tabular-nums">{{ $pend->tgl_daftar?->translatedFormat('d M Y') }}</td>
                            <td class="px-3 py-3 font-semibold text-ink tabular-nums">{{ rupiah($pend->total_biaya) }}</td>
                            <td class="py-3 pl-3">
                                <x-badge-status :status="$pend->status_pendaftaran" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</x-admin-layout>
