@php
    $brandName = config('brand.name');
    $brandEmail = trim((string) config('brand.email'));
    $sections = __('site.privasi.sections');
@endphp

<x-public-layout
    :title="__('site.privasi.page_title', ['brand' => $brandName])"
    :description="__('site.privasi.subtitle', ['brand' => $brandName])"
>
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-12 sm:pt-36 sm:pb-16">
        <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-pill border border-border bg-surface px-3.5 py-1 text-xs font-medium text-muted shadow-sm">
                    {{ __('site.privasi.label') }}
                </span>

                <h1 class="heading-h1 mt-4 font-bold text-ink">
                    {{ __('site.privasi.title') }}
                </h1>

                <p class="mx-auto mt-4 max-w-[58ch] text-base text-muted sm:text-lg">
                    {{ __('site.privasi.subtitle', ['brand' => $brandName]) }}
                </p>
            </div>
        </div>
    </section>

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-card padding="p-6 sm:p-9" class="space-y-8">
                @foreach ($sections as $item)
                    <div>
                        <h2 class="text-lg font-semibold text-ink">{{ $item['title'] }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item['body'] }}</p>
                    </div>
                @endforeach

                <div class="rounded-mini border border-border bg-surface-2 p-4 text-xs text-muted space-y-2">
                    <p class="font-medium text-ink">
                        @if ($brandEmail !== '')
                            {{ __('site.privasi.kontak_email_label', ['email' => $brandEmail]) }}
                        @else
                            {{ __('site.privasi.kontak_email_todo') }}
                        @endif
                    </p>
                    <p>{{ __('site.privasi.catatan_tinjauan') }}</p>
                    <p>{{ __('site.global.disclaimer') }}</p>
                </div>
            </x-card>
        </div>
    </section>
</x-public-layout>
