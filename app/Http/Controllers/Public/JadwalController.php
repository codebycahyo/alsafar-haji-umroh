<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $jenisInput = $request->string('jenis')->toString();
        $jenisAktif = in_array($jenisInput, PaketController::JENIS_VALID, true) ? $jenisInput : null;

        $daftarJadwal = Jadwal::query()
            ->mendatang()
            ->with(['paket', 'maskapai', 'muthawwif', 'hotelMakkah', 'hotelMadinah'])
            ->when($jenisAktif !== null, function ($q) use ($jenisAktif) {
                $q->whereHas('paket', fn ($sub) => $sub->where('jenis_paket', $jenisAktif));
            })
            ->orderBy('tgl_berangkat')
            ->paginate(12)
            ->withQueryString();

        return view('public.jadwal.index', [
            'daftarJadwal' => $daftarJadwal,
            'jenisValid' => PaketController::JENIS_VALID,
            'jenisAktif' => $jenisAktif,
        ]);
    }
}
