<x-admin-layout :title="__('site.admin.crud.judul_detail', ['entitas' => $jamaah->nama_lengkap])">
    <div class="mb-4 flex items-center justify-between gap-3">
        <a
            href="{{ route('admin.jamaah.index') }}"
            class="inline-flex min-h-[40px] items-center gap-2 text-xs font-semibold text-muted hover:text-ink"
        >
            <span aria-hidden="true">←</span>
            <span>{{ __('site.admin.crud.kembali') }}</span>
        </a>

        <x-button size="sm" variant="ghost" :href="route('admin.jamaah.edit', $jamaah)">
            <x-icons.edit class="h-4 w-4" />
            <span>{{ __('site.admin.actions.ubah') }}</span>
        </x-button>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Identitas Penuh (NIK & Paspor tampil utuh khusus halaman detail admin) --}}
        <div class="lg:col-span-5">
            <x-card>
                <div class="flex items-center gap-4 border-b border-border pb-4">
                    @if ($jamaah->foto)
                        <img
                            src="{{ route('admin.berkas.show', ['jenis' => 'foto', 'id' => $jamaah->id_jamaah]) }}"
                            alt="{{ $jamaah->nama_lengkap }}"
                            class="h-16 w-16 rounded-pill border border-border object-cover"
                        >
                    @else
                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-pill bg-brand-50 text-xl font-bold text-brand-600">
                            {{ mb_strtoupper(mb_substr($jamaah->nama_lengkap, 0, 1)) }}
                        </span>
                    @endif
                    <div>
                        <h2 class="text-lg font-bold text-ink">{{ $jamaah->nama_lengkap }}</h2>
                        <p class="text-xs font-semibold text-brand-600 tabular-nums">{{ $jamaah->id_jamaah }}</p>
                    </div>
                </div>

                <dl class="mt-4 space-y-2.5 text-xs">
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.nik') }}</dt>
                        <dd class="font-bold text-ink tabular-nums">{{ $jamaah->nik }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.no_paspor') }}</dt>
                        <dd class="font-bold text-ink tabular-nums">{{ $jamaah->no_paspor ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.jenis_kelamin') }}</dt>
                        <dd class="font-semibold text-ink">
                            {{ $jamaah->jenis_kelamin === 'L' ? __('site.auth.fields.jenis_kelamin_l') : __('site.auth.fields.jenis_kelamin_p') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.tgl_lahir') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $jamaah->tgl_lahir?->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.status_pernikahan') }}</dt>
                        <dd class="font-semibold text-ink">{{ $jamaah->status_pernikahan }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.status_keluarga') }}</dt>
                        <dd class="font-semibold text-ink">{{ $jamaah->status_keluarga ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.no_hp') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $jamaah->no_hp }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 border-t border-border pt-2">
                        <dt class="text-muted">{{ __('site.admin.fields.jamaah.poin_loyalitas') }}</dt>
                        <dd class="font-bold text-brand-600 tabular-nums">{{ $jamaah->poin_loyalitas }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        {{-- Dokumen & Riwayat Pendaftaran --}}
        <div class="space-y-6 lg:col-span-7">
            <x-card>
                <h2 class="text-base font-bold text-ink">{{ __('site.admin.crud.dokumen_jamaah') }}</h2>
                <ul class="mt-4 divide-y divide-border text-xs">
                    @foreach ($dokumenList as $dok)
                        <li class="flex items-center justify-between gap-2 py-2.5">
                            <span class="font-semibold text-ink">{{ $dok->jenis_dokumen }}</span>
                            <div class="flex items-center gap-2">
                                <x-badge-status :status="$dok->status_verifikasi" />
                                @if ($dok->exists)
                                    <a href="{{ route('admin.dokumen.edit', $dok) }}" class="font-semibold text-brand-600 hover:underline">
                                        {{ __('site.admin.crud.verifikasi') }}
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-card>

            <x-card>
                <h2 class="text-base font-bold text-ink">{{ __('site.admin.crud.riwayat_pendaftaran') }}</h2>

                @if ($jamaah->pendaftaran->isEmpty())
                    <p class="mt-3 text-xs text-muted">{{ __('site.admin.crud.tidak_ada_pendaftaran') }}</p>
                @else
                    <ul class="mt-4 divide-y divide-border text-xs">
                        @foreach ($jamaah->pendaftaran as $pend)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div>
                                    <p class="font-bold text-ink tabular-nums">{{ $pend->no_pendaftaran }}</p>
                                    <p class="text-muted">{{ $pend->jadwal?->paket?->nama_paket }} ({{ $pend->tipe_kamar }})</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-badge-status :status="$pend->status_pendaftaran" />
                                    <a href="{{ route('admin.pendaftaran.edit', $pend) }}" class="font-semibold text-brand-600 hover:underline">
                                        {{ __('site.admin.actions.ubah') }}
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>
    </div>
</x-admin-layout>
