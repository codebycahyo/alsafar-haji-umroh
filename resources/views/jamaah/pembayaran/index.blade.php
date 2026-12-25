<x-jamaah-layout :title="__('site.jamaah.pembayaran.page_title')">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ __('site.jamaah.pembayaran.page_title') }}</h1>
            <p class="mt-1 text-sm text-muted">{{ __('site.jamaah.pembayaran.subtitle') }}</p>
        </div>

        @if ($daftarPendaftaran->count() > 1)
            <form method="GET" action="{{ route('jamaah.pembayaran.index') }}">
                <label for="pilih-pendaftaran-bayar" class="sr-only">{{ __('site.jamaah.pilih_pendaftaran_label') }}</label>
                <select
                    id="pilih-pendaftaran-bayar"
                    name="no_pendaftaran"
                    onchange="this.form.submit()"
                    class="h-11 rounded-pill border-border bg-surface px-4 pr-9 text-xs font-semibold text-ink shadow-sm focus:border-brand-500 focus:ring-brand-500"
                >
                    @foreach ($daftarPendaftaran as $item)
                        <option value="{{ $item->no_pendaftaran }}" @selected($pendaftaranAktif?->no_pendaftaran === $item->no_pendaftaran)>
                            {{ $item->no_pendaftaran }} · {{ $item->jadwal?->paket?->nama_paket }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if (! $pendaftaranAktif)
        <x-card padding="p-8 sm:p-10" class="mt-6 text-center">
            <p class="text-sm font-medium text-muted">{{ __('site.jamaah.empty_pendaftaran') }}</p>
            <div class="mt-5">
                <x-button :href="route('paket.index')">
                    {{ __('site.jamaah.cta_lihat_paket') }}
                </x-button>
            </div>
        </x-card>
    @else
        {{-- Ringkasan Tagihan & Rekening Tujuan --}}
        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
            <x-card padding="p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-muted">{{ $pendaftaranAktif->no_pendaftaran }}</span>
                    <x-badge-status :status="$pendaftaranAktif->status_pendaftaran" />
                </div>
                <p class="mt-2 text-xs text-muted">{{ __('site.jamaah.cards.sisa_tagihan') }}</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ rupiah($sisaTagihan) }}</p>
                <p class="mt-1 text-xs text-muted tabular-nums">
                    {{ __('site.jamaah.pendaftaran_detail.total_dibayar') }}: {{ rupiah($totalDibayarSah) }} / {{ rupiah($pendaftaranAktif->total_biaya) }}
                </p>
            </x-card>

            @php
                $nomorRekening = trim((string) config('brand.rekening.nomor', ''));
                $bankRekening = trim((string) config('brand.rekening.bank', ''));
                $atasNamaRekening = trim((string) config('brand.rekening.atas_nama', ''));
            @endphp
            <x-card padding="p-5" class="md:col-span-2" x-data="{ copied: false }">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-muted">{{ __('site.jamaah.pembayaran.rekening_title') }}</p>
                        @if ($nomorRekening !== '')
                            <p class="mt-1.5 text-xs font-semibold text-brand-600">{{ $bankRekening }}</p>
                            <p class="mt-0.5 text-2xl font-bold tracking-tight text-ink tabular-nums">{{ $nomorRekening }}</p>
                            <p class="mt-0.5 text-xs text-muted">a.n. {{ $atasNamaRekening }} · {{ $pendaftaranAktif->jadwal?->paket?->nama_paket }} ({{ $pendaftaranAktif->tipe_kamar }})</p>
                        @else
                            <p class="mt-2 text-base font-bold text-ink tabular-nums">{{ $rekeningTeks }}</p>
                            <p class="mt-1 text-xs text-muted">{{ $pendaftaranAktif->jadwal?->paket?->nama_paket }} ({{ $pendaftaranAktif->tipe_kamar }})</p>
                        @endif
                    </div>

                    @if ($nomorRekening !== '')
                        <button
                            type="button"
                            @click="
                                if (navigator.clipboard && navigator.clipboard.writeText) {
                                    navigator.clipboard.writeText({{ Js::from($nomorRekening) }});
                                } else {
                                    const el = document.createElement('textarea');
                                    el.value = {{ Js::from($nomorRekening) }};
                                    document.body.appendChild(el);
                                    el.select();
                                    document.execCommand('copy');
                                    document.body.removeChild(el);
                                }
                                copied = true;
                                setTimeout(() => copied = false, 2000);
                            "
                            :class="copied ? 'border-status-ok/30 bg-status-ok-bg text-status-ok' : 'border-brand-600/25 bg-brand-50 text-brand-600 hover:bg-brand-600 hover:text-surface'"
                            class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-pill border px-4 text-xs font-semibold transition"
                        >
                            <x-icons.copy x-show="!copied" class="h-4 w-4" />
                            <x-icons.check x-show="copied" x-cloak class="h-4 w-4" />
                            <span x-text="copied ? {{ Js::from(__('site.jamaah.pembayaran.rekening_tersalin')) }} : {{ Js::from(__('site.jamaah.pembayaran.salin_rekening')) }}"></span>
                        </button>
                    @endif
                </div>
            </x-card>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Riwayat Pembayaran Sah & Status Konfirmasi --}}
            <div class="space-y-6 lg:col-span-7">
                <x-card>
                    <h2 class="text-base font-bold text-ink">{{ __('site.jamaah.pembayaran.riwayat_sah_title') }}</h2>

                    @if ($pendaftaranAktif->pembayaran->isEmpty())
                        <p class="mt-4 rounded-mini border border-border bg-surface-2 p-5 text-center text-xs text-muted">
                            {{ __('site.jamaah.pembayaran.empty_pembayaran') }}
                        </p>
                    @else
                        <div class="mt-4 space-y-2.5 sm:hidden">
                            @foreach ($pendaftaranAktif->pembayaran as $bayar)
                                <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-ink tabular-nums">{{ $bayar->no_kuitansi }}</span>
                                        <x-badge-status :status="$bayar->status_pembayaran" />
                                    </div>
                                    <p class="mt-1.5 text-sm font-bold text-ink tabular-nums">{{ rupiah($bayar->nominal_bayar) }}</p>
                                    <div class="mt-1 flex items-center justify-between text-[11px] text-muted">
                                        <span>{{ $bayar->metode }}</span>
                                        <span class="tabular-nums">{{ $bayar->tgl_bayar?->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div class="mt-2.5 flex flex-wrap items-center gap-3">
                                        @if ($bayar->status_pembayaran === 'Sah')
                                            <a
                                                href="{{ route('jamaah.pembayaran.kuitansi', $bayar) }}"
                                                class="inline-flex items-center gap-1 font-semibold text-brand-600 hover:underline"
                                            >
                                                <x-icons.printer class="h-3.5 w-3.5" />
                                                <span>{{ __('site.jamaah.pembayaran.cetak_kuitansi') }}</span>
                                            </a>
                                        @endif
                                        @if ($bayar->bukti_bayar)
                                            <a
                                                href="{{ route('jamaah.berkas.show', ['jenis' => 'pembayaran', 'id' => $bayar->id_pembayaran]) }}"
                                                target="_blank"
                                                class="inline-flex items-center gap-1 font-semibold text-brand-600 hover:underline"
                                            >
                                                <x-icons.eye class="h-3.5 w-3.5" />
                                                <span>{{ __('site.jamaah.pembayaran.lihat_bukti') }}</span>
                                            </a>
                                            <a
                                                href="{{ route('jamaah.berkas.show', ['jenis' => 'pembayaran', 'id' => $bayar->id_pembayaran, 'download' => 1]) }}"
                                                class="inline-flex items-center gap-1 font-semibold text-ink hover:underline"
                                            >
                                                <x-icons.download class="h-3.5 w-3.5" />
                                                <span>{{ __('site.jamaah.pembayaran.unduh_bukti') }}</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 hidden overflow-x-auto sm:block">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-border text-muted">
                                        <th scope="col" class="pb-2.5 pr-3 font-semibold">{{ __('site.jamaah.pembayaran.col_kuitansi') }}</th>
                                        <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_tanggal') }}</th>
                                        <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_nominal') }}</th>
                                        <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_metode') }}</th>
                                        <th scope="col" class="pl-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_status') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    @foreach ($pendaftaranAktif->pembayaran as $bayar)
                                        <tr>
                                            <td class="py-3 pr-3 font-semibold text-ink tabular-nums">
                                                {{ $bayar->no_kuitansi }}
                                                <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] font-medium">
                                                    @if ($bayar->status_pembayaran === 'Sah')
                                                        <a
                                                            href="{{ route('jamaah.pembayaran.kuitansi', $bayar) }}"
                                                            class="inline-flex items-center gap-1 text-brand-600 hover:underline"
                                                        >
                                                            <x-icons.printer class="h-3 w-3" />
                                                            <span>{{ __('site.jamaah.pembayaran.cetak_kuitansi') }}</span>
                                                        </a>
                                                    @endif
                                                    @if ($bayar->bukti_bayar)
                                                        <a
                                                            href="{{ route('jamaah.berkas.show', ['jenis' => 'pembayaran', 'id' => $bayar->id_pembayaran]) }}"
                                                            target="_blank"
                                                            class="text-brand-600 hover:underline"
                                                        >
                                                            {{ __('site.jamaah.pembayaran.lihat_bukti') }}
                                                        </a>
                                                        <a
                                                            href="{{ route('jamaah.berkas.show', ['jenis' => 'pembayaran', 'id' => $bayar->id_pembayaran, 'download' => 1]) }}"
                                                            class="text-muted hover:text-ink hover:underline"
                                                        >
                                                            {{ __('site.jamaah.pembayaran.unduh_bukti') }}
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-3 py-3 text-muted tabular-nums">{{ $bayar->tgl_bayar?->translatedFormat('d M Y') }}</td>
                                            <td class="px-3 py-3 font-semibold text-ink tabular-nums">{{ rupiah($bayar->nominal_bayar) }}</td>
                                            <td class="px-3 py-3 text-muted">{{ $bayar->metode }}</td>
                                            <td class="py-3 pl-3">
                                                <x-badge-status :status="$bayar->status_pembayaran" />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </x-card>

                <x-card>
                    <h2 class="text-base font-bold text-ink">{{ __('site.jamaah.pembayaran.riwayat_konfirmasi_title') }}</h2>

                    @if ($pendaftaranAktif->konfirmasiPembayaran->isEmpty())
                        <p class="mt-4 rounded-mini border border-border bg-surface-2 p-5 text-center text-xs text-muted">
                            {{ __('site.jamaah.pembayaran.empty_konfirmasi') }}
                        </p>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-border text-muted">
                                        <th scope="col" class="pb-2.5 pr-3 font-semibold">{{ __('site.jamaah.pembayaran.col_tanggal') }}</th>
                                        <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_nominal') }}</th>
                                        <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_metode') }}</th>
                                        <th scope="col" class="px-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_status') }}</th>
                                        <th scope="col" class="pl-3 pb-2.5 font-semibold">{{ __('site.jamaah.pembayaran.col_bukti') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    @foreach ($pendaftaranAktif->konfirmasiPembayaran as $konf)
                                        <tr>
                                            <td class="py-3 pr-3 text-muted tabular-nums">{{ $konf->tgl_transfer?->translatedFormat('d M Y') }}</td>
                                            <td class="px-3 py-3 font-semibold text-ink tabular-nums">{{ rupiah($konf->nominal) }}</td>
                                            <td class="px-3 py-3 text-muted">{{ $konf->metode }}</td>
                                            <td class="px-3 py-3">
                                                <x-badge-status :status="$konf->status" />
                                                @if ($konf->catatan_admin)
                                                    <p class="mt-1 text-[11px] text-muted">{{ $konf->catatan_admin }}</p>
                                                @endif
                                            </td>
                                            <td class="py-3 pl-3">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a
                                                        href="{{ route('jamaah.berkas.show', ['jenis' => 'konfirmasi', 'id' => $konf->id]) }}"
                                                        target="_blank"
                                                        class="inline-flex min-h-[36px] items-center gap-1 font-semibold text-brand-600 hover:underline"
                                                    >
                                                        <x-icons.eye class="h-3.5 w-3.5" />
                                                        <span>{{ __('site.jamaah.pembayaran.lihat_bukti') }}</span>
                                                    </a>
                                                    <a
                                                        href="{{ route('jamaah.berkas.show', ['jenis' => 'konfirmasi', 'id' => $konf->id, 'download' => 1]) }}"
                                                        class="inline-flex min-h-[36px] items-center gap-1 font-semibold text-ink hover:underline"
                                                    >
                                                        <x-icons.download class="h-3.5 w-3.5" />
                                                        <span>{{ __('site.jamaah.pembayaran.unduh_bukti') }}</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </x-card>
            </div>

            {{-- Kolom Kanan: Form Kirim Konfirmasi Pembayaran --}}
            <div class="lg:col-span-5">
                <x-card>
                    <h2 class="text-base font-bold text-ink">{{ __('site.jamaah.pembayaran.form_title') }}</h2>

                    @if ($pendaftaranAktif->status_pendaftaran === 'Batal')
                        <p class="mt-4 rounded-mini bg-status-bad-bg p-4 text-xs font-medium text-status-bad">
                            {{ __('site.messages.form_error') }}
                        </p>
                    @else
                        <form
                            method="POST"
                            action="{{ route('jamaah.pembayaran.store') }}"
                            enctype="multipart/form-data"
                            class="mt-4 space-y-4"
                        >
                            @csrf
                            <input type="hidden" name="no_pendaftaran" value="{{ $pendaftaranAktif->no_pendaftaran }}">

                            <x-form-input
                                name="nominal"
                                type="number"
                                min="10000"
                                step="1000"
                                :value="$sisaTagihan > 0 ? (int) $sisaTagihan : null"
                                :label="__('site.jamaah.pembayaran.field_nominal')"
                                required
                            />

                            <x-form-input
                                name="metode"
                                :label="__('site.jamaah.pembayaran.field_metode')"
                                required
                            >
                                <select
                                    id="field-metode"
                                    name="metode"
                                    required
                                    class="h-12 w-full rounded-input border border-border bg-surface px-3.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                                >
                                    @foreach ($metodeList as $m)
                                        <option value="{{ $m }}" @selected(old('metode') === $m)>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </x-form-input>

                            <x-form-input
                                name="tgl_transfer"
                                type="date"
                                :value="today()->toDateString()"
                                :label="__('site.jamaah.pembayaran.field_tgl_transfer')"
                                required
                            />

                            <x-upload-preview
                                name="bukti"
                                :label="__('site.jamaah.pembayaran.field_bukti')"
                                :help="__('site.jamaah.dokumen.help')"
                                required
                            />

                            <x-button type="submit" size="lg" class="w-full">
                                <x-icons.upload class="h-4 w-4" />
                                <span>{{ __('site.jamaah.pembayaran.submit') }}</span>
                            </x-button>
                        </form>
                    @endif
                </x-card>
            </div>
        </div>
    @endif
</x-jamaah-layout>
