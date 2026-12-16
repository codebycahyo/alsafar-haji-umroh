<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\Pembayaran;
use App\Models\PerlengkapanJamaah;
use App\Models\User;
use App\Services\PembayaranService;
use App\Services\PendaftaranService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StatusPembayaranTest extends TestCase
{
    use DatabaseTransactions;

    public function test_konfirmasi_pembayaran_mengubah_status_otomatis_dan_membuat_perlengkapan_serta_kuitansi(): void
    {
        Storage::fake('local');

        $pendaftaranService = app(PendaftaranService::class);
        $pembayaranService = app(PembayaranService::class);

        $admin = User::factory()->create(['id_staff' => 4]);
        $admin->role = 'admin';
        $admin->save();

        $jamaah = Jamaah::findOrFail('JMH0013');
        $jadwal = Jadwal::findOrFail(5); // Paket 5: Rp 62.000.000
        $pendaftaran = $pendaftaranService->daftarOnline($jamaah, $jadwal, 'Quad');

        $this->assertSame('Menunggu DP', $pendaftaran->status_pendaftaran);
        $this->assertNull(PerlengkapanJamaah::where('no_pendaftaran', $pendaftaran->no_pendaftaran)->first());

        // 1. Kirim & setujui DP Rp 20.000.000 -> status menjadi Cicilan + perlengkapan otomatis dibuat (R5, R9, R10)
        $buktiDp = UploadedFile::fake()->image('bukti-dp.jpg', 600, 800);
        $konfirmasiDp = $pembayaranService->kirimKonfirmasi(
            $pendaftaran,
            20_000_000,
            'Transfer Bank',
            '2026-12-15',
            $buktiDp
        );

        $this->assertSame('Menunggu', $konfirmasiDp->status);
        Storage::disk('local')->assertExists($konfirmasiDp->bukti_path);

        $pembayaranDp = $pembayaranService->setujuiKonfirmasi($konfirmasiDp, $admin, 'DP diterima');
        $pendaftaran->refresh();

        $this->assertSame('Sah', $pembayaranDp->status_pembayaran);
        $this->assertStringStartsWith('KWT-2026-', $pembayaranDp->no_kuitansi);
        $this->assertSame($konfirmasiDp->bukti_path, $pembayaranDp->bukti_bayar);
        $this->assertSame('Cicilan', $pendaftaran->status_pendaftaran);
        $this->assertEquals(42_000_000.00, $pembayaranService->sisaTagihan($pendaftaran));
        $this->assertNotNull(PerlengkapanJamaah::where('no_pendaftaran', $pendaftaran->no_pendaftaran)->first());

        // 2. Tolak konfirmasi tidak membuat pembayaran baru (R9)
        $jumlahPembayaranSebelum = Pembayaran::where('no_pendaftaran', $pendaftaran->no_pendaftaran)->count();
        $konfirmasiTolak = $pembayaranService->kirimKonfirmasi(
            $pendaftaran,
            10_000_000,
            'Transfer Bank',
            '2026-12-15',
            UploadedFile::fake()->image('buram.png')
        );
        $pembayaranService->tolakKonfirmasi($konfirmasiTolak, 'Nominal pada resi tidak terbaca');

        $this->assertSame('Ditolak', $konfirmasiTolak->fresh()->status);
        $this->assertSame($jumlahPembayaranSebelum, Pembayaran::where('no_pendaftaran', $pendaftaran->no_pendaftaran)->count());

        // 3. Pelunasan Rp 42.000.000 -> status menjadi Lunas (R5)
        $konfirmasiLunas = $pembayaranService->kirimKonfirmasi(
            $pendaftaran,
            42_000_000,
            'Virtual Account',
            '2026-12-15',
            UploadedFile::fake()->createWithContent('resi.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF")
        );
        $pembayaranLunas = $pembayaranService->setujuiKonfirmasi($konfirmasiLunas, $admin);
        $pendaftaran->refresh();

        $this->assertNotSame($pembayaranDp->no_kuitansi, $pembayaranLunas->no_kuitansi);
        $this->assertSame('Lunas', $pendaftaran->status_pendaftaran);
        $this->assertEquals(0.0, $pembayaranService->sisaTagihan($pendaftaran));

        // 4. Batalkan pembayaran pelunasan (R14) -> baris tetap ada, status kembali ke Cicilan (R5)
        $pembayaranService->batalkanPembayaran($pembayaranLunas);
        $pendaftaran->refresh();

        $this->assertSame('Batal', $pembayaranLunas->fresh()->status_pembayaran);
        $this->assertSame('Cicilan', $pendaftaran->status_pendaftaran);

        // 5. Batalkan pembayaran DP -> status kembali ke Menunggu DP
        $pembayaranService->batalkanPembayaran($pembayaranDp);
        $this->assertSame('Menunggu DP', $pendaftaran->fresh()->status_pendaftaran);

        $this->assertZeroR5Violations();
    }

    private function assertZeroR5Violations(): void
    {
        $violations = DB::select("
            SELECT p.no_pendaftaran FROM pendaftaran p
            LEFT JOIN pembayaran b ON b.no_pendaftaran=p.no_pendaftaran AND b.status_pembayaran='Sah'
            WHERE p.status_pendaftaran='Lunas'
            GROUP BY p.no_pendaftaran, p.total_biaya
            HAVING COALESCE(SUM(b.nominal_bayar),0) < p.total_biaya
        ");

        $this->assertCount(0, $violations);
    }
}
