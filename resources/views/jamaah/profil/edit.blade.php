<x-jamaah-layout :title="__('site.jamaah.profil.page_title')">
    <div>
        <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ __('site.jamaah.profil.page_title') }}</h1>
        <p class="mt-1 text-sm text-muted">{{ __('site.jamaah.profil.subtitle') }}</p>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Form Identitas & Foto Profil --}}
        <div class="lg:col-span-7">
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border pb-5">
                    <div class="flex items-center gap-4">
                        @if ($jamaah->foto)
                            <img
                                src="{{ route('jamaah.berkas.show', ['jenis' => 'foto', 'id' => $jamaah->id_jamaah]) }}"
                                alt="{{ $jamaah->nama_lengkap }}"
                                class="h-16 w-16 rounded-pill border border-border object-cover"
                            >
                        @else
                            <span class="inline-flex h-16 w-16 items-center justify-center rounded-pill bg-brand-50 text-xl font-bold text-brand-600">
                                {{ mb_strtoupper(mb_substr($jamaah->nama_lengkap, 0, 1)) }}
                            </span>
                        @endif

                        <div>
                            <h2 class="text-lg font-bold text-ink">{{ __('site.jamaah.profil.section_identitas') }}</h2>
                            <p class="text-xs text-muted tabular-nums">
                                {{ $jamaah->id_jamaah }} · {{ __('site.auth.fields.nik') }}: {{ $jamaah->nik }}
                            </p>
                        </div>
                    </div>

                    <span class="rounded-pill bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 tabular-nums">
                        {{ __('site.jamaah.poin_label', ['poin' => $jamaah->poin_loyalitas]) }}
                    </span>
                </div>

                <form
                    method="POST"
                    action="{{ route('jamaah.profil.update') }}"
                    enctype="multipart/form-data"
                    class="mt-6 space-y-4"
                >
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <x-form-input
                                name="nama_lengkap"
                                :value="$jamaah->nama_lengkap"
                                :label="__('site.auth.fields.nama_lengkap')"
                                required
                            />
                        </div>

                        <x-form-input
                            name="email"
                            type="email"
                            :value="$user->email"
                            :label="__('site.auth.fields.email')"
                            required
                        />

                        <x-form-input
                            name="no_hp"
                            type="tel"
                            :value="$jamaah->no_hp"
                            :label="__('site.auth.fields.no_hp')"
                            required
                        />

                        <x-form-input
                            name="no_paspor"
                            :value="$jamaah->no_paspor"
                            :label="__('site.jamaah.profil.no_paspor')"
                        />

                        <x-form-input
                            name="status_pernikahan"
                            :label="__('site.jamaah.profil.status_pernikahan')"
                            required
                        >
                            <select
                                id="field-status_pernikahan"
                                name="status_pernikahan"
                                required
                                class="h-12 w-full rounded-input border border-border bg-surface px-3.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                            >
                                @foreach (['Belum Menikah', 'Menikah', 'Cerai'] as $st)
                                    <option value="{{ $st }}" @selected(old('status_pernikahan', $jamaah->status_pernikahan) === $st)>
                                        {{ $st }}
                                    </option>
                                @endforeach
                            </select>
                        </x-form-input>

                        <div class="sm:col-span-2">
                            <x-form-input
                                name="status_keluarga"
                                :value="$jamaah->status_keluarga"
                                :label="__('site.jamaah.profil.status_keluarga')"
                            />
                        </div>

                        <div class="sm:col-span-2">
                            <x-upload-preview
                                name="foto"
                                accept=".jpg,.jpeg,.png,.webp"
                                :label="__('site.jamaah.profil.foto_label')"
                                :help="__('site.jamaah.profil.foto_help')"
                            />
                        </div>
                    </div>

                    <div class="pt-2">
                        <x-button type="submit">
                            {{ __('site.jamaah.profil.simpan_profil') }}
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Form Ubah Kata Sandi --}}
        <div class="lg:col-span-5">
            <x-card>
                <h2 class="text-lg font-bold text-ink">{{ __('site.jamaah.profil.section_sandi') }}</h2>

                <form method="POST" action="{{ route('jamaah.profil.password') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <x-form-input
                        name="current_password"
                        type="password"
                        :label="__('site.jamaah.profil.sandi_lama')"
                        autocomplete="current-password"
                        required
                    />

                    <x-form-input
                        name="password"
                        type="password"
                        :label="__('site.jamaah.profil.sandi_baru')"
                        autocomplete="new-password"
                        required
                    />

                    <x-form-input
                        name="password_confirmation"
                        type="password"
                        :label="__('site.jamaah.profil.sandi_konfirmasi')"
                        autocomplete="new-password"
                        required
                    />

                    <div class="pt-2">
                        <x-button type="submit" variant="ghost" class="w-full">
                            {{ __('site.jamaah.profil.simpan_sandi') }}
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-jamaah-layout>
