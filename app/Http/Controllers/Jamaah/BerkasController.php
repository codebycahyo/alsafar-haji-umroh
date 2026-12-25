<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Models\DokumenJamaah;
use App\Models\Jamaah;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BerkasController extends Controller
{
    /**
     * Menyajikan (preview) atau mengunduh (?download=1) berkas privat milik jamaah
     * setelah memverifikasi kepemilikan lewat Policy.
     */
    public function show(Request $request, string $jenis, string $id): BinaryFileResponse
    {
        [$path, $namaDasar] = match ($jenis) {
            'dokumen' => $this->resolveDokumen($id),
            'konfirmasi' => $this->resolveKonfirmasi($id),
            'pembayaran' => $this->resolvePembayaran($id),
            'foto' => $this->resolveFoto($id),
            default => abort(404),
        };

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($path);
        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ];

        if ($request->boolean('download')) {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $namaUnduh = Str::slug($namaDasar).($ext ? ".{$ext}" : '');

            return response()->download($fullPath, $namaUnduh, $headers);
        }

        return response()->file($fullPath, $headers);
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private function resolveDokumen(string $id): array
    {
        $dokumen = DokumenJamaah::findOrFail($id);
        Gate::authorize('view', $dokumen);

        return [$dokumen->file_path, "dokumen-{$dokumen->jenis_dokumen}-{$dokumen->id_jamaah}"];
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private function resolveKonfirmasi(string $id): array
    {
        $konfirmasi = KonfirmasiPembayaran::with('pendaftaran')->findOrFail($id);
        Gate::authorize('view', $konfirmasi);

        return [$konfirmasi->bukti_path, "bukti-konfirmasi-{$konfirmasi->no_pendaftaran}-{$konfirmasi->id}"];
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private function resolvePembayaran(string $id): array
    {
        $pembayaran = Pembayaran::with('pendaftaran')->findOrFail($id);
        Gate::authorize('view', $pembayaran);

        return [$pembayaran->bukti_bayar, "bukti-pembayaran-{$pembayaran->no_kuitansi}"];
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private function resolveFoto(string $id): array
    {
        $jamaah = Jamaah::findOrFail($id);
        Gate::authorize('view', $jamaah);

        return [$jamaah->foto, "foto-jamaah-{$jamaah->id_jamaah}"];
    }
}
