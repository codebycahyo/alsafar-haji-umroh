<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jamaah\StorePendaftaranJamaahRequest;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Services\BiayaKamar;
use App\Services\DokumenService;
use App\Services\PembayaranService;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function create(Jadwal $jadwal, BiayaKamar $biayaKamar): View|RedirectResponse
    {
        if (! $jadwal->tgl_berangkat->gt(today())) {
            return redirect()
                ->route('jadwal.index')
                ->with('error', __('site.messages.jadwal_lewat'));
        }

        if ($jadwal->kuota_tersedia <= 0) {
            return redirect()
                ->route('jadwal.index')
                ->with('error', __('site.messages.kuota_habis'));
        }

        $jadwal->load(['paket', 'maskapai', 'muthawwif', 'hotelMakkah', 'hotelMadinah']);

        return view('jamaah.pendaftaran.create', [
            'jadwal' => $jadwal,
            'biayaKamar' => $biayaKamar->daftarTipe(),
        ]);
    }

    public function store(
        StorePendaftaranJamaahRequest $request,
        Jadwal $jadwal,
        PendaftaranService $pendaftaranService,
    ): RedirectResponse {
        $jamaah = $request->user()->jamaah()->firstOrFail();

        $pendaftaran = $pendaftaranService->daftarOnline(
            jamaah: $jamaah,
            jadwal: $jadwal,
            tipeKamar: (string) $request->validated('tipe_kamar'),
        );

        return redirect()
            ->route('jamaah.pendaftaran.show', $pendaftaran)
            ->with('success', __('site.jamaah.daftar.sukses', [
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            ]));
    }

    public function show(
        Pendaftaran $pendaftaran,
        PembayaranService $pembayaranService,
        DokumenService $dokumenService,
    ): View {
        Gate::authorize('view', $pendaftaran);

        $pendaftaran->load([
            'jadwal.paket',
            'jadwal.maskapai',
            'jadwal.muthawwif',
            'jadwal.hotelMakkah',
            'jadwal.hotelMadinah',
            'pembayaran' => fn ($q) => $q->orderByDesc('tgl_bayar'),
            'konfirmasiPembayaran' => fn ($q) => $q->latest(),
            'perlengkapan',
        ]);

        return view('jamaah.pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'totalDibayarSah' => $pembayaranService->totalDibayarSah($pendaftaran),
            'sisaTagihan' => $pembayaranService->sisaTagihan($pendaftaran),
            'dokumenList' => $dokumenService->daftarUntukJamaah($pendaftaran->id_jamaah),
        ]);
    }

    /**
     * Menampilkan lembar Bukti Pendaftaran & Jadwal Keberangkatan siap cetak untuk jamaah.
     */
    public function bukti(
        Pendaftaran $pendaftaran,
        PembayaranService $pembayaranService,
    ): View {
        Gate::authorize('view', $pendaftaran);

        $pendaftaran->load([
            'jamaah',
            'jadwal.paket',
            'jadwal.maskapai',
            'jadwal.muthawwif',
            'jadwal.hotelMakkah',
            'jadwal.hotelMadinah',
        ]);

        return view('jamaah.pendaftaran.bukti', [
            'pendaftaran' => $pendaftaran,
            'totalDibayarSah' => $pembayaranService->totalDibayarSah($pendaftaran),
            'sisaTagihan' => $pembayaranService->sisaTagihan($pendaftaran),
        ]);
    }
}
