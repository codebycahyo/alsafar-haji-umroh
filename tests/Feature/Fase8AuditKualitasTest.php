<?php

namespace Tests\Feature;

use App\Models\DokumenJamaah;
use App\Models\Jadwal;
use App\Models\KonfirmasiPembayaran;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DemoJamaahSeeder;
use Database\Seeders\JadwalDemoSeeder;
use Database\Seeders\StaffOnlineSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Fase8AuditKualitasTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            StaffOnlineSeeder::class,
            AdminSeeder::class,
            DemoJamaahSeeder::class,
            JadwalDemoSeeder::class,
        ]);
    }

    public function test_audit_bebas_n_plus_1_pada_seluruh_halaman_daftar(): void
    {
        Model::preventLazyLoading(true);

        try {
            // 1. Halaman daftar publik
            $publicRoutes = [
                '/' => 15,
                '/paket' => 8,
                '/jadwal' => 10,
            ];

        foreach ($publicRoutes as $uri => $maxQueries) {
            DB::flushQueryLog();
            DB::enableQueryLog();

            $response = $this->get($uri);
            $queries = DB::getQueryLog();
            DB::disableQueryLog();

            $response->assertOk();
            $this->assertLessThanOrEqual(
                $maxQueries,
                count($queries),
                sprintf('Potensi N+1 di rute publik [%s]: %d query dijalankan.', $uri, count($queries))
            );
        }

        // 2. Halaman daftar area jamaah
        $jamaahUser = User::where('email', 'jamaah@alsafar.test')->firstOrFail();
            $jamaahRoutes = [
                '/akun' => 15,
                '/akun/dokumen' => 10,
                '/akun/pembayaran' => 12,
            ];

        foreach ($jamaahRoutes as $uri => $maxQueries) {
            DB::flushQueryLog();
            DB::enableQueryLog();

            $response = $this->actingAs($jamaahUser)->get($uri);
            $queries = DB::getQueryLog();
            DB::disableQueryLog();

            $response->assertOk();
            $this->assertLessThanOrEqual(
                $maxQueries,
                count($queries),
                sprintf('Potensi N+1 di rute jamaah [%s]: %d query dijalankan.', $uri, count($queries))
            );
        }

        // 3. Seluruh 16 halaman daftar dasbor & CRUD admin
        $adminUser = User::where('email', 'admin@alsafar.test')->firstOrFail();
            $adminRoutes = [
                '/admin' => 16,
                '/admin/konfirmasi' => 10,
            '/admin/laporan/pembayaran' => 10,
            '/admin/log-paket' => 10,
            '/admin/paket' => 10,
            '/admin/hotel' => 10,
            '/admin/jadwal' => 10,
            '/admin/jamaah' => 10,
            '/admin/dokumen' => 10,
            '/admin/pendaftaran' => 10,
            '/admin/pembayaran' => 10,
            '/admin/perlengkapan' => 10,
            '/admin/maskapai' => 10,
            '/admin/muthawwif' => 10,
            '/admin/cabang' => 10,
            '/admin/staff' => 10,
        ];

            foreach ($adminRoutes as $uri => $maxQueries) {
                DB::flushQueryLog();
                DB::enableQueryLog();

                $response = $this->actingAs($adminUser)->get($uri);
                $queries = DB::getQueryLog();
                DB::disableQueryLog();

                $response->assertOk();
                $this->assertLessThanOrEqual(
                    $maxQueries,
                    count($queries),
                    sprintf('Potensi N+1 di rute admin [%s]: %d query dijalankan.', $uri, count($queries))
                );
            }
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_skenario_demo_presentasi_8_langkah_dan_uji_integritas_r4_r5(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        // Langkah 1: Buka landing -> katalog paket -> detail paket (kode_paket)
        $this->get('/')->assertOk();
        $this->get('/paket')->assertOk();
        $paket = Paket::where('kode_paket', 'UMR-REG-09')->firstOrFail();
        $this->get(route('paket.show', $paket))->assertOk()->assertSee($paket->nama_paket);

        // Langkah 2: Register jamaah baru -> daftar jadwal mendatang (Quad)
        $this->post('/register', [
            'nama_lengkap' => 'Zahra Maulida',
            'nik' => '3273011508990044',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '1999-08-15',
            'no_hp' => '081388889999',
            'email' => 'zahra.demo@alsafar.test',
            'alamat' => 'Jl. Merdeka No. 12, Bandung',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('jamaah.dashboard'));

        $newUser = User::where('email', 'zahra.demo@alsafar.test')->firstOrFail();
        $this->assertMatchesRegularExpression('/^JMH\d{4}$/', (string) $newUser->id_jamaah);

        $jadwal = Jadwal::where('id_paket', $paket->id_paket)
            ->whereDate('tgl_berangkat', '>=', now()->toDateString())
            ->where('kuota_tersedia', '>', 0)
            ->firstOrFail();

        $kuotaSebelum = (int) $jadwal->kuota_tersedia;

        $this->actingAs($newUser)->post(route('jamaah.daftar.store', $jadwal), [
            'tipe_kamar' => 'Quad',
            'catatan' => 'Pendaftaran demo presentasi',
        ])->assertRedirect();

        $jadwal->refresh();
        $this->assertSame($kuotaSebelum - 1, (int) $jadwal->kuota_tersedia);

        $pendaftaran = Pendaftaran::where('id_jamaah', $newUser->id_jamaah)
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->firstOrFail();
        $hargaSnapshot = (float) $pendaftaran->total_biaya;
        $this->assertEquals((float) $paket->harga_paket, $hargaSnapshot);

        // Langkah 3: Unggah KTP & Paspor -> status Menunggu Cek & berkas privat terlindungi
        $this->actingAs($newUser)->post(route('jamaah.dokumen.store'), [
            'jenis_dokumen' => 'KTP',
            'nomor_dokumen' => '3273011508990044',
            'berkas' => UploadedFile::fake()->image('ktp-zahra.jpg', 600, 400),
        ])->assertRedirect(route('jamaah.dokumen.index'));

        $this->actingAs($newUser)->post(route('jamaah.dokumen.store'), [
            'jenis_dokumen' => 'Paspor',
            'nomor_dokumen' => 'X9988776',
            'tgl_expired' => now()->addYears(3)->toDateString(),
            'berkas' => UploadedFile::fake()->createWithContent(
                'paspor-zahra.pdf',
                "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n"
            ),
        ])->assertRedirect(route('jamaah.dokumen.index'));

        $dokKtp = DokumenJamaah::where('id_jamaah', $newUser->id_jamaah)
            ->where('jenis_dokumen', 'KTP')
            ->firstOrFail();
        $this->assertSame('Menunggu Cek', $dokKtp->status_verifikasi);
        Storage::disk('local')->assertExists($dokKtp->file_path);
        Storage::disk('public')->assertMissing($dokKtp->file_path);

        // Jamaah lain ditolak 403 ketika mencoba mengakses berkas jamaah baru
        $otherJamaah = User::where('email', 'jamaah@alsafar.test')->firstOrFail();
        $this->actingAs($otherJamaah)
            ->get(route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokKtp->id_dokumen]))
            ->assertForbidden();

        // Langkah 4: Kirim konfirmasi pembayaran DP
        $nominalDp = 10000000;
        $this->actingAs($newUser)->post(route('jamaah.pembayaran.store'), [
            'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            'metode' => 'Transfer Bank',
            'nominal' => $nominalDp,
            'tgl_transfer' => now()->toDateString(),
            'bukti' => UploadedFile::fake()->image('bukti-dp.png', 500, 700),
        ])->assertRedirect();

        $konfirmasiDp = KonfirmasiPembayaran::where('no_pendaftaran', $pendaftaran->no_pendaftaran)
            ->latest('id')
            ->firstOrFail();
        $this->assertSame('Menunggu', $konfirmasiDp->status);

        // Langkah 5: Login admin -> verifikasi dokumen Valid -> setujui DP -> status Cicilan
        $admin = User::where('email', 'admin@alsafar.test')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.dokumen.update', $dokKtp), [
            'id_jamaah' => $dokKtp->id_jamaah,
            'jenis_dokumen' => $dokKtp->jenis_dokumen,
            'nomor_dokumen' => $dokKtp->nomor_dokumen,
            'status_verifikasi' => 'Valid',
            'catatan' => 'Sesuai data KTP asli',
        ])->assertRedirect(route('admin.dokumen.index'));

        $this->actingAs($admin)
            ->post(route('admin.konfirmasi.setujui', $konfirmasiDp))
            ->assertRedirect();

        $pendaftaran->refresh();
        $this->assertSame('Cicilan', $pendaftaran->status_pendaftaran);
        $this->assertNotNull($pendaftaran->perlengkapan);

        // Langkah 6: Pelunasan -> setujui -> status Lunas -> cetak kuitansi
        $sisaPelunasan = (int) round($hargaSnapshot - $nominalDp);
        $this->actingAs($newUser)->post(route('jamaah.pembayaran.store'), [
            'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            'metode' => 'Transfer Bank',
            'nominal' => $sisaPelunasan,
            'tgl_transfer' => now()->toDateString(),
            'bukti' => UploadedFile::fake()->image('bukti-lunas.jpg', 500, 700),
        ])->assertRedirect();

        $konfirmasiLunas = KonfirmasiPembayaran::where('no_pendaftaran', $pendaftaran->no_pendaftaran)
            ->where('status', 'Menunggu')
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.konfirmasi.setujui', $konfirmasiLunas))
            ->assertRedirect();

        $pendaftaran->refresh();
        $this->assertSame('Lunas', $pendaftaran->status_pendaftaran);

        $konfirmasiLunas->refresh();
        $pembayaranLunas = Pembayaran::findOrFail($konfirmasiLunas->id_pembayaran);
        $this->assertMatchesRegularExpression('/^KWT-\d{4}-\d{3,}$/', (string) $pembayaranLunas->no_kuitansi);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.kuitansi', $pembayaranLunas))
            ->assertOk()
            ->assertSee($pembayaranLunas->no_kuitansi);

        // Langkah 7: Ubah harga paket -> Log Harga Paket tercatat & snapshot pendaftaran tidak berubah (R6)
        $hargaBaru = (float) $paket->harga_paket + 1500000;
        $this->actingAs($admin)->put(route('admin.paket.update', $paket), [
            'kode_paket' => $paket->kode_paket,
            'nama_paket' => $paket->nama_paket,
            'jenis_paket' => $paket->jenis_paket,
            'durasi_hari' => $paket->durasi_hari,
            'harga_paket' => $hargaBaru,
            'id_hotel_makkah' => $paket->id_hotel_makkah,
            'id_hotel_madinah' => $paket->id_hotel_madinah,
            'id_maskapai' => $paket->id_maskapai,
            'fasilitas' => $paket->fasilitas,
        ])->assertRedirect(route('admin.paket.index'));

        $this->actingAs($admin)
            ->get(route('admin.log-paket.index'))
            ->assertOk()
            ->assertSee($paket->nama_paket);

        $pendaftaran->refresh();
        $this->assertEquals($hargaSnapshot, (float) $pendaftaran->total_biaya);

        // Langkah 8: Query uji integritas R4 & R5 (DATABASE.md bagian 8) harus 0 baris
        $r4Violations = DB::select("
            SELECT j.id_jadwal FROM jadwal_keberangkatan j
            LEFT JOIN pendaftaran p ON p.id_jadwal = j.id_jadwal AND p.status_pendaftaran <> 'Batal'
            GROUP BY j.id_jadwal, j.kuota_total, j.kuota_tersedia
            HAVING j.kuota_total - COUNT(p.no_pendaftaran) <> j.kuota_tersedia
        ");
        $this->assertCount(0, $r4Violations, 'Pelanggaran integritas kuota R4 terdeteksi.');

        $r5Violations = DB::select("
            SELECT p.no_pendaftaran FROM pendaftaran p
            LEFT JOIN pembayaran b ON b.no_pendaftaran = p.no_pendaftaran AND b.status_pembayaran = 'Sah'
            WHERE p.status_pendaftaran = 'Lunas'
            GROUP BY p.no_pendaftaran, p.total_biaya
            HAVING COALESCE(SUM(b.nominal_bayar), 0) < p.total_biaya
        ");
        $this->assertCount(0, $r5Violations, 'Pelanggaran integritas status Lunas R5 terdeteksi.');
    }
}
