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
                $lihatUrlAwal = $sudahAdaBerkas ? route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen]) : '';
                $unduhUrlAwal = $sudahAdaBerkas ? route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dok->id_dokumen, 'download' => 1]) : '';
            @endphp
            <x-card
                class="flex flex-col justify-between"
                x-data="{
                    uploading: false,
                    hasFile: {{ Js::from($sudahAdaBerkas) }},
                    justUploaded: false,
                    waktuText: {{ Js::from($dok->diunggah_at ? __('site.jamaah.dokumen.diunggah_pada', ['waktu' => $dok->diunggah_at->translatedFormat('d M Y, H:i')]) : '') }},
                    lihatUrl: {{ Js::from($lihatUrlAwal) }},
                    unduhUrl: {{ Js::from($unduhUrlAwal) }},
                    successMsg: '',
                    errorMsg: '',
                    async submitCard(event) {
                        const form = event.target;
                        const fileInput = form.querySelector('input[type=file]');
                        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                            this.errorMsg = 'Pilih berkas terlebih dahulu sebelum mengunggah.';
                            return;
                        }
                        this.uploading = true;
                        this.successMsg = '';
                        this.errorMsg = '';
                        try {
                            const response = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                                body: new FormData(form),
                            });
                            const data = await response.json().catch(() => ({}));
                            if (!response.ok) {
                                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                                this.errorMsg = firstErr || data.message || 'Gagal mengunggah dokumen. Periksa format dan ukuran berkas.';
                                return;
                            }
                            this.hasFile = true;
                            this.justUploaded = true;
                            this.lihatUrl = data.lihat_url || this.lihatUrl;
                            this.unduhUrl = data.unduh_url || this.unduhUrl;
                            this.waktuText = data.diunggah_at ? ('Diunggah ' + data.diunggah_at) : this.waktuText;
                            this.successMsg = data.message || 'Dokumen berhasil diunggah.';
                            form.reset();
                            fileInput.dispatchEvent(new Event('change'));
                        } catch (e) {
                            this.errorMsg = 'Koneksi terganggu saat mengunggah. Silakan coba lagi.';
                        } finally {
                            this.uploading = false;
                        }
                    }
                }"
            >
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-micro bg-brand-50 text-brand-600">
                                <x-icons.file-check class="h-4 w-4" />
                            </span>
                            <h2 class="text-lg font-bold text-ink">{{ $dok->jenis_dokumen }}</h2>
                        </div>
                        <span x-show="!justUploaded">
                            <x-badge-status :status="$dok->status_verifikasi" />
                        </span>
                        <span x-show="justUploaded" x-cloak>
                            <x-badge-status status="Menunggu Cek" />
                        </span>
                    </div>

                    <p x-show="waktuText" x-text="waktuText" class="mt-2.5 text-xs text-muted tabular-nums"></p>

                    @if ($dok->catatan_verifikasi)
                        <div x-show="!justUploaded" class="mt-3 rounded-micro border border-status-warn/30 bg-status-warn-bg px-3.5 py-2.5 text-xs font-medium text-status-warn">
                            {{ __('site.jamaah.dokumen.catatan_petugas', ['catatan' => $dok->catatan_verifikasi]) }}
                        </div>
                    @endif

                    <div x-show="successMsg" x-cloak role="status" class="mt-3 flex items-center gap-2 rounded-micro border border-status-ok/30 bg-status-ok-bg px-3.5 py-2.5 text-xs font-semibold text-status-ok">
                        <x-icons.check class="h-3.5 w-3.5 shrink-0" />
                        <span x-text="successMsg"></span>
                    </div>

                    <div x-show="errorMsg" x-cloak role="alert" class="mt-3 flex items-center gap-2 rounded-micro border border-status-bad/30 bg-status-bad-bg px-3.5 py-2.5 text-xs font-semibold text-status-bad">
                        <x-icons.alert-circle class="h-3.5 w-3.5 shrink-0" />
                        <span x-text="errorMsg"></span>
                    </div>

                    <div x-show="hasFile" @if (! $sudahAdaBerkas) x-cloak @endif class="mt-3 flex flex-wrap items-center gap-2">
                        <a
                            :href="lihatUrl"
                            target="_blank"
                            class="inline-flex min-h-[40px] items-center gap-1.5 rounded-pill border border-border bg-surface-2 px-3.5 py-1.5 text-xs font-semibold text-brand-600 transition hover:bg-brand-50"
                        >
                            <x-icons.eye class="h-3.5 w-3.5" />
                            <span>{{ __('site.jamaah.dokumen.lihat_berkas') }}</span>
                        </a>
                        <a
                            :href="unduhUrl"
                            class="inline-flex min-h-[40px] items-center gap-1.5 rounded-pill border border-border bg-surface px-3.5 py-1.5 text-xs font-semibold text-ink transition hover:bg-surface-2"
                        >
                            <x-icons.download class="h-3.5 w-3.5" />
                            <span>{{ __('site.jamaah.dokumen.unduh_berkas') }}</span>
                        </a>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('jamaah.dokumen.store') }}"
                    enctype="multipart/form-data"
                    @submit.prevent="submitCard($event)"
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

                    <button
                        type="submit"
                        :disabled="uploading"
                        :class="hasFile
                            ? 'border border-ink/20 bg-surface text-ink hover:bg-surface-2'
                            : 'bg-ink text-surface hover:bg-black'"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-pill px-5 text-sm font-semibold transition disabled:opacity-60"
                    >
                        <x-icons.upload class="h-4 w-4" />
                        <span x-text="uploading ? 'Mengunggah...' : (hasFile ? {{ Js::from(__('site.jamaah.dokumen.unggah_ulang')) }} : {{ Js::from(__('site.jamaah.dokumen.unggah')) }})"></span>
                    </button>
                </form>
            </x-card>
        @endforeach
    </div>
</x-jamaah-layout>
