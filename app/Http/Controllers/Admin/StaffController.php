<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StaffRequest;
use App\Models\Cabang;
use App\Models\StaffAgen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    use HandlesAdminCrud;

    private const JABATAN = [
        'CS' => 'CS',
        'Admin' => 'Admin',
        'Marketing' => 'Marketing',
        'Agen' => 'Agen',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $jabatan = $request->string('jabatan')->toString();

        $items = StaffAgen::query()
            ->with('cabang')
            ->when(array_key_exists($jabatan, self::JABATAN), fn ($q) => $q->where('jabatan', $jabatan))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_staff', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->orderBy('id_staff')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (StaffAgen $s) => [
            'cells' => [
                ['text' => $s->nama_staff, 'sub' => $s->email],
                ['badge' => 'info', 'sub' => $s->jabatan],
                ['text' => $s->cabang?->nama_cabang ?? '-'],
                ['text' => $s->no_hp, 'mono' => true],
            ],
            'edit_url' => route('admin.staff.edit', $s),
            'delete_url' => route('admin.staff.destroy', $s),
            'delete_label' => $s->nama_staff,
        ])->all();

        // Tampilkan jabatan langsung pada sel ke-2
        foreach ($items as $i => $s) {
            $rows[$i]['cells'][1] = ['text' => $s->jabatan];
        }

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.staff'),
            'indexUrl' => route('admin.staff.index'),
            'createUrl' => route('admin.staff.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'jabatan',
                    'label' => __('site.admin.fields.staff.jabatan'),
                    'value' => $jabatan,
                    'options' => self::JABATAN,
                ],
            ],
            'columns' => [
                __('site.admin.fields.staff.nama_staff'),
                __('site.admin.fields.staff.jabatan'),
                __('site.admin.fields.staff.id_cabang'),
                __('site.admin.fields.staff.no_hp'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.staff')]),
            'backUrl' => route('admin.staff.index'),
            'actionUrl' => route('admin.staff.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(StaffRequest $request): RedirectResponse
    {
        StaffAgen::create($request->validated());

        return redirect()
            ->route('admin.staff.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(StaffAgen $staff): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.staff')]),
            'backUrl' => route('admin.staff.index'),
            'actionUrl' => route('admin.staff.update', $staff),
            'method' => 'PUT',
            'fields' => $this->buildFields($staff),
        ]);
    }

    public function update(StaffRequest $request, StaffAgen $staff): RedirectResponse
    {
        $staff->update($request->validated());

        return redirect()
            ->route('admin.staff.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(StaffAgen $staff): RedirectResponse
    {
        return $this->hapusDenganAman($staff, 'admin.staff.index');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?StaffAgen $staff = null): array
    {
        $opsiCabang = Cabang::query()
            ->orderBy('nama_cabang')
            ->pluck('nama_cabang', 'id_cabang')
            ->all();

        return [
            [
                'name' => 'nama_staff',
                'label' => __('site.admin.fields.staff.nama_staff'),
                'value' => $staff?->nama_staff,
                'required' => true,
            ],
            [
                'name' => 'jabatan',
                'label' => __('site.admin.fields.staff.jabatan'),
                'type' => 'select',
                'options' => self::JABATAN,
                'value' => $staff?->jabatan,
                'required' => true,
            ],
            [
                'name' => 'id_cabang',
                'label' => __('site.admin.fields.staff.id_cabang'),
                'type' => 'select',
                'options' => $opsiCabang,
                'value' => $staff?->id_cabang,
                'required' => true,
            ],
            [
                'name' => 'no_hp',
                'label' => __('site.admin.fields.staff.no_hp'),
                'type' => 'tel',
                'value' => $staff?->no_hp,
                'required' => true,
            ],
            [
                'name' => 'email',
                'label' => __('site.admin.fields.staff.email'),
                'type' => 'email',
                'value' => $staff?->email,
                'required' => true,
                'span' => 2,
            ],
        ];
    }
}
