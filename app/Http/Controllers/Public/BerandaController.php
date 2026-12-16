<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DokumenJamaah;
use App\Models\Hotel;
use App\Models\Jadwal;
use App\Models\Maskapai;
use App\Models\Muthawwif;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Services\BiayaKamar;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(BiayaKamar $biayaKamar): View
    {
        $semuaPaket = Paket::query()
            ->orderBy('harga_paket')
            ->get();

        $paketUnggulan = $semuaPaket->firstWhere('jenis_paket', 'Umrah Reguler')
            ?? $semuaPaket->first();

        $jadwalMendatang = Jadwal::query()
            ->mendatang()
            ->with(['paket', 'maskapai', 'muthawwif', 'hotelMakkah', 'hotelMadinah'])
            ->orderBy('tgl_berangkat')
            ->limit(6)
            ->get();

        $pembayaranSahTerbaru = Pembayaran::query()
            ->where('status_pembayaran', 'Sah')
            ->orderByDesc('tgl_bayar')
            ->limit(3)
            ->get();

        $jumlahPembayaranSah = Pembayaran::query()
            ->where('status_pembayaran', 'Sah')
            ->count();

        $semuaHotel = Hotel::query()
            ->orderBy('jarak_masjid')
            ->get();

        $hotelMakkahContoh = $semuaHotel->firstWhere('kota', 'Makkah');
        $hotelMadinahContoh = $semuaHotel->firstWhere('kota', 'Madinah');

        $maskapaiList = Maskapai::query()->orderBy('id_maskapai')->get();
        $muthawwifList = Muthawwif::query()->orderBy('id_muthawwif')->limit(2)->get();

        /** @var array<int, array{q: string, a: ?string}> $rawFaq */
        $rawFaq = __('site.faq.items');
        $faqItems = array_values(array_filter(
            $rawFaq,
            static fn (array $item): bool => ! empty($item['a'])
        ));

        return view('public.beranda', [
            'semuaPaket' => $semuaPaket,
            'paketPilihan' => $semuaPaket->take(4),
            'paketUnggulan' => $paketUnggulan,
            'jadwalMendatang' => $jadwalMendatang,
            'jadwalTerdekat' => $jadwalMendatang->first(),
            'biayaKamar' => $biayaKamar->daftarTipe(),
            'pembayaranSahTerbaru' => $pembayaranSahTerbaru,
            'jumlahPembayaranSah' => $jumlahPembayaranSah,
            'hotelMakkahContoh' => $hotelMakkahContoh,
            'hotelMadinahContoh' => $hotelMadinahContoh,
            'maskapaiList' => $maskapaiList,
            'muthawwifList' => $muthawwifList,
            'jenisDokumen' => DokumenJamaah::JENIS,
            'faqItems' => $faqItems,
        ]);
    }
}
