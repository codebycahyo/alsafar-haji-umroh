<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanPembayaranController extends Controller
{
    public function __invoke(Request $request): View|StreamedResponse
    {
        $dari = $request->date('dari')?->toDateString() ?? '2026-01-01';
        $sampai = $request->date('sampai')?->toDateString() ?? today()->toDateString();

        $statusInput = $request->string('status')->toString();
        $statusAktif = in_array($statusInput, ['Sah', 'Batal', 'Semua'], true) ? $statusInput : 'Sah';

        $daftarPembayaran = Pembayaran::query()
            ->with(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket', 'staff'])
            ->whereDate('tgl_bayar', '>=', $dari)
            ->whereDate('tgl_bayar', '<=', $sampai)
            ->when($statusAktif !== 'Semua', fn ($q) => $q->where('status_pembayaran', $statusAktif))
            ->orderByDesc('tgl_bayar')
            ->orderByDesc('id_pembayaran')
            ->get();

        if ($request->string('export')->toString() === 'csv') {
            return $this->eksporCsv($daftarPembayaran, $dari, $sampai);
        }

        $totalPemasukanSah = (float) $daftarPembayaran
            ->where('status_pembayaran', 'Sah')
            ->sum('nominal_bayar');

        return view('admin.laporan.pembayaran', [
            'daftarPembayaran' => $daftarPembayaran,
            'totalPemasukanSah' => $totalPemasukanSah,
            'dari' => $dari,
            'sampai' => $sampai,
            'statusAktif' => $statusAktif,
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Pembayaran>  $rows
     */
    private function eksporCsv($rows, string $dari, string $sampai): StreamedResponse
    {
        $namaBerkas = "laporan-pembayaran-{$dari}-sd-{$sampai}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            // BOM UTF-8 agar terbaca rapi di aplikasi spreadsheet
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No. Kuitansi',
                'Waktu Bayar',
                'No. Pendaftaran',
                'Nama Jamaah',
                'Paket',
                'Metode',
                'Petugas',
                'Nominal (Rp)',
                'Status',
            ]);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->no_kuitansi,
                    $row->tgl_bayar?->format('Y-m-d H:i:s'),
                    $row->no_pendaftaran,
                    $row->pendaftaran?->jamaah?->nama_lengkap,
                    $row->pendaftaran?->jadwal?->paket?->nama_paket,
                    $row->metode,
                    $row->staff?->nama_staff,
                    number_format((float) $row->nominal_bayar, 2, '.', ''),
                    $row->status_pembayaran,
                ]);
            }

            fclose($out);
        }, $namaBerkas, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
