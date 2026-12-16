<?php

namespace Tests\Feature;

use App\Models\DokumenJamaah;
use App\Models\Jadwal;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AreaJamaahEndToEndTest extends TestCase
{
    use DatabaseTransactions;

    public function test_alur_jamaah_daftar_unggah_dokumen_konfirmasi_bayar_dan_profil(): void
    {
        Storage::fake('local');

        // 1. Register jamaah baru -> masuk ke /akun
        $this->post('/register', [
            'nama_lengkap' => 'Farhan Maulana',
            'nik' => '3174091504940077',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '1994-04-15',
            'no_hp' => '081377778888',
            'email' => 'farhan@alsafar.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/akun');

        $userFarhan = User::where('email', 'farhan@alsafar.test')->firstOrFail();

        // Dashboard menampilkan empty state sebelum mendaftar paket
        $this->get('/akun')
            ->assertOk()
            ->assertSee('Halo, Farhan Maulana')
            ->assertSee(__('site.jamaah.empty_pendaftaran'));

        // 2. Daftar jadwal mendatang (id_jadwal = 5, Paket 5 Rp 62.000.000, kamar Double +Rp 4.000.000)
        $kuotaAwal = Jadwal::findOrFail(5)->kuota_tersedia;

        $this->get('/akun/daftar/5')->assertOk();

        $resDaftar = $this->post('/akun/daftar/5', [
            'tipe_kamar' => 'Double',
        ]);

        $pendaftaran = Pendaftaran::where('id_jamaah', $userFarhan->id_jamaah)->firstOrFail();
        $resDaftar->assertRedirect(route('jamaah.pendaftaran.show', $pendaftaran));

        $this->assertEquals(66_000_000.00, (float) $pendaftaran->total_biaya);
        $this->assertSame($kuotaAwal - 1, Jadwal::findOrFail(5)->kuota_tersedia);

        $this->get(route('jamaah.pendaftaran.show', $pendaftaran))
            ->assertOk()
            ->assertSee($pendaftaran->no_pendaftaran)
            ->assertSee('Rp 66.000.000');

        // 3. Unggah dokumen KTP ke disk private
        $this->post('/akun/dokumen', [
            'jenis_dokumen' => 'KTP',
            'berkas' => UploadedFile::fake()->image('ktp-farhan.jpg', 600, 400),
        ])->assertRedirect('/akun/dokumen');

        $dokumenKtp = DokumenJamaah::where('id_jamaah', $userFarhan->id_jamaah)
            ->where('jenis_dokumen', 'KTP')
            ->firstOrFail();

        $this->assertSame('Menunggu Cek', $dokumenKtp->status_verifikasi);
        Storage::disk('local')->assertExists($dokumenKtp->file_path);

        // Unduh dokumen milik sendiri berhasil (200)
        $this->get(route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumenKtp->id_dokumen]))
            ->assertOk();

        // 4. Kirim konfirmasi pembayaran + bukti transfer ke disk private
        $this->post('/akun/pembayaran', [
            'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            'nominal' => 15_000_000,
            'metode' => 'Transfer Bank',
            'tgl_transfer' => today()->toDateString(),
            'bukti' => UploadedFile::fake()->createWithContent(
                'bukti-dp.pdf',
                "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"
            ),
        ])->assertRedirect(route('jamaah.pembayaran.index', ['no_pendaftaran' => $pendaftaran->no_pendaftaran]));

        $konfirmasi = KonfirmasiPembayaran::where('no_pendaftaran', $pendaftaran->no_pendaftaran)->firstOrFail();
        $this->assertSame('Menunggu', $konfirmasi->status);
        Storage::disk('local')->assertExists($konfirmasi->bukti_path);

        $this->get(route('jamaah.berkas.show', ['jenis' => 'konfirmasi', 'id' => $konfirmasi->id]))
            ->assertOk();

        // 5. Update profil + foto profil privat
        $this->patch('/akun/profil', [
            'nama_lengkap' => 'Farhan Maulana, S.Kom.',
            'email' => 'farhan@alsafar.test',
            'no_hp' => '081377779999',
            'no_paspor' => 'X9988776',
            'status_pernikahan' => 'Menikah',
            'status_keluarga' => 'Kepala Keluarga',
            'foto' => UploadedFile::fake()->image('profil.png', 300, 300),
        ])->assertRedirect('/akun/profil');

        $jamaahSegar = $userFarhan->jamaah()->firstOrFail();
        $this->assertSame('X9988776', $jamaahSegar->no_paspor);
        $this->assertNotNull($jamaahSegar->foto);
        Storage::disk('local')->assertExists($jamaahSegar->foto);

        $this->get(route('jamaah.berkas.show', ['jenis' => 'foto', 'id' => $jamaahSegar->id_jamaah]))
            ->assertOk();

        // 6. Uji anti-IDOR: Jamaah lain (JMH0002) mencoba membuka seluruh URL milik Farhan -> wajib 403
        $jamaahLain = User::factory()->create(['id_jamaah' => 'JMH0002']);

        $this->actingAs($jamaahLain)
            ->get(route('jamaah.pendaftaran.show', $pendaftaran))
            ->assertForbidden();

        $this->actingAs($jamaahLain)
            ->get(route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumenKtp->id_dokumen]))
            ->assertForbidden();

        $this->actingAs($jamaahLain)
            ->get(route('jamaah.berkas.show', ['jenis' => 'konfirmasi', 'id' => $konfirmasi->id]))
            ->assertForbidden();

        $this->actingAs($jamaahLain)
            ->get(route('jamaah.berkas.show', ['jenis' => 'foto', 'id' => $jamaahSegar->id_jamaah]))
            ->assertForbidden();

        $this->actingAs($jamaahLain)
            ->post('/akun/pembayaran', [
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                'nominal' => 5_000_000,
                'metode' => 'Transfer Bank',
                'tgl_transfer' => today()->toDateString(),
                'bukti' => UploadedFile::fake()->image('curi.jpg'),
            ])
            ->assertForbidden();
    }
}
