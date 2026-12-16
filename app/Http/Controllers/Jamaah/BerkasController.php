<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Models\DokumenJamaah;
use App\Models\Jamaah;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BerkasController extends Controller
{
    /**
     * Menyajikan berkas privat milik jamaah setelah memverifikasi kepemilikan lewat Policy.
     */
    public function show(string $jenis, string $id): BinaryFileResponse
    {
        $path = match ($jenis) {
            'dokumen' => $this->resolveDokumen($id),
            'konfirmasi' => $this->resolveKonfirmasi($id),
            'pembayaran' => $this->resolvePembayaran($id),
            'foto' => $this->resolveFoto($id),
            default => abort(404),
        };

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($path), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    private function resolveDokumen(string $id): ?string
    {
        $dokumen = DokumenJamaah::findOrFail($id);
        Gate::authorize('view', $dokumen);

        return $dokumen->file_path;
    }

    private function resolveKonfirmasi(string $id): ?string
    {
        $konfirmasi = KonfirmasiPembayaran::with('pendaftaran')->findOrFail($id);
        Gate::authorize('view', $konfirmasi);

        return $konfirmasi->bukti_path;
    }

    private function resolvePembayaran(string $id): ?string
    {
        $pembayaran = Pembayaran::with('pendaftaran')->findOrFail($id);
        Gate::authorize('view', $pembayaran);

        return $pembayaran->bukti_bayar;
    }

    private function resolveFoto(string $id): ?string
    {
        $jamaah = Jamaah::findOrFail($id);
        Gate::authorize('view', $jamaah);

        return $jamaah->foto;
    }
}
