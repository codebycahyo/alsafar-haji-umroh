<?php

namespace Database\Seeders;

use App\Models\StaffAgen;
use Illuminate\Database\Seeder;

class StaffOnlineSeeder extends Seeder
{
    public function run(): void
    {
        // Staff khusus untuk menampung pendaftaran mandiri via Website (R13)
        StaffAgen::firstOrCreate(
            ['email' => 'online@alsafar.test'],
            [
                'id_cabang' => 1,
                'nama_staff' => 'Pendaftaran Online',
                'jabatan' => 'CS',
                'no_hp' => '-',
            ]
        );
    }
}
