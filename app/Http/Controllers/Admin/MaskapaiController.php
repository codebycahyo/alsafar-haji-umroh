<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaskapaiRequest;
use App\Models\Maskapai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaskapaiController extends Controller
{
    use HandlesAdminCrud;

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());

        $items = Maskapai::query()
            ->withCount('jadwal')
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_maskapai', 'like', $like)
                        ->orWhere('kode_iata', 'like', $like);
                });
            })
            ->orderBy('nama_maskapai')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (Maskapai $m) => [
            'cells' => [
                ['text' => $m->kode_iata, 'mono' => true],
                ['text' => $m->nama_maskapai],
                ['text' => (string) $m->jadwal_count, 'mono' => true],
            ],
            'edit_url' => route('admin.maskapai.edit', $m),
            'delete_url' => route('admin.maskapai.destroy', $m),
            'delete_label' => "{$m->kode_iata} · {$m->nama_maskapai}",
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.maskapai'),
            'indexUrl' => route('admin.maskapai.index'),
            'createUrl' => route('admin.maskapai.create'),
            'kataKunci' => $kataKunci,
            'columns' => [
                __('site.admin.fields.maskapai.kode_iata'),
                __('site.admin.fields.maskapai.nama_maskapai'),
                __('site.admin.fields.umum.jumlah_jadwal'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.maskapai')]),
            'backUrl' => route('admin.maskapai.index'),
            'actionUrl' => route('admin.maskapai.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(MaskapaiRequest $request): RedirectResponse
    {
        Maskapai::create($request->validated());

        return redirect()
            ->route('admin.maskapai.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Maskapai $maskapai): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.maskapai')]),
            'backUrl' => route('admin.maskapai.index'),
            'actionUrl' => route('admin.maskapai.update', $maskapai),
            'method' => 'PUT',
            'fields' => $this->buildFields($maskapai),
        ]);
    }

    public function update(MaskapaiRequest $request, Maskapai $maskapai): RedirectResponse
    {
        $maskapai->update($request->validated());

        return redirect()
            ->route('admin.maskapai.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Maskapai $maskapai): RedirectResponse
    {
        return $this->hapusDenganAman($maskapai, 'admin.maskapai.index');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Maskapai $maskapai = null): array
    {
        return [
            [
                'name' => 'kode_iata',
                'label' => __('site.admin.fields.maskapai.kode_iata'),
                'value' => $maskapai?->kode_iata,
                'required' => true,
                'attrs' => ['maxlength' => '2'],
            ],
            [
                'name' => 'nama_maskapai',
                'label' => __('site.admin.fields.maskapai.nama_maskapai'),
                'value' => $maskapai?->nama_maskapai,
                'required' => true,
            ],
        ];
    }
}
