@php
    $brandName = config('brand.name');
@endphp

<x-public-layout :title="__('site.auth.register_title') . ' | ' . $brandName">
    <section class="hero-gradient islamic-pattern -mt-20 pt-28 pb-16 sm:pt-36 sm:pb-24">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <x-card padding="p-6 sm:p-9">
                <div class="text-center">
                    <span class="inline-flex items-center rounded-pill border border-border bg-surface-2 px-3 py-1 text-xs font-medium text-muted">
                        {{ __('site.auth.register_label') }}
                    </span>
                    <h1 class="mt-3 text-2xl font-bold text-ink sm:text-3xl">
                        {{ __('site.auth.register_title') }}
                    </h1>
                    <p class="mt-1.5 text-sm text-muted">
                        {{ __('site.auth.register_subtitle') }}
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mt-6 flex items-start gap-2.5 rounded-mini border border-status-bad/30 bg-status-bad-bg px-4 py-3 text-xs font-medium text-status-bad">
                        <x-icons.alert-circle class="mt-0.5 h-4 w-4 shrink-0" />
                        <span>{{ __('site.messages.form_error') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <x-form-input
                                name="nama_lengkap"
                                :label="__('site.auth.fields.nama_lengkap')"
                                required
                                autocomplete="name"
                            />
                        </div>

                        <x-form-input
                            name="nik"
                            :label="__('site.auth.fields.nik')"
                            inputmode="numeric"
                            maxlength="16"
                            pattern="[0-9]{16}"
                            required
                        />

                        <x-form-input
                            name="jenis_kelamin"
                            :label="__('site.auth.fields.jenis_kelamin')"
                            required
                        >
                            <select
                                id="field-jenis_kelamin"
                                name="jenis_kelamin"
                                required
                                @if ($errors->has('jenis_kelamin')) aria-invalid="true" aria-describedby="field-jenis_kelamin-error" @endif
                                class="h-12 w-full rounded-input border px-3.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500 {{ $errors->has('jenis_kelamin') ? 'border-status-bad bg-status-bad-bg/30' : 'border-border bg-surface' }}"
                            >
                                <option value="">{{ __('site.auth.fields.jenis_kelamin_pilih') }}</option>
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>{{ __('site.auth.fields.jenis_kelamin_l') }}</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>{{ __('site.auth.fields.jenis_kelamin_p') }}</option>
                            </select>
                        </x-form-input>

                        <x-form-input
                            name="tgl_lahir"
                            type="date"
                            :label="__('site.auth.fields.tgl_lahir')"
                            required
                        />

                        <x-form-input
                            name="no_hp"
                            type="tel"
                            :label="__('site.auth.fields.no_hp')"
                            autocomplete="tel"
                            required
                        />

                        <div class="sm:col-span-2">
                            <x-form-input
                                name="email"
                                type="email"
                                :label="__('site.auth.fields.email')"
                                autocomplete="username"
                                required
                            />
                        </div>

                        <x-form-input
                            name="password"
                            type="password"
                            :label="__('site.auth.fields.password')"
                            autocomplete="new-password"
                            required
                        />

                        <x-form-input
                            name="password_confirmation"
                            type="password"
                            :label="__('site.auth.fields.password_confirmation')"
                            autocomplete="new-password"
                            required
                        />
                    </div>

                    <p class="rounded-mini border border-border bg-surface-2 px-4 py-3 text-xs leading-relaxed text-muted">
                        {{ __('site.auth.privacy_note') }}
                        <a href="{{ route('privasi') }}" class="font-semibold text-brand-600 hover:underline">
                            {{ __('site.footer.privasi') }}
                        </a>.
                    </p>

                    <x-button type="submit" size="lg" class="w-full">
                        {{ __('site.auth.register_button') }}
                    </x-button>
                </form>

                <div class="mt-6 border-t border-border pt-5 text-center text-sm">
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center font-semibold text-brand-600 hover:underline">
                        {{ __('site.auth.has_account') }}
                    </a>
                </div>
            </x-card>
        </div>
    </section>
</x-public-layout>
