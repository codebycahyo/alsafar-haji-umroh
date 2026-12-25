<?php

namespace Tests\Feature;

use App\Models\DokumenJamaah;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\PerlengkapanJamaah;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Fase3OperasionalAdminTest extends TestCase
{
    use DatabaseTransactions;

    private function buatAdmin(): User
    {
        $admin = User::factory()->create(['id_staff' => 4]);
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    public function test_detail_jadwal_manifes_dan_detail_pendaftaran_bebas_n_plus_1(): void
    {
        $admin = $this->buatAdmin();
        $jadwal = Jadwal::firstOrFail();
        $pendaftaran = Pendaftaran::findOrFail('REG-2026-001');

        Model::preventLazyLoading(true);
        try {
            $this->actingAs($admin)
                ->get(route('admin.jadwal.show', $jadwal))
                ->assertOk()
                ->assertSee($jadwal->kode_kloter);

            $this->actingAs($admin)
                ->get(route('admin.jadwal.manifes', $jadwal))
                ->assertOk()
                ->assertSee($jadwal->kode_kloter);

            $this->actingAs($admin)
                ->get(route('admin.pendaftaran.show', $pendaftaran))
                ->assertOk()
                ->assertSee($pendaftaran->no_pendaftaran);
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_quick_action_verifikasi_dokumen_dan_perlengkapan_lengkap(): void
    {
        $admin = $this->buatAdmin();
        $dokumen = DokumenJamaah::where('status_verifikasi', 'Menunggu Cek')->firstOrFail();

        // Tolak dokumen cepat dengan catatan
        $this->actingAs($admin)
            ->post(route('admin.dokumen.verifikasi', $dokumen), [
                'status_verifikasi' => 'Ditolak',
                'catatan_verifikasi' => 'Foto buram, mohon unggah ulang',
            ])
            ->assertRedirect(route('admin.dokumen.index'));

        $dokumen->refresh();
        $this->assertSame('Ditolak', $dokumen->status_verifikasi);
        $this->assertSame('Foto buram, mohon unggah ulang', $dokumen->catatan_verifikasi);

        // Validasi dokumen cepat
        $this->actingAs($admin)
            ->post(route('admin.dokumen.verifikasi', $dokumen), [
                'status_verifikasi' => 'Valid',
            ])
            ->assertRedirect(route('admin.dokumen.index'));

        $dokumen->refresh();
        $this->assertSame('Valid', $dokumen->status_verifikasi);

        // Quick action perlengkapan lengkap
        $perlengkapan = PerlengkapanJamaah::firstOrFail();
        $perlengkapan->update([
            'status_koper' => 'Belum Diambil',
            'status_ihram' => 'Belum Diambil',
            'status_buku' => 'Belum Diambil',
            'tgl_ambil' => null,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.perlengkapan.lengkap', $perlengkapan))
            ->assertRedirect(route('admin.perlengkapan.index'));

        $perlengkapan->refresh();
        $this->assertSame('Sudah Diambil', $perlengkapan->status_koper);
        $this->assertSame('Sudah Diambil', $perlengkapan->status_ihram);
        $this->assertSame('Sudah Diambil', $perlengkapan->status_buku);
        $this->assertNotNull($perlengkapan->tgl_ambil);
    }
}
