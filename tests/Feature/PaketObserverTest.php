<?php

namespace Tests\Feature;

use App\Models\LogPerubahanPaket;
use App\Models\Paket;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PaketObserverTest extends TestCase
{
    use DatabaseTransactions;

    public function test_mengubah_harga_paket_mencatat_log_dan_tidak_mengubah_snapshot_pendaftaran_lama(): void
    {
        $admin = User::factory()->create(['name' => 'Hendra Wijaya', 'id_staff' => 4]);
        $admin->role = 'admin';
        $admin->save();

        $this->actingAs($admin);

        $paket = Paket::where('kode_paket', 'UMR-REG-09')->firstOrFail();
        $pendaftaranLama = Pendaftaran::findOrFail('REG-2026-001'); // Paket 1, Quad, 29.500.000
        $biayaSnapshotAwal = (float) $pendaftaranLama->total_biaya;
        $jumlahLogAwal = LogPerubahanPaket::count();

        // Mengubah nama paket saja tidak boleh membuat log perubahan harga
        $paket->update(['nama_paket' => 'Umrah Reguler Barokah 9 Hari Baru']);
        $this->assertSame($jumlahLogAwal, LogPerubahanPaket::count());

        // Mengubah harga_paket harus mencatat log otomatis (R12)
        $paket->update(['harga_paket' => 31_000_000]);

        $this->assertSame($jumlahLogAwal + 1, LogPerubahanPaket::count());

        $log = LogPerubahanPaket::where('kode_paket', 'UMR-REG-09')->latest('id_log')->firstOrFail();
        $this->assertEquals(29_500_000.00, (float) $log->harga_lama);
        $this->assertEquals(31_000_000.00, (float) $log->harga_baru);
        $this->assertSame('Diubah melalui dasbor admin oleh Hendra Wijaya', $log->keterangan);

        // R1: total_biaya pendaftaran lama tetap snapshot semula
        $this->assertEquals($biayaSnapshotAwal, (float) $pendaftaranLama->fresh()->total_biaya);
    }
}
