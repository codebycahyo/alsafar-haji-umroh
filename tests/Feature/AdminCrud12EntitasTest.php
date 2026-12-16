<?php

namespace Tests\Feature;

use App\Models\Cabang;
use App\Models\DokumenJamaah;
use App\Models\Hotel;
use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\LogPerubahanPaket;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrud12EntitasTest extends TestCase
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

    public function test_seluruh_12_halaman_index_dan_create_crud_admin_memuat_bersih_tanpa_error(): void
    {
        $admin = $this->buatAdmin();

        $entitasRoutes = [
            'paket',
            'hotel',
            'jadwal',
            'jamaah',
            'dokumen',
            'pendaftaran',
            'pembayaran',
            'perlengkapan',
            'maskapai',
            'muthawwif',
            'cabang',
            'staff',
        ];

        foreach ($entitasRoutes as $slug) {
            $this->actingAs($admin)->get("/admin/{$slug}")->assertOk();
            $this->actingAs($admin)->get("/admin/{$slug}/create")->assertOk();
        }
    }

    public function test_crud_paket_hotel_upload_gambar_publik_dan_penanganan_fk_ditolak_ramah(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        // Tambah Paket dengan upload gambar ke disk public
        $this->actingAs($admin)->post('/admin/paket', [
            'kode_paket' => 'umr-uji-10',
            'nama_paket' => 'Umrah Uji Coba 10 Hari',
            'jenis_paket' => 'Umrah Reguler',
            'harga_paket' => 30_000_000,
            'estimasi_biaya' => 25_000_000,
            'durasi_hari' => 10,
            'fasilitas' => 'Tiket PP, Hotel Bintang 4, Manasik',
            'gambar' => UploadedFile::fake()->image('paket.jpg', 800, 500),
        ])->assertRedirect('/admin/paket');

        $paketBaru = Paket::where('kode_paket', 'UMR-UJI-10')->firstOrFail();
        $this->assertNotNull($paketBaru->gambar);
        Storage::disk('public')->assertExists($paketBaru->gambar);

        // Ubah harga_paket via CRUD Admin -> PaketObserver otomatis mencatat Log Harga Paket (R12)
        $logAwal = LogPerubahanPaket::count();
        $this->actingAs($admin)->put(route('admin.paket.update', $paketBaru), [
            'kode_paket' => 'UMR-UJI-10',
            'nama_paket' => 'Umrah Uji Coba 10 Hari Revisi',
            'jenis_paket' => 'Umrah Reguler',
            'harga_paket' => 32_000_000,
            'estimasi_biaya' => 26_000_000,
            'durasi_hari' => 10,
            'fasilitas' => 'Tiket PP, Hotel Bintang 4, Manasik',
        ])->assertRedirect('/admin/paket');

        $this->assertSame($logAwal + 1, LogPerubahanPaket::count());

        // Tambah Hotel dengan foto
        $this->actingAs($admin)->post('/admin/hotel', [
            'nama_hotel' => 'Pullman Zamzam Uji',
            'kota' => 'Makkah',
            'bintang' => 5,
            'jarak_masjid' => 80,
            'foto' => UploadedFile::fake()->image('hotel.png', 600, 400),
        ])->assertRedirect('/admin/hotel');

        $hotelBaru = Hotel::where('nama_hotel', 'Pullman Zamzam Uji')->firstOrFail();
        Storage::disk('public')->assertExists($hotelBaru->foto);

        // Hapus Cabang 1 yang masih dipakai staff_agen -> harus menampilkan pesan ramah, BUKAN 500
        $cabangInduk = Cabang::findOrFail(1);
        $resFk = $this->actingAs($admin)->delete(route('admin.cabang.destroy', $cabangInduk));
        $resFk->assertRedirect('/admin/cabang');
        $resFk->assertSessionHas('error', __('site.messages.hapus_ditolak_fk'));
        $this->assertDatabaseHas('cabang', ['id_cabang' => 1]);
    }

    public function test_masking_nik_di_tabel_jamaah_dan_nik_penuh_di_detail_serta_verifikasi_dokumen(): void
    {
        Storage::fake('local');
        $admin = $this->buatAdmin();

        // NIK penuh JMH0001 = 3174011205850001, Paspor = C1122334
        $daftar = $this->actingAs($admin)->get('/admin/jamaah');
        $daftar->assertOk();
        $daftar->assertSee('3174********0001');
        $daftar->assertDontSee('3174011205850001');
        $daftar->assertDontSee('C1122334');

        // Halaman detail admin menampilkan NIK & paspor penuh
        $detail = $this->actingAs($admin)->get('/admin/jamaah/JMH0001');
        $detail->assertOk();
        $detail->assertSee('3174011205850001');
        $detail->assertSee('C1122334');

        // Verifikasi dokumen Menunggu Cek (id_dokumen = 5, Paspor JMH0002) menjadi Valid
        $dokumen = DokumenJamaah::findOrFail(5);
        $this->actingAs($admin)->put(route('admin.dokumen.update', $dokumen), [
            'status_verifikasi' => 'Valid',
            'catatan_verifikasi' => 'Halaman identitas paspor jelas',
        ])->assertRedirect('/admin/dokumen');

        $this->assertSame('Valid', $dokumen->fresh()->status_verifikasi);
    }

    public function test_crud_pendaftaran_jadwal_dan_pembayaran_menjaga_integritas_r4_r5_dan_r14(): void
    {
        $admin = $this->buatAdmin();

        // 1. Ubah kuota_total jadwal 4 (memiliki 1 pendaftaran aktif REG-2026-010) dari 20 menjadi 25 -> kuota_tersedia wajib 24
        $jadwal4 = Jadwal::findOrFail(4);
        $this->actingAs($admin)->put(route('admin.jadwal.update', $jadwal4), [
            'kode_kloter' => $jadwal4->kode_kloter,
            'id_paket' => $jadwal4->id_paket,
            'id_maskapai' => $jadwal4->id_maskapai,
            'id_muthawwif' => $jadwal4->id_muthawwif,
            'id_hotel_makkah' => $jadwal4->id_hotel_makkah,
            'id_hotel_madinah' => $jadwal4->id_hotel_madinah,
            'tgl_berangkat' => $jadwal4->tgl_berangkat->format('Y-m-d'),
            'kuota_total' => 25,
        ])->assertRedirect('/admin/jadwal');

        $this->assertSame(24, $jadwal4->fresh()->kuota_tersedia);

        // 2. Buat pendaftaran baru via CRUD Admin pada jadwal 5 (kuota 40 -> 39)
        $this->actingAs($admin)->post('/admin/pendaftaran', [
            'id_jamaah' => 'JMH0014',
            'id_jadwal' => 5,
            'id_staff' => 4,
            'sumber_lead' => 'Walk-in/CS',
            'tipe_kamar' => 'Quad',
            'poin_diklaim' => 0,
        ])->assertRedirect('/admin/pendaftaran');

        $pendaftaranBaru = Pendaftaran::where('id_jamaah', 'JMH0014')->where('id_jadwal', 5)->firstOrFail();
        $this->assertSame(39, Jadwal::findOrFail(5)->kuota_tersedia);

        // 3. Catat pembayaran manual Rp 62.000.000 -> status pendaftaran otomatis Lunas (R5)
        $this->actingAs($admin)->post('/admin/pembayaran', [
            'no_pendaftaran' => $pendaftaranBaru->no_pendaftaran,
            'nominal_bayar' => 62_000_000,
            'metode' => 'Transfer Bank',
            'id_staff' => 4,
            'tgl_bayar' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect('/admin/pembayaran');

        $this->assertSame('Lunas', $pendaftaranBaru->fresh()->status_pendaftaran);
        $pembayaranBaru = Pembayaran::where('no_pendaftaran', $pendaftaranBaru->no_pendaftaran)->firstOrFail();

        // 4. Batalkan pembayaran (R14: baris tidak terhapus, status pembayaran Batal, status pendaftaran kembali Menunggu DP)
        $jumlahPembayaranSebelum = Pembayaran::count();
        $this->actingAs($admin)
            ->delete(route('admin.pembayaran.destroy', $pembayaranBaru))
            ->assertRedirect('/admin/pembayaran');

        $this->assertSame($jumlahPembayaranSebelum, Pembayaran::count());
        $this->assertSame('Batal', $pembayaranBaru->fresh()->status_pembayaran);
        $this->assertSame('Menunggu DP', $pendaftaranBaru->fresh()->status_pendaftaran);

        // 5. Batalkan pendaftaran -> kuota jadwal 5 kembali ke 40
        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.batalkan', $pendaftaranBaru))
            ->assertRedirect('/admin/pendaftaran');
        $this->assertSame(40, Jadwal::findOrFail(5)->kuota_tersedia);

        // 6. Query integritas R4 & R5 wajib 0 pelanggaran
        $r4 = DB::select("
            SELECT j.id_jadwal FROM jadwal_keberangkatan j
            LEFT JOIN pendaftaran p ON p.id_jadwal=j.id_jadwal AND p.status_pendaftaran<>'Batal'
            GROUP BY j.id_jadwal, j.kuota_total, j.kuota_tersedia
            HAVING j.kuota_total - COUNT(p.no_pendaftaran) <> j.kuota_tersedia
        ");
        $r5 = DB::select("
            SELECT p.no_pendaftaran FROM pendaftaran p
            LEFT JOIN pembayaran b ON b.no_pendaftaran=p.no_pendaftaran AND b.status_pembayaran='Sah'
            WHERE p.status_pendaftaran='Lunas'
            GROUP BY p.no_pendaftaran, p.total_biaya
            HAVING COALESCE(SUM(b.nominal_bayar),0) < p.total_biaya
        ");
        $this->assertCount(0, $r4);
        $this->assertCount(0, $r5);
    }
}
