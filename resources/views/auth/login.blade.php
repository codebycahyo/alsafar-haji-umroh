@php
    $brandName = config('brand.name');
@endphp

<x-public-layout :title="__('site.auth.login_title') . ' | ' . $brandName">
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-16 sm:pt-36 sm:pb-24">
        <div class="mx-auto max-w-md px-4 sm:px-6">
            <x-card padding="p-6 sm:p-8">
                <div class="text-center">
                    <span class="inline-flex items-center rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-medium text-muted">
                        {{ __('site.auth.login_label') }}
                    </span>
                    <h1 class="mt-3 text-2xl font-bold text-ink">
                        {{ __('site.auth.login_title') }}
                    </h1>
                    <p class="mt-1.5 text-sm text-muted">
                        {{ __('site.auth.login_subtitle') }}
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="mt-5 rounded-mini bg-status-ok-bg px-4 py-3 text-xs font-semibold text-status-ok">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <x-form-input
                        name="email"
                        type="email"
                        :label="__('site.auth.fields.email')"
                        required
                        autocomplete="username"
                    />

                    <x-form-input
                        name="password"
                        type="password"
                        :label="__('site.auth.fields.password')"
                        required
                        autocomplete="current-password"
                    />

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 text-sm text-muted">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-border text-brand-600 focus:ring-brand-500"
                            >
                            <span>{{ __('site.auth.fields.remember') }}</span>
                        </label>
                    </div>

                    <x-button type="submit" size="lg" class="w-full">
                        {{ __('site.auth.login_button') }}
                    </x-button>
                </form>

                <div class="mt-6 border-t border-border pt-5 text-center text-sm">
                    <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center font-semibold text-brand-600 hover:underline">
                        {{ __('site.auth.no_account') }}
                    </a>
                </div>
            </x-card>
        </div>
    </section>
</x-public-layout>
