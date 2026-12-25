<x-jamaah-layout :title="__('site.jamaah.nav.dashboard')">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-ink sm:text-3xl">
                {{ __('site.jamaah.halo', ['nama' => $jamaah->nama_lengkap]) }}
            </h1>
            <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                <span class="rounded-pill border border-border bg-surface px-3 py-1 font-semibold text-muted tabular-nums">
                    {{ __('site.jamaah.id_label', ['id' => $jamaah->id_jamaah]) }}
                </span>
                <span class="rounded-pill bg-brand-50 px-3 py-1 font-semibold text-brand-600 tabular-nums">
                    {{ __('site.jamaah.poin_label', ['poin' => $jamaah->poin_loyalitas]) }}
                </span>
            </div>
        </div>

        @if ($daftarPendaftaran->count() > 1)
            <form method="GET" action="{{ route('jamaah.dashboard') }}" class="flex items-center gap-2">
                <label for="pilih-pendaftaran" class="sr-only">{{ __('site.jamaah.pilih_pendaftaran_label') }}</label>
                <select
                    id="pilih-pendaftaran"
                    name="no_pendaftaran"
                    onchange="this.form.submit()"
                    class="h-11 rounded-pill border-border bg-surface px-4 pr-9 text-xs font-semibold text-ink shadow-sm focus:border-brand-500 focus:ring-brand-500"
                >
                    @foreach ($daftarPendaftaran as $item)
                        <option value="{{ $item->no_pendaftaran }}" @selected($pendaftaranAktif?->no_pendaftaran === $item->no_pendaftaran)>
                            {{ $item->no_pendaftaran }} ({{ $item->status_pendaftaran }})
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    {{-- Stepper Tahapan Persiapan & Progress Kesiapan Keberangkatan --}}
    <x-card padding="p-5 sm:p-6" class="mt-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-xs font-semibold tracking-wide text-muted">{{ __('site.jamaah.stepper.title') }}</h2>
            <span class="rounded-pill bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600 tabular-nums">
                {{ __('site.jamaah.stepper.kesiapan_label', ['persen' => $persenKesiapan]) }}
            </span>
        </div>

        <div class="mt-3 h-2 w-full overflow-hidden rounded-pill bg-surface-2" role="progressbar" aria-valuenow="{{ $persenKesiapan }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('site.jamaah.stepper.title') }}">
            <div class="h-full rounded-pill bg-brand-600 transition-all duration-300 ease-smooth" style="width: {{ max(4, $persenKesiapan) }}%"></div>
        </div>

        <ol class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4 sm:gap-3">
            @foreach ($stepper as $idx => $step)
                @php
                    $isDone = $step['state'] === 'done';
                    $isCurrent = $step['state'] === 'current';
                @endphp
                <li class="flex min-w-0 items-center gap-2 rounded-mini border p-2.5 sm:gap-3 sm:p-3 {{ $isDone ? 'border-status-ok/30 bg-status-ok-bg/50' : ($isCurrent ? 'border-brand-500/40 bg-brand-50/60' : 'border-border bg-surface-2') }}">
                    <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 shrink-0 items-center justify-center rounded-pill text-xs font-bold tabular-nums {{ $isDone ? 'bg-status-ok text-surface' : ($isCurrent ? 'bg-brand-600 text-surface' : 'bg-surface text-muted border border-border') }}">
                        @if ($isDone)
                            <x-icons.check class="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                        @else
                            {{ $idx + 1 }}
                        @endif
                    </span>
                    <span class="min-w-0 truncate text-xs font-semibold text-ink sm:text-sm">{{ $step['label'] }}</span>
                </li>
            @endforeach
        </ol>
    </x-card>

    @if (! $pendaftaranAktif)
        <x-card padding="p-8 sm:p-10" class="mt-6 text-center">
            <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                <x-icons.kaaba class="h-6 w-6" />
            </span>
            <p class="mx-auto mt-4 max-w-md text-sm font-medium text-muted">
                {{ __('site.jamaah.empty_pendaftaran') }}
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <x-button :href="route('paket.index')">
                    {{ __('site.jamaah.cta_lihat_paket') }}
                </x-button>
                <x-button variant="ghost" :href="route('jadwal.index')">
                    {{ __('site.jamaah.cta_lihat_jadwal') }}
                </x-button>
            </div>
        </x-card>
    @else
        {{-- 4 Kartu Ringkasan Utama Area Jamaah --}}
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- 1. Pendaftaran Anda --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-ink">{{ __('site.jamaah.cards.pendaftaran') }}</h2>
                        <x-badge-status :status="$pendaftaranAktif->status_pendaftaran" />
                    </div>

                    <p class="mt-3 text-lg font-bold text-ink">
                        {{ $pendaftaranAktif->jadwal?->paket?->nama_paket }}
                    </p>

                    <dl class="mt-4 space-y-2 rounded-mini border border-border bg-surface-2 p-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.no_pendaftaran') }}</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ $pendaftaranAktif->no_pendaftaran }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.kloter') }}</dt>
                            <dd class="font-semibold text-ink tabular-nums">
                                {{ $pendaftaranAktif->jadwal?->kode_kloter }} · {{ $pendaftaranAktif->jadwal?->tgl_berangkat?->translatedFormat('d M Y') }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.tipe_kamar') }}</dt>
                            <dd class="font-semibold text-ink">{{ $pendaftaranAktif->tipe_kamar }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-5">
                    <x-button variant="ghost" size="sm" :href="route('jamaah.pendaftaran.show', $pendaftaranAktif)" class="w-full">
                        <span>{{ __('site.jamaah.pendaftaran_detail.lihat_rincian') }}</span>
                        <x-icons.arrow-right class="h-4 w-4" />
                    </x-button>
                </div>
            </x-card>

            {{-- 2. Sisa Tagihan --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-ink">{{ __('site.jamaah.cards.sisa_tagihan') }}</h2>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                            <x-icons.receipt class="h-4 w-4" />
                        </span>
                    </div>

                    <p class="mt-3 text-3xl font-bold text-ink tabular-nums">
                        {{ rupiah($sisaTagihan) }}
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-3 rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                        <div>
                            <p class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_biaya') }}</p>
                            <p class="mt-0.5 font-semibold text-ink tabular-nums">{{ rupiah($pendaftaranAktif->total_biaya) }}</p>
                        </div>
                        <div>
                            <p class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_dibayar') }}</p>
                            <p class="mt-0.5 font-semibold text-status-ok tabular-nums">{{ rupiah($totalDibayarSah) }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <x-button size="sm" :href="route('jamaah.pembayaran.index', ['no_pendaftaran' => $pendaftaranAktif->no_pendaftaran])" class="w-full">
                        <span>{{ __('site.jamaah.pendaftaran_detail.kelola_pembayaran') }}</span>
                        <x-icons.arrow-right class="h-4 w-4" />
                    </x-button>
                </div>
            </x-card>

            {{-- 3. Status Dokumen --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-ink">{{ __('site.jamaah.cards.dokumen') }}</h2>
                        <span class="text-xs font-semibold text-muted tabular-nums">
                            {{ __('site.jamaah.dokumen.ringkasan_valid', ['valid' => $dokumenValidCount]) }}
                        </span>
                    </div>

                    <ul class="mt-4 space-y-2">
                        @foreach ($dokumenList as $dok)
                            <li class="flex items-center justify-between rounded-micro border border-border bg-surface-2 px-3.5 py-2.5 text-xs">
                                <span class="font-semibold text-ink">{{ $dok->jenis_dokumen }}</span>
                                <x-badge-status :status="$dok->status_verifikasi" />
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-5">
                    <x-button variant="ghost" size="sm" :href="route('jamaah.dokumen.index')" class="w-full">
                        <span>{{ __('site.jamaah.pendaftaran_detail.kelola_dokumen') }}</span>
                        <x-icons.arrow-right class="h-4 w-4" />
                    </x-button>
                </div>
            </x-card>

            {{-- 4. Status Perlengkapan --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-ink">{{ __('site.jamaah.cards.perlengkapan') }}</h2>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                            <x-icons.luggage class="h-4 w-4" />
                        </span>
                    </div>

                    @if (! $pendaftaranAktif->perlengkapan)
                        <div class="mt-4 rounded-mini border border-border bg-surface-2 p-6 text-center text-sm text-muted">
                            {{ __('site.jamaah.perlengkapan.empty') }}
                        </div>
                    @else
                        @php
                            $p = $pendaftaranAktif->perlengkapan;
                            $itemsPerlengkapan = [
                                __('site.jamaah.perlengkapan.koper') => $p->status_koper,
                                __('site.jamaah.perlengkapan.ihram') => $p->status_ihram,
                                __('site.jamaah.perlengkapan.buku') => $p->status_buku,
                            ];
                        @endphp
                        <ul class="mt-4 space-y-2">
                            @foreach ($itemsPerlengkapan as $namaItem => $statusItem)
                                <li class="flex items-center justify-between rounded-micro border border-border bg-surface-2 px-3.5 py-2.5 text-xs">
                                    <span class="font-semibold text-ink">{{ $namaItem }}</span>
                                    <x-badge-status :status="$statusItem" />
                                </li>
                            @endforeach
                        </ul>

                        @if ($p->tgl_ambil)
                            <p class="mt-3 text-xs text-muted tabular-nums">
                                {{ __('site.jamaah.perlengkapan.tgl_ambil', ['tanggal' => $p->tgl_ambil->translatedFormat('d F Y')]) }}
                            </p>
                        @endif
                    @endif
                </div>
            </x-card>
        </div>
    @endif
</x-jamaah-layout>
