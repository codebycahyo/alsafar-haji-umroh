@php
    $extBukti = strtolower(pathinfo((string) $konfirmasi->bukti_path, PATHINFO_EXTENSION));
    $isGambarBukti = in_array($extBukti, ['jpg', 'jpeg', 'png', 'webp'], true);
    $buktiUrl = route('admin.berkas.show', ['jenis' => 'konfirmasi', 'id' => $konfirmasi->id]);
@endphp

<x-admin-layout :title="__('site.admin.konfirmasi.detail_title', ['id' => $konfirmasi->id])">
    <div class="mb-4">
        <a href="{{ route('admin.konfirmasi.index') }}" class="inline-flex min-h-[40px] items-center gap-2 text-xs font-semibold text-muted hover:text-ink">
            <span aria-hidden="true">←</span>
            <span>{{ __('site.admin.konfirmasi.title') }}</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Data Konfirmasi & Pratinjau Bukti --}}
        <div class="space-y-6 lg:col-span-7">
            <x-card>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-ink">
                        {{ $konfirmasi->no_pendaftaran }} · {{ $pendaftaran?->jamaah?->nama_lengkap }}
                    </h2>
                    <x-badge-status :status="$konfirmasi->status" />
                </div>

                <dl class="mt-4 space-y-2.5 rounded-mini border border-border bg-surface-2 p-4 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.konfirmasi.col_nominal') }}</dt>
                        <dd class="text-base font-bold text-ink tabular-nums">{{ rupiah($konfirmasi->nominal) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.konfirmasi.col_metode') }}</dt>
                        <dd class="font-semibold text-ink">{{ $konfirmasi->metode }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">{{ __('site.admin.konfirmasi.col_tanggal') }}</dt>
                        <dd class="font-semibold text-ink tabular-nums">{{ $konfirmasi->tgl_transfer?->translatedFormat('d F Y') }}</dd>
                    </div>
                    @if ($pendaftaran)
                        <div class="flex items-center justify-between gap-2 border-t border-border pt-2">
                            <dt class="text-muted">{{ __('site.admin.menu.paket') }}</dt>
                            <dd class="font-semibold text-ink">{{ $pendaftaran->jadwal?->paket?->nama_paket }} ({{ $pendaftaran->tipe_kamar }})</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_biaya') }}</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ rupiah($pendaftaran->total_biaya) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jamaah.pendaftaran_detail.total_dibayar') }}</dt>
                            <dd class="font-semibold text-status-ok tabular-nums">{{ rupiah($totalDibayarSah) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted">{{ __('site.jamaah.cards.sisa_tagihan') }}</dt>
                            <dd class="font-bold text-brand-600 tabular-nums">{{ rupiah($sisaTagihan) }}</dd>
                        </div>
                    @endif
                </dl>
            </x-card>

            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-ink">{{ __('site.admin.konfirmasi.bukti_title') }}</h2>
                    <div class="flex flex-wrap items-center gap-2">
                        <a
                            href="{{ $buktiUrl }}"
                            target="_blank"
                            class="inline-flex min-h-[38px] items-center gap-1.5 rounded-pill border border-border bg-surface-2 px-3.5 text-xs font-semibold text-brand-600 hover:bg-brand-50"
                        >
                            <x-icons.eye class="h-3.5 w-3.5" />
                            <span>{{ __('site.admin.konfirmasi.buka_bukti_tab') }}</span>
                        </a>
                        <a
                            href="{{ route('admin.berkas.show', ['jenis' => 'konfirmasi', 'id' => $konfirmasi->id, 'download' => 1]) }}"
                            class="inline-flex min-h-[38px] items-center gap-1.5 rounded-pill border border-border bg-surface px-3.5 text-xs font-semibold text-ink hover:bg-surface-2"
                        >
                            <x-icons.download class="h-3.5 w-3.5" />
                            <span>{{ __('site.admin.actions.unduh') }}</span>
                        </a>
                    </div>
                </div>

                @if ($isGambarBukti)
                    <div class="mt-4 overflow-hidden rounded-mini border border-border bg-surface-2 p-2">
                        <img src="{{ $buktiUrl }}" alt="{{ __('site.admin.konfirmasi.bukti_title') }}" class="mx-auto max-h-96 rounded-micro object-contain">
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Kolom Kanan: Panel Keputusan Admin (Setujui / Tolak) --}}
        <div class="lg:col-span-5">
            <x-card>
                @if ($konfirmasi->status === 'Menunggu')
                    <h2 class="text-base font-bold text-ink">{{ __('site.admin.actions.periksa') }}</h2>

                    <form method="POST" action="{{ route('admin.konfirmasi.setujui', $konfirmasi) }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="catatan-setujui" class="block text-xs font-semibold text-ink">
                                {{ __('site.admin.konfirmasi.catatan_label') }}
                            </label>
                            <textarea
                                id="catatan-setujui"
                                name="catatan_admin"
                                rows="3"
                                placeholder="{{ __('site.admin.konfirmasi.catatan_placeholder') }}"
                                class="mt-1.5 w-full rounded-input border-border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted focus:border-brand-500 focus:ring-brand-500"
                            >{{ old('catatan_admin') }}</textarea>
                        </div>

                        <div class="flex flex-col gap-2.5">
                            <x-button type="submit" variant="blue" class="w-full">
                                <x-icons.check class="h-4 w-4" />
                                <span>{{ __('site.admin.actions.setujui') }}</span>
                            </x-button>

                            <x-button
                                type="button"
                                variant="ghost"
                                x-data=""
                                @click="$dispatch('open-modal', 'modal-tolak-konfirmasi')"
                                class="w-full text-status-bad"
                            >
                                <x-icons.x class="h-4 w-4" />
                                <span>{{ __('site.admin.actions.tolak') }}</span>
                            </x-button>
                        </div>
                    </form>

                    {{-- Modal Konfirmasi Tolak --}}
                    <x-modal name="modal-tolak-konfirmasi" maxWidth="md">
                        <h3 class="text-lg font-bold text-ink">{{ __('site.admin.actions.tolak') }} #{{ $konfirmasi->id }}</h3>
                        <form method="POST" action="{{ route('admin.konfirmasi.tolak', $konfirmasi) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="catatan-tolak" class="block text-xs font-semibold text-ink">
                                    {{ __('site.admin.konfirmasi.catatan_label') }}
                                </label>
                                <textarea
                                    id="catatan-tolak"
                                    name="catatan_admin"
                                    rows="3"
                                    placeholder="{{ __('site.admin.konfirmasi.catatan_placeholder') }}"
                                    class="mt-1.5 w-full rounded-input border-border bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-brand-500"
                                ></textarea>
                            </div>

                            <div class="flex justify-end gap-2">
                                <x-button type="button" variant="ghost" size="sm" @click="$dispatch('close')">
                                    {{ __('site.admin.actions.batal') }}
                                </x-button>
                                <button
                                    type="submit"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-pill bg-status-bad px-5 text-sm font-semibold text-surface transition hover:opacity-90"
                                >
                                    {{ __('site.admin.actions.tolak') }}
                                </button>
                            </div>
                        </form>
                    </x-modal>
                @else
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-muted">{{ __('site.admin.konfirmasi.col_status') }}</span>
                            <x-badge-status :status="$konfirmasi->status" />
                        </div>

                        <p class="text-sm text-muted">
                            {{ __('site.admin.konfirmasi.sudah_diproses', ['status' => $konfirmasi->status]) }}
                        </p>

                        @if ($konfirmasi->catatan_admin)
                            <div class="rounded-mini border border-border bg-surface-2 p-3.5 text-xs">
                                <p class="font-semibold text-ink">{{ __('site.jamaah.pembayaran.col_catatan') }}</p>
                                <p class="mt-1 text-muted">{{ $konfirmasi->catatan_admin }}</p>
                            </div>
                        @endif

                        @if ($konfirmasi->pembayaran)
                            <x-button variant="blue" :href="route('admin.pembayaran.kuitansi', $konfirmasi->pembayaran)" class="w-full">
                                <x-icons.printer class="h-4 w-4" />
                                <span>{{ __('site.admin.konfirmasi.lihat_kuitansi') }} ({{ $konfirmasi->pembayaran->no_kuitansi }})</span>
                            </x-button>
                        @endif
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-admin-layout>
