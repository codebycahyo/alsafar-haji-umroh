<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MuthawwifRequest;
use App\Models\Muthawwif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MuthawwifController extends Controller
{
    use HandlesAdminCrud;

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());

        $items = Muthawwif::query()
            ->withCount('jadwal')
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_muthawwif', 'like', $like)
                        ->orWhere('bahasa', 'like', $like);
                });
            })
            ->orderBy('nama_muthawwif')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (Muthawwif $m) => [
            'cells' => [
                ['text' => $m->nama_muthawwif],
                ['text' => $m->bahasa],
                ['text' => $m->no_hp, 'mono' => true],
                ['text' => (string) $m->jadwal_count, 'mono' => true],
            ],
            'edit_url' => route('admin.muthawwif.edit', $m),
            'delete_url' => route('admin.muthawwif.destroy', $m),
            'delete_label' => $m->nama_muthawwif,
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.muthawwif'),
            'indexUrl' => route('admin.muthawwif.index'),
            'createUrl' => route('admin.muthawwif.create'),
            'kataKunci' => $kataKunci,
            'columns' => [
                __('site.admin.fields.muthawwif.nama_muthawwif'),
                __('site.admin.fields.muthawwif.bahasa'),
                __('site.admin.fields.muthawwif.no_hp'),
                __('site.admin.fields.umum.jumlah_jadwal'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.muthawwif')]),
            'backUrl' => route('admin.muthawwif.index'),
            'actionUrl' => route('admin.muthawwif.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(MuthawwifRequest $request): RedirectResponse
    {
        Muthawwif::create($request->validated());

        return redirect()
            ->route('admin.muthawwif.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Muthawwif $muthawwif): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.muthawwif')]),
            'backUrl' => route('admin.muthawwif.index'),
            'actionUrl' => route('admin.muthawwif.update', $muthawwif),
            'method' => 'PUT',
            'fields' => $this->buildFields($muthawwif),
        ]);
    }

    public function update(MuthawwifRequest $request, Muthawwif $muthawwif): RedirectResponse
    {
        $muthawwif->update($request->validated());

        return redirect()
            ->route('admin.muthawwif.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Muthawwif $muthawwif): RedirectResponse
    {
        return $this->hapusDenganAman($muthawwif, 'admin.muthawwif.index');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Muthawwif $muthawwif = null): array
    {
        return [
            [
                'name' => 'nama_muthawwif',
                'label' => __('site.admin.fields.muthawwif.nama_muthawwif'),
                'value' => $muthawwif?->nama_muthawwif,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'bahasa',
                'label' => __('site.admin.fields.muthawwif.bahasa'),
                'value' => $muthawwif?->bahasa,
                'required' => true,
            ],
            [
                'name' => 'no_hp',
                'label' => __('site.admin.fields.muthawwif.no_hp'),
                'type' => 'tel',
                'value' => $muthawwif?->no_hp,
                'required' => true,
            ],
        ];
    }
}
