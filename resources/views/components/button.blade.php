@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-pill font-semibold transition duration-200 ease-smooth select-none disabled:opacity-50 disabled:pointer-events-none';

    $sizeClasses = match ($size) {
        'sm' => 'min-h-[44px] px-4 text-sm',
        'lg' => 'min-h-12 px-7 text-base',
        default => 'min-h-12 px-6 text-sm',
    };

    $variantClasses = match ($variant) {
        'blue' => 'bg-brand-600 text-surface hover:opacity-95 active:translate-y-px shadow-sm',
        'secondary' => 'border border-ink bg-surface text-ink hover:bg-ink hover:text-surface active:translate-y-px',
        'ghost' => 'border border-border bg-surface text-ink hover:bg-surface-2 active:translate-y-px',
        default => 'bg-ink text-surface hover:bg-ink/90 active:translate-y-px shadow-sm',
    };

    $classes = trim("{$baseClasses} {$sizeClasses} {$variantClasses}");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
