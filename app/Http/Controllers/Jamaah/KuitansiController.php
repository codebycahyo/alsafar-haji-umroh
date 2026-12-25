<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\PembayaranService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KuitansiController extends Controller
{
    /**
     * Menampilkan lembar kuitansi siap cetak untuk pembayaran Sah milik jamaah sendiri.
     */
    public function __invoke(Pembayaran $pembayaran, PembayaranService $pembayaranService): View
    {
        $pembayaran->load(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket', 'staff']);
        Gate::authorize('view', $pembayaran);

        if ($pembayaran->status_pembayaran !== 'Sah') {
            abort(404);
        }

        $pendaftaran = $pembayaran->pendaftaran;

        return view('jamaah.pembayaran.kuitansi', [
            'pembayaran' => $pembayaran,
            'pendaftaran' => $pendaftaran,
            'totalDibayarSah' => $pendaftaran ? $pembayaranService->totalDibayarSah($pendaftaran) : 0.0,
            'sisaTagihan' => $pendaftaran ? $pembayaranService->sisaTagihan($pendaftaran) : 0.0,
        ]);
    }
}
