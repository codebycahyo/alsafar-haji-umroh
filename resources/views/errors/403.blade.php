@php
    $brandName = config('brand.name');
@endphp

<x-public-layout :title="__('site.errors.title_403') . ' | ' . $brandName">
    <section class="hero-gradient islamic-pattern -mt-20 pt-32 pb-20 sm:pt-40 sm:pb-28">
        <div class="mx-auto max-w-xl px-4 text-center sm:px-6">
            <x-card padding="p-8 sm:p-10">
                <span class="inline-flex items-center rounded-pill bg-status-bad-bg px-3.5 py-1 text-xs font-semibold text-status-bad">
                    {{ __('site.errors.label_403') }}
                </span>

                <h1 class="heading-h2 mt-4 font-bold text-ink">
                    {{ __('site.messages.forbidden') }}
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-muted">
                    {{ __('site.errors.desc_403') }}
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <x-button :href="url('/')">
                        {{ __('site.errors.back_home') }}
                    </x-button>

                    @if (Route::has('paket.index'))
                        <x-button variant="ghost" :href="route('paket.index')">
                            {{ __('site.errors.browse_paket') }}
                        </x-button>
                    @endif
                </div>
            </x-card>
        </div>
    </section>
</x-public-layout>
