<?php

namespace Tests\Feature;

use App\Models\KonfirmasiPembayaran;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDasborKerangkaTest extends TestCase
{
    use DatabaseTransactions;

    private function buatAdmin(): User
    {
        $admin = User::factory()->create([
            'name' => 'Hendra Wijaya',
            'id_staff' => 4,
        ]);
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    public function test_jamaah_ditolak_membuka_admin_sedangkan_admin_melihat_statistik_akurat(): void
    {
        $jamaah = User::factory()->create(['id_jamaah' => 'JMH0001']);
        $this->actingAs($jamaah)->get('/admin')->assertForbidden();

        $admin = $this->buatAdmin();
        $res = $this->actingAs($admin)->get('/admin');

        $res->assertOk();
        $res->assertSee('data-admin-chart="bar"', false);
        $res->assertSee('data-admin-chart="doughnut"', false);
        // Total pemasukan Sah 11 transaksi data contoh = Rp 254.000.000
        $res->assertSee('Rp 254.000.000');
    }

    public function test_admin_menyetujui_dan_menolak_konfirmasi_serta_mencetak_kuitansi(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('bukti/REG-2026-009/transfer.jpg', 'dummy-image');

        $admin = $this->buatAdmin();

        // REG-2026-009 awalnya berstatus Menunggu DP (total_biaya 42.000.000)
        $konfirmasiSetuju = KonfirmasiPembayaran::create([
            'no_pendaftaran' => 'REG-2026-009',
            'nominal' => 12_000_000,
            'metode' => 'Transfer Bank',
            'tgl_transfer' => '2026-12-15',
            'bukti_path' => 'bukti/REG-2026-009/transfer.jpg',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.konfirmasi.show', $konfirmasiSetuju))
            ->assertOk()
            ->assertSee('REG-2026-009');

        $this->actingAs($admin)
            ->post(route('admin.konfirmasi.setujui', $konfirmasiSetuju), [
                'catatan_admin' => 'Mutasi rekening cocok',
            ])
            ->assertRedirect(route('admin.konfirmasi.show', $konfirmasiSetuju));

        $konfirmasiSetuju->refresh();
        $this->assertSame('Disetujui', $konfirmasiSetuju->status);
        $this->assertNotNull($konfirmasiSetuju->id_pembayaran);
        $this->assertSame('Cicilan', Pendaftaran::findOrFail('REG-2026-009')->status_pendaftaran);

        $pembayaranBaru = Pembayaran::findOrFail($konfirmasiSetuju->id_pembayaran);

        // Halaman kuitansi cetak dapat dibuka dan memuat nomor kuitansi unik
        $this->actingAs($admin)
            ->get(route('admin.pembayaran.kuitansi', $pembayaranBaru))
            ->assertOk()
            ->assertSee($pembayaranBaru->no_kuitansi)
            ->assertSee('Rp 12.000.000');

        // Konfirmasi kedua ditolak -> tidak menambah baris pembayaran
        $jumlahPembayaran = Pembayaran::count();
        $konfirmasiTolak = KonfirmasiPembayaran::create([
            'no_pendaftaran' => 'REG-2026-009',
            'nominal' => 5_000_000,
            'metode' => 'Transfer Bank',
            'tgl_transfer' => '2026-12-15',
            'bukti_path' => 'bukti/REG-2026-009/transfer.jpg',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.konfirmasi.tolak', $konfirmasiTolak), [
                'catatan_admin' => 'Bukti tidak sesuai nominal',
            ])
            ->assertRedirect(route('admin.konfirmasi.show', $konfirmasiTolak));

        $this->assertSame('Ditolak', $konfirmasiTolak->fresh()->status);
        $this->assertSame($jumlahPembayaran, Pembayaran::count());
    }

    public function test_laporan_pembayaran_ekspor_csv_dan_log_harga_paket_berfungsi(): void
    {
        $admin = $this->buatAdmin();

        $laporan = $this->actingAs($admin)
            ->get('/admin/laporan/pembayaran?dari=2026-08-01&sampai=2026-08-31&status=Sah');
        $laporan->assertOk();
        $laporan->assertSee('KWT-2026-001');
        $laporan->assertSee('Rp 254.000.000');

        $csv = $this->actingAs($admin)
            ->get('/admin/laporan/pembayaran?dari=2026-08-01&sampai=2026-08-31&status=Sah&export=csv');
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));

        // Ubah harga paket lalu periksa tampilan read-only Log Harga Paket
        $this->actingAs($admin);
        Paket::where('kode_paket', 'UMR-REG-09')->firstOrFail()->update([
            'harga_paket' => 30_500_000,
        ]);

        $logPage = $this->actingAs($admin)->get('/admin/log-paket');
        $logPage->assertOk();
        $logPage->assertSee('UMR-REG-09');
        $logPage->assertSee('Rp 29.500.000');
        $logPage->assertSee('Rp 30.500.000');
        $logPage->assertSee('Hendra Wijaya');
    }
}
