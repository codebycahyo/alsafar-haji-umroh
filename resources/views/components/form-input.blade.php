@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'help' => null,
    'required' => false,
    'attrs' => [],
])

@php
    $inputId = $id ?? 'field-' . str_replace(['[', ']', '.'], '-', $name);
    $errorMsg = $errors->first($name);
    $errorId = $errorMsg ? "{$inputId}-error" : null;
    $helpId = $help ? "{$inputId}-help" : null;
    $describedBy = trim(implode(' ', array_filter([$helpId, $errorId])));
    $resolvedValue = old($name, $value);
@endphp

<div>
    <label for="{{ $inputId }}" class="block text-sm font-semibold text-ink">
        {{ $label }}
    </label>

    @if ($slot->isNotEmpty())
        <div class="mt-1.5">
            {{ $slot }}
        </div>
    @else
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if (! in_array($type, ['password', 'file'], true) && $resolvedValue !== null)
                value="{{ $resolvedValue }}"
            @endif
            @if ($required) required @endif
            @if ($errorMsg) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            @foreach ($attrs as $attrKey => $attrVal) {{ $attrKey }}="{{ $attrVal }}" @endforeach
            {{ $attributes->merge([
                'class' => 'mt-1.5 h-12 w-full rounded-input border px-3.5 text-sm text-ink placeholder:text-muted transition focus:border-brand-500 focus:ring-brand-500 ' . ($errorMsg ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface'),
            ]) }}
        >
    @endif

    @if ($help)
        <p id="{{ $helpId }}" class="mt-1.5 text-xs text-muted">{{ $help }}</p>
    @endif

    @if ($errorMsg)
        <p id="{{ $errorId }}" role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-status-bad">
            <x-icons.alert-circle class="h-4 w-4 shrink-0" />
            <span>{{ $errorMsg }}</span>
        </p>
    @endif
</div>
