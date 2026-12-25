<?php

namespace Tests\Feature;

use App\Models\DokumenJamaah;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Fase2BerkasDanCetakJamaahTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unduh_berkas_privat_mengembalikan_attachment_dan_menolak_lintas_jamaah(): void
    {
        Storage::fake('local');

        $jamaah1 = User::factory()->create(['id_jamaah' => 'JMH0001']);
        $jamaah2 = User::factory()->create(['id_jamaah' => 'JMH0002']);
        $admin = User::factory()->create(['id_staff' => 4]);
        $admin->role = 'admin';
        $admin->save();

        $dokumen = DokumenJamaah::where('id_jamaah', 'JMH0001')->firstOrFail();
        $path = 'dokumen/JMH0001/test-ktp.pdf';
        Storage::disk('local')->put($path, '%PDF-1.4 dummy content');
        $dokumen->update(['file_path' => $path]);

        // Pemilik sah dapat mengunduh berkas (?download=1)
        $respJamaah = $this->actingAs($jamaah1)
            ->get(route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumen->id_dokumen, 'download' => 1]))
            ->assertOk();
        $this->assertStringContainsString('attachment', (string) $respJamaah->headers->get('content-disposition'));

        // Admin dapat mengunduh berkas jamaah
        $respAdmin = $this->actingAs($admin)
            ->get(route('admin.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumen->id_dokumen, 'download' => 1]))
            ->assertOk();
        $this->assertStringContainsString('attachment', (string) $respAdmin->headers->get('content-disposition'));

        // Jamaah lain wajib ditolak (403)
        $this->actingAs($jamaah2)
            ->get(route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumen->id_dokumen, 'download' => 1]))
            ->assertForbidden();
    }

    public function test_jamaah_dapat_mencetak_kuitansi_sah_dan_bukti_pendaftaran_miliknya_saja(): void
    {
        $jamaah1 = User::factory()->create(['id_jamaah' => 'JMH0001']);
        $jamaah2 = User::factory()->create(['id_jamaah' => 'JMH0002']);

        $pendaftaran = Pendaftaran::with('jamaah')->findOrFail('REG-2026-001');
        $pembayaranSah = Pembayaran::where('no_pendaftaran', 'REG-2026-001')
            ->where('status_pembayaran', 'Sah')
            ->firstOrFail();

        // Kuitansi pembayaran Sah milik sendiri -> 200 OK
        $this->actingAs($jamaah1)
            ->get(route('jamaah.pembayaran.kuitansi', $pembayaranSah))
            ->assertOk()
            ->assertSee($pembayaranSah->no_kuitansi)
            ->assertSee($pendaftaran->no_pendaftaran);

        // Kuitansi milik jamaah lain -> 403 Forbidden
        $this->actingAs($jamaah2)
            ->get(route('jamaah.pembayaran.kuitansi', $pembayaranSah))
            ->assertForbidden();

        // Pembayaran Batal tidak bisa dicetak kuitansinya oleh jamaah -> 404
        $pembayaranBatal = Pembayaran::create([
            'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            'id_staff' => 4,
            'no_kuitansi' => 'KWT-TEST-BATAL-999',
            'tgl_bayar' => now(),
            'nominal_bayar' => 1_000_000,
            'metode' => 'Transfer Bank',
            'status_pembayaran' => 'Batal',
        ]);

        $this->actingAs($jamaah1)
            ->get(route('jamaah.pembayaran.kuitansi', $pembayaranBatal))
            ->assertNotFound();

        // Bukti pendaftaran milik sendiri -> 200 OK & NIK ter-masking
        $nikAsli = (string) $pendaftaran->jamaah->nik;
        $this->actingAs($jamaah1)
            ->get(route('jamaah.pendaftaran.bukti', $pendaftaran))
            ->assertOk()
            ->assertSee($pendaftaran->no_pendaftaran)
            ->assertSee(mask_tengah($nikAsli))
            ->assertDontSee($nikAsli);

        // Bukti pendaftaran milik jamaah lain -> 403 Forbidden
        $this->actingAs($jamaah2)
            ->get(route('jamaah.pendaftaran.bukti', $pendaftaran))
            ->assertForbidden();
    }
}
