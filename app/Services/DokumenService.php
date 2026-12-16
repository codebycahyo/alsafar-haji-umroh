<?php

namespace App\Services;

use App\Models\DokumenJamaah;
use App\Models\Jamaah;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DokumenService
{
    /**
     * Mengembalikan daftar lengkap 5 jenis dokumen jamaah; jenis tanpa record berstatus 'Belum Ada' (R8).
     *
     * @return Collection<int, DokumenJamaah>
     */
    public function daftarUntukJamaah(Jamaah|string $jamaah): Collection
    {
        $idJamaah = $jamaah instanceof Jamaah ? $jamaah->id_jamaah : $jamaah;

        $tersimpan = DokumenJamaah::query()
            ->where('id_jamaah', $idJamaah)
            ->get()
            ->keyBy('jenis_dokumen');

        return collect(DokumenJamaah::JENIS)->map(function (string $jenis) use ($tersimpan, $idJamaah): DokumenJamaah {
            if ($tersimpan->has($jenis)) {
                /** @var DokumenJamaah $doc */
                $doc = $tersimpan->get($jenis);

                return $doc;
            }

            return new DokumenJamaah([
                'id_jamaah' => $idJamaah,
                'jenis_dokumen' => $jenis,
                'status_verifikasi' => 'Belum Ada',
            ]);
        });
    }

    /**
     * Mengunggah atau mengunggah ulang dokumen jamaah ke disk private (R8).
     */
    public function unggah(Jamaah|string $jamaah, string $jenisDokumen, UploadedFile $berkas): DokumenJamaah
    {
        $idJamaah = $jamaah instanceof Jamaah ? $jamaah->id_jamaah : $jamaah;

        if (! in_array($jenisDokumen, DokumenJamaah::JENIS, true)) {
            throw ValidationException::withMessages([
                'jenis_dokumen' => __('site.messages.form_error'),
            ]);
        }

        $this->validasiBerkasDokumen($berkas);

        $newPath = $berkas->store("dokumen/{$idJamaah}", 'local');
        $oldPath = null;

        try {
            $dokumen = DB::transaction(function () use ($idJamaah, $jenisDokumen, $newPath, &$oldPath): DokumenJamaah {
                $existing = DokumenJamaah::query()
                    ->where('id_jamaah', $idJamaah)
                    ->where('jenis_dokumen', $jenisDokumen)
                    ->lockForUpdate()
                    ->first();

                $oldPath = $existing?->file_path;

                return DokumenJamaah::updateOrCreate(
                    [
                        'id_jamaah' => $idJamaah,
                        'jenis_dokumen' => $jenisDokumen,
                    ],
                    [
                        'file_path' => $newPath,
                        'status_verifikasi' => 'Menunggu Cek',
                        'catatan_verifikasi' => null,
                        'diunggah_at' => now(),
                    ]
                );
            });
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }
            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        return $dokumen;
    }

    /**
     * Admin memverifikasi dokumen menjadi Valid atau Ditolak beserta catatan (R8).
     */
    public function verifikasi(DokumenJamaah $dokumen, string $status, ?string $catatan = null): DokumenJamaah
    {
        if (! in_array($status, ['Valid', 'Ditolak'], true)) {
            throw ValidationException::withMessages([
                'status_verifikasi' => __('site.messages.form_error'),
            ]);
        }

        $dokumen->status_verifikasi = $status;
        $dokumen->catatan_verifikasi = $catatan;
        $dokumen->save();

        return $dokumen->refresh();
    }

    private function validasiBerkasDokumen(UploadedFile $berkas): void
    {
        if (preg_match('/\.(php\d*|phtml|phar|exe|sh|bat|cmd|js|html?)\./i', $berkas->getClientOriginalName())) {
            throw ValidationException::withMessages([
                'berkas' => __('site.messages.berkas_tidak_valid'),
            ]);
        }

        $validator = Validator::make(
            ['berkas' => $berkas],
            [
                'berkas' => [
                    'required',
                    'file',
                    'max:4096',
                    'mimes:pdf,jpg,jpeg,png',
                    'mimetypes:application/pdf,image/jpeg,image/png',
                ],
            ]
        );

        if ($validator->fails()) {
            throw ValidationException::withMessages([
                'berkas' => __('site.messages.berkas_tidak_valid'),
            ]);
        }

        // Inspeksi magic bytes nyata via finfo untuk menolak berkas dengan MIME palsu
        $realPath = $berkas->getRealPath();
        $detectedMime = $realPath ? (new \finfo(FILEINFO_MIME_TYPE))->file($realPath) : false;

        if (! in_array($detectedMime, ['application/pdf', 'image/jpeg', 'image/png'], true)) {
            throw ValidationException::withMessages([
                'berkas' => __('site.messages.berkas_tidak_valid'),
            ]);
        }
    }
}
