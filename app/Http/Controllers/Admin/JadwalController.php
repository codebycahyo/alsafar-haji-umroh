<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalRequest;
use App\Models\Hotel;
use App\Models\Jadwal;
use App\Models\Maskapai;
use App\Models\Muthawwif;
use App\Models\Paket;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JadwalController extends Controller
{
    use HandlesAdminCrud;

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $waktu = $request->string('waktu')->toString();

        $items = Jadwal::query()
            ->with(['paket', 'maskapai', 'muthawwif', 'hotelMakkah', 'hotelMadinah'])
            ->when($waktu === 'mendatang', fn ($q) => $q->mendatang())
            ->when($waktu === 'lewat', fn ($q) => $q->whereDate('tgl_berangkat', '<=', today()))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = like_pattern($kataKunci);
                $q->where(function ($sub) use ($like) {
                    $sub->where('kode_kloter', 'like', $like)
                        ->orWhereHas('paket', fn ($pq) => $pq->where('nama_paket', 'like', $like));
                });
            })
            ->orderByDesc('tgl_berangkat')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (Jadwal $j) => [
            'cells' => [
                ['text' => $j->kode_kloter, 'sub' => $j->tgl_berangkat?->translatedFormat('d M Y'), 'mono' => true],
                ['text' => $j->paket?->nama_paket ?? '-', 'sub' => $j->maskapai?->nama_maskapai],
                ['text' => $j->hotelMakkah?->nama_hotel ?? '-', 'sub' => $j->hotelMadinah?->nama_hotel],
                ['text' => $j->muthawwif?->nama_muthawwif ?? '-'],
                ['text' => "{$j->kuota_tersedia} / {$j->kuota_total}", 'mono' => true],
            ],
            'show_url' => route('admin.jadwal.show', $j),
            'edit_url' => route('admin.jadwal.edit', $j),
            'delete_url' => route('admin.jadwal.destroy', $j),
            'delete_label' => $j->kode_kloter,
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.jadwal'),
            'indexUrl' => route('admin.jadwal.index'),
            'createUrl' => route('admin.jadwal.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'waktu',
                    'label' => __('site.admin.fields.jadwal.waktu'),
                    'value' => $waktu,
                    'options' => [
                        'mendatang' => __('site.admin.fields.jadwal.mendatang'),
                        'lewat' => __('site.admin.fields.jadwal.sudah_berangkat'),
                    ],
                ],
            ],
            'columns' => [
                __('site.admin.fields.jadwal.kode_kloter'),
                __('site.admin.fields.jadwal.id_paket'),
                __('site.admin.entitas.hotel'),
                __('site.admin.fields.jadwal.id_muthawwif'),
                __('site.admin.fields.jadwal.kuota_tersedia'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function show(Jadwal $jadwal): View
    {
        $jadwal->load([
            'paket',
            'maskapai',
            'muthawwif',
            'hotelMakkah',
            'hotelMadinah',
            'pendaftaran' => fn ($q) => $q
                ->with(['jamaah.dokumen', 'perlengkapan'])
                ->orderBy('no_pendaftaran'),
        ]);

        $pendaftaranAktif = $jadwal->pendaftaran->where('status_pendaftaran', '<>', 'Batal')->values();
        $terisi = max(0, $jadwal->kuota_total - $jadwal->kuota_tersedia);

        return view('admin.jadwal.show', [
            'jadwal' => $jadwal,
            'pendaftaranAktif' => $pendaftaranAktif,
            'terisi' => $terisi,
        ]);
    }

    public function manifes(Jadwal $jadwal): View
    {
        $jadwal->load([
            'paket',
            'maskapai',
            'muthawwif',
            'hotelMakkah',
            'hotelMadinah',
            'pendaftaran' => fn ($q) => $q
                ->where('status_pendaftaran', '<>', 'Batal')
                ->with(['jamaah.dokumen', 'perlengkapan'])
                ->orderBy('no_pendaftaran'),
        ]);

        return view('admin.jadwal.manifes', [
            'jadwal' => $jadwal,
            'manifes' => $jadwal->pendaftaran,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.jadwal')]),
            'backUrl' => route('admin.jadwal.index'),
            'actionUrl' => route('admin.jadwal.store'),
            'method' => 'POST',
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(JadwalRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kuota_tersedia'] = (int) $data['kuota_total'];

        Jadwal::create($data);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.jadwal')]),
            'backUrl' => route('admin.jadwal.index'),
            'actionUrl' => route('admin.jadwal.update', $jadwal),
            'method' => 'PUT',
            'fields' => $this->buildFields($jadwal),
        ]);
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($jadwal, $data) {
            $locked = Jadwal::query()
                ->whereKey($jadwal->id_jadwal)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlahAktif = Pendaftaran::query()
                ->where('id_jadwal', $locked->id_jadwal)
                ->where('status_pendaftaran', '<>', 'Batal')
                ->lockForUpdate()
                ->count();

            $kuotaTotalBaru = (int) $data['kuota_total'];
            if ($kuotaTotalBaru < $jumlahAktif) {
                throw ValidationException::withMessages([
                    'kuota_total' => __('site.admin.crud.kuota_kurang', ['aktif' => $jumlahAktif]),
                ]);
            }

            $data['kuota_tersedia'] = $kuotaTotalBaru - $jumlahAktif;
            $locked->update($data);
        });

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        return $this->hapusDenganAman($jadwal, 'admin.jadwal.index');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Jadwal $jadwal = null): array
    {
        $opsiPaket = Paket::query()->orderBy('nama_paket')->pluck('nama_paket', 'id_paket')->all();
        $opsiMaskapai = Maskapai::query()->orderBy('nama_maskapai')->pluck('nama_maskapai', 'id_maskapai')->all();
        $opsiMuthawwif = Muthawwif::query()->orderBy('nama_muthawwif')->pluck('nama_muthawwif', 'id_muthawwif')->all();
        $opsiHotelMakkah = Hotel::query()->where('kota', 'Makkah')->orderBy('nama_hotel')->pluck('nama_hotel', 'id_hotel')->all();
        $opsiHotelMadinah = Hotel::query()->where('kota', 'Madinah')->orderBy('nama_hotel')->pluck('nama_hotel', 'id_hotel')->all();

        return [
            [
                'name' => 'kode_kloter',
                'label' => __('site.admin.fields.jadwal.kode_kloter'),
                'value' => $jadwal?->kode_kloter,
                'required' => true,
            ],
            [
                'name' => 'tgl_berangkat',
                'label' => __('site.admin.fields.jadwal.tgl_berangkat'),
                'type' => 'date',
                'value' => $jadwal?->tgl_berangkat?->format('Y-m-d'),
                'required' => true,
            ],
            [
                'name' => 'id_paket',
                'label' => __('site.admin.fields.jadwal.id_paket'),
                'type' => 'select',
                'options' => $opsiPaket,
                'value' => $jadwal?->id_paket,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'id_maskapai',
                'label' => __('site.admin.fields.jadwal.id_maskapai'),
                'type' => 'select',
                'options' => $opsiMaskapai,
                'value' => $jadwal?->id_maskapai,
                'required' => true,
            ],
            [
                'name' => 'id_muthawwif',
                'label' => __('site.admin.fields.jadwal.id_muthawwif'),
                'type' => 'select',
                'options' => $opsiMuthawwif,
                'value' => $jadwal?->id_muthawwif,
                'required' => true,
            ],
            [
                'name' => 'id_hotel_makkah',
                'label' => __('site.admin.fields.jadwal.id_hotel_makkah'),
                'type' => 'select',
                'options' => $opsiHotelMakkah,
                'value' => $jadwal?->id_hotel_makkah,
                'required' => true,
            ],
            [
                'name' => 'id_hotel_madinah',
                'label' => __('site.admin.fields.jadwal.id_hotel_madinah'),
                'type' => 'select',
                'options' => $opsiHotelMadinah,
                'value' => $jadwal?->id_hotel_madinah,
                'required' => true,
            ],
            [
                'name' => 'kuota_total',
                'label' => __('site.admin.fields.jadwal.kuota_total'),
                'type' => 'number',
                'value' => $jadwal?->kuota_total ?? 40,
                'help' => __('site.admin.fields.jadwal.kuota_help'),
                'required' => true,
                'attrs' => ['min' => '1', 'max' => '1000'],
            ],
        ];
    }
}
