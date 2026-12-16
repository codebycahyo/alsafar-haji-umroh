<?php

namespace App\Services;

use App\Models\Jamaah;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;

class KodeGenerator
{
    /**
     * Menghasilkan ID jamaah berikutnya dengan format JMH0001.
     * Wajib dipanggil di dalam DB::transaction agar lockForUpdate efektif.
     */
    public function idJamaah(): string
    {
        $existing = Jamaah::query()
            ->where('id_jamaah', 'like', 'JMH%')
            ->lockForUpdate()
            ->pluck('id_jamaah');

        $max = 0;
        foreach ($existing as $id) {
            if (preg_match('/^JMH(\d+)$/', (string) $id, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return 'JMH'.str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Menghasilkan nomor pendaftaran format REG-{tahun}-{urut 3 digit} (R2).
     * Wajib dipanggil di dalam DB::transaction agar lockForUpdate efektif.
     */
    public function noPendaftaran(?int $tahun = null): string
    {
        $tahun ??= (int) now()->format('Y');
        $prefix = "REG-{$tahun}-";

        $existing = Pendaftaran::query()
            ->where('no_pendaftaran', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->pluck('no_pendaftaran');

        $max = 0;
        foreach ($existing as $kode) {
            $suffix = substr((string) $kode, strlen($prefix));
            if (ctype_digit($suffix)) {
                $max = max($max, (int) $suffix);
            }
        }

        return $prefix.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Menghasilkan nomor kuitansi format KWT-{tahun}-{urut 3 digit} (R3).
     * Wajib dipanggil di dalam DB::transaction agar lockForUpdate efektif.
     */
    public function noKuitansi(?int $tahun = null): string
    {
        $tahun ??= (int) now()->format('Y');
        $prefix = "KWT-{$tahun}-";

        $existing = Pembayaran::query()
            ->where('no_kuitansi', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->pluck('no_kuitansi');

        $max = 0;
        foreach ($existing as $kode) {
            $suffix = substr((string) $kode, strlen($prefix));
            if (ctype_digit($suffix)) {
                $max = max($max, (int) $suffix);
            }
        }

        return $prefix.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
