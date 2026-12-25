@php
    /**
     * View daftar CRUD generik Admin.
     * Variabel yang diterima:
     * - string $title
     * - ?string $createUrl
     * - ?string $createLabel
     * - string $indexUrl
     * - string $kataKunci
     * - ?string $searchPlaceholder
     * - array<int, array{name: string, value: ?string, options: array<string, string>}> $filters
     * - array<int, string> $columns
     * - \Illuminate\Contracts\Pagination\LengthAwarePaginator $items
     * - array<int, array{cells: array<int, array{text?: string, sub?: ?string, badge?: ?string, image_url?: ?string, mono?: bool}>, show_url?: ?string, edit_url?: ?string, delete_url?: ?string, delete_label?: string, custom_actions?: array<int, array{label: string, url: string, method?: string, tone?: string, confirm?: ?string}>}> $rows
     */
    $filters = $filters ?? [];
    $hasActiveFilter = $kataKunci !== '';
    foreach ($filters as $f) {
        if (($f['value'] ?? '') !== '' && $f['value'] !== null) {
            $hasActiveFilter = true;
        }
    }
@endphp

<x-admin-layout :title="$title">
    <x-card padding="p-5">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <form method="GET" action="{{ $indexUrl }}" class="flex flex-1 flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                <div class="min-w-[220px] flex-1">
                    <label for="cari-crud" class="block text-xs font-semibold text-ink">
                        {{ __('site.admin.crud.cari_label') }}
                    </label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                            <x-icons.search class="h-4 w-4" />
                        </span>
                        <input
                            id="cari-crud"
                            type="search"
                            name="q"
                            value="{{ $kataKunci }}"
                            placeholder="{{ $searchPlaceholder ?? __('site.admin.crud.cari_placeholder') }}"
                            class="h-11 w-full rounded-input border-border bg-surface pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-brand-500 focus:ring-brand-500"
                        >
                    </div>
                </div>

                @foreach ($filters as $filter)
                    <div class="sm:w-48">
                        <label for="filter-{{ $filter['name'] }}" class="block text-xs font-semibold text-ink">
                            {{ $filter['label'] }}
                        </label>
                        <select
                            id="filter-{{ $filter['name'] }}"
                            name="{{ $filter['name'] }}"
                            class="mt-1.5 h-11 w-full rounded-input border-border bg-surface px-3 text-xs font-medium text-ink focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option value="">{{ __('site.admin.crud.semua') }}</option>
                            @foreach ($filter['options'] as $optVal => $optLabel)
                                <option value="{{ $optVal }}" @selected((string) ($filter['value'] ?? '') === (string) $optVal)>
                                    {{ $optLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endforeach

                <div class="flex items-center gap-2">
                    <x-button type="submit" size="sm" variant="blue">
                        {{ __('site.paket.cari_button') }}
                    </x-button>

                    @if ($hasActiveFilter)
                        <x-button size="sm" variant="ghost" :href="$indexUrl">
                            {{ __('site.admin.actions.reset') }}
                        </x-button>
                    @endif
                </div>
            </form>

            @if (! empty($createUrl))
                <div class="shrink-0">
                    <x-button size="sm" :href="$createUrl">
                        <x-icons.plus class="h-4 w-4" />
                        <span>{{ $createLabel ?? __('site.admin.actions.tambah') }}</span>
                    </x-button>
                </div>
            @endif
        </div>
    </x-card>

    <x-card
        class="mt-6"
        x-data="{
            deleteAction: '',
            deleteName: '',
            actionUrl: '',
            actionMethod: 'POST',
            actionMessage: '',
            actionTone: 'default',
            actionPayload: {},
            actionNoteField: '',
            actionNoteLabel: '',
            actionNoteValue: ''
        }"
    >
        @if (empty($rows))
            <x-empty-state
                :message="__('site.admin.crud.empty')"
                :actionLabel="! empty($createUrl) ? ($createLabel ?? __('site.admin.actions.tambah')) : null"
                :actionHref="$createUrl ?? null"
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="sticky top-0 bg-surface">
                        <tr class="border-b border-border text-muted">
                            @foreach ($columns as $col)
                                <th scope="col" class="pb-3 pr-4 font-semibold">{{ $col }}</th>
                            @endforeach
                            <th scope="col" class="pb-3 pl-3 text-right font-semibold">{{ __('site.admin.crud.kolom_aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($rows as $row)
                            <tr class="transition hover:bg-surface-2">
                                @foreach ($row['cells'] as $cell)
                                    <td class="py-3.5 pr-4 align-middle">
                                        @if (! empty($cell['badge']))
                                            <x-badge-status :status="$cell['badge']" />
                                            @if (! empty($cell['sub']))
                                                <span class="mt-1 block text-[11px] text-muted">{{ $cell['sub'] }}</span>
                                            @endif
                                        @else
                                            <div class="flex items-center gap-2.5">
                                                @if (! empty($cell['image_url']))
                                                    <img
                                                        src="{{ $cell['image_url'] }}"
                                                        alt=""
                                                        loading="lazy"
                                                        class="h-9 w-9 shrink-0 rounded-micro border border-border object-cover"
                                                    >
                                                @endif
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-ink {{ ! empty($cell['mono']) ? 'tabular-nums' : '' }}">
                                                        {{ $cell['text'] ?? '-' }}
                                                    </p>
                                                    @if (! empty($cell['sub']))
                                                        <p class="text-[11px] text-muted {{ ! empty($cell['mono']) ? 'tabular-nums' : '' }}">
                                                            {{ $cell['sub'] }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                @endforeach

                                <td class="py-3.5 pl-3 text-right align-middle">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        @foreach ($row['custom_actions'] ?? [] as $act)
                                            @php
                                                $tone = $act['tone'] ?? '';
                                                $toneClass = match ($tone) {
                                                    'danger' => 'border-status-bad/30 bg-status-bad-bg text-status-bad hover:opacity-90',
                                                    'ok' => 'border-status-ok/30 bg-status-ok-bg text-status-ok hover:opacity-90',
                                                    default => 'border-border bg-surface text-ink hover:bg-surface-2',
                                                };
                                            @endphp
                                            @if (($act['method'] ?? 'GET') === 'GET')
                                                <a
                                                    href="{{ $act['url'] }}"
                                                    @if (! empty($act['target'])) target="{{ $act['target'] }}" @endif
                                                    class="inline-flex min-h-[36px] items-center rounded-pill border border-border bg-surface px-3 text-xs font-semibold text-brand-600 transition hover:bg-brand-50"
                                                >
                                                    {{ $act['label'] }}
                                                </a>
                                            @elseif (! empty($act['confirm']))
                                                <button
                                                    type="button"
                                                    @click="
                                                        actionUrl = {{ Js::from($act['url']) }};
                                                        actionMethod = {{ Js::from($act['method'] ?? 'POST') }};
                                                        actionMessage = {{ Js::from($act['confirm']) }};
                                                        actionTone = {{ Js::from($tone) }};
                                                        actionPayload = {{ Js::from($act['payload'] ?? []) }};
                                                        actionNoteField = {{ Js::from($act['note_field'] ?? '') }};
                                                        actionNoteLabel = {{ Js::from($act['note_label'] ?? '') }};
                                                        actionNoteValue = '';
                                                        $dispatch('open-modal', 'modal-aksi-crud');
                                                    "
                                                    class="inline-flex min-h-[44px] items-center rounded-pill border px-3.5 text-xs font-semibold transition {{ $toneClass }}"
                                                >
                                                    {{ $act['label'] }}
                                                </button>
                                            @else
                                                <form method="POST" action="{{ $act['url'] }}">
                                                    @csrf
                                                    @if (($act['method'] ?? 'POST') !== 'POST')
                                                        @method($act['method'])
                                                    @endif
                                                    @foreach ($act['payload'] ?? [] as $pKey => $pVal)
                                                        <input type="hidden" name="{{ $pKey }}" value="{{ $pVal }}">
                                                    @endforeach
                                                    <button
                                                        type="submit"
                                                        class="inline-flex min-h-[44px] items-center rounded-pill border px-3.5 text-xs font-semibold transition {{ $toneClass }}"
                                                    >
                                                        {{ $act['label'] }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endforeach

                                        @if (! empty($row['show_url']))
                                            <a
                                                href="{{ $row['show_url'] }}"
                                                aria-label="{{ __('site.admin.actions.lihat') }} {{ $row['delete_label'] ?? '' }}"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-pill border border-border bg-surface text-ink transition hover:bg-surface-2"
                                            >
                                                <x-icons.eye class="h-4 w-4" />
                                            </a>
                                        @endif

                                        @if (! empty($row['edit_url']))
                                            <a
                                                href="{{ $row['edit_url'] }}"
                                                aria-label="{{ __('site.admin.actions.ubah') }} {{ $row['delete_label'] ?? '' }}"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-pill border border-border bg-surface text-ink transition hover:bg-surface-2"
                                            >
                                                <x-icons.edit class="h-4 w-4" />
                                            </a>
                                        @endif

                                        @if (! empty($row['delete_url']))
                                            <button
                                                type="button"
                                                aria-label="{{ __('site.admin.actions.hapus') }} {{ $row['delete_label'] ?? '' }}"
                                                @click="deleteAction = {{ Js::from($row['delete_url']) }}; deleteName = {{ Js::from($row['delete_label'] ?? '') }}; $dispatch('open-modal', 'modal-hapus-crud')"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-pill border border-border bg-surface text-status-bad transition hover:bg-status-bad-bg"
                                            >
                                                <x-icons.trash class="h-4 w-4" />
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="mt-6">
                    {{ $items->links() }}
                </div>
            @endif
        @endif

        {{-- Modal Konfirmasi Aksi Operasional (Pengganti confirm() browser) --}}
        <x-modal name="modal-aksi-crud" maxWidth="md">
            <h2 class="text-lg font-bold text-ink">{{ __('site.admin.crud.konfirmasi_aksi_judul') }}</h2>
            <p class="mt-2 text-sm text-muted" x-text="actionMessage"></p>

            <form method="POST" :action="actionUrl" class="mt-5 space-y-4">
                @csrf
                <template x-if="actionMethod !== 'POST'">
                    <input type="hidden" name="_method" :value="actionMethod">
                </template>
                <template x-for="[key, val] in Object.entries(actionPayload)" :key="key">
                    <input type="hidden" :name="key" :value="val">
                </template>

                <template x-if="actionNoteField">
                    <div>
                        <label for="modal-aksi-catatan" class="block text-xs font-semibold text-ink" x-text="actionNoteLabel"></label>
                        <textarea
                            id="modal-aksi-catatan"
                            :name="actionNoteField"
                            x-model="actionNoteValue"
                            rows="3"
                            class="mt-1.5 w-full rounded-input border border-border bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                        ></textarea>
                    </div>
                </template>

                <div class="flex justify-end gap-2 pt-2">
                    <x-button type="button" variant="ghost" size="sm" @click="$dispatch('close')">
                        {{ __('site.admin.actions.batal') }}
                    </x-button>
                    <button
                        type="submit"
                        :class="actionTone === 'danger' ? 'bg-status-bad text-surface' : 'bg-brand-600 text-surface'"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-pill px-5 text-sm font-semibold transition hover:opacity-90"
                    >
                        {{ __('site.admin.crud.lanjutkan_aksi') }}
                    </button>
                </div>
            </form>
        </x-modal>

        {{-- Modal Konfirmasi Hapus (DESIGN.md bagian 6) --}}
        <x-modal name="modal-hapus-crud" maxWidth="md">
            <h2 class="text-lg font-bold text-ink">{{ __('site.admin.crud.hapus_judul') }}</h2>
            <p class="mt-2 text-sm text-muted">
                {{ __('site.admin.crud.hapus_konfirmasi') }}
                <strong class="font-semibold text-ink" x-text="deleteName"></strong>
            </p>
            <p class="mt-1 text-xs text-muted">{{ __('site.admin.crud.hapus_peringatan') }}</p>

            <form method="POST" :action="deleteAction" class="mt-6 flex justify-end gap-2">
                @csrf
                @method('DELETE')
                <x-button type="button" variant="ghost" size="sm" @click="$dispatch('close')">
                    {{ __('site.admin.actions.batal') }}
                </x-button>
                <button
                    type="submit"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-pill bg-status-bad px-5 text-sm font-semibold text-surface transition hover:opacity-90"
                >
                    {{ __('site.admin.actions.hapus') }}
                </button>
            </form>
        </x-modal>
    </x-card>
</x-admin-layout>
