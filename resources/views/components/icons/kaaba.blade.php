{{-- Ikon Ka'bah isometrik mengacu referensi icon-ka'bah, mewarisi currentColor agar selaras design tokens --}}
<svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    {{-- Atap parapet --}}
    <polygon points="12,2.2 20.8,6.6 12,11 3.2,6.6" fill="currentColor" fill-opacity="0.28" stroke="currentColor" stroke-width="1.35" stroke-linejoin="round" />
    <polygon points="12,4 17.6,6.6 12,9.2 6.4,6.6" fill="currentColor" fill-opacity="0.16" />
    {{-- Dinding kiri & kanan kiswah --}}
    <polygon points="3.2,6.6 12,11 12,21.4 3.2,17" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.35" stroke-linejoin="round" />
    <polygon points="20.8,6.6 12,11 12,21.4 20.8,17" fill="currentColor" fill-opacity="0.06" stroke="currentColor" stroke-width="1.35" stroke-linejoin="round" />
    {{-- Sabuk / pita kiswah ganda --}}
    <path d="M3.2,9.3 12,13.7 20.8,9.3" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" />
    <path d="M3.2,11.5 12,15.9 20.8,11.5" stroke="currentColor" stroke-width="0.95" stroke-opacity="0.85" stroke-linejoin="round" />
    {{-- Titik ornamen kiswah --}}
    <circle cx="6.2" cy="11.9" r="0.7" fill="currentColor" />
    <circle cx="9.2" cy="13.4" r="0.7" fill="currentColor" />
    <circle cx="14.8" cy="13.4" r="0.7" fill="currentColor" />
    <circle cx="17.8" cy="11.9" r="0.7" fill="currentColor" />
    {{-- Lekukan tirai kiswah & garis fondasi --}}
    <path d="M3.2,14.9 Q5.4,16.8 7.6,16.5 Q9.8,18.4 12,18.9 Q14.2,18.4 16.4,16.5 Q18.6,16.8 20.8,14.9" stroke="currentColor" stroke-width="1" stroke-opacity="0.85" fill="none" />
</svg>
