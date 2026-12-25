@props([
    'status' => 'Belum Ada',
    'tone' => null,
])

@php
    $resolvedTone = $tone ?? match ($status) {
        'Lunas', 'Sah', 'Valid', 'Sudah Diambil', 'Disetujui' => 'ok',
        'Cicilan', 'Menunggu Cek', 'Menunggu', 'Menunggu DP' => 'warn',
        'Batal', 'Ditolak', 'Penuh' => 'bad',
        'Umrah Reguler', 'Umrah Plus', 'Haji Khusus', 'Haji Reguler', 'info' => 'info',
        default => 'neutral',
    };

    $pillClass = match ($resolvedTone) {
        'ok' => 'status-pill status-pill-ok',
        'warn' => 'status-pill status-pill-warn',
        'bad' => 'status-pill status-pill-bad',
        'info' => 'status-pill status-pill-info',
        default => 'status-pill status-pill-neutral',
    };

    $iconKind = match (true) {
        in_array($status, ['Lunas', 'Sah', 'Valid', 'Sudah Diambil', 'Disetujui'], true) || $resolvedTone === 'ok' => 'done',
        $status === 'Cicilan' => 'progress',
        in_array($status, ['Menunggu Cek', 'Menunggu', 'Menunggu DP'], true) || $resolvedTone === 'warn' => 'review',
        in_array($status, ['Batal', 'Ditolak', 'Penuh'], true) || $resolvedTone === 'bad' => 'blocked',
        in_array($status, ['Umrah Reguler', 'Umrah Plus', 'Haji Khusus', 'Haji Reguler', 'info'], true) || $resolvedTone === 'info' => 'info',
        default => 'not_started',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-pill border px-2.5 py-1 text-xs font-semibold leading-none {$pillClass}"]) }}>
    @switch($iconKind)
        @case('done')
            {{-- Referensi icon-status: Done (lingkaran centang) --}}
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <circle cx="8" cy="8" r="7" fill="currentColor" fill-opacity="0.18" />
                <circle cx="8" cy="8" r="6" fill="currentColor" />
                <path d="M5.4 8.2 7.1 9.9 10.7 6.2" stroke="var(--surface)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            @break

        @case('progress')
            {{-- Referensi icon-status: In progress (lingkaran setengah terisi) --}}
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.5" />
                <path d="M8 2a6 6 0 0 1 0 12V2Z" fill="currentColor" />
            </svg>
            @break

        @case('review')
            {{-- Referensi icon-status: In Review (ikon clipboard review) --}}
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <rect x="3" y="3" width="10" height="11" rx="2" fill="currentColor" />
                <rect x="5.5" y="1.5" width="5" height="2.4" rx="1" fill="currentColor" stroke="var(--surface)" stroke-width="0.6" />
                <path d="M5.5 7.2h5M5.5 9.8h3.5" stroke="var(--surface)" stroke-width="1.3" stroke-linecap="round" />
            </svg>
            @break

        @case('blocked')
            {{-- Referensi icon-status: Blocked (lingkaran silang) --}}
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <circle cx="8" cy="8" r="6.2" fill="currentColor" />
                <path d="M5.8 5.8 10.2 10.2M10.2 5.8 5.8 10.2" stroke="var(--surface)" stroke-width="1.5" stroke-linecap="round" />
            </svg>
            @break

        @case('info')
            {{-- Referensi icon-status: On Hold / Paket (lingkaran dengan indikator kotak) --}}
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <circle cx="8" cy="8" r="6.2" fill="currentColor" />
                <rect x="5.7" y="5.7" width="4.6" height="4.6" rx="1.1" fill="var(--surface)" />
            </svg>
            @break

        @default
            {{-- Referensi icon-status: Not Started (lingkaran minus) --}}
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <circle cx="8" cy="8" r="6.2" fill="currentColor" />
                <path d="M5.5 8h5" stroke="var(--surface)" stroke-width="1.6" stroke-linecap="round" />
            </svg>
    @endswitch

    <span>{{ $slot->isEmpty() ? $status : $slot }}</span>
</span>
