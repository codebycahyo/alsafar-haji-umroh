@php
    $brandName = config('brand.name');
    $semuaFasilitas = $paket->daftarFasilitas();
    $jadwalPertamaTersedia = $jadwalTerkait->first(fn ($j) => $j->kuota_tersedia > 0);
    $ctaDaftarUtama = $jadwalPertamaTersedia
        ? (Route::has('jamaah.daftar.create') ? route('jamaah.daftar.create', $jadwalPertamaTersedia) : route('register'))
        : '#jadwal-paket';
@endphp

<x-public-layout
    :title="$paket->nama_paket . ' | ' . $brandName"
    :description="__('site.paket.detail_description', ['hari' => $paket->durasi_hari, 'nama' => $paket->nama_paket])"
>
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-12 sm:pt-36 sm:pb-16">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            <a
                href="{{ route('paket.index') }}"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-pill px-3 text-sm font-medium text-muted transition hover:text-ink"
            >
                <span aria-hidden="true">←</span>
                <span>{{ __('site.paket.kembali_daftar') }}</span>
            </a>

            <x-card padding="p-6 sm:p-9" class="mt-4">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge-status :status="$paket->jenis_paket" />
                            <span class="rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-semibold text-muted tabular-nums">
                                {{ __('site.paket.kode_label') }}: {{ $paket->kode_paket }}
                            </span>
                            <span class="rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-semibold text-ink tabular-nums">
                                {{ __('site.paket.durasi', ['hari' => $paket->durasi_hari]) }}
                            </span>
                        </div>

                        <h1 class="heading-h2 mt-4 font-bold text-ink">
                            {{ $paket->nama_paket }}
                        </h1>

                        @if ($paket->gambar)
                            <div class="mt-6 aspect-[16/9] overflow-hidden rounded-card border border-border bg-surface-2">
                                <img
                                    src="{{ Storage::url($paket->gambar) }}"
                                    alt="{{ $paket->nama_paket }}"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                        @endif

                        {{-- Daftar Fasilitas Lengkap --}}
                        <div class="mt-7">
                            <h2 class="text-base font-semibold text-ink">{{ __('site.paket.fasilitas_title') }}</h2>
                            <ul class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                @foreach ($semuaFasilitas as $fasilitas)
                                    <li class="flex items-start gap-2.5 rounded-mini border border-border bg-surface-2 px-3.5 py-2.5 text-sm text-ink">
                                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                                            <x-icons.check class="h-3 w-3" />
                                        </span>
                                        <span>{{ $fasilitas }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Panel Harga, Rincian Tipe Kamar & Tombol Aksi --}}
                    <div class="lg:col-span-5">
                        <div class="rounded-card border border-border bg-surface-2 p-6">
                            <p class="text-xs font-medium text-muted">{{ __('site.mini_ui.per_jamaah') }}</p>
                            <p class="mt-1 text-3xl font-bold text-ink tabular-nums">
                                {{ rupiah($paket->harga_paket) }}
                            </p>

                            <div class="mt-6">
                                <h2 class="text-xs font-semibold text-muted">{{ __('site.paket.pilihan_kamar_title') }}</h2>
                                <div class="mt-2.5 space-y-2">
                                    @foreach ($rincianKamar as $kamar)
                                        <div class="flex items-center justify-between rounded-mini border border-border bg-surface px-3.5 py-2.5 text-xs">
                                            <div>
                                                <span class="font-semibold text-ink">{{ $kamar['tipe'] }}</span>
                                                <span class="ml-1 text-muted tabular-nums">(+{{ rupiah($kamar['tambahan']) }})</span>
                                            </div>
                                            <span class="font-bold text-ink tabular-nums">{{ rupiah($kamar['total']) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-6 flex flex-col gap-2.5">
                                <x-button size="lg" :href="$ctaDaftarUtama" class="w-full">
                                    <span>{{ __('site.paket.daftar_paket') }}</span>
                                    <x-icons.arrow-right class="h-4 w-4" />
                                </x-button>

                                @if (wa_is_configured())
                                    <x-button
                                        variant="secondary"
                                        size="lg"
                                        :href="wa_link($pesanWa)"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="w-full"
                                    >
                                        <x-icons.message-circle class="h-4 w-4" />
                                        <span>{{ __('site.paket.tanya_wa') }}</span>
                                    </x-button>
                                @else
                                    <x-button
                                        variant="ghost"
                                        size="lg"
                                        :href="url('/#faq')"
                                        class="w-full"
                                    >
                                        <x-icons.message-circle class="h-4 w-4" />
                                        <span>{{ __('site.paket.tanya_wa') }}</span>
                                    </x-button>
                                    <p class="text-center text-xs text-muted">
                                        {{ __('site.mini_ui.wa_belum_aktif') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </section>

    {{-- Jadwal Keberangkatan Terkait (Hanya yang Akan Datang) --}}
    <section id="jadwal-paket" class="py-12 sm:py-16">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-ink">{{ __('site.paket.jadwal_terkait_title') }}</h2>

            @if ($jadwalTerkait->isEmpty())
                <x-card class="mt-6 py-10 text-center">
                    <p class="text-sm font-medium text-muted">{{ __('site.jadwal.empty') }}</p>
                </x-card>
            @else
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($jadwalTerkait as $jadwal)
                        @php
                            $penuh = $jadwal->kuota_tersedia <= 0;
                            $terisi = max(0, $jadwal->kuota_total - $jadwal->kuota_tersedia);
                            $persenTerisi = $jadwal->kuota_total > 0
                                ? min(100, (int) round(($terisi / $jadwal->kuota_total) * 100))
                                : 100;
                            $daftarHref = Route::has('jamaah.daftar.create')
                                ? route('jamaah.daftar.create', $jadwal)
                                : route('register');
                        @endphp
                        <x-card padding="p-6" class="flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-pill bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 tabular-nums">
                                        {{ $jadwal->kode_kloter }}
                                    </span>
                                    @if ($penuh)
                                        <x-badge-status status="Penuh">{{ __('site.jadwal.penuh') }}</x-badge-status>
                                    @else
                                        <span class="text-xs font-semibold text-ink tabular-nums">
                                            {{ $jadwal->tgl_berangkat->translatedFormat('d F Y') }}
                                        </span>
                                    @endif
                                </div>

                                @if ($penuh)
                                    <p class="mt-2 text-xs text-muted tabular-nums">
                                        {{ $jadwal->tgl_berangkat->translatedFormat('d F Y') }}
                                    </p>
                                @endif

                                <dl class="mt-4 space-y-2 rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.maskapai_label') }}</dt>
                                        <dd class="font-medium text-ink">{{ $jadwal->maskapai?->nama_maskapai }} ({{ $jadwal->maskapai?->kode_iata }})</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.hotel_makkah_label') }}</dt>
                                        <dd class="truncate font-medium text-ink">{{ $jadwal->hotelMakkah?->nama_hotel }}</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.hotel_madinah_label') }}</dt>
                                        <dd class="truncate font-medium text-ink">{{ $jadwal->hotelMadinah?->nama_hotel }}</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-muted">{{ __('site.mini_ui.muthawwif_label') }}</dt>
                                        <dd class="truncate font-medium text-ink">{{ $jadwal->muthawwif?->nama_muthawwif }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="mt-5">
                                <p class="text-xs font-medium text-muted tabular-nums">
                                    {{ __('site.jadwal.kuota_bar', ['tersedia' => $jadwal->kuota_tersedia, 'total' => $jadwal->kuota_total]) }}
                                </p>
                                <div class="mt-2 h-2 w-full overflow-hidden rounded-pill bg-surface-2">
                                    <div
                                        class="h-full rounded-pill {{ $penuh ? 'bg-status-bad' : 'bg-brand-500' }}"
                                        style="width: {{ max(10, $persenTerisi) }}%"
                                    ></div>
                                </div>

                                <div class="mt-4">
                                    @if ($penuh)
                                        <x-button size="sm" disabled class="w-full">
                                            {{ __('site.jadwal.penuh') }}
                                        </x-button>
                                    @else
                                        <x-button size="sm" :href="$daftarHref" class="w-full">
                                            <span>{{ __('site.paket.daftar_paket') }}</span>
                                            <x-icons.arrow-right class="h-4 w-4" />
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
