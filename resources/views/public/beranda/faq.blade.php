<section id="faq" class="py-16 sm:py-24">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :label="__('site.faq.label')"
            :before="__('site.faq.title_before')"
            :accent="__('site.faq.title_accent')"
        >
            <x-slot:icon>
                <x-icons.message-circle class="h-4 w-4 sm:h-5 sm:w-5" />
            </x-slot:icon>
        </x-section-heading>

        {{-- Accordion 2 Kolom Aksesibel (DESIGN.md bagian 3.10) --}}
        <div
            x-data="{ openIndex: 0 }"
            class="mx-auto mt-12 grid max-w-5xl grid-cols-1 items-start gap-4 md:grid-cols-2"
        >
            @foreach ($faqItems as $index => $faq)
                <div class="rounded-mini border border-border bg-surface shadow-card">
                    <h3>
                        <button
                            type="button"
                            id="faq-tombol-{{ $index }}"
                            @click="openIndex = (openIndex === {{ $index }} ? null : {{ $index }})"
                            :aria-expanded="(openIndex === {{ $index }}).toString()"
                            aria-controls="faq-jawaban-{{ $index }}"
                            class="flex min-h-[56px] w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-ink transition hover:text-brand-600"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <span
                                class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-pill bg-surface-2 text-ink transition-transform duration-200 ease-smooth"
                                :class="openIndex === {{ $index }} ? 'rotate-45 bg-brand-50 text-brand-600' : ''"
                                aria-hidden="true"
                            >
                                <x-icons.plus class="h-4 w-4" />
                            </span>
                        </button>
                    </h3>

                    <div
                        id="faq-jawaban-{{ $index }}"
                        role="region"
                        aria-labelledby="faq-tombol-{{ $index }}"
                        x-show="openIndex === {{ $index }}"
                        x-cloak
                        x-transition:enter="transition ease-smooth duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        class="border-t border-border px-5 py-4 text-sm leading-relaxed text-muted"
                    >
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
