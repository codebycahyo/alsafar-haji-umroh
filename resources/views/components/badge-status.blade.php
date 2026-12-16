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

    $toneClasses = match ($resolvedTone) {
        'ok' => 'bg-status-ok-bg text-status-ok',
        'warn' => 'bg-status-warn-bg text-status-warn',
        'bad' => 'bg-status-bad-bg text-status-bad',
        'info' => 'bg-status-info-bg text-status-info',
        default => 'bg-status-neutral-bg text-status-neutral',
    };

    $dotClasses = match ($resolvedTone) {
        'ok' => 'bg-status-ok',
        'warn' => 'bg-status-warn',
        'bad' => 'bg-status-bad',
        'info' => 'bg-status-info',
        default => 'bg-status-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-pill px-3 py-1 text-xs font-semibold leading-none {$toneClasses}"]) }}>
    <span class="h-1.5 w-1.5 rounded-pill {{ $dotClasses }}" aria-hidden="true"></span>
    <span>{{ $slot->isEmpty() ? $status : $slot }}</span>
</span>
