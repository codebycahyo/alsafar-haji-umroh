<?php

namespace Tests\Feature;

use App\Models\Cabang;
use App\Models\DokumenJamaah;
use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\StaffAgen;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class Fase1DatabaseAndAuthzTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:admin'])
            ->get('/_test/admin-only', fn () => response('ok-admin'));

        Route::middleware(['web', 'auth', 'role:jamaah'])
            ->get('/_test/jamaah-only', fn () => response('ok-jamaah'));
    }

    public function test_existing_seed_data_and_eloquent_relations_work(): void
    {
        $this->assertSame(3, Cabang::count());
        $this->assertSame(5, Paket::count());
        $this->assertSame(14, Jamaah::count());
        $this->assertSame(10, Pendaftaran::count());
        $this->assertSame(12, Pembayaran::count());

        $jamaah = Jamaah::with(['pendaftaran.jadwal.paket', 'dokumen'])->findOrFail('JMH0001');
        $this->assertSame('Ahmad Hidayat', $jamaah->nama_lengkap);
        $this->assertCount(3, $jamaah->dokumen);

        $pendaftaran = Pendaftaran::with(['jamaah', 'jadwal.hotelMakkah', 'jadwal.hotelMadinah', 'pembayaran', 'perlengkapan'])
            ->findOrFail('REG-2026-001');
        $this->assertSame('JMH0001', $pendaftaran->jamaah->id_jamaah);
        $this->assertSame('Makkah', $pendaftaran->jadwal->hotelMakkah->kota);
        $this->assertSame('Madinah', $pendaftaran->jadwal->hotelMadinah->kota);
        $this->assertCount(2, $pendaftaran->pembayaran);
        $this->assertNotNull($pendaftaran->perlengkapan);

        $paket = Paket::where('kode_paket', 'UMR-REG-09')->firstOrFail();
        $this->assertSame('kode_paket', $paket->getRouteKeyName());
        $this->assertCount(5, $paket->daftarFasilitas());
    }

    public function test_seeders_are_additive_and_idempotent(): void
    {
        $jadwalAwal = Jadwal::count();
        $staffAwal = StaffAgen::count();

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($staffAwal + 1, StaffAgen::count());
        $this->assertSame($jadwalAwal + 3, Jadwal::count());

        $admin = User::where('email', 'admin@alsafar.test')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertSame(4, $admin->id_staff);

        $demoJamaah = User::where('email', 'jamaah@alsafar.test')->firstOrFail();
        $this->assertTrue($demoJamaah->isJamaah());
        $this->assertSame('JMH0001', $demoJamaah->id_jamaah);
    }

    public function test_role_cannot_be_mass_assigned_and_ensure_role_middleware_enforces_access(): void
    {
        $user = new User([
            'name' => 'Percobaan',
            'email' => 'percobaan@alsafar.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $user->save();
        $user->refresh();

        $this->assertSame('jamaah', $user->role);

        $this->get('/_test/admin-only')->assertRedirect('/login');
        $this->actingAs($user)->get('/_test/admin-only')->assertForbidden();
        $this->actingAs($user)->get('/_test/jamaah-only')->assertOk();

        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $this->actingAs($admin)->get('/_test/admin-only')->assertOk();
        $this->actingAs($admin)->get('/_test/jamaah-only')->assertForbidden();
    }

    public function test_policies_prevent_cross_jamaah_access_and_protect_pembayaran_from_deletion(): void
    {
        $user1 = User::factory()->create(['id_jamaah' => 'JMH0001']);
        $user2 = User::factory()->create(['id_jamaah' => 'JMH0002']);
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $pendaftaran1 = Pendaftaran::findOrFail('REG-2026-001');
        $dokumen1 = DokumenJamaah::where('id_jamaah', 'JMH0001')->firstOrFail();
        $pembayaran1 = Pembayaran::where('no_pendaftaran', 'REG-2026-001')->firstOrFail();

        $this->assertTrue(Gate::forUser($user1)->allows('view', $pendaftaran1));
        $this->assertFalse(Gate::forUser($user2)->allows('view', $pendaftaran1));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $pendaftaran1));

        $this->assertTrue(Gate::forUser($user1)->allows('view', $dokumen1));
        $this->assertFalse(Gate::forUser($user2)->allows('view', $dokumen1));

        $this->assertTrue(Gate::forUser($user1)->allows('view', $pembayaran1));
        $this->assertFalse(Gate::forUser($user2)->allows('view', $pembayaran1));
        $this->assertFalse(Gate::forUser($admin)->allows('delete', $pembayaran1));
    }
}
