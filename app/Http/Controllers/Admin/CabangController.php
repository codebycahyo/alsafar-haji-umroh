<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CabangRequest;
use App\Models\Cabang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabangController extends Controller
{
    use HandlesAdminCrud;

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());

        $items = Cabang::query()
            ->withCount('staffAgen')
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_cabang', 'like', $like)
                        ->orWhere('kode_cabang', 'like', $like)
                        ->orWhere('kota', 'like', $like);
                });
            })
            ->orderBy('id_cabang')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (Cabang $c) => [
            'cells' => [
                ['text' => $c->kode_cabang, 'mono' => true],
                ['text' => $c->nama_cabang, 'sub' => $c->alamat],
                ['text' => $c->kota],
                ['text' => (string) $c->staff_agen_count, 'mono' => true],
            ],
            'edit_url' => route('admin.cabang.edit', $c),
            'delete_url' => route('admin.cabang.destroy', $c),
            'delete_label' => "{$c->kode_cabang} · {$c->nama_cabang}",
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.cabang'),
            'indexUrl' => route('admin.cabang.index'),
            'createUrl' => route('admin.cabang.create'),
            'kataKunci' => $kataKunci,
            'columns' => [
                __('site.admin.fields.cabang.kode_cabang'),
                __('site.admin.fields.cabang.nama_cabang'),
                __('site.admin.fields.cabang.kota'),
                __('site.admin.fields.umum.jumlah_staff'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.cabang')]),
            'backUrl' => route('admin.cabang.index'),
            'actionUrl' => route('admin.cabang.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(CabangRequest $request): RedirectResponse
    {
        Cabang::create($request->validated());

        return redirect()
            ->route('admin.cabang.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Cabang $cabang): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.cabang')]),
            'backUrl' => route('admin.cabang.index'),
            'actionUrl' => route('admin.cabang.update', $cabang),
            'method' => 'PUT',
            'fields' => $this->buildFields($cabang),
        ]);
    }

    public function update(CabangRequest $request, Cabang $cabang): RedirectResponse
    {
        $cabang->update($request->validated());

        return redirect()
            ->route('admin.cabang.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Cabang $cabang): RedirectResponse
    {
        return $this->hapusDenganAman($cabang, 'admin.cabang.index');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Cabang $cabang = null): array
    {
        return [
            [
                'name' => 'kode_cabang',
                'label' => __('site.admin.fields.cabang.kode_cabang'),
                'value' => $cabang?->kode_cabang,
                'required' => true,
            ],
            [
                'name' => 'kota',
                'label' => __('site.admin.fields.cabang.kota'),
                'value' => $cabang?->kota,
                'required' => true,
            ],
            [
                'name' => 'nama_cabang',
                'label' => __('site.admin.fields.cabang.nama_cabang'),
                'value' => $cabang?->nama_cabang,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'alamat',
                'label' => __('site.admin.fields.cabang.alamat'),
                'type' => 'textarea',
                'value' => $cabang?->alamat,
            ],
        ];
    }
}
