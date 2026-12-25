<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PendaftaranRequest;
use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\Pendaftaran;
use App\Models\StaffAgen;
use App\Services\BiayaKamar;
use App\Services\DokumenService;
use App\Services\PembayaranService;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    use HandlesAdminCrud;

    private const STATUS = [
        'Menunggu DP' => 'Menunggu DP',
        'Cicilan' => 'Cicilan',
        'Lunas' => 'Lunas',
        'Batal' => 'Batal',
    ];

    private const SUMBER = [
        'Walk-in/CS' => 'Walk-in/CS',
        'Marketing' => 'Marketing',
        'Agen' => 'Agen',
        'Cabang' => 'Cabang',
        'Website' => 'Website',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();

        $items = Pendaftaran::query()
            ->with(['jamaah', 'jadwal.paket', 'staff'])
            ->withCount(['pembayaran', 'konfirmasiPembayaran'])
            ->when(array_key_exists($status, self::STATUS), fn ($q) => $q->where('status_pendaftaran', $status))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('no_pendaftaran', 'like', $like)
                        ->orWhere('id_jamaah', 'like', $like)
                        ->orWhereHas('jamaah', fn ($jq) => $jq->where('nama_lengkap', 'like', $like));
                });
            })
            ->orderByDesc('tgl_daftar')
            ->orderByDesc('no_pendaftaran')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(function (Pendaftaran $p) {
            $custom = [];
            if ($p->status_pendaftaran !== 'Batal') {
                $custom[] = [
                    'label' => __('site.admin.crud.batalkan'),
                    'url' => route('admin.pendaftaran.batalkan', $p),
                    'method' => 'POST',
                    'tone' => 'danger',
                    'confirm' => __('site.admin.crud.konfirmasi_batal_pendaftaran'),
                ];
            } else {
                $custom[] = [
                    'label' => __('site.admin.crud.aktifkan'),
                    'url' => route('admin.pendaftaran.aktifkan', $p),
                    'method' => 'POST',
                ];
            }

            $bisaHapus = $p->pembayaran_count === 0 && $p->konfirmasi_pembayaran_count === 0;

            return [
                'cells' => [
                    ['text' => $p->no_pendaftaran, 'sub' => $p->tgl_daftar?->translatedFormat('d M Y'), 'mono' => true],
                    ['text' => $p->jamaah?->nama_lengkap ?? $p->id_jamaah, 'sub' => $p->id_jamaah],
                    ['text' => $p->jadwal?->paket?->nama_paket ?? '-', 'sub' => "{$p->jadwal?->kode_kloter} · {$p->tipe_kamar}"],
                    ['text' => rupiah($p->total_biaya), 'sub' => $p->sumber_lead, 'mono' => true],
                    ['badge' => $p->status_pendaftaran],
                ],
                'custom_actions' => $custom,
                'show_url' => route('admin.pendaftaran.show', $p),
                'edit_url' => route('admin.pendaftaran.edit', $p),
                'delete_url' => $bisaHapus ? route('admin.pendaftaran.destroy', $p) : null,
                'delete_label' => $p->no_pendaftaran,
            ];
        })->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.pendaftaran'),
            'indexUrl' => route('admin.pendaftaran.index'),
            'createUrl' => route('admin.pendaftaran.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'status',
                    'label' => __('site.admin.fields.pendaftaran.status_pendaftaran'),
                    'value' => $status,
                    'options' => self::STATUS,
                ],
            ],
            'columns' => [
                __('site.admin.fields.pendaftaran.no_pendaftaran'),
                __('site.admin.fields.pendaftaran.id_jamaah'),
                __('site.admin.fields.umum.paket_kloter'),
                __('site.admin.fields.pendaftaran.total_biaya'),
                __('site.admin.fields.pendaftaran.status_pendaftaran'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function show(
        Pendaftaran $pendaftaran,
        PembayaranService $pembayaranService,
        DokumenService $dokumenService,
    ): View {
        $pendaftaran->load([
            'jamaah',
            'staff',
            'jadwal.paket',
            'jadwal.maskapai',
            'jadwal.muthawwif',
            'jadwal.hotelMakkah',
            'jadwal.hotelMadinah',
            'pembayaran' => fn ($q) => $q->with('staff')->orderByDesc('tgl_bayar'),
            'konfirmasiPembayaran' => fn ($q) => $q->latest(),
            'perlengkapan',
        ]);

        return view('admin.pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'totalDibayarSah' => $pembayaranService->totalDibayarSah($pendaftaran),
            'sisaTagihan' => $pembayaranService->sisaTagihan($pendaftaran),
            'dokumenList' => $dokumenService->daftarUntukJamaah($pendaftaran->id_jamaah),
        ]);
    }

    public function create(BiayaKamar $biayaKamar): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.pendaftaran')]),
            'backUrl' => route('admin.pendaftaran.index'),
            'actionUrl' => route('admin.pendaftaran.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(null, $biayaKamar),
        ]);
    }

    public function store(
        PendaftaranRequest $request,
        PendaftaranService $pendaftaranService,
    ): RedirectResponse {
        $validated = $request->validated();

        $jamaah = Jamaah::findOrFail($validated['id_jamaah']);
        $jadwal = Jadwal::findOrFail($validated['id_jadwal']);

        $pendaftaran = $pendaftaranService->buat(
            jamaah: $jamaah,
            jadwal: $jadwal,
            tipeKamar: (string) $validated['tipe_kamar'],
            sumberLead: (string) $validated['sumber_lead'],
            idStaff: (int) $validated['id_staff'],
        );

        if (! empty($validated['poin_diklaim'])) {
            $pendaftaran->update(['poin_diklaim' => true]);
        }

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Pendaftaran $pendaftaran, BiayaKamar $biayaKamar): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => $pendaftaran->no_pendaftaran]),
            'backUrl' => route('admin.pendaftaran.index'),
            'actionUrl' => route('admin.pendaftaran.update', $pendaftaran),
            'method' => 'PUT',
            'fields' => $this->buildFields($pendaftaran, $biayaKamar),
        ]);
    }

    public function update(
        PendaftaranRequest $request,
        Pendaftaran $pendaftaran,
        PendaftaranService $pendaftaranService,
    ): RedirectResponse {
        $validated = $request->validated();

        if ($pendaftaran->tipe_kamar !== $validated['tipe_kamar']) {
            $pendaftaran = $pendaftaranService->ubahTipeKamar($pendaftaran, (string) $validated['tipe_kamar']);
        }

        $pendaftaran->update([
            'id_staff' => (int) $validated['id_staff'],
            'sumber_lead' => (string) $validated['sumber_lead'],
            'poin_diklaim' => (bool) ($validated['poin_diklaim'] ?? false),
        ]);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function batalkan(
        Pendaftaran $pendaftaran,
        PendaftaranService $pendaftaranService,
    ): RedirectResponse {
        $pendaftaranService->batalkan($pendaftaran);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', __('site.admin.crud.pendaftaran_dibatalkan', ['no' => $pendaftaran->no_pendaftaran]));
    }

    public function aktifkan(
        Pendaftaran $pendaftaran,
        PendaftaranService $pendaftaranService,
    ): RedirectResponse {
        $pendaftaranService->aktifkanKembali($pendaftaran);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', __('site.admin.crud.pendaftaran_diaktifkan', ['no' => $pendaftaran->no_pendaftaran]));
    }

    public function destroy(
        Pendaftaran $pendaftaran,
        PendaftaranService $pendaftaranService,
    ): RedirectResponse {
        if ($pendaftaran->pembayaran()->exists() || $pendaftaran->konfirmasiPembayaran()->exists()) {
            return redirect()
                ->route('admin.pendaftaran.index')
                ->with('error', __('site.admin.crud.pendaftaran_tidak_bisa_dihapus'));
        }

        DB::transaction(function () use ($pendaftaran, $pendaftaranService) {
            if ($pendaftaran->status_pendaftaran !== 'Batal') {
                $pendaftaranService->batalkan($pendaftaran);
            }
            $pendaftaran->delete();
        });

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', __('site.messages.hapus_sukses'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Pendaftaran $pendaftaran, BiayaKamar $biayaKamar): array
    {
        $fields = [];

        if (! $pendaftaran) {
            $opsiJamaah = Jamaah::query()
                ->orderBy('id_jamaah')
                ->get()
                ->mapWithKeys(fn (Jamaah $j) => [$j->id_jamaah => "{$j->id_jamaah} · {$j->nama_lengkap}"])
                ->all();

            $opsiJadwal = Jadwal::query()
                ->mendatang()
                ->where('kuota_tersedia', '>', 0)
                ->with('paket')
                ->orderBy('tgl_berangkat')
                ->get()
                ->mapWithKeys(fn (Jadwal $j) => [
                    $j->id_jadwal => "{$j->kode_kloter} · {$j->paket?->nama_paket} ({$j->tgl_berangkat?->translatedFormat('d M Y')}, sisa {$j->kuota_tersedia})",
                ])
                ->all();

            $fields[] = [
                'name' => 'id_jamaah',
                'label' => __('site.admin.fields.pendaftaran.id_jamaah'),
                'type' => 'select',
                'options' => $opsiJamaah,
                'required' => true,
                'span' => 2,
            ];

            $fields[] = [
                'name' => 'id_jadwal',
                'label' => __('site.admin.fields.pendaftaran.id_jadwal'),
                'type' => 'select',
                'options' => $opsiJadwal,
                'required' => true,
                'span' => 2,
            ];
        }

        $opsiKamar = [];
        foreach ($biayaKamar->daftarTipe() as $tipe => $tambahan) {
            $opsiKamar[$tipe] = "{$tipe} (+".rupiah($tambahan).')';
        }

        $opsiStaff = StaffAgen::query()
            ->orderBy('nama_staff')
            ->get()
            ->mapWithKeys(fn (StaffAgen $s) => [$s->id_staff => "{$s->nama_staff} ({$s->jabatan})"])
            ->all();

        $fields[] = [
            'name' => 'tipe_kamar',
            'label' => __('site.admin.fields.pendaftaran.tipe_kamar'),
            'type' => 'select',
            'options' => $opsiKamar,
            'value' => $pendaftaran?->tipe_kamar ?? 'Quad',
            'help' => $pendaftaran ? __('site.admin.fields.pendaftaran.tipe_kamar_help') : null,
            'required' => true,
        ];

        $fields[] = [
            'name' => 'sumber_lead',
            'label' => __('site.admin.fields.pendaftaran.sumber_lead'),
            'type' => 'select',
            'options' => self::SUMBER,
            'value' => $pendaftaran?->sumber_lead ?? 'Walk-in/CS',
            'required' => true,
        ];

        $fields[] = [
            'name' => 'id_staff',
            'label' => __('site.admin.fields.pendaftaran.id_staff'),
            'type' => 'select',
            'options' => $opsiStaff,
            'value' => $pendaftaran?->id_staff ?? auth()->user()?->id_staff,
            'required' => true,
        ];

        $fields[] = [
            'name' => 'poin_diklaim',
            'label' => __('site.admin.fields.pendaftaran.poin_diklaim'),
            'type' => 'checkbox',
            'value' => $pendaftaran?->poin_diklaim ?? false,
        ];

        return $fields;
    }
}
