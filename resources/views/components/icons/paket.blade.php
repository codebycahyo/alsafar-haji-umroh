{{-- Ikon Paket Masjid Berkubah gaya duotone mengacu referensi icon-paket (100% design tokens) --}}
@props([
    'duotone' => true,
])

@if ($duotone)
    <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
        {{-- Menara kiri --}}
        <path d="M5 4.5 6.4 7H3.6L5 4.5Z" fill="var(--blue-500)" />
        <rect x="3.8" y="7" width="2.4" height="12.5" rx="0.6" fill="var(--ink)" />
        <rect x="3.3" y="9.5" width="3.4" height="1.2" rx="0.4" fill="var(--blue-500)" />
        {{-- Kubah utama biru --}}
        <path d="M14 5.5c-2.6 1.5-4.8 3.6-4.8 6.5h9.6c0-2.9-2.2-5-4.8-6.5Z" fill="var(--blue-500)" />
        <circle cx="14" cy="4.3" r="0.9" fill="var(--blue-600)" />
        {{-- Badan masjid charcoal --}}
        <path d="M7.5 12h13v7.5a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1V12Z" fill="var(--ink)" />
        {{-- Lengkungan pintu & jendela --}}
        <path d="M12.2 20.5v-3.4a1.8 1.8 0 0 1 3.6 0v3.4h-3.6Z" fill="var(--surface)" />
        <rect x="9.3" y="14.5" width="1.4" height="2.4" rx="0.7" fill="var(--blue-400)" />
        <rect x="17.3" y="14.5" width="1.4" height="2.4" rx="0.7" fill="var(--blue-400)" />
    </svg>
@else
    <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M5 4.5 6.4 7H3.6L5 4.5Z" fill="currentColor" />
        <rect x="3.8" y="7" width="2.4" height="12.5" rx="0.6" fill="currentColor" fill-opacity="0.88" />
        <path d="M14 5.5c-2.6 1.5-4.8 3.6-4.8 6.5h9.6c0-2.9-2.2-5-4.8-6.5Z" fill="currentColor" />
        <circle cx="14" cy="4.3" r="0.9" fill="currentColor" />
        <path d="M7.5 12h13v7.5a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1V12Z" fill="currentColor" fill-opacity="0.9" />
        <path d="M12.2 20.5v-3.4a1.8 1.8 0 0 1 3.6 0v3.4h-3.6Z" fill="var(--blue-600)" />
    </svg>
@endif
