@php
    $waPesan = __('site.global.wa_general', ['brand' => config('brand.name')]);
@endphp

<section id="kontak" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <x-section-heading
                :label="__('site.kontak.label')"
                :before="__('site.kontak.title_before')"
                :accent="__('site.kontak.title_accent')"
                :subtitle="__('site.kontak.subtitle')"
            >
                <x-slot:icon>
                    <x-icons.kaaba class="h-4 w-4 sm:h-5 sm:w-5" />
                </x-slot:icon>
            </x-section-heading>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <x-button size="lg" href="{{ route('register') }}">
                    <span>{{ __('site.kontak.cta_primary') }}</span>
                    <x-icons.arrow-right class="h-4 w-4" />
                </x-button>

                @if (wa_is_configured())
                    <x-button
                        variant="secondary"
                        size="lg"
                        :href="wa_link($waPesan)"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <x-icons.message-circle class="h-4 w-4" />
                        <span>{{ __('site.kontak.cta_secondary') }}</span>
                    </x-button>
                @else
                    <x-button variant="ghost" size="lg" href="#faq">
                        <x-icons.message-circle class="h-4 w-4" />
                        <span>{{ __('site.kontak.cta_secondary') }}</span>
                    </x-button>
                @endif
            </div>

            @if (! wa_is_configured())
                <p class="mt-3 text-xs text-muted">
                    {{ __('site.mini_ui.wa_belum_aktif') }}
                </p>
            @endif
        </div>
    </div>
</section>
