<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumenJamaah;
use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalJamaah = Jamaah::query()->count();
        $pendaftaranAktif = Pendaftaran::query()
            ->where('status_pendaftaran', '<>', 'Batal')
            ->count();
        $totalPemasukan = (float) Pembayaran::query()
            ->where('status_pembayaran', 'Sah')
            ->sum('nominal_bayar');
        $sisaKuota = (int) Jadwal::query()
            ->mendatang()
            ->sum('kuota_tersedia');

        $pemasukanBulananRaw = Pembayaran::query()
            ->selectRaw("DATE_FORMAT(tgl_bayar, '%Y-%m') as periode, SUM(nominal_bayar) as total")
            ->where('status_pembayaran', 'Sah')
            ->groupBy('periode')
            ->orderBy('periode')
            ->get();

        $chartPemasukan = [
            'labels' => $pemasukanBulananRaw->map(
                fn ($row) => Carbon::createFromFormat('Y-m', (string) $row->periode)->translatedFormat('M Y')
            )->values()->all(),
            'values' => $pemasukanBulananRaw->map(fn ($row) => (float) $row->total)->values()->all(),
            'rows' => $pemasukanBulananRaw,
        ];

        $distribusiRaw = Pendaftaran::query()
            ->selectRaw('status_pendaftaran, COUNT(*) as jumlah')
            ->groupBy('status_pendaftaran')
            ->pluck('jumlah', 'status_pendaftaran');

        $urutanStatus = ['Lunas', 'Cicilan', 'Menunggu DP', 'Batal'];
        $chartStatus = [
            'labels' => $urutanStatus,
            'values' => array_map(fn (string $st) => (int) ($distribusiRaw[$st] ?? 0), $urutanStatus),
        ];

        $pendaftaranTerbaru = Pendaftaran::query()
            ->with(['jamaah', 'jadwal.paket'])
            ->orderByDesc('tgl_daftar')
            ->orderByDesc('no_pendaftaran')
            ->limit(6)
            ->get();

        $antreanKonfirmasi = KonfirmasiPembayaran::query()
            ->with(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket'])
            ->where('status', 'Menunggu')
            ->latest()
            ->limit(6)
            ->get();

        $antreanDokumen = DokumenJamaah::query()
            ->with('jamaah')
            ->where('status_verifikasi', 'Menunggu Cek')
            ->orderByDesc('id_dokumen')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'totalJamaah' => $totalJamaah,
            'pendaftaranAktif' => $pendaftaranAktif,
            'totalPemasukan' => $totalPemasukan,
            'sisaKuota' => $sisaKuota,
            'chartPemasukan' => $chartPemasukan,
            'chartStatus' => $chartStatus,
            'pendaftaranTerbaru' => $pendaftaranTerbaru,
            'antreanKonfirmasi' => $antreanKonfirmasi,
            'antreanDokumen' => $antreanDokumen,
        ]);
    }
}
