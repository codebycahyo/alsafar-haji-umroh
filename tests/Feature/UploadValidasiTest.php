<?php

namespace Tests\Feature;

use App\Models\Jamaah;
use App\Models\Pendaftaran;
use App\Services\DokumenService;
use App\Services\PembayaranService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UploadValidasiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unggah_dokumen_menyimpan_ke_disk_private_dengan_nama_acak_dan_mengganti_berkas_lama(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $service = app(DokumenService::class);
        $jamaah = Jamaah::findOrFail('JMH0014');

        // Sebelum unggah, semua 5 jenis tampil sebagai Belum Ada (R8)
        $daftarAwal = $service->daftarUntukJamaah($jamaah);
        $this->assertCount(5, $daftarAwal);
        $this->assertTrue($daftarAwal->every(fn ($d) => $d->status_verifikasi === 'Belum Ada'));

        // Unggah pertama
        $berkasPertama = UploadedFile::fake()->image('ktp-asli.jpg', 500, 320);
        $dokumen = $service->unggah($jamaah, 'KTP', $berkasPertama);

        $this->assertSame('Menunggu Cek', $dokumen->status_verifikasi);
        $this->assertNotNull($dokumen->file_path);
        $this->assertStringStartsWith('dokumen/JMH0014/', $dokumen->file_path);
        $this->assertStringNotContainsString('ktp-asli', $dokumen->file_path);
        Storage::disk('local')->assertExists($dokumen->file_path);
        Storage::disk('public')->assertMissing($dokumen->file_path);

        $pathPertama = $dokumen->file_path;

        // Verifikasi oleh admin menjadi Ditolak
        $service->verifikasi($dokumen, 'Ditolak', 'Foto terpotong');
        $this->assertSame('Ditolak', $dokumen->fresh()->status_verifikasi);

        // Unggah ulang: berkas lama dihapus, catatan direset, status kembali ke Menunggu Cek (R8)
        $berkasKedua = UploadedFile::fake()->createWithContent(
            'ktp-ulang.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"
        );
        $dokumenUlang = $service->unggah($jamaah, 'KTP', $berkasKedua);

        $this->assertSame('Menunggu Cek', $dokumenUlang->status_verifikasi);
        $this->assertNull($dokumenUlang->catatan_verifikasi);
        Storage::disk('local')->assertMissing($pathPertama);
        Storage::disk('local')->assertExists($dokumenUlang->file_path);
    }

    public function test_unggah_menolak_mime_palsu_ekstensi_ganda_dan_ukuran_lebih_dari_4_mb(): void
    {
        Storage::fake('local');

        $dokumenService = app(DokumenService::class);
        $pembayaranService = app(PembayaranService::class);
        $jamaah = Jamaah::findOrFail('JMH0014');
        $pendaftaran = Pendaftaran::findOrFail('REG-2026-002'); // status Cicilan

        // 1. MIME palsu: isi kode PHP diberi nama .jpg
        $mimePalsu = UploadedFile::fake()->createWithContent('palsu.jpg', '<?php echo "hack"; ?>');
        try {
            $dokumenService->unggah($jamaah, 'Paspor', $mimePalsu);
            $this->fail('Seharusnya menolak berkas dengan MIME palsu.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.berkas_tidak_valid'), $e->errors()['berkas'][0]);
        }

        // 2. Ekstensi ganda berbahaya (.php.jpg)
        $ekstensiGanda = UploadedFile::fake()->image('shell.php.jpg', 100, 100);
        try {
            $dokumenService->unggah($jamaah, 'Paspor', $ekstensiGanda);
            $this->fail('Seharusnya menolak berkas berekstensi ganda.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.berkas_tidak_valid'), $e->errors()['berkas'][0]);
        }

        // 3. Ukuran > 4 MB (4096 KB) pada bukti pembayaran
        $terlaluBesar = UploadedFile::fake()->create('resi-besar.pdf', 4500, 'application/pdf');
        try {
            $pembayaranService->kirimKonfirmasi($pendaftaran, 5_000_000, 'Transfer Bank', '2026-12-15', $terlaluBesar);
            $this->fail('Seharusnya menolak berkas lebih dari 4 MB.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.berkas_tidak_valid'), $e->errors()['bukti'][0]);
        }
    }
}
