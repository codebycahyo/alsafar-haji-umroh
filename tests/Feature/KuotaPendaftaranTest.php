<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\Pendaftaran;
use App\Services\KodeGenerator;
use App\Services\PendaftaranService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class KuotaPendaftaranTest extends TestCase
{
    use DatabaseTransactions;

    public function test_kode_generator_menghasilkan_urutan_berikutnya_dengan_tepat(): void
    {
        $generator = app(KodeGenerator::class);

        DB::transaction(function () use ($generator) {
            $this->assertSame('JMH0015', $generator->idJamaah());
            $this->assertSame('REG-2026-011', $generator->noPendaftaran(2026));
            $this->assertSame('KWT-2026-013', $generator->noKuitansi(2026));
        });
    }

    public function test_pendaftaran_online_menghitung_biaya_kamar_dan_mengurangi_kuota(): void
    {
        $service = app(PendaftaranService::class);
        $jamaah = Jamaah::findOrFail('JMH0010');
        // KLT-2027-02 (id_jadwal=5): Paket 5 (Rp 62.000.000), tgl 2027-06-01, kuota 40/40
        $jadwal = Jadwal::findOrFail(5);

        $pendaftaran = $service->daftarOnline($jamaah, $jadwal, 'Triple');

        $this->assertSame('Website', $pendaftaran->sumber_lead);
        $this->assertSame('Menunggu DP', $pendaftaran->status_pendaftaran);
        $this->assertSame('Triple', $pendaftaran->tipe_kamar);
        $this->assertEquals(64_000_000.00, (float) $pendaftaran->total_biaya);
        $this->assertSame(39, $jadwal->fresh()->kuota_tersedia);

        $this->assertZeroR4Violations();
    }

    public function test_pendaftaran_ditolak_bila_kuota_habis_atau_jadwal_sudah_lewat(): void
    {
        $service = app(PendaftaranService::class);
        $jamaah = Jamaah::findOrFail('JMH0011');

        // Jadwal 1 (2026-10-15) sudah lewat per 15 Des 2026
        $jadwalLewat = Jadwal::findOrFail(1);
        try {
            $service->daftarOnline($jamaah, $jadwalLewat, 'Quad');
            $this->fail('Seharusnya gagal karena jadwal sudah lewat.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.jadwal_lewat'), $e->errors()['id_jadwal'][0]);
        }

        // Jadwal mendatang tetapi kuota 0
        $jadwalPenuh = Jadwal::findOrFail(5);
        $jadwalPenuh->update(['kuota_tersedia' => 0]);

        try {
            $service->daftarOnline($jamaah, $jadwalPenuh, 'Quad');
            $this->fail('Seharusnya gagal karena kuota habis.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.kuota_habis'), $e->errors()['id_jadwal'][0]);
        }
    }

    public function test_pendaftaran_ganda_ditolak_tetapi_diizinkan_setelah_batal_dan_kuota_kembali(): void
    {
        $service = app(PendaftaranService::class);
        $jamaah = Jamaah::findOrFail('JMH0012');
        $jadwal = Jadwal::findOrFail(5); // kuota awal 40

        $pertama = $service->daftarOnline($jamaah, $jadwal, 'Quad');
        $this->assertSame(39, $jadwal->fresh()->kuota_tersedia);

        // Pendaftaran kedua pada jadwal yang sama saat status masih aktif harus ditolak
        try {
            $service->daftarOnline($jamaah, $jadwal, 'Double');
            $this->fail('Seharusnya gagal karena pendaftaran ganda aktif.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.pendaftaran_ganda'), $e->errors()['id_jadwal'][0]);
        }

        // Batalkan pendaftaran pertama -> kuota kembali ke 40
        $service->batalkan($pertama);
        $this->assertSame('Batal', $pertama->fresh()->status_pendaftaran);
        $this->assertSame(40, $jadwal->fresh()->kuota_tersedia);

        // Sekarang jamaah dapat mendaftar kembali dengan kamar Double (+4jt)
        $kedua = $service->daftarOnline($jamaah, $jadwal, 'Double');
        $this->assertEquals(66_000_000.00, (float) $kedua->total_biaya);
        $this->assertSame(39, $jadwal->fresh()->kuota_tersedia);

        // Mengaktifkan kembali pendaftaran Batal pertama harus ditolak karena pendaftaran kedua masih aktif (R7)
        try {
            $service->aktifkanKembali($pertama->fresh());
            $this->fail('Seharusnya gagal mengaktifkan kembali karena sudah ada pendaftaran aktif di jadwal sama.');
        } catch (ValidationException $e) {
            $this->assertSame(__('site.messages.pendaftaran_ganda'), $e->errors()['status_pendaftaran'][0]);
        }

        $this->assertZeroR4Violations();
    }

    private function assertZeroR4Violations(): void
    {
        $violations = DB::select("
            SELECT j.id_jadwal FROM jadwal_keberangkatan j
            LEFT JOIN pendaftaran p ON p.id_jadwal=j.id_jadwal AND p.status_pendaftaran<>'Batal'
            GROUP BY j.id_jadwal, j.kuota_total, j.kuota_tersedia
            HAVING j.kuota_total - COUNT(p.no_pendaftaran) <> j.kuota_tersedia
        ");

        $this->assertCount(0, $violations);
    }
}
