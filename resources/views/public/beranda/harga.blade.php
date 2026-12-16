@if ($paketUnggulan)
    @php
        $fasilitasEmpat = array_slice($paketUnggulan->daftarFasilitas(), 0, 4);
        $detailUnggulanHref = Route::has('paket.show') ? route('paket.show', $paketUnggulan) : '#jadwal';
    @endphp

    <section id="harga" class="py-16 sm:py-24">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            {{-- Banner Biru Solid Harga Transparan (DESIGN.md bagian 3.8) --}}
            <x-card variant="blue" padding="p-6 sm:p-10 lg:p-12">
                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-6">
                        <span class="inline-flex items-center rounded-pill border border-surface/25 bg-surface/15 px-3.5 py-1 text-xs font-semibold text-surface">
                            {{ __('site.harga.label') }}
                        </span>

                        <h2 class="heading-h2 mt-5 font-semibold text-surface">
                            {{ __('site.harga.title_before') }}
                            <span class="mx-1 inline-flex h-8 w-8 sm:h-9 sm:w-9 -translate-y-0.5 items-center justify-center rounded-[12px] bg-surface/20 text-surface align-middle" aria-hidden="true">
                                <x-icons.receipt class="h-4 w-4 sm:h-5 sm:w-5" />
                            </span>
                            <span>{{ __('site.harga.title_accent') }}</span>
                        </h2>

                        <p class="mt-4 max-w-md text-base leading-relaxed text-surface/90">
                            {{ __('site.harga.description') }}
                        </p>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="rounded-card bg-surface p-6 text-ink shadow-float sm:p-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <x-badge-status :status="$paketUnggulan->jenis_paket" />
                                <span class="rounded-pill bg-surface-2 px-3 py-1 text-xs font-semibold text-ink tabular-nums">
                                    {{ __('site.paket.durasi', ['hari' => $paketUnggulan->durasi_hari]) }}
                                </span>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-ink">
                                {{ $paketUnggulan->nama_paket }}
                            </h3>

                            <ul class="mt-5 space-y-2.5 border-t border-border pt-5 text-sm text-muted">
                                @foreach ($fasilitasEmpat as $fasilitas)
                                    <li class="flex items-center gap-2.5">
                                        <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                                            <x-icons.check class="h-3 w-3" />
                                        </span>
                                        <span>{{ $fasilitas }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-7 flex flex-col items-start justify-between gap-4 border-t border-border pt-5 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-xs text-muted">{{ __('site.mini_ui.per_jamaah') }}</p>
                                    <p class="text-2xl font-bold text-ink tabular-nums sm:text-3xl">
                                        {{ rupiah($paketUnggulan->harga_paket) }}
                                    </p>
                                </div>

                                <x-button :href="$detailUnggulanHref">
                                    <span>{{ __('site.harga.cta') }}</span>
                                    <x-icons.arrow-right class="h-4 w-4" />
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </section>
@endif
