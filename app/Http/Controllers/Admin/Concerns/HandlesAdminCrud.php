<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

trait HandlesAdminCrud
{
    /**
     * Menghapus model dengan menangkap pelanggaran FK (SQLSTATE 23000) secara ramah.
     */
    protected function hapusDenganAman(
        Model $model,
        string $redirectRoute,
        ?callable $afterDelete = null,
    ): RedirectResponse {
        try {
            $model->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return redirect()
                    ->route($redirectRoute)
                    ->with('error', __('site.messages.hapus_ditolak_fk'));
            }

            throw $e;
        }

        if ($afterDelete !== null) {
            $afterDelete();
        }

        return redirect()
            ->route($redirectRoute)
            ->with('success', __('site.messages.hapus_sukses'));
    }

    /**
     * Memvalidasi magic bytes gambar (JPG/PNG/WEBP) dan menyimpannya dengan nama acak.
     */
    protected function simpanGambarTervalidasi(
        UploadedFile $berkas,
        string $folder,
        string $disk,
        string $field,
        ?string $oldPath = null,
    ): string {
        $pesanError = __('site.jamaah.profil.berkas_foto_tidak_valid');

        if (preg_match('/\.(php\d*|phtml|phar|exe|sh|bat|cmd|js|html?)\./i', $berkas->getClientOriginalName())) {
            throw ValidationException::withMessages([$field => $pesanError]);
        }

        $realPath = $berkas->getRealPath();
        $detectedMime = $realPath ? (new \finfo(FILEINFO_MIME_TYPE))->file($realPath) : false;

        if (! in_array($detectedMime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw ValidationException::withMessages([$field => $pesanError]);
        }

        $newPath = $berkas->store($folder, $disk);

        if ($oldPath && $oldPath !== $newPath && Storage::disk($disk)->exists($oldPath)) {
            Storage::disk($disk)->delete($oldPath);
        }

        return $newPath;
    }
}
