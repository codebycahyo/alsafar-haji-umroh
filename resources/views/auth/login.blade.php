@php
    $brandName = config('brand.name');
    $emailAwal = old('email', $rememberedEmail ?? '');
    $ingatAwal = (bool) old('remember', ! empty($rememberedEmail));
@endphp

<x-public-layout :title="__('site.auth.login_title') . ' | ' . $brandName">
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-16 sm:pt-36 sm:pb-24">
        <div class="mx-auto max-w-md px-4 sm:px-6">
            <x-card padding="p-6 sm:p-8">
                <div class="text-center">
                    <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-mini bg-brand-500 text-surface shadow-float" aria-hidden="true">
                        <x-icons.kaaba class="h-6 w-6" />
                    </span>
                    <div class="mt-3">
                        <span class="inline-flex items-center rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-medium text-muted">
                            {{ __('site.auth.login_label') }}
                        </span>
                    </div>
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

                    {{-- Input Email dengan Ikon --}}
                    <div>
                        <label for="field-email" class="block text-sm font-semibold text-ink">
                            {{ __('site.auth.fields.email') }}
                            <span class="text-status-bad" aria-hidden="true">*</span>
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted" aria-hidden="true">
                                <x-icons.mail class="h-4 w-4" />
                            </span>
                            <input
                                id="field-email"
                                name="email"
                                type="email"
                                value="{{ $emailAwal }}"
                                required
                                autocomplete="username"
                                @if ($errors->has('email')) aria-invalid="true" aria-describedby="field-email-error" @endif
                                class="h-12 w-full rounded-input border pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-brand-500 focus:ring-brand-500 {{ $errors->has('email') ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface' }}"
                            >
                        </div>
                        @error('email')
                            <p id="field-email-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-status-bad" role="alert">
                                <x-icons.alert-circle class="h-3.5 w-3.5 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Input Kata Sandi dengan Ikon Gembok + Toggle Lihat/Sembunyikan --}}
                    <div x-data="{ showPassword: false }">
                        <label for="field-password" class="block text-sm font-semibold text-ink">
                            {{ __('site.auth.fields.password') }}
                            <span class="text-status-bad" aria-hidden="true">*</span>
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted" aria-hidden="true">
                                <x-icons.lock class="h-4 w-4" />
                            </span>
                            <input
                                id="field-password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                @if ($errors->has('password')) aria-invalid="true" aria-describedby="field-password-error" @endif
                                class="h-12 w-full rounded-input border pl-10 pr-12 text-sm text-ink placeholder:text-muted focus:border-brand-500 focus:ring-brand-500 {{ $errors->has('password') ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface' }}"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                :aria-pressed="showPassword.toString()"
                                class="absolute inset-y-0 right-1 inline-flex min-w-[44px] items-center justify-center rounded-input text-muted transition hover:text-ink"
                            >
                                <x-icons.eye x-show="!showPassword" class="h-4 w-4" />
                                <x-icons.eye-off x-show="showPassword" x-cloak class="h-4 w-4" />
                            </button>
                        </div>
                        @error('password')
                            <p id="field-password-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-status-bad" role="alert">
                                <x-icons.alert-circle class="h-3.5 w-3.5 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-start justify-between pt-1">
                        <label for="remember_me" class="inline-flex min-h-[44px] cursor-pointer items-start gap-2.5 text-sm text-ink">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked($ingatAwal)
                                class="mt-1 h-4 w-4 rounded border-border text-brand-600 focus:ring-brand-500"
                            >
                            <span>
                                <span class="block font-medium">{{ __('site.auth.fields.remember') }}</span>
                                <span class="block text-xs text-muted">Pertahankan sesi masuk dan ingat email di perangkat ini.</span>
                            </span>
                        </label>
                    </div>

                    <x-button type="submit" size="lg" class="w-full">
                        <span>{{ __('site.auth.login_button') }}</span>
                        <x-icons.arrow-right class="h-4 w-4" />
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
