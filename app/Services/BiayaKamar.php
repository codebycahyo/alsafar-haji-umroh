<?php

namespace App\Services;

use InvalidArgumentException;

class BiayaKamar
{
    /**
     * Daftar seluruh tipe kamar beserta nominal tambahan biayanya.
     *
     * @return array<string, int>
     */
    public function daftarTipe(): array
    {
        /** @var array<string, int> $daftar */
        $daftar = config('biaya.kamar', [
            'Quad' => 0,
            'Triple' => 2_000_000,
            'Double' => 4_000_000,
        ]);

        return $daftar;
    }

    /**
     * Mengambil biaya tambahan berdasarkan tipe kamar (R1).
     */
    public function tambahan(string $tipeKamar): int
    {
        $daftar = $this->daftarTipe();

        if (! array_key_exists($tipeKamar, $daftar)) {
            throw new InvalidArgumentException("Tipe kamar tidak dikenali: {$tipeKamar}");
        }

        return (int) $daftar[$tipeKamar];
    }

    /**
     * Menghitung snapshot total_biaya = harga_paket + biaya_kamar(tipe_kamar) (R1).
     */
    public function hitungTotal(float|int|string $hargaPaket, string $tipeKamar): float
    {
        return round((float) $hargaPaket + $this->tambahan($tipeKamar), 2);
    }
}
