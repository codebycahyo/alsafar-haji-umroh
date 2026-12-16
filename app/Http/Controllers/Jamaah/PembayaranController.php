<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jamaah\StoreKonfirmasiPembayaranRequest;
use App\Models\Pendaftaran;
use App\Services\PembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request, PembayaranService $pembayaranService): View
    {
        $jamaah = $request->user()->jamaah()->firstOrFail();

        $daftarPendaftaran = $jamaah->pendaftaran()
            ->with([
                'jadwal.paket',
                'pembayaran' => fn ($q) => $q->orderByDesc('tgl_bayar'),
                'konfirmasiPembayaran' => fn ($q) => $q->latest(),
            ])
            ->orderByDesc('tgl_daftar')
            ->orderByDesc('no_pendaftaran')
            ->get();

        $pilihanNomor = $request->string('no_pendaftaran')->toString();
        $pendaftaranAktif = ($pilihanNomor !== ''
            ? $daftarPendaftaran->firstWhere('no_pendaftaran', $pilihanNomor)
            : null)
            ?? $daftarPendaftaran->first(fn ($p) => $p->status_pendaftaran !== 'Batal')
            ?? $daftarPendaftaran->first();

        $rekening = config('brand.rekening', []);
        $rekeningLengkap = ! empty($rekening['bank']) && ! empty($rekening['nomor']) && ! empty($rekening['atas_nama']);

        return view('jamaah.pembayaran.index', [
            'daftarPendaftaran' => $daftarPendaftaran,
            'pendaftaranAktif' => $pendaftaranAktif,
            'totalDibayarSah' => $pendaftaranAktif ? $pembayaranService->totalDibayarSah($pendaftaranAktif) : 0.0,
            'sisaTagihan' => $pendaftaranAktif ? $pembayaranService->sisaTagihan($pendaftaranAktif) : 0.0,
            'metodeList' => PembayaranService::METODE,
            'rekeningTeks' => $rekeningLengkap
                ? __('site.jamaah.pembayaran.rekening_format', [
                    'bank' => $rekening['bank'],
                    'nomor' => $rekening['nomor'],
                    'atas_nama' => $rekening['atas_nama'],
                ])
                : __('site.jamaah.pembayaran.rekening_fallback'),
        ]);
    }

    public function store(
        StoreKonfirmasiPembayaranRequest $request,
        PembayaranService $pembayaranService,
    ): RedirectResponse {
        $validated = $request->validated();
        $pendaftaran = Pendaftaran::findOrFail($validated['no_pendaftaran']);

        Gate::authorize('view', $pendaftaran);

        $pembayaranService->kirimKonfirmasi(
            pendaftaran: $pendaftaran,
            nominal: $validated['nominal'],
            metode: (string) $validated['metode'],
            tglTransfer: (string) $validated['tgl_transfer'],
            bukti: $request->file('bukti'),
        );

        return redirect()
            ->route('jamaah.pembayaran.index', ['no_pendaftaran' => $pendaftaran->no_pendaftaran])
            ->with('success', __('site.jamaah.pembayaran.sukses'));
    }
}
