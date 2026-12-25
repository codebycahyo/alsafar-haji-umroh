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

        // Agregasi pemasukan bulanan via Eloquent + Carbon agar portabel lintas driver database (MySQL/SQLite)
        $pemasukanBulanan = Pembayaran::query()
            ->where('status_pembayaran', 'Sah')
            ->whereNotNull('tgl_bayar')
            ->orderBy('tgl_bayar')
            ->get(['tgl_bayar', 'nominal_bayar'])
            ->groupBy(fn (Pembayaran $p) => $p->tgl_bayar->format('Y-m'))
            ->map(fn ($group, string $periode) => (object) [
                'periode' => $periode,
                'total' => (float) $group->sum('nominal_bayar'),
            ])
            ->values();

        $chartPemasukan = [
            'labels' => $pemasukanBulanan->map(
                fn ($row) => Carbon::createFromFormat('Y-m', (string) $row->periode)->translatedFormat('M Y')
            )->values()->all(),
            'values' => $pemasukanBulanan->map(fn ($row) => (float) $row->total)->values()->all(),
            'rows' => $pemasukanBulanan,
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

        $ringkasanKonfirmasi = KonfirmasiPembayaran::query()
            ->where('status', 'Menunggu')
            ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(nominal), 0) as total')
            ->first();

        $jumlahKonfirmasiMenunggu = (int) ($ringkasanKonfirmasi->jumlah ?? 0);
        $totalNominalKonfirmasiMenunggu = (float) ($ringkasanKonfirmasi->total ?? 0);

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
            'jumlahKonfirmasiMenunggu' => $jumlahKonfirmasiMenunggu,
            'totalNominalKonfirmasiMenunggu' => $totalNominalKonfirmasiMenunggu,
            'antreanDokumen' => $antreanDokumen,
        ]);
    }
}
