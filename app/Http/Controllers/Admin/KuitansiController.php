<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\PembayaranService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KuitansiController extends Controller
{
    public function __invoke(Pembayaran $pembayaran, PembayaranService $pembayaranService): View
    {
        Gate::authorize('view', $pembayaran);

        $pembayaran->load(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket', 'staff']);
        $pendaftaran = $pembayaran->pendaftaran;

        return view('admin.pembayaran.kuitansi', [
            'pembayaran' => $pembayaran,
            'pendaftaran' => $pendaftaran,
            'totalDibayarSah' => $pendaftaran ? $pembayaranService->totalDibayarSah($pendaftaran) : 0.0,
            'sisaTagihan' => $pendaftaran ? $pembayaranService->sisaTagihan($pendaftaran) : 0.0,
        ]);
    }
}
