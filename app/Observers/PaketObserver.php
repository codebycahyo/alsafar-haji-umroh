<?php

namespace App\Observers;

use App\Models\LogPerubahanPaket;
use App\Models\Paket;
use Illuminate\Support\Facades\Auth;

class PaketObserver
{
    /**
     * Mencatat riwayat setiap kali harga_paket mengalami perubahan nilai (R12).
     */
    public function updated(Paket $paket): void
    {
        if (! $paket->wasChanged('harga_paket')) {
            return;
        }

        $hargaLama = round((float) $paket->getOriginal('harga_paket'), 2);
        $hargaBaru = round((float) $paket->harga_paket, 2);

        if ($hargaLama === $hargaBaru) {
            return;
        }

        $nama = Auth::user()?->name ?? 'Sistem';

        LogPerubahanPaket::create([
            'kode_paket' => (string) $paket->kode_paket,
            'harga_lama' => $hargaLama,
            'harga_baru' => $hargaBaru,
            'waktu_ubah' => now(),
            'keterangan' => "Diubah melalui dasbor admin oleh {$nama}",
        ]);
    }
}
