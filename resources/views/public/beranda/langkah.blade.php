@php
    $langkahItems = __('site.langkah.items');
@endphp

<section id="langkah" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.langkah.label')"
            :before="__('site.langkah.title_before')"
            :accent="__('site.langkah.title_accent')"
        >
            <x-slot:icon>
                <x-icons.shield-check class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        {{-- 4 Kartu Horizontal Bernomor Pudar 01-04 (DESIGN.md bagian 3.6) --}}
        <div class="mx-auto mt-12 grid max-w-5xl grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ($langkahItems as $nomor => $item)
                <x-card variant="subtle" padding="p-6" class="relative overflow-hidden">
                    <span
                        aria-hidden="true"
                        class="pointer-events-none select-none absolute right-5 top-3 text-6xl font-bold leading-none text-ink/[0.08] tabular-nums"
                    >
                        {{ str_pad((string) $nomor, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <div class="flex h-full flex-col justify-between gap-6">
                        <div class="pr-14">
                            <span class="inline-flex items-center rounded-pill bg-brand-500 px-3 py-1 text-xs font-semibold text-surface">
                                {{ __('site.langkah.badge_prefix', ['no' => $nomor]) }}
                            </span>
                            <h3 class="mt-3 text-lg font-semibold text-ink">{{ $item['title'] }}</h3>
                            <p class="mt-1.5 text-sm text-muted">{{ $item['description'] }}</p>
                        </div>

                        {{-- Mini-ilustrasi UI per langkah --}}
                        <div class="rounded-mini border border-border bg-surface p-3.5 shadow-sm">
                            @if ($nomor === 1)
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-pill bg-brand-50 text-brand-600">
                                            <x-icons.users class="h-4 w-4" />
                                        </span>
                                        <div>
                                            <p class="text-xs font-semibold text-ink">{{ __('site.mini_ui.langkah_1_badge') }}</p>
                                            <p class="text-[11px] text-muted tabular-nums">{{ __('site.mini_ui.langkah_1_id') }}</p>
                                        </div>
                                    </div>
                                    <x-badge-status status="Valid" />
                                </div>
                            @elseif ($nomor === 2)
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <div>
                                        <p class="font-semibold text-ink">{{ $paketUnggulan?->nama_paket }}</p>
                                        <p class="text-[11px] text-muted">Quad · Triple · Double</p>
                                    </div>
                                    <span class="rounded-pill bg-brand-50 px-2.5 py-1 font-bold text-brand-600 tabular-nums">
                                        {{ rupiah($paketUnggulan?->harga_paket) }}
                                    </span>
                                </div>
                            @elseif ($nomor === 3)
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                            <x-icons.file-check class="h-4 w-4" />
                                        </span>
                                        <span class="text-xs font-medium text-muted">{{ __('site.mini_ui.langkah_3_label') }}</span>
                                    </div>
                                    <x-badge-status status="Menunggu Cek" />
                                </div>
                            @else
                                <div class="flex items-center justify-between gap-1.5 text-[11px] font-semibold">
                                    <span class="rounded-pill bg-status-ok-bg px-2.5 py-1 text-status-ok">{{ __('site.mini_ui.status.valid') }}</span>
                                    <span class="text-muted">→</span>
                                    <span class="rounded-pill bg-status-ok-bg px-2.5 py-1 text-status-ok">{{ __('site.mini_ui.status.lunas') }}</span>
                                    <span class="text-muted">→</span>
                                    <span class="rounded-pill bg-brand-50 px-2.5 py-1 text-brand-600">{{ __('site.jamaah.perlengkapan.koper') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>
    </div>
</section>
