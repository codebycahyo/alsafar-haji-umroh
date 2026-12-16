@props([
    'variant' => 'default',
    'padding' => 'p-6 sm:p-7',
])

@php
    $variantClasses = match ($variant) {
        'subtle' => 'bg-surface-2 border border-border text-ink shadow-card',
        'blue' => 'bg-brand-600 text-surface shadow-card',
        'gradient' => 'bento-cta-gradient border border-border text-ink shadow-card',
        default => 'bg-surface border border-border text-ink shadow-card',
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-card {$variantClasses} {$padding}"]) }}>
    {{ $slot }}
</div>
