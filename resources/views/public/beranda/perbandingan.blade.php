@php
    $barisPerbandingan = __('site.perbandingan.rows');
    $brandName = config('brand.name');
@endphp

<section id="perbandingan" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading
                    align="left"
                    :label="__('site.perbandingan.label')"
                    :before="__('site.perbandingan.title_before')"
                    :accent="__('site.perbandingan.title_accent')"
                >
                    <x-slot:icon>
                        <x-icons.shield-check class="h-4 w-4 sm:h-5 sm:w-5" />
                    </x-slot:icon>
                </x-section-heading>

                <div class="mt-7">
                    <x-button href="{{ route('register') }}">
                        <span>{{ __('site.global.nav.cta') }}</span>
                        <x-icons.arrow-right class="h-4 w-4" />
                    </x-button>
                </div>
            </div>

            {{-- Tabel Perbandingan dengan Kolom Biru Menonjol (DESIGN.md bagian 3.9) --}}
            <div class="lg:col-span-7">
                <x-card padding="p-4 sm:p-6">
                    {{-- Tampilan Mobile (< 640px): Kartu bertumpuk agar kedua kolom terbaca utuh tanpa terpotong --}}
                    <div class="space-y-3 sm:hidden">
                        @foreach ($barisPerbandingan as $baris)
                            <div class="rounded-mini border border-border bg-surface-2 p-3.5">
                                <p class="text-xs font-semibold text-ink">{{ $baris['fitur'] }}</p>
                                <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                                    <div class="rounded-micro border border-border bg-surface px-2.5 py-2">
                                        <p class="text-[10px] font-medium text-muted">{{ __('site.perbandingan.col_manual') }}</p>
                                        <p class="mt-0.5 font-medium text-muted">{{ $baris['manual'] }}</p>
                                    </div>
                                    <div class="rounded-micro bg-brand-600 px-2.5 py-2 text-surface">
                                        <p class="text-[10px] font-medium text-surface/85">{{ $brandName }}</p>
                                        <p class="mt-0.5 inline-flex items-center gap-1 font-semibold">
                                            <span class="inline-flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded-pill bg-surface text-brand-600">
                                                <x-icons.check class="h-2.5 w-2.5" />
                                            </span>
                                            <span>{{ $baris['sistem'] }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tampilan Tablet & Desktop (>= 640px): Tabel 3 kolom dengan sorotan biru --}}
                    <div class="hidden sm:block">
                        <table class="w-full border-separate border-spacing-0 text-left text-sm">
                            <thead>
                                <tr>
                                    <th scope="col" class="pb-4 pr-3 text-xs font-semibold text-muted">
                                        {{ __('site.perbandingan.col_fitur') }}
                                    </th>
                                    <th scope="col" class="px-3 pb-4 text-center text-xs font-semibold text-muted">
                                        {{ __('site.perbandingan.col_manual') }}
                                    </th>
                                    <th scope="col" class="rounded-t-mini bg-brand-600 px-4 py-3.5 text-center text-xs font-bold text-surface">
                                        {{ $brandName }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barisPerbandingan as $baris)
                                    <tr>
                                        <td class="border-t border-border py-3.5 pr-3 font-medium text-ink">
                                            {{ $baris['fitur'] }}
                                        </td>
                                        <td class="border-t border-border px-3 py-3.5 text-center text-xs text-muted">
                                            {{ $baris['manual'] }}
                                        </td>
                                        <td class="{{ $loop->last ? 'rounded-b-mini' : '' }} border-t border-surface/15 bg-brand-600 px-4 py-3.5 text-center text-xs font-semibold text-surface">
                                            <span class="inline-flex items-center justify-center gap-1.5">
                                                <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-pill bg-surface text-brand-600">
                                                    <x-icons.check class="h-2.5 w-2.5" />
                                                </span>
                                                <span>{{ $baris['sistem'] }}</span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</section>
