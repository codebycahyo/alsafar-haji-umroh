@php
    /**
     * View formulir CRUD generik Admin (Tambah & Ubah).
     * Variabel yang diterima:
     * - string $title
     * - string $backUrl
     * - string $actionUrl
     * - string $method ('POST' atau 'PUT')
     * - bool $hasUpload
     * - array<int, array{name: string, label: string, type?: string, value?: mixed, options?: array<string, string>, required?: bool, help?: ?string, accept?: ?string, current_image?: ?string, current_file_url?: ?string, span?: int, attrs?: array<string, string>}> $fields
     */
    $method = strtoupper($method ?? 'POST');
    $hasUpload = $hasUpload ?? false;
@endphp

<x-admin-layout :title="$title">
    <div class="mx-auto max-w-3xl">
        <a
            href="{{ $backUrl }}"
            class="inline-flex min-h-[40px] items-center gap-2 text-xs font-semibold text-muted transition hover:text-ink"
        >
            <span aria-hidden="true">←</span>
            <span>{{ __('site.admin.crud.kembali') }}</span>
        </a>

        <x-card class="mt-3">
            @if ($errors->any())
                <div role="alert" class="mb-6 flex items-start gap-2.5 rounded-mini border border-status-bad/30 bg-status-bad-bg px-4 py-3 text-xs font-semibold text-status-bad">
                    <x-icons.alert-circle class="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form
                method="POST"
                action="{{ $actionUrl }}"
                @if ($hasUpload) enctype="multipart/form-data" @endif
                class="space-y-5"
            >
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    @foreach ($fields as $field)
                        @php
                            $type = $field['type'] ?? 'text';
                            $spanFull = ($field['span'] ?? 1) === 2 || in_array($type, ['textarea', 'file'], true);
                            $val = old($field['name'], $field['value'] ?? null);
                        @endphp

                        <div class="{{ $spanFull ? 'sm:col-span-2' : '' }}">
                            @if ($type === 'select')
                                <x-form-input
                                    :name="$field['name']"
                                    :label="$field['label']"
                                    :help="$field['help'] ?? null"
                                    :required="$field['required'] ?? false"
                                >
                                    <select
                                        id="field-{{ str_replace(['[', ']', '.'], '-', $field['name']) }}"
                                        name="{{ $field['name'] }}"
                                        @if (! empty($field['required'])) required @endif
                                        class="h-12 w-full rounded-input border px-3.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500 {{ $errors->has($field['name']) ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface' }}"
                                    >
                                        <option value="">{{ __('site.admin.crud.pilih') }}</option>
                                        @foreach ($field['options'] ?? [] as $optVal => $optLabel)
                                            <option value="{{ $optVal }}" @selected((string) $val === (string) $optVal)>
                                                {{ $optLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </x-form-input>
                            @elseif ($type === 'textarea')
                                <x-form-input
                                    :name="$field['name']"
                                    :label="$field['label']"
                                    :help="$field['help'] ?? null"
                                    :required="$field['required'] ?? false"
                                >
                                    <textarea
                                        id="field-{{ str_replace(['[', ']', '.'], '-', $field['name']) }}"
                                        name="{{ $field['name'] }}"
                                        rows="3"
                                        @if (! empty($field['required'])) required @endif
                                        class="w-full rounded-input border px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500 {{ $errors->has($field['name']) ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface' }}"
                                    >{{ $val }}</textarea>
                                </x-form-input>
                            @elseif ($type === 'checkbox')
                                <div class="flex min-h-12 items-center pt-2">
                                    <input type="hidden" name="{{ $field['name'] }}" value="0">
                                    <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-ink">
                                        <input
                                            type="checkbox"
                                            name="{{ $field['name'] }}"
                                            value="1"
                                            @checked((bool) $val)
                                            class="h-4 w-4 rounded border-border text-brand-600 focus:ring-brand-500"
                                        >
                                        <span>{{ $field['label'] }}</span>
                                    </label>
                                </div>
                            @elseif ($type === 'file')
                                @if (! empty($field['current_image']))
                                    <div class="mb-3 flex items-center gap-3 rounded-mini border border-border bg-surface-2 p-3">
                                        <img src="{{ $field['current_image'] }}" alt="" class="h-14 w-14 rounded-micro border border-border object-cover">
                                        <span class="text-xs font-medium text-muted">{{ __('site.admin.crud.gambar_saat_ini') }}</span>
                                    </div>
                                @elseif (! empty($field['current_file_url']))
                                    <div class="mb-3">
                                        <a
                                            href="{{ $field['current_file_url'] }}"
                                            target="_blank"
                                            class="inline-flex min-h-[38px] items-center gap-1.5 rounded-pill border border-border bg-surface-2 px-3.5 text-xs font-semibold text-brand-600 hover:bg-brand-50"
                                        >
                                            <x-icons.eye class="h-3.5 w-3.5" />
                                            <span>{{ __('site.admin.crud.lihat_berkas') }}</span>
                                        </a>
                                    </div>
                                @endif

                                <x-upload-preview
                                    :name="$field['name']"
                                    :label="$field['label']"
                                    :accept="$field['accept'] ?? '.jpg,.jpeg,.png,.webp'"
                                    :help="$field['help'] ?? null"
                                    :required="$field['required'] ?? false"
                                />
                            @else
                                <x-form-input
                                    :name="$field['name']"
                                    :type="$type"
                                    :value="$val"
                                    :label="$field['label']"
                                    :help="$field['help'] ?? null"
                                    :required="$field['required'] ?? false"
                                    :attrs="$field['attrs'] ?? []"
                                />
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-end gap-2.5 border-t border-border pt-5">
                    <x-button variant="ghost" :href="$backUrl">
                        {{ __('site.admin.actions.batal') }}
                    </x-button>
                    <x-button type="submit" variant="blue">
                        {{ __('site.admin.actions.simpan') }}
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-admin-layout>
