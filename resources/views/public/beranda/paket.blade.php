<section id="paket" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.paket.label')"
            :before="__('site.paket.title_before')"
            :accent="__('site.paket.title_accent')"
            :subtitle="__('site.paket.subtitle')"
        >
            <x-slot:icon>
                <x-icons.kaaba class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        @if ($paketPilihan->isEmpty())
            <x-card class="mt-12 text-center">
                <p class="text-sm text-muted">{{ __('site.paket.empty') }}</p>
            </x-card>
        @else
            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($paketPilihan as $paket)
                    @php
                        $fasilitasTiga = array_slice($paket->daftarFasilitas(), 0, 3);
                        $detailHref = Route::has('paket.show') ? route('paket.show', $paket) : '#simulasi';
                    @endphp
                    <x-card padding="p-5 sm:p-6" class="flex flex-col justify-between transition duration-200 ease-smooth hover:-translate-y-0.5">
                        <div>
                            @if ($paket->gambar)
                                <div class="mb-4 aspect-[16/10] overflow-hidden rounded-mini border border-border bg-surface-2">
                                    <img
                                        src="{{ Storage::url($paket->gambar) }}"
                                        alt="{{ $paket->nama_paket }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                            @else
                                <div class="mb-4 flex h-24 items-center justify-between rounded-mini border border-border bg-gradient-to-br from-brand-50 via-surface to-hero-lavender/50 px-4">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-micro bg-surface text-brand-600 shadow-sm">
                                        <x-icons.kaaba class="h-5 w-5" />
                                    </span>
                                    <span class="rounded-pill border border-border bg-surface px-3 py-1 text-xs font-semibold text-ink tabular-nums">
                                        {{ __('site.paket.durasi', ['hari' => $paket->durasi_hari]) }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between gap-2">
                                <x-badge-status :status="$paket->jenis_paket" />
                                @if ($paket->gambar)
                                    <span class="text-xs font-medium text-muted tabular-nums">
                                        {{ __('site.paket.durasi', ['hari' => $paket->durasi_hari]) }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-lg font-semibold leading-snug text-ink">
                                {{ $paket->nama_paket }}
                            </h3>

                            <ul class="mt-4 space-y-2 text-xs text-muted">
                                @foreach ($fasilitasTiga as $fasilitas)
                                    <li class="flex items-start gap-2">
                                        <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                                            <x-icons.check class="h-2.5 w-2.5" />
                                        </span>
                                        <span>{{ $fasilitas }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-6 border-t border-border pt-4">
                            <p class="text-xs text-muted">{{ __('site.mini_ui.per_jamaah') }}</p>
                            <p class="mt-0.5 text-xl font-bold text-ink tabular-nums">{{ rupiah($paket->harga_paket) }}</p>

                            <x-button variant="ghost" size="sm" :href="$detailHref" class="mt-4 w-full">
                                <span>{{ __('site.paket.lihat_detail') }}</span>
                                <x-icons.arrow-right class="h-4 w-4" />
                            </x-button>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <div class="mt-8 text-center">
                <a
                    href="{{ Route::has('paket.index') ? route('paket.index') : '#jadwal' }}"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-pill px-4 text-sm font-semibold text-brand-600 transition hover:underline"
                >
                    <span>{{ __('site.paket.lihat_semua') }}</span>
                    <x-icons.arrow-right class="h-4 w-4" />
                </a>
            </div>
        @endif
    </div>
</section>
