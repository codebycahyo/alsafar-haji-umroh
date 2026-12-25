<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DokumenRequest;
use App\Models\DokumenJamaah;
use App\Models\Jamaah;
use App\Services\DokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DokumenController extends Controller
{
    use HandlesAdminCrud;

    private const STATUS = [
        'Belum Ada' => 'Belum Ada',
        'Menunggu Cek' => 'Menunggu Cek',
        'Valid' => 'Valid',
        'Ditolak' => 'Ditolak',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis')->toString();

        $items = DokumenJamaah::query()
            ->with('jamaah')
            ->when(array_key_exists($status, self::STATUS), fn ($q) => $q->where('status_verifikasi', $status))
            ->when(in_array($jenis, DokumenJamaah::JENIS, true), fn ($q) => $q->where('jenis_dokumen', $jenis))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('id_jamaah', 'like', $like)
                        ->orWhereHas('jamaah', fn ($jq) => $jq->where('nama_lengkap', 'like', $like));
                });
            })
            ->orderByDesc('id_dokumen')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(function (DokumenJamaah $d) {
            $custom = [];
            if ($d->file_path) {
                $custom[] = [
                    'label' => __('site.admin.actions.lihat'),
                    'url' => route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $d->id_dokumen]),
                    'target' => '_blank',
                ];
                $custom[] = [
                    'label' => __('site.admin.actions.unduh'),
                    'url' => route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $d->id_dokumen, 'download' => 1]),
                ];
            }

            if ($d->status_verifikasi === 'Menunggu Cek') {
                $custom[] = [
                    'label' => __('site.admin.crud.validasi_cepat'),
                    'url' => route('admin.dokumen.verifikasi', $d),
                    'method' => 'POST',
                    'tone' => 'ok',
                    'payload' => ['status_verifikasi' => 'Valid'],
                ];
                $custom[] = [
                    'label' => __('site.admin.actions.tolak'),
                    'url' => route('admin.dokumen.verifikasi', $d),
                    'method' => 'POST',
                    'tone' => 'danger',
                    'confirm' => "Tolak dokumen {$d->jenis_dokumen} milik {$d->id_jamaah}?",
                    'payload' => ['status_verifikasi' => 'Ditolak'],
                    'note_field' => 'catatan_verifikasi',
                    'note_label' => __('site.admin.fields.dokumen.catatan_verifikasi'),
                ];
            }

            return [
                'cells' => [
                    ['text' => $d->jamaah?->nama_lengkap ?? $d->id_jamaah, 'sub' => $d->id_jamaah, 'mono' => true],
                    ['text' => $d->jenis_dokumen],
                    ['badge' => $d->status_verifikasi, 'sub' => $d->catatan_verifikasi],
                    ['text' => $d->diunggah_at?->translatedFormat('d M Y, H:i') ?? '-', 'mono' => true],
                ],
                'custom_actions' => $custom,
                'edit_url' => route('admin.dokumen.edit', $d),
                'delete_url' => route('admin.dokumen.destroy', $d),
                'delete_label' => "{$d->jenis_dokumen} · {$d->id_jamaah}",
            ];
        })->all();

        $opsiJenis = array_combine(DokumenJamaah::JENIS, DokumenJamaah::JENIS);

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.dokumen'),
            'indexUrl' => route('admin.dokumen.index'),
            'createUrl' => route('admin.dokumen.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'status',
                    'label' => __('site.admin.fields.dokumen.status_verifikasi'),
                    'value' => $status,
                    'options' => self::STATUS,
                ],
                [
                    'name' => 'jenis',
                    'label' => __('site.admin.fields.dokumen.jenis_dokumen'),
                    'value' => $jenis,
                    'options' => $opsiJenis,
                ],
            ],
            'columns' => [
                __('site.admin.fields.dokumen.id_jamaah'),
                __('site.admin.fields.dokumen.jenis_dokumen'),
                __('site.admin.fields.dokumen.status_verifikasi'),
                __('site.admin.fields.dokumen.diunggah_at'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.dokumen')]),
            'backUrl' => route('admin.dokumen.index'),
            'actionUrl' => route('admin.dokumen.store'),
            'method' => 'POST',
            'hasUpload' => true,
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(DokumenRequest $request, DokumenService $dokumenService): RedirectResponse
    {
        $validated = $request->validated();

        $dokumen = $dokumenService->unggah(
            jamaah: (string) $validated['id_jamaah'],
            jenisDokumen: (string) $validated['jenis_dokumen'],
            berkas: $request->file('berkas'),
        );

        if (in_array($validated['status_verifikasi'], ['Valid', 'Ditolak'], true)) {
            $dokumenService->verifikasi($dokumen, $validated['status_verifikasi'], $validated['catatan_verifikasi'] ?? null);
        } elseif (! empty($validated['catatan_verifikasi'])) {
            $dokumen->update(['catatan_verifikasi' => $validated['catatan_verifikasi']]);
        }

        return redirect()
            ->route('admin.dokumen.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(DokumenJamaah $dokumen): View
    {
        $dokumen->load('jamaah');

        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => "{$dokumen->jenis_dokumen} · {$dokumen->id_jamaah}"]),
            'backUrl' => route('admin.dokumen.index'),
            'actionUrl' => route('admin.dokumen.update', $dokumen),
            'method' => 'PUT',
            'hasUpload' => true,
            'fields' => $this->buildFields($dokumen),
        ]);
    }

    public function update(
        DokumenRequest $request,
        DokumenJamaah $dokumen,
        DokumenService $dokumenService,
    ): RedirectResponse {
        $validated = $request->validated();

        if ($request->hasFile('berkas')) {
            $dokumen = $dokumenService->unggah(
                jamaah: $dokumen->id_jamaah,
                jenisDokumen: $dokumen->jenis_dokumen,
                berkas: $request->file('berkas'),
            );
        }

        if (in_array($validated['status_verifikasi'], ['Valid', 'Ditolak'], true)) {
            $dokumenService->verifikasi($dokumen, $validated['status_verifikasi'], $validated['catatan_verifikasi'] ?? null);
        } else {
            $dokumen->update([
                'status_verifikasi' => $validated['status_verifikasi'],
                'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
            ]);
        }

        return redirect()
            ->route('admin.dokumen.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function verifikasiCepat(
        Request $request,
        DokumenJamaah $dokumen,
        DokumenService $dokumenService,
    ): RedirectResponse {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:Valid,Ditolak'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        $dokumenService->verifikasi(
            $dokumen,
            (string) $validated['status_verifikasi'],
            $validated['catatan_verifikasi'] ?? null,
        );

        return redirect()
            ->route('admin.dokumen.index')
            ->with('success', __('site.admin.crud.dokumen_diverifikasi', [
                'jenis' => $dokumen->jenis_dokumen,
                'jamaah' => $dokumen->id_jamaah,
                'status' => $validated['status_verifikasi'],
            ]));
    }

    public function destroy(DokumenJamaah $dokumen): RedirectResponse
    {
        $pathLama = $dokumen->file_path;

        return $this->hapusDenganAman($dokumen, 'admin.dokumen.index', function () use ($pathLama) {
            if ($pathLama && Storage::disk('local')->exists($pathLama)) {
                Storage::disk('local')->delete($pathLama);
            }
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?DokumenJamaah $dokumen = null): array
    {
        $fields = [];

        if (! $dokumen) {
            $opsiJamaah = Jamaah::query()
                ->orderBy('id_jamaah')
                ->get()
                ->mapWithKeys(fn (Jamaah $j) => [$j->id_jamaah => "{$j->id_jamaah} · {$j->nama_lengkap}"])
                ->all();

            $fields[] = [
                'name' => 'id_jamaah',
                'label' => __('site.admin.fields.dokumen.id_jamaah'),
                'type' => 'select',
                'options' => $opsiJamaah,
                'required' => true,
            ];

            $fields[] = [
                'name' => 'jenis_dokumen',
                'label' => __('site.admin.fields.dokumen.jenis_dokumen'),
                'type' => 'select',
                'options' => array_combine(DokumenJamaah::JENIS, DokumenJamaah::JENIS),
                'required' => true,
            ];
        }

        $fields[] = [
            'name' => 'status_verifikasi',
            'label' => __('site.admin.fields.dokumen.status_verifikasi'),
            'type' => 'select',
            'options' => self::STATUS,
            'value' => $dokumen?->status_verifikasi ?? 'Menunggu Cek',
            'required' => true,
            'span' => $dokumen ? 2 : 1,
        ];

        $fields[] = [
            'name' => 'catatan_verifikasi',
            'label' => __('site.admin.fields.dokumen.catatan_verifikasi'),
            'type' => 'textarea',
            'value' => $dokumen?->catatan_verifikasi,
        ];

        $fields[] = [
            'name' => 'berkas',
            'label' => __('site.admin.fields.dokumen.berkas'),
            'type' => 'file',
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'help' => __('site.jamaah.dokumen.help'),
            'required' => $dokumen === null,
            'current_file_url' => $dokumen?->file_path
                ? route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumen->id_dokumen])
                : null,
        ];

        return $fields;
    }
}
