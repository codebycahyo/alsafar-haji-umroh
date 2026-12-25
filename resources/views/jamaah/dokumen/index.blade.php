<x-jamaah-layout :title="__('site.jamaah.dokumen.page_title')">
    <div>
        <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ __('site.jamaah.dokumen.page_title') }}</h1>
        <p class="mt-1 text-sm text-muted">{{ __('site.jamaah.dokumen.subtitle') }}</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-mini border border-status-bad/30 bg-status-bad-bg px-4 py-3 text-xs font-semibold text-status-bad">
            <x-icons.alert-circle class="mt-0.5 h-4 w-4 shrink-0" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
        @foreach ($dokumenList as $dok)
            @php
                $sudahAdaBerkas = ! empty($dok->file_path) && $dok->exists;
                $slugJenis = strtolower($dok->jenis_dokumen);
            @endphp
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                <x-icons.file-check class="h-4 w-4" />
                            </span>
                            <h2 class="text-lg font-bold text-ink">{{ $dok->jenis_dokumen }}</h2>
                        </div>
                        <x-badge-status :status="$dok->status_verifikasi" />
                    </div>

                    @if ($dok->diunggah_at)
                        <p class="mt-2.5 text-xs text-muted tabular-nums">
                            {{ __('site.jamaah.dokumen.diunggah_pada', ['waktu' => $dok->diunggah_at->translatedFormat('d M Y, H:i')]) }}
                        </p>
                    @endif

                    @if ($dok->catatan_verifikasi)
                        <div class="mt-3 rounded-micro border border-status-warn/30 bg-status-warn-bg px-3.5 py-2.5 text-xs font-medium text-status-warn">
                            {{ __('site.jamaah.dokumen.catatan_petugas', ['catatan' => $dok->catatan_verifikasi]) }}
                        </div>
                    @endif

                    @if ($sudahAdaBerkas)
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen]) }}"
                                target="_blank"
                                class="inline-flex min-h-[40px] items-center gap-1.5 rounded-pill border border-border bg-surface-2 px-3.5 py-1.5 text-xs font-semibold text-brand-600 transition hover:bg-brand-50"
                            >
                                <x-icons.eye class="h-3.5 w-3.5" />
                                <span>{{ __('site.jamaah.dokumen.lihat_berkas') }}</span>
                            </a>
                            <a
                                href="{{ route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen, 'download' => 1]) }}"
                                class="inline-flex min-h-[40px] items-center gap-1.5 rounded-pill border border-border bg-surface px-3.5 py-1.5 text-xs font-semibold text-ink transition hover:bg-surface-2"
                            >
                                <x-icons.download class="h-3.5 w-3.5" />
                                <span>{{ __('site.jamaah.dokumen.unduh_berkas') }}</span>
                            </a>
                        </div>
                    @endif
                </div>

                <form
                    method="POST"
                    action="{{ route('jamaah.dokumen.store') }}"
                    enctype="multipart/form-data"
                    class="mt-5 border-t border-border pt-4 space-y-3"
                >
                    @csrf
                    <input type="hidden" name="jenis_dokumen" value="{{ $dok->jenis_dokumen }}">

                    <x-upload-preview
                        name="berkas"
                        :id="'berkas-' . $slugJenis"
                        :label="__('site.jamaah.dokumen.berkas_label') . ' (' . $dok->jenis_dokumen . ')'"
                        :help="__('site.jamaah.dokumen.help')"
                        required
                    />

                    <x-button
                        type="submit"
                        :variant="$sudahAdaBerkas ? 'ghost' : 'primary'"
                        size="sm"
                        class="w-full"
                    >
                        <x-icons.upload class="h-4 w-4" />
                        <span>{{ $sudahAdaBerkas ? __('site.jamaah.dokumen.unggah_ulang') : __('site.jamaah.dokumen.unggah') }}</span>
                    </x-button>
                </form>
            </x-card>
        @endforeach
    </div>
</x-jamaah-layout>
