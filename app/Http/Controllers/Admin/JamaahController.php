<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JamaahRequest;
use App\Models\Jamaah;
use App\Services\DokumenService;
use App\Services\KodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class JamaahController extends Controller
{
    use HandlesAdminCrud;

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $jk = $request->string('jk')->toString();

        $items = Jamaah::query()
            ->withCount('pendaftaran')
            ->when(in_array($jk, ['L', 'P'], true), fn ($q) => $q->where('jenis_kelamin', $jk))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_lengkap', 'like', $like)
                        ->orWhere('id_jamaah', 'like', $like)
                        ->orWhere('no_hp', 'like', $like);
                });
            })
            ->orderBy('id_jamaah')
            ->paginate(12)
            ->withQueryString();

        // NIK dan nomor paspor WAJIB disamarkan (mask) pada tabel daftar (ARCHITECTURE.md)
        $rows = $items->map(fn (Jamaah $j) => [
            'cells' => [
                [
                    'text' => $j->nama_lengkap,
                    'sub' => $j->id_jamaah,
                    'image_url' => $j->foto ? route('admin.berkas.show', ['jenis' => 'foto', 'id' => $j->id_jamaah]) : null,
                ],
                ['text' => mask_tengah($j->nik, 4, 4), 'sub' => mask_tengah($j->no_paspor, 2, 2), 'mono' => true],
                ['text' => $j->no_hp, 'mono' => true],
                ['text' => (string) $j->poin_loyalitas, 'mono' => true],
                ['text' => (string) $j->pendaftaran_count, 'mono' => true],
            ],
            'show_url' => route('admin.jamaah.show', $j),
            'edit_url' => route('admin.jamaah.edit', $j),
            'delete_url' => route('admin.jamaah.destroy', $j),
            'delete_label' => "{$j->id_jamaah} · {$j->nama_lengkap}",
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.jamaah'),
            'indexUrl' => route('admin.jamaah.index'),
            'createUrl' => route('admin.jamaah.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'jk',
                    'label' => __('site.admin.fields.jamaah.jenis_kelamin'),
                    'value' => $jk,
                    'options' => [
                        'L' => __('site.auth.fields.jenis_kelamin_l'),
                        'P' => __('site.auth.fields.jenis_kelamin_p'),
                    ],
                ],
            ],
            'columns' => [
                __('site.admin.fields.jamaah.nama_lengkap'),
                __('site.admin.fields.jamaah.nik').' / Paspor',
                __('site.admin.fields.jamaah.no_hp'),
                __('site.admin.fields.jamaah.poin_loyalitas'),
                __('site.admin.entitas.pendaftaran'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.jamaah')]),
            'backUrl' => route('admin.jamaah.index'),
            'actionUrl' => route('admin.jamaah.store'),
            'method' => 'POST',
            'hasUpload' => true,
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(JamaahRequest $request, KodeGenerator $kodeGenerator): RedirectResponse
    {
        $data = $request->safe()->except('foto');
        $data['no_paspor'] = $data['no_paspor'] ?: null;
        $data['status_keluarga'] = $data['status_keluarga'] ?: null;

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanGambarTervalidasi(
                $request->file('foto'),
                'jamaah/foto',
                'local',
                'foto'
            );
        }

        try {
            DB::transaction(function () use ($data, $kodeGenerator) {
                $data['id_jamaah'] = $kodeGenerator->idJamaah();
                Jamaah::create($data);
            });
        } catch (\Throwable $e) {
            if (! empty($data['foto'])) {
                Storage::disk('local')->delete($data['foto']);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.jamaah.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function show(Jamaah $jamaah, DokumenService $dokumenService): View
    {
        $jamaah->load(['pendaftaran.jadwal.paket', 'user']);

        return view('admin.jamaah.show', [
            'jamaah' => $jamaah,
            'dokumenList' => $dokumenService->daftarUntukJamaah($jamaah),
        ]);
    }

    public function edit(Jamaah $jamaah): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.jamaah')]),
            'backUrl' => route('admin.jamaah.index'),
            'actionUrl' => route('admin.jamaah.update', $jamaah),
            'method' => 'PUT',
            'hasUpload' => true,
            'fields' => $this->buildFields($jamaah),
        ]);
    }

    public function update(JamaahRequest $request, Jamaah $jamaah): RedirectResponse
    {
        $data = $request->safe()->except('foto');
        $data['no_paspor'] = $data['no_paspor'] ?: null;
        $data['status_keluarga'] = $data['status_keluarga'] ?: null;

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanGambarTervalidasi(
                $request->file('foto'),
                'jamaah/foto',
                'local',
                'foto',
                $jamaah->foto
            );
        }

        $jamaah->update($data);

        return redirect()
            ->route('admin.jamaah.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Jamaah $jamaah): RedirectResponse
    {
        $fotoLama = $jamaah->foto;

        return $this->hapusDenganAman($jamaah, 'admin.jamaah.index', function () use ($fotoLama) {
            if ($fotoLama && Storage::disk('local')->exists($fotoLama)) {
                Storage::disk('local')->delete($fotoLama);
            }
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Jamaah $jamaah = null): array
    {
        return [
            [
                'name' => 'nama_lengkap',
                'label' => __('site.admin.fields.jamaah.nama_lengkap'),
                'value' => $jamaah?->nama_lengkap,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'nik',
                'label' => __('site.admin.fields.jamaah.nik'),
                'value' => $jamaah?->nik,
                'required' => true,
                'attrs' => ['maxlength' => '16', 'inputmode' => 'numeric'],
            ],
            [
                'name' => 'no_paspor',
                'label' => __('site.admin.fields.jamaah.no_paspor'),
                'value' => $jamaah?->no_paspor,
            ],
            [
                'name' => 'jenis_kelamin',
                'label' => __('site.admin.fields.jamaah.jenis_kelamin'),
                'type' => 'select',
                'options' => [
                    'L' => __('site.auth.fields.jenis_kelamin_l'),
                    'P' => __('site.auth.fields.jenis_kelamin_p'),
                ],
                'value' => $jamaah?->jenis_kelamin,
                'required' => true,
            ],
            [
                'name' => 'tgl_lahir',
                'label' => __('site.admin.fields.jamaah.tgl_lahir'),
                'type' => 'date',
                'value' => $jamaah?->tgl_lahir?->format('Y-m-d'),
                'required' => true,
            ],
            [
                'name' => 'status_pernikahan',
                'label' => __('site.admin.fields.jamaah.status_pernikahan'),
                'type' => 'select',
                'options' => [
                    'Belum Menikah' => 'Belum Menikah',
                    'Menikah' => 'Menikah',
                    'Cerai' => 'Cerai',
                ],
                'value' => $jamaah?->status_pernikahan ?? 'Belum Menikah',
                'required' => true,
            ],
            [
                'name' => 'status_keluarga',
                'label' => __('site.admin.fields.jamaah.status_keluarga'),
                'value' => $jamaah?->status_keluarga,
            ],
            [
                'name' => 'no_hp',
                'label' => __('site.admin.fields.jamaah.no_hp'),
                'type' => 'tel',
                'value' => $jamaah?->no_hp,
                'required' => true,
            ],
            [
                'name' => 'poin_loyalitas',
                'label' => __('site.admin.fields.jamaah.poin_loyalitas'),
                'type' => 'number',
                'value' => $jamaah?->poin_loyalitas ?? 0,
                'help' => __('site.admin.fields.jamaah.poin_help'),
                'required' => true,
                'attrs' => ['min' => '0'],
            ],
            [
                'name' => 'foto',
                'label' => __('site.admin.fields.jamaah.foto'),
                'type' => 'file',
                'accept' => '.jpg,.jpeg,.png,.webp',
                'help' => __('site.admin.fields.jamaah.foto_help'),
                'current_image' => $jamaah?->foto ? route('admin.berkas.show', ['jenis' => 'foto', 'id' => $jamaah->id_jamaah]) : null,
            ],
        ];
    }
}
