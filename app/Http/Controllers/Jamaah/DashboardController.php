<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Services\DokumenService;
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(
        Request $request,
        DokumenService $dokumenService,
        PembayaranService $pembayaranService,
    ): View {
        $jamaah = $request->user()->jamaah()->firstOrFail();

        $daftarPendaftaran = $jamaah->pendaftaran()
            ->with([
                'jadwal.paket',
                'jadwal.maskapai',
                'jadwal.hotelMakkah',
                'jadwal.hotelMadinah',
                'jadwal.muthawwif',
                'pembayaran',
                'perlengkapan',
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

        $dokumenList = $dokumenService->daftarUntukJamaah($jamaah);
        $dokumenValidCount = $dokumenList->where('status_verifikasi', 'Valid')->count();
        $dokumenDiunggahCount = $dokumenList->where('status_verifikasi', '!=', 'Belum Ada')->count();

        $totalDibayarSah = $pendaftaranAktif
            ? $pembayaranService->totalDibayarSah($pendaftaranAktif)
            : 0.0;
        $sisaTagihan = $pendaftaranAktif
            ? $pembayaranService->sisaTagihan($pendaftaranAktif)
            : 0.0;

        $perlengkapan = $pendaftaranAktif?->perlengkapan;
        $perlengkapanDiambil = $perlengkapan
            ? (int) ($perlengkapan->status_koper === 'Sudah Diambil')
                + (int) ($perlengkapan->status_ihram === 'Sudah Diambil')
                + (int) ($perlengkapan->status_buku === 'Sudah Diambil')
            : 0;
        $perlengkapanSelesai = $perlengkapanDiambil === 3;

        // Hitung persentase kesiapan keberangkatan (0-100%) dari 4 tahap nyata
        $skorDaftar = ($pendaftaranAktif && $pendaftaranAktif->status_pendaftaran !== 'Batal') ? 25 : 0;
        $skorDokumen = (int) round(($dokumenValidCount / 5) * 25);
        $skorBayar = 0;
        if ($pendaftaranAktif && $pendaftaranAktif->status_pendaftaran !== 'Batal') {
            if ($pendaftaranAktif->status_pendaftaran === 'Lunas') {
                $skorBayar = 25;
            } elseif ((float) $pendaftaranAktif->total_biaya > 0) {
                $rasioBayar = min(1.0, $totalDibayarSah / (float) $pendaftaranAktif->total_biaya);
                $skorBayar = (int) round($rasioBayar * 25);
            }
        }
        $skorPerlengkapan = (int) round(($perlengkapanDiambil / 3) * 25);
        $persenKesiapan = min(100, $skorDaftar + $skorDokumen + $skorBayar + $skorPerlengkapan);

        $stepper = [
            [
                'key' => 'daftar',
                'label' => __('site.jamaah.stepper.daftar'),
                'state' => ($pendaftaranAktif && $pendaftaranAktif->status_pendaftaran !== 'Batal') ? 'done' : 'current',
            ],
            [
                'key' => 'dokumen',
                'label' => __('site.jamaah.stepper.dokumen'),
                'state' => $dokumenValidCount === 5
                    ? 'done'
                    : ($dokumenDiunggahCount > 0 ? 'current' : 'pending'),
            ],
            [
                'key' => 'pembayaran',
                'label' => __('site.jamaah.stepper.pembayaran'),
                'state' => $pendaftaranAktif?->status_pendaftaran === 'Lunas'
                    ? 'done'
                    : ($pendaftaranAktif?->status_pendaftaran === 'Cicilan' ? 'current' : 'pending'),
            ],
            [
                'key' => 'perlengkapan',
                'label' => __('site.jamaah.stepper.perlengkapan'),
                'state' => $perlengkapanSelesai
                    ? 'done'
                    : ($perlengkapan ? 'current' : 'pending'),
            ],
        ];

        return view('jamaah.dashboard', [
            'jamaah' => $jamaah,
            'daftarPendaftaran' => $daftarPendaftaran,
            'pendaftaranAktif' => $pendaftaranAktif,
            'dokumenList' => $dokumenList,
            'dokumenValidCount' => $dokumenValidCount,
            'totalDibayarSah' => $totalDibayarSah,
            'sisaTagihan' => $sisaTagihan,
            'stepper' => $stepper,
            'persenKesiapan' => $persenKesiapan,
        ]);
    }
}
