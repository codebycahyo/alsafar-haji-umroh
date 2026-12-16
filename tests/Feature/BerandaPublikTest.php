<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BerandaPublikTest extends TestCase
{
    use DatabaseTransactions;

    public function test_beranda_menampilkan_paket_dan_hanya_jadwal_mendatang_tanpa_estimasi_internal(): void
    {
        DB::enableQueryLog();
        $response = $this->get('/');
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertOk();

        // Semua 11 section ID wajib hadir
        foreach ([
            'id="beranda"',
            'id="layanan"',
            'id="keunggulan"',
            'id="paket"',
            'id="jadwal"',
            'id="langkah"',
            'id="simulasi"',
            'id="harga"',
            'id="perbandingan"',
            'id="faq"',
            'id="kontak"',
        ] as $anchor) {
            $response->assertSee($anchor, false);
        }

        // Data paket & cabang nyata tampil, estimasi_biaya internal (Rp 24.500.000) TIDAK tampil
        $response->assertSee('Umrah Reguler Barokah 9 Hari');
        $response->assertSee('Rp 29.500.000');
        $response->assertDontSee('Rp 24.500.000');
        $response->assertSee('Kantor Pusat Jakarta');

        // Hanya jadwal mendatang yang tampil; jadwal 2026 yang sudah lewat tidak boleh tampil
        $response->assertSee('KLT-2027-01');
        $response->assertSee('KLT-2027-02');
        $response->assertDontSee('KLT-2026-01');
        $response->assertDontSee('KLT-2026-02');
        $response->assertDontSee('KLT-2026-03');

        // FAQ pembatalan yang belum diisi pemilik tidak boleh tampil
        $response->assertDontSee('Bagaimana jika saya membatalkan?');

        // Pastikan bebas N+1 (jumlah query tetap & terukur)
        $this->assertLessThanOrEqual(14, count($queries));
    }

    public function test_nama_brand_mengikuti_konfigurasi_tanpa_hardcode(): void
    {
        config(['brand.name' => 'SafarUjiBrand']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SafarUjiBrand');
    }
}
