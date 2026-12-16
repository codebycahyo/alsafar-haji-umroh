<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Services\BiayaKamar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaketController extends Controller
{
    public const JENIS_VALID = [
        'Umrah Reguler',
        'Umrah Plus',
        'Haji Khusus',
        'Haji Reguler',
    ];

    public function index(Request $request): View
    {
        $jenisInput = $request->string('jenis')->toString();
        $jenisAktif = in_array($jenisInput, self::JENIS_VALID, true) ? $jenisInput : null;
        $kataKunci = trim($request->string('q')->toString());

        $daftarPaket = Paket::query()
            ->withCount([
                'jadwal as jadwal_mendatang_count' => fn ($q) => $q->mendatang(),
            ])
            ->when($jenisAktif !== null, fn ($q) => $q->where('jenis_paket', $jenisAktif))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = '%'.addcslashes($kataKunci, '%_\\').'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama_paket', 'like', $like)
                        ->orWhere('kode_paket', 'like', $like)
                        ->orWhere('fasilitas', 'like', $like);
                });
            })
            ->orderBy('harga_paket')
            ->paginate(12)
            ->withQueryString();

        return view('public.paket.index', [
            'daftarPaket' => $daftarPaket,
            'jenisValid' => self::JENIS_VALID,
            'jenisAktif' => $jenisAktif,
            'kataKunci' => $kataKunci,
        ]);
    }

    public function show(Paket $paket, BiayaKamar $biayaKamar): View
    {
        $jadwalTerkait = $paket->jadwal()
            ->mendatang()
            ->with(['maskapai', 'muthawwif', 'hotelMakkah', 'hotelMadinah'])
            ->orderBy('tgl_berangkat')
            ->get();

        $rincianKamar = [];
        foreach ($biayaKamar->daftarTipe() as $tipe => $tambahan) {
            $rincianKamar[] = [
                'tipe' => $tipe,
                'tambahan' => $tambahan,
                'total' => $biayaKamar->hitungTotal($paket->harga_paket, $tipe),
            ];
        }

        $pesanWa = __('site.global.wa_template', [
            'nama_paket' => $paket->nama_paket,
            'nama' => auth()->user()?->name ?? __('site.paket.wa_nama_tamu'),
            'ringkasan' => __('site.paket.wa_ringkasan_default'),
        ]);

        return view('public.paket.show', [
            'paket' => $paket,
            'jadwalTerkait' => $jadwalTerkait,
            'rincianKamar' => $rincianKamar,
            'pesanWa' => $pesanWa,
        ]);
    }
}
