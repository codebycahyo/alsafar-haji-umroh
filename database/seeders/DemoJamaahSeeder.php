<?php

namespace Database\Seeders;

use App\Models\Jamaah;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoJamaahSeeder extends Seeder
{
    public function run(): void
    {
        $jamaah = Jamaah::find('JMH0001');

        if (! $jamaah) {
            return;
        }

        $user = User::firstOrNew(['email' => 'jamaah@alsafar.test']);
        $user->fill([
            'name' => $jamaah->nama_lengkap,
            'id_jamaah' => $jamaah->id_jamaah,
            'id_staff' => null,
        ]);

        if (! $user->exists) {
            $user->password = 'password';
        }

        $user->role = 'jamaah';
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->save();
    }
}
