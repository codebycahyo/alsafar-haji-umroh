<?php

namespace Tests\Feature\Auth;

use App\Models\Jamaah;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee(__('site.auth.register_title'));
    }

    public function test_new_jamaah_can_register_and_creates_jamaah_and_user_atomically(): void
    {
        $jumlahJamaahAwal = Jamaah::count();

        $response = $this->post('/register', [
            'nama_lengkap' => 'Zahra Maulida',
            'nik' => '3275014506970099',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '1997-06-05',
            'no_hp' => '081299887766',
            'email' => 'zahra.baru@alsafar.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('jamaah.dashboard', absolute: false));

        $this->assertSame($jumlahJamaahAwal + 1, Jamaah::count());

        $user = User::where('email', 'zahra.baru@alsafar.test')->firstOrFail();
        $this->assertSame('jamaah', $user->role);
        $this->assertSame('JMH0015', $user->id_jamaah);
        $this->assertDatabaseHas('jamaah', [
            'id_jamaah' => 'JMH0015',
            'nik' => '3275014506970099',
            'nama_lengkap' => 'Zahra Maulida',
        ]);
    }

    public function test_registration_rejects_invalid_or_duplicate_nik_without_partial_rows(): void
    {
        $jumlahJamaahAwal = Jamaah::count();
        $jumlahUserAwal = User::count();

        // NIK kurang dari 16 digit
        $resInvalid = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'Uji Gagal',
            'nik' => '12345',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '1995-01-01',
            'no_hp' => '081233334444',
            'email' => 'gagal@alsafar.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $resInvalid->assertRedirect('/register');
        $resInvalid->assertSessionHasErrors('nik');

        // Email duplikat dengan NIK valid tidak boleh meninggalkan baris jamaah yatim
        User::factory()->create(['email' => 'sudah.ada@alsafar.test']);

        $resDupEmail = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'Uji Duplikat',
            'nik' => '3275011101950088',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '1995-01-11',
            'no_hp' => '081255556666',
            'email' => 'sudah.ada@alsafar.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $resDupEmail->assertRedirect('/register');
        $resDupEmail->assertSessionHasErrors('email');
        $this->assertSame($jumlahJamaahAwal, Jamaah::count());
        $this->assertSame($jumlahUserAwal + 1, User::count());
    }
}
