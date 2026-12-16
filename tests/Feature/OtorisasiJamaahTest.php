<?php

namespace Tests\Feature;

use App\Models\DokumenJamaah;
use App\Models\Jamaah;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OtorisasiJamaahTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:jamaah'])
            ->get('/_test/akun/pendaftaran/{pendaftaran}', function (Pendaftaran $pendaftaran) {
                Gate::authorize('view', $pendaftaran);

                return response($pendaftaran->no_pendaftaran);
            });

        Route::middleware(['web', 'auth', 'role:jamaah'])
            ->get('/_test/akun/dokumen/{dokumen}', function (DokumenJamaah $dokumen) {
                Gate::authorize('view', $dokumen);

                return response((string) $dokumen->id_dokumen);
            });
    }

    public function test_jamaah_tidak_dapat_mengakses_pendaftaran_dokumen_dan_pembayaran_jamaah_lain(): void
    {
        $jamaah1 = User::factory()->create(['id_jamaah' => 'JMH0001']);
        $jamaah2 = User::factory()->create(['id_jamaah' => 'JMH0002']);

        $pendaftaranMilik1 = Pendaftaran::findOrFail('REG-2026-001'); // JMH0001
        $dokumenMilik1 = DokumenJamaah::where('id_jamaah', 'JMH0001')->firstOrFail();
        $pembayaranMilik1 = Pembayaran::where('no_pendaftaran', 'REG-2026-001')->firstOrFail();
        $konfirmasiMilik1 = KonfirmasiPembayaran::create([
            'no_pendaftaran' => 'REG-2026-001',
            'nominal' => 5_000_000,
            'metode' => 'Transfer Bank',
            'tgl_transfer' => '2026-12-15',
            'bukti_path' => 'bukti/REG-2026-001/dummy.jpg',
            'status' => 'Menunggu',
        ]);

        // Pemilik sah (JMH0001) diizinkan
        $this->actingAs($jamaah1)
            ->get('/_test/akun/pendaftaran/REG-2026-001')
            ->assertOk();

        $this->actingAs($jamaah1)
            ->get("/_test/akun/dokumen/{$dokumenMilik1->id_dokumen}")
            ->assertOk();

        $this->assertTrue(Gate::forUser($jamaah1)->allows('view', $pembayaranMilik1));
        $this->assertTrue(Gate::forUser($jamaah1)->allows('view', $konfirmasiMilik1));
        $this->assertTrue(Gate::forUser($jamaah1)->allows('view', Jamaah::findOrFail('JMH0001')));

        // Jamaah lain (JMH0002) wajib ditolak (403)
        $this->actingAs($jamaah2)
            ->get('/_test/akun/pendaftaran/REG-2026-001')
            ->assertForbidden();

        $this->actingAs($jamaah2)
            ->get("/_test/akun/dokumen/{$dokumenMilik1->id_dokumen}")
            ->assertForbidden();

        $this->assertFalse(Gate::forUser($jamaah2)->allows('view', $pendaftaranMilik1));
        $this->assertFalse(Gate::forUser($jamaah2)->allows('view', $dokumenMilik1));
        $this->assertFalse(Gate::forUser($jamaah2)->allows('view', $pembayaranMilik1));
        $this->assertFalse(Gate::forUser($jamaah2)->allows('view', $konfirmasiMilik1));
        $this->assertFalse(Gate::forUser($jamaah2)->allows('view', Jamaah::findOrFail('JMH0001')));
    }
}
