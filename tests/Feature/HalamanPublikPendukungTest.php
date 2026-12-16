<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HalamanPublikPendukungTest extends TestCase
{
    use DatabaseTransactions;

    public function test_katalog_paket_mendukung_filter_jenis_pencarian_dan_empty_state(): void
    {
        $semua = $this->get('/paket');
        $semua->assertOk();
        $semua->assertSee('Umrah Reguler Barokah 9 Hari');
        $semua->assertSee('Haji Khusus Kuota Kemenag 25 Hari');
        $semua->assertDontSee('Rp 24.500.000'); // estimasi_biaya internal tidak boleh tampil
        $semua->assertSee('favicon.svg', false);
        $semua->assertSee('property="og:url"', false);

        $filter = $this->get('/paket?jenis=Umrah+Plus');
        $filter->assertOk();
        $filter->assertSee('Umrah Eksekutif Ramadhan 12 Hari');
        $filter->assertSee('Umrah Plus Turki Istanbul 14 Hari');
        $filter->assertDontSee('Umrah Reguler Barokah 9 Hari');

        $cari = $this->get('/paket?q=Turki');
        $cari->assertOk();
        $cari->assertSee('Umrah Plus Turki Istanbul 14 Hari');
        $cari->assertDontSee('Umrah Eksekutif Ramadhan 12 Hari');

        $kosong = $this->get('/paket?q=KataKunciTidakAda999');
        $kosong->assertOk();
        $kosong->assertSee(__('site.paket.empty'));
    }

    public function test_detail_paket_memakai_kode_paket_dan_membentuk_wa_link_dengan_pesan_terisi(): void
    {
        config(['brand.wa_number' => '081234567890']);

        $response = $this->get('/paket/HJI-KHS-25');
        $response->assertOk();
        $response->assertSee('Haji Khusus Kuota Kemenag 25 Hari');
        $response->assertSee('Rp 165.000.000');
        $response->assertSee('Rp 167.000.000'); // Triple (+2jt)
        $response->assertSee('Rp 169.000.000'); // Double (+4jt)
        $response->assertDontSee('Rp 142.000.000'); // estimasi_biaya internal
        $response->assertSee('KLT-2027-01');
        $response->assertSee('https://wa.me/6281234567890?text=', false);

        // Mengakses dengan ID numerik harus 404 karena route key adalah kode_paket
        $notFound = $this->get('/paket/4');
        $notFound->assertNotFound();
        $notFound->assertSee(__('site.messages.not_found'));
    }

    public function test_halaman_jadwal_hanya_menampilkan_jadwal_mendatang_bebas_n_plus_1_dan_badge_penuh(): void
    {
        $jadwal = Jadwal::findOrFail(5);
        $jadwal->update(['kuota_tersedia' => 0]);

        DB::enableQueryLog();
        $response = $this->get('/jadwal');
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertOk();
        $response->assertSee('KLT-2027-01');
        $response->assertSee('KLT-2027-02');
        $response->assertSee(__('site.jadwal.penuh'));
        $response->assertDontSee('KLT-2026-01');
        $response->assertDontSee('KLT-2026-02');
        $response->assertDontSee('KLT-2026-03');

        // Eager loading mencegah N+1
        $this->assertLessThanOrEqual(10, count($queries));
    }

    public function test_halaman_privasi_dan_halaman_404_tampil_dengan_layout_publik(): void
    {
        $privasi = $this->get('/privasi');
        $privasi->assertOk();
        $privasi->assertSee(__('site.privasi.title'));
        $privasi->assertSee('UU No. 27 Tahun 2022');
        $privasi->assertSee(__('site.global.disclaimer'));

        $missing = $this->get('/tautan-yang-tidak-ada');
        $missing->assertNotFound();
        $missing->assertSee(__('site.messages.not_found'));
        $missing->assertSee(config('brand.name'));
    }
}
