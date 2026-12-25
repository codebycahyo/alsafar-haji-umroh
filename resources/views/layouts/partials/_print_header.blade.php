@php
    $brandName = config('brand.name');
@endphp

<header class="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-start">
    <div class="flex items-center gap-3">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-mini bg-brand-500 text-surface shadow-sm" aria-hidden="true">
            <x-icons.kaaba class="h-5 w-5" />
        </span>
        <div>
            <p class="text-lg font-bold tracking-tight text-ink">{{ $brandName }}</p>
            <p class="text-xs text-muted">@yield('doc_subtitle', __('site.admin.kuitansi.title'))</p>
        </div>
    </div>

    <div class="sm:text-right">
        @yield('doc_meta')
    </div>
</header>
