<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PerlengkapanRequest;
use App\Models\Pendaftaran;
use App\Models\PerlengkapanJamaah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerlengkapanController extends Controller
{
    use HandlesAdminCrud;

    private const OPSI_AMBIL = [
        'Belum Diambil' => 'Belum Diambil',
        'Sudah Diambil' => 'Sudah Diambil',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $statusKoper = $request->string('koper')->toString();

        $items = PerlengkapanJamaah::query()
            ->with(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket'])
            ->when(array_key_exists($statusKoper, self::OPSI_AMBIL), fn ($q) => $q->where('status_koper', $statusKoper))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('no_pendaftaran', 'like', $like)
                        ->orWhereHas('pendaftaran.jamaah', fn ($jq) => $jq->where('nama_lengkap', 'like', $like));
                });
            })
            ->orderByDesc('id_perlengkapan')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(function (PerlengkapanJamaah $p) {
            $belumLengkap = $p->status_koper !== 'Sudah Diambil'
                || $p->status_ihram !== 'Sudah Diambil'
                || $p->status_buku !== 'Sudah Diambil';

            $custom = [];
            if ($belumLengkap) {
                $custom[] = [
                    'label' => __('site.admin.crud.tandai_lengkap'),
                    'url' => route('admin.perlengkapan.lengkap', $p),
                    'method' => 'POST',
                    'tone' => 'ok',
                    'confirm' => __('site.admin.crud.konfirmasi_tandai_lengkap'),
                ];
            }

            return [
                'cells' => [
                    ['text' => $p->no_pendaftaran, 'sub' => $p->pendaftaran?->jamaah?->nama_lengkap, 'mono' => true],
                    ['badge' => $p->status_koper],
                    ['badge' => $p->status_ihram],
                    ['badge' => $p->status_buku],
                    ['text' => $p->tgl_ambil?->translatedFormat('d M Y') ?? '-', 'mono' => true],
                ],
                'custom_actions' => $custom,
                'edit_url' => route('admin.perlengkapan.edit', $p),
                'delete_url' => route('admin.perlengkapan.destroy', $p),
                'delete_label' => $p->no_pendaftaran,
            ];
        })->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.perlengkapan'),
            'indexUrl' => route('admin.perlengkapan.index'),
            'createUrl' => route('admin.perlengkapan.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'koper',
                    'label' => __('site.admin.fields.perlengkapan.status_koper'),
                    'value' => $statusKoper,
                    'options' => self::OPSI_AMBIL,
                ],
            ],
            'columns' => [
                __('site.admin.fields.perlengkapan.no_pendaftaran'),
                __('site.admin.fields.perlengkapan.status_koper'),
                __('site.admin.fields.perlengkapan.status_ihram'),
                __('site.admin.fields.perlengkapan.status_buku'),
                __('site.admin.fields.perlengkapan.tgl_ambil'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.perlengkapan')]),
            'backUrl' => route('admin.perlengkapan.index'),
            'actionUrl' => route('admin.perlengkapan.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(PerlengkapanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['tgl_ambil'] = $data['tgl_ambil'] ?: null;

        PerlengkapanJamaah::create($data);

        return redirect()
            ->route('admin.perlengkapan.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(PerlengkapanJamaah $perlengkapan): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => $perlengkapan->no_pendaftaran]),
            'backUrl' => route('admin.perlengkapan.index'),
            'actionUrl' => route('admin.perlengkapan.update', $perlengkapan),
            'method' => 'PUT',
            'fields' => $this->buildFields($perlengkapan),
        ]);
    }

    public function update(PerlengkapanRequest $request, PerlengkapanJamaah $perlengkapan): RedirectResponse
    {
        $data = $request->validated();
        $data['tgl_ambil'] = $data['tgl_ambil'] ?: null;

        $perlengkapan->update($data);

        return redirect()
            ->route('admin.perlengkapan.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function tandaiLengkap(PerlengkapanJamaah $perlengkapan): RedirectResponse
    {
        $perlengkapan->update([
            'status_koper' => 'Sudah Diambil',
            'status_ihram' => 'Sudah Diambil',
            'status_buku' => 'Sudah Diambil',
            'tgl_ambil' => $perlengkapan->tgl_ambil ?? today()->toDateString(),
        ]);

        return redirect()
            ->route('admin.perlengkapan.index')
            ->with('success', __('site.admin.crud.perlengkapan_dilengkapi', [
                'no' => $perlengkapan->no_pendaftaran,
            ]));
    }

    public function destroy(PerlengkapanJamaah $perlengkapan): RedirectResponse
    {
        return $this->hapusDenganAman($perlengkapan, 'admin.perlengkapan.index');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?PerlengkapanJamaah $perlengkapan = null): array
    {
        $opsiPendaftaran = Pendaftaran::query()
            ->with('jamaah')
            ->when(! $perlengkapan, fn ($q) => $q->whereDoesntHave('perlengkapan'))
            ->when($perlengkapan, fn ($q) => $q->where('no_pendaftaran', $perlengkapan->no_pendaftaran))
            ->orderByDesc('no_pendaftaran')
            ->get()
            ->mapWithKeys(fn (Pendaftaran $p) => [$p->no_pendaftaran => "{$p->no_pendaftaran} · {$p->jamaah?->nama_lengkap}"])
            ->all();

        return [
            [
                'name' => 'no_pendaftaran',
                'label' => __('site.admin.fields.perlengkapan.no_pendaftaran'),
                'type' => 'select',
                'options' => $opsiPendaftaran,
                'value' => $perlengkapan?->no_pendaftaran,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'status_koper',
                'label' => __('site.admin.fields.perlengkapan.status_koper'),
                'type' => 'select',
                'options' => self::OPSI_AMBIL,
                'value' => $perlengkapan?->status_koper ?? 'Belum Diambil',
                'required' => true,
            ],
            [
                'name' => 'status_ihram',
                'label' => __('site.admin.fields.perlengkapan.status_ihram'),
                'type' => 'select',
                'options' => self::OPSI_AMBIL,
                'value' => $perlengkapan?->status_ihram ?? 'Belum Diambil',
                'required' => true,
            ],
            [
                'name' => 'status_buku',
                'label' => __('site.admin.fields.perlengkapan.status_buku'),
                'type' => 'select',
                'options' => self::OPSI_AMBIL,
                'value' => $perlengkapan?->status_buku ?? 'Belum Diambil',
                'required' => true,
            ],
            [
                'name' => 'tgl_ambil',
                'label' => __('site.admin.fields.perlengkapan.tgl_ambil'),
                'type' => 'date',
                'value' => $perlengkapan?->tgl_ambil?->format('Y-m-d'),
            ],
        ];
    }
}
