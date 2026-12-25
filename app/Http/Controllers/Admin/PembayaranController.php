<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\StaffAgen;
use App\Services\PembayaranService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    private const STATUS = [
        'Sah' => 'Sah',
        'Batal' => 'Batal',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();

        $items = Pembayaran::query()
            ->with(['pendaftaran.jamaah', 'staff'])
            ->when(array_key_exists($status, self::STATUS), fn ($q) => $q->where('status_pembayaran', $status))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('no_kuitansi', 'like', $like)
                        ->orWhere('no_pendaftaran', 'like', $like)
                        ->orWhereHas('pendaftaran.jamaah', fn ($jq) => $jq->where('nama_lengkap', 'like', $like));
                });
            })
            ->orderByDesc('tgl_bayar')
            ->orderByDesc('id_pembayaran')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(function (Pembayaran $b) {
            $custom = [
                [
                    'label' => __('site.admin.crud.kuitansi'),
                    'url' => route('admin.pembayaran.kuitansi', $b),
                ],
            ];

            if ($b->bukti_bayar) {
                $custom[] = [
                    'label' => __('site.admin.crud.bukti'),
                    'url' => route('admin.berkas.show', ['jenis' => 'pembayaran', 'id' => $b->id_pembayaran]),
                    'target' => '_blank',
                ];
                $custom[] = [
                    'label' => __('site.admin.actions.unduh'),
                    'url' => route('admin.berkas.show', ['jenis' => 'pembayaran', 'id' => $b->id_pembayaran, 'download' => 1]),
                ];
            }

            if ($b->status_pembayaran === 'Sah') {
                $custom[] = [
                    'label' => __('site.admin.crud.batalkan'),
                    'url' => route('admin.pembayaran.batalkan', $b),
                    'method' => 'POST',
                    'tone' => 'danger',
                    'confirm' => __('site.admin.crud.konfirmasi_batal_pembayaran'),
                ];
            }

            return [
                'cells' => [
                    ['text' => $b->no_kuitansi, 'sub' => $b->tgl_bayar?->translatedFormat('d M Y, H:i'), 'mono' => true],
                    ['text' => $b->no_pendaftaran, 'sub' => $b->pendaftaran?->jamaah?->nama_lengkap, 'mono' => true],
                    ['text' => rupiah($b->nominal_bayar), 'sub' => $b->metode, 'mono' => true],
                    ['text' => $b->staff?->nama_staff ?? '-'],
                    ['badge' => $b->status_pembayaran],
                ],
                'custom_actions' => $custom,
                'edit_url' => route('admin.pembayaran.edit', $b),
                // R14: pembayaran tidak pernah dihapus fisik, hanya dibatalkan
                'delete_url' => null,
                'delete_label' => $b->no_kuitansi,
            ];
        })->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.pembayaran'),
            'indexUrl' => route('admin.pembayaran.index'),
            'createUrl' => route('admin.pembayaran.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'status',
                    'label' => __('site.admin.fields.pembayaran.status_pembayaran'),
                    'value' => $status,
                    'options' => self::STATUS,
                ],
            ],
            'columns' => [
                __('site.admin.fields.pembayaran.no_kuitansi'),
                __('site.admin.fields.pembayaran.no_pendaftaran'),
                __('site.admin.fields.pembayaran.nominal_bayar'),
                __('site.admin.fields.pembayaran.id_staff'),
                __('site.admin.fields.pembayaran.status_pembayaran'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(PembayaranService $pembayaranService): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.pembayaran')]),
            'backUrl' => route('admin.pembayaran.index'),
            'actionUrl' => route('admin.pembayaran.store'),
            'method' => 'POST',
            'hasUpload' => true,
            'fields' => $this->buildFields(null, $pembayaranService),
        ]);
    }

    public function store(
        PembayaranRequest $request,
        PembayaranService $pembayaranService,
    ): RedirectResponse {
        $validated = $request->validated();
        $pendaftaran = Pendaftaran::findOrFail($validated['no_pendaftaran']);

        $pembayaran = $pembayaranService->catatManual(
            pendaftaran: $pendaftaran,
            nominal: $validated['nominal_bayar'],
            metode: (string) $validated['metode'],
            idStaff: (int) $validated['id_staff'],
            tglBayar: (string) $validated['tgl_bayar'],
            bukti: $request->file('bukti_bayar'),
        );

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', __('site.admin.crud.pembayaran_dicatat', ['no' => $pembayaran->no_kuitansi]));
    }

    public function edit(Pembayaran $pembayaran, PembayaranService $pembayaranService): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => $pembayaran->no_kuitansi]),
            'backUrl' => route('admin.pembayaran.index'),
            'actionUrl' => route('admin.pembayaran.update', $pembayaran),
            'method' => 'PUT',
            'hasUpload' => true,
            'fields' => $this->buildFields($pembayaran, $pembayaranService),
        ]);
    }

    public function update(PembayaranRequest $request, Pembayaran $pembayaran): RedirectResponse
    {
        $validated = $request->validated();
        $updateData = [
            'metode' => (string) $validated['metode'],
            'id_staff' => (int) $validated['id_staff'],
            'tgl_bayar' => Carbon::parse((string) $validated['tgl_bayar']),
        ];

        if ($request->hasFile('bukti_bayar')) {
            $bukti = $request->file('bukti_bayar');

            if (preg_match('/\.(php\d*|phtml|phar|exe|sh|bat|cmd|js|html?)\./i', $bukti->getClientOriginalName())) {
                throw ValidationException::withMessages(['bukti_bayar' => __('site.messages.berkas_tidak_valid')]);
            }

            $realPath = $bukti->getRealPath();
            $detectedMime = $realPath ? (new \finfo(FILEINFO_MIME_TYPE))->file($realPath) : false;
            if (! in_array($detectedMime, ['application/pdf', 'image/jpeg', 'image/png'], true)) {
                throw ValidationException::withMessages(['bukti_bayar' => __('site.messages.berkas_tidak_valid')]);
            }

            $oldPath = $pembayaran->bukti_bayar;
            $updateData['bukti_bayar'] = $bukti->store("bukti/{$pembayaran->no_pendaftaran}", 'local');

            if ($oldPath && Storage::disk('local')->exists($oldPath)) {
                Storage::disk('local')->delete($oldPath);
            }
        }

        $pembayaran->update($updateData);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function batalkan(
        Pembayaran $pembayaran,
        PembayaranService $pembayaranService,
    ): RedirectResponse {
        $pembayaranService->batalkanPembayaran($pembayaran);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', __('site.admin.crud.pembayaran_dibatalkan', ['no' => $pembayaran->no_kuitansi]));
    }

    /**
     * R14: bahkan bila endpoint DELETE dipanggil langsung, hanya membatalkan status tanpa menghapus baris.
     */
    public function destroy(
        Pembayaran $pembayaran,
        PembayaranService $pembayaranService,
    ): RedirectResponse {
        return $this->batalkan($pembayaran, $pembayaranService);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Pembayaran $pembayaran, PembayaranService $pembayaranService): array
    {
        $fields = [];

        if (! $pembayaran) {
            $opsiPendaftaran = Pendaftaran::query()
                ->with('jamaah')
                ->where('status_pendaftaran', '<>', 'Batal')
                ->orderByDesc('no_pendaftaran')
                ->get()
                ->mapWithKeys(function (Pendaftaran $p) use ($pembayaranService) {
                    $sisa = rupiah($pembayaranService->sisaTagihan($p));
                    $labelSisa = __('site.admin.fields.pembayaran.sisa', ['sisa' => $sisa]);

                    return [$p->no_pendaftaran => "{$p->no_pendaftaran} · {$p->jamaah?->nama_lengkap} ({$labelSisa})"];
                })
                ->all();

            $fields[] = [
                'name' => 'no_pendaftaran',
                'label' => __('site.admin.fields.pembayaran.no_pendaftaran'),
                'type' => 'select',
                'options' => $opsiPendaftaran,
                'required' => true,
                'span' => 2,
            ];

            $fields[] = [
                'name' => 'nominal_bayar',
                'label' => __('site.admin.fields.pembayaran.nominal_bayar'),
                'type' => 'number',
                'required' => true,
                'attrs' => ['min' => '10000', 'step' => '1000'],
            ];
        }

        $opsiStaff = StaffAgen::query()
            ->orderBy('nama_staff')
            ->get()
            ->mapWithKeys(fn (StaffAgen $s) => [$s->id_staff => "{$s->nama_staff} ({$s->jabatan})"])
            ->all();

        $fields[] = [
            'name' => 'metode',
            'label' => __('site.admin.fields.pembayaran.metode'),
            'type' => 'select',
            'options' => array_combine(PembayaranService::METODE, PembayaranService::METODE),
            'value' => $pembayaran?->metode ?? 'Transfer Bank',
            'required' => true,
        ];

        $fields[] = [
            'name' => 'id_staff',
            'label' => __('site.admin.fields.pembayaran.id_staff'),
            'type' => 'select',
            'options' => $opsiStaff,
            'value' => $pembayaran?->id_staff ?? auth()->user()?->id_staff,
            'required' => true,
        ];

        $fields[] = [
            'name' => 'tgl_bayar',
            'label' => __('site.admin.fields.pembayaran.tgl_bayar'),
            'type' => 'datetime-local',
            'value' => ($pembayaran?->tgl_bayar ?? now())->format('Y-m-d\TH:i'),
            'required' => true,
        ];

        $fields[] = [
            'name' => 'bukti_bayar',
            'label' => __('site.admin.fields.pembayaran.bukti_bayar'),
            'type' => 'file',
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'help' => __('site.jamaah.dokumen.help'),
            'current_file_url' => $pembayaran?->bukti_bayar
                ? route('admin.berkas.show', ['jenis' => 'pembayaran', 'id' => $pembayaran->id_pembayaran])
                : null,
        ];

        return $fields;
    }
}
