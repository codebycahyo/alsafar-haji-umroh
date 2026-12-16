<?php

namespace Database\Seeders;

use App\Models\StaffAgen;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Hubungkan ke staff admin yang sudah ada di data contoh (id_staff = 4, Hendra Wijaya)
        $staffAdmin = StaffAgen::where('jabatan', 'Admin')->orderBy('id_staff')->first();

        $admin = User::firstOrNew(['email' => 'admin@alsafar.test']);
        $admin->fill([
            'name' => $staffAdmin?->nama_staff ?? 'Administrator',
            'id_staff' => $staffAdmin?->id_staff,
            'id_jamaah' => null,
        ]);

        if (! $admin->exists) {
            $admin->password = 'password';
        }

        $admin->role = 'admin';
        $admin->email_verified_at = $admin->email_verified_at ?? now();
        $admin->save();
    }
}
