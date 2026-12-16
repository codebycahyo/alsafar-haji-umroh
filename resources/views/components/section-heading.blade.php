@props([
    'label' => null,
    'before' => '',
    'accent' => '',
    'after' => '',
    'subtitle' => null,
    'as' => 'h2',
    'align' => 'center',
])

@php
    $isCenter = $align === 'center';
    $headingSize = $as === 'h1' ? 'heading-h1 font-bold' : 'heading-h2 font-semibold';
    $badgeSize = $as === 'h1'
        ? 'mx-1 inline-flex h-10 w-10 sm:h-12 sm:w-12 -translate-y-1 items-center justify-center rounded-[12px] bg-brand-500 text-surface shadow-sm align-middle'
        : 'mx-1 inline-flex h-8 w-8 sm:h-9 sm:w-9 -translate-y-0.5 items-center justify-center rounded-[12px] bg-brand-500 text-surface shadow-sm align-middle';
@endphp

<div {{ $attributes->merge(['class' => $isCenter ? 'mx-auto max-w-3xl text-center' : 'max-w-2xl text-left']) }}>
    @if ($label)
        <div class="mb-4">
            <span class="inline-flex items-center gap-1.5 rounded-pill border border-border bg-surface px-3.5 py-1 text-xs font-medium text-muted shadow-sm">
                {{ $label }}
            </span>
        </div>
    @endif

    <{{ $as }} class="{{ $headingSize }} text-ink">
        {{ $before }}
        @if (isset($icon))
            <span class="{{ $badgeSize }}" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span class="text-brand-600">{{ $accent }}</span>
        @if ($after !== '')
            {{ $after }}
        @endif
    </{{ $as }}>

    @if ($subtitle)
        <p class="{{ $isCenter ? 'mx-auto' : '' }} mt-4 max-w-[58ch] text-base text-muted sm:text-lg">
            {{ $subtitle }}
        </p>
    @endif
</div>
