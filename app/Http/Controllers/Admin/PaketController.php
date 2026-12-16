<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaketRequest;
use App\Models\Paket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaketController extends Controller
{
    use HandlesAdminCrud;

    private const JENIS = [
        'Umrah Reguler' => 'Umrah Reguler',
        'Umrah Plus' => 'Umrah Plus',
        'Haji Khusus' => 'Haji Khusus',
        'Haji Reguler' => 'Haji Reguler',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $jenis = $request->string('jenis')->toString();

        $items = Paket::query()
            ->withCount('jadwal')
            ->when(array_key_exists($jenis, self::JENIS), fn ($q) => $q->where('jenis_paket', $jenis))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_paket', 'like', $like)
                        ->orWhere('kode_paket', 'like', $like);
                });
            })
            ->orderBy('id_paket')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (Paket $p) => [
            'cells' => [
                [
                    'text' => $p->nama_paket,
                    'sub' => $p->kode_paket,
                    'image_url' => $p->gambar ? Storage::url($p->gambar) : null,
                ],
                ['badge' => $p->jenis_paket],
                ['text' => __('site.paket.durasi', ['hari' => $p->durasi_hari]), 'mono' => true],
                ['text' => rupiah($p->harga_paket), 'mono' => true],
                ['text' => (string) $p->jadwal_count, 'mono' => true],
            ],
            'edit_url' => route('admin.paket.edit', $p),
            'delete_url' => route('admin.paket.destroy', $p),
            'delete_label' => "{$p->kode_paket} · {$p->nama_paket}",
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.paket'),
            'indexUrl' => route('admin.paket.index'),
            'createUrl' => route('admin.paket.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'jenis',
                    'label' => __('site.admin.fields.paket.jenis_paket'),
                    'value' => $jenis,
                    'options' => self::JENIS,
                ],
            ],
            'columns' => [
                __('site.admin.fields.paket.nama_paket'),
                __('site.admin.fields.paket.jenis_paket'),
                __('site.admin.fields.paket.durasi_hari'),
                __('site.admin.fields.paket.harga_paket'),
                __('site.admin.fields.umum.jumlah_jadwal'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.paket')]),
            'backUrl' => route('admin.paket.index'),
            'actionUrl' => route('admin.paket.store'),
            'method' => 'POST',
            'hasUpload' => true,
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(PaketRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambarTervalidasi(
                $request->file('gambar'),
                'paket',
                'public',
                'gambar'
            );
        }

        Paket::create($data);

        return redirect()
            ->route('admin.paket.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Paket $paket): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.paket')]),
            'backUrl' => route('admin.paket.index'),
            'actionUrl' => route('admin.paket.update', $paket),
            'method' => 'PUT',
            'hasUpload' => true,
            'fields' => $this->buildFields($paket),
        ]);
    }

    public function update(PaketRequest $request, Paket $paket): RedirectResponse
    {
        $data = $request->safe()->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambarTervalidasi(
                $request->file('gambar'),
                'paket',
                'public',
                'gambar',
                $paket->gambar
            );
        }

        $paket->update($data);

        return redirect()
            ->route('admin.paket.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Paket $paket): RedirectResponse
    {
        $gambarLama = $paket->gambar;

        return $this->hapusDenganAman($paket, 'admin.paket.index', function () use ($gambarLama) {
            if ($gambarLama && Storage::disk('public')->exists($gambarLama)) {
                Storage::disk('public')->delete($gambarLama);
            }
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Paket $paket = null): array
    {
        return [
            [
                'name' => 'kode_paket',
                'label' => __('site.admin.fields.paket.kode_paket'),
                'value' => $paket?->kode_paket,
                'required' => true,
            ],
            [
                'name' => 'jenis_paket',
                'label' => __('site.admin.fields.paket.jenis_paket'),
                'type' => 'select',
                'options' => self::JENIS,
                'value' => $paket?->jenis_paket,
                'required' => true,
            ],
            [
                'name' => 'nama_paket',
                'label' => __('site.admin.fields.paket.nama_paket'),
                'value' => $paket?->nama_paket,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'harga_paket',
                'label' => __('site.admin.fields.paket.harga_paket'),
                'type' => 'number',
                'value' => $paket ? (float) $paket->harga_paket : null,
                'help' => __('site.admin.fields.paket.harga_help'),
                'required' => true,
                'attrs' => ['min' => '0', 'step' => '1000'],
            ],
            [
                'name' => 'estimasi_biaya',
                'label' => __('site.admin.fields.paket.estimasi_biaya'),
                'type' => 'number',
                'value' => $paket?->estimasi_biaya !== null ? (float) $paket->estimasi_biaya : null,
                'attrs' => ['min' => '0', 'step' => '1000'],
            ],
            [
                'name' => 'durasi_hari',
                'label' => __('site.admin.fields.paket.durasi_hari'),
                'type' => 'number',
                'value' => $paket?->durasi_hari,
                'required' => true,
                'attrs' => ['min' => '1', 'max' => '365'],
            ],
            [
                'name' => 'fasilitas',
                'label' => __('site.admin.fields.paket.fasilitas'),
                'type' => 'textarea',
                'value' => $paket?->fasilitas,
            ],
            [
                'name' => 'gambar',
                'label' => __('site.admin.fields.paket.gambar'),
                'type' => 'file',
                'accept' => '.jpg,.jpeg,.png,.webp',
                'help' => __('site.admin.fields.paket.gambar_help'),
                'current_image' => $paket?->gambar ? Storage::url($paket->gambar) : null,
            ],
        ];
    }
}
