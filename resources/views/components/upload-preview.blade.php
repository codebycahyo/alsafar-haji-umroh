@props([
    'name',
    'label',
    'accept' => '.pdf,.jpg,.jpeg,.png',
    'help' => null,
    'id' => null,
    'required' => false,
])

@php
    $inputId = $id ?? 'upload-' . str_replace(['[', ']', '.'], '-', $name);
    $errorMsg = $errors->first($name);
    $errorId = $errorMsg ? "{$inputId}-error" : null;
    $helpId = $help ? "{$inputId}-help" : null;
    $describedBy = trim(implode(' ', array_filter([$helpId, $errorId])));
@endphp

<div
    x-data="{
        fileName: '',
        fileSize: '',
        previewUrl: null,
        onSelect(event) {
            const file = event.target.files[0];
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = null;
            }
            if (!file) {
                this.fileName = '';
                this.fileSize = '';
                return;
            }
            this.fileName = file.name;
            this.fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            if (file.type && file.type.startsWith('image/')) {
                this.previewUrl = URL.createObjectURL(file);
            }
        }
    }"
>
    <label for="{{ $inputId }}" class="block text-sm font-semibold text-ink">
        {{ $label }}
    </label>

    <div class="mt-1.5 rounded-input border border-dashed p-3.5 transition {{ $errorMsg ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface-2 hover:bg-surface' }}">
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="file"
            accept="{{ $accept }}"
            @change="onSelect($event)"
            @if ($required) required @endif
            @if ($errorMsg) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            class="block w-full text-xs text-muted file:mr-3 file:min-h-[38px] file:cursor-pointer file:rounded-pill file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-semibold file:text-surface hover:file:bg-ink/90"
        >

        <div x-show="fileName !== ''" x-cloak class="mt-3 flex items-center gap-3 rounded-micro border border-border bg-surface p-2.5">
            <template x-if="previewUrl">
                <img :src="previewUrl" alt="" class="h-12 w-12 rounded-micro border border-border object-cover">
            </template>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-ink" x-text="fileName"></p>
                <p class="text-[11px] text-muted tabular-nums" x-text="fileSize"></p>
            </div>
        </div>
    </div>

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
