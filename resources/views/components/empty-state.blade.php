@props([
    'message',
    'actionLabel' => null,
    'actionHref' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-mini border border-border bg-surface-2 px-6 py-10 text-center']) }}>
    @if (isset($icon))
        <span class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-pill bg-surface text-muted shadow-sm">
            {{ $icon }}
        </span>
    @endif

    <p class="mx-auto mt-3 max-w-md text-sm font-medium text-muted">
        {{ $message }}
    </p>

    @if ($actionLabel && $actionHref)
        <div class="mt-4">
            <x-button variant="ghost" size="sm" :href="$actionHref">
                {{ $actionLabel }}
            </x-button>
        </div>
    @endif
</div>
