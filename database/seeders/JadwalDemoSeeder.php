<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;

class JadwalDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Menambah jadwal Umrah mendatang tahun 2027 secara additive tanpa menyentuh 5 jadwal lama
        $jadwalBaru = [
            [
                'kode_kloter' => 'KLT-2027-03',
                'id_paket' => 1,
                'id_maskapai' => 1,
                'id_muthawwif' => 1,
                'id_hotel_makkah' => 2,
                'id_hotel_madinah' => 4,
                'tgl_berangkat' => '2027-02-15',
                'kuota_total' => 45,
                'kuota_tersedia' => 45,
            ],
            [
                'kode_kloter' => 'KLT-2027-04',
                'id_paket' => 2,
                'id_maskapai' => 2,
                'id_muthawwif' => 2,
                'id_hotel_makkah' => 1,
                'id_hotel_madinah' => 3,
                'tgl_berangkat' => '2027-03-08',
                'kuota_total' => 30,
                'kuota_tersedia' => 30,
            ],
            [
                'kode_kloter' => 'KLT-2027-05',
                'id_paket' => 3,
                'id_maskapai' => 2,
                'id_muthawwif' => 3,
                'id_hotel_makkah' => 1,
                'id_hotel_madinah' => 3,
                'tgl_berangkat' => '2027-04-12',
                'kuota_total' => 25,
                'kuota_tersedia' => 25,
            ],
        ];

        foreach ($jadwalBaru as $item) {
            Jadwal::firstOrCreate(
                ['kode_kloter' => $item['kode_kloter']],
                $item
            );
        }
    }
}
