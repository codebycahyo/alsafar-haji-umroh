@props([
    'paket',
    'tall' => false,
])

@if ($paket->gambar)
    <div class="mb-4 aspect-[16/10] overflow-hidden rounded-mini border border-border bg-surface-2">
        <img
            src="{{ Storage::url($paket->gambar) }}"
            alt="{{ $paket->nama_paket }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-300 ease-smooth group-hover:scale-[1.02]"
        >
    </div>
@else
    {{-- Ilustrasi SVG arsitektur Islami halus memakai token warna asli tim (tanpa hardcode hex) --}}
    <div class="relative mb-4 overflow-hidden rounded-mini border border-border bg-gradient-to-br from-brand-50 via-surface to-hero-lavender/70 px-4 {{ $tall ? 'h-32 py-4' : 'h-28 py-3.5' }} flex flex-col justify-between">
        <svg
            viewBox="0 0 240 120"
            fill="none"
            aria-hidden="true"
            class="pointer-events-none absolute -right-4 -bottom-3 h-28 w-44 opacity-25 text-brand-500"
        >
            <path d="M120 16 C148 34 166 58 166 116 L74 116 C74 58 92 34 120 16 Z" stroke="currentColor" stroke-width="1.5" />
            <path d="M120 34 C138 46 150 64 150 116 L90 116 C90 64 102 46 120 34 Z" stroke="currentColor" stroke-width="1.2" stroke-dasharray="3 3" />
            <circle cx="120" cy="12" r="3" fill="currentColor" />
            <path d="M44 48 C58 58 66 72 66 116 L22 116 C22 72 30 58 44 48 Z" stroke="currentColor" stroke-width="1.2" />
            <path d="M196 48 C210 58 218 72 218 116 L174 116 C174 72 182 58 196 48 Z" stroke="currentColor" stroke-width="1.2" />
        </svg>

        <div class="relative z-10 flex items-center justify-between gap-2">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-micro bg-surface text-brand-600 shadow-sm border border-border/70">
                <x-icons.kaaba class="h-5 w-5" />
            </span>
            <span class="rounded-pill border border-border bg-surface/95 px-3 py-1 text-xs font-semibold text-ink tabular-nums shadow-sm">
                {{ __('site.paket.durasi', ['hari' => $paket->durasi_hari]) }}
            </span>
        </div>

        <div class="relative z-10 flex items-center justify-between text-[11px] font-semibold text-muted">
            <span class="tabular-nums">{{ $paket->kode_paket }}</span>
            <span class="text-brand-600">{{ $paket->jenis_paket }}</span>
        </div>
    </div>
@endif
