<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_login_tidak_memicu_403_saat_intended_url_milik_peran_lain(): void
    {
        $jamaah = User::factory()->create(['id_jamaah' => 'JMH0001']);
        $admin = User::factory()->create(['id_staff' => 4]);
        $admin->role = 'admin';
        $admin->save();

        // Jamaah login padahal session url.intended menyimpan /admin -> harus diarahkan ke /akun, bukan 403
        $this->withSession(['url.intended' => url('/admin/pendaftaran')])
            ->post('/login', [
                'email' => $jamaah->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('jamaah.dashboard', absolute: false));

        $this->post('/logout');

        // Admin login padahal session url.intended menyimpan /akun -> harus diarahkan ke /admin, bukan 403
        $this->withSession(['url.intended' => url('/akun/dokumen')])
            ->post('/login', [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_fitur_ingat_saya_menyimpan_dan_menghapus_cookie_email(): void
    {
        $jamaah = User::factory()->create(['id_jamaah' => 'JMH0001']);

        $this->post('/login', [
            'email' => $jamaah->email,
            'password' => 'password',
            'remember' => '1',
        ])->assertCookie('alsafar_remember_email', $jamaah->email);

        $this->post('/logout');

        $this->post('/login', [
            'email' => $jamaah->email,
            'password' => 'password',
        ])->assertCookieExpired('alsafar_remember_email');
    }
}
