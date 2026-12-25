<?php

use App\Http\Controllers\Admin\BerkasController as AdminBerkasController;
use App\Http\Controllers\Admin\CabangController as AdminCabangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DokumenController as AdminDokumenController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\JamaahController as AdminJamaahController;
use App\Http\Controllers\Admin\KonfirmasiPembayaranController as AdminKonfirmasiPembayaranController;
use App\Http\Controllers\Admin\KuitansiController as AdminKuitansiController;
use App\Http\Controllers\Admin\LaporanPembayaranController as AdminLaporanPembayaranController;
use App\Http\Controllers\Admin\LogPaketController as AdminLogPaketController;
use App\Http\Controllers\Admin\MaskapaiController as AdminMaskapaiController;
use App\Http\Controllers\Admin\MuthawwifController as AdminMuthawwifController;
use App\Http\Controllers\Admin\PaketController as AdminPaketController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\PerlengkapanController as AdminPerlengkapanController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Jamaah\BerkasController as JamaahBerkasController;
use App\Http\Controllers\Jamaah\DashboardController as JamaahDashboardController;
use App\Http\Controllers\Jamaah\DokumenController as JamaahDokumenController;
use App\Http\Controllers\Jamaah\KuitansiController as JamaahKuitansiController;
use App\Http\Controllers\Jamaah\PembayaranController as JamaahPembayaranController;
use App\Http\Controllers\Jamaah\PendaftaranController as JamaahPendaftaranController;
use App\Http\Controllers\Jamaah\ProfilController as JamaahProfilController;
use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\JadwalController;
use App\Http\Controllers\Public\PaketController;
use App\Http\Controllers\Public\PrivasiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/{paket:kode_paket}', [PaketController::class, 'show'])->name('paket.show');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/privasi', PrivasiController::class)->name('privasi');

// Area Jamaah (/akun/*)
Route::middleware(['auth', 'role:jamaah'])
    ->prefix('akun')
    ->name('jamaah.')
    ->group(function () {
        Route::get('/', JamaahDashboardController::class)->name('dashboard');

        Route::get('/daftar/{jadwal}', [JamaahPendaftaranController::class, 'create'])->name('daftar.create');
        Route::post('/daftar/{jadwal}', [JamaahPendaftaranController::class, 'store'])->name('daftar.store');
        Route::get('/pendaftaran/{pendaftaran}', [JamaahPendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::get('/pendaftaran/{pendaftaran}/bukti', [JamaahPendaftaranController::class, 'bukti'])->name('pendaftaran.bukti');

        Route::get('/dokumen', [JamaahDokumenController::class, 'index'])->name('dokumen.index');
        Route::post('/dokumen', [JamaahDokumenController::class, 'store'])
            ->middleware('throttle:15,1')
            ->name('dokumen.store');

        Route::get('/pembayaran', [JamaahPembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/{pembayaran}/kuitansi', JamaahKuitansiController::class)->name('pembayaran.kuitansi');
        Route::post('/pembayaran', [JamaahPembayaranController::class, 'store'])
            ->middleware('throttle:15,1')
            ->name('pembayaran.store');

        Route::get('/profil', [JamaahProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [JamaahProfilController::class, 'update'])
            ->middleware('throttle:15,1')
            ->name('profil.update');
        Route::put('/profil/password', [JamaahProfilController::class, 'updatePassword'])
            ->middleware('throttle:10,1')
            ->name('profil.password');

        Route::get('/berkas/{jenis}/{id}', [JamaahBerkasController::class, 'show'])->name('berkas.show');
    });

// Dasbor Admin (/admin/*)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        // Konfirmasi Pembayaran, Laporan, Kuitansi, Log Harga, & Berkas Privat
        Route::get('/konfirmasi', [AdminKonfirmasiPembayaranController::class, 'index'])->name('konfirmasi.index');
        Route::get('/konfirmasi/{konfirmasi}', [AdminKonfirmasiPembayaranController::class, 'show'])->name('konfirmasi.show');
        Route::post('/konfirmasi/{konfirmasi}/setujui', [AdminKonfirmasiPembayaranController::class, 'setujui'])->name('konfirmasi.setujui');
        Route::post('/konfirmasi/{konfirmasi}/tolak', [AdminKonfirmasiPembayaranController::class, 'tolak'])->name('konfirmasi.tolak');

        Route::get('/laporan/pembayaran', AdminLaporanPembayaranController::class)->name('laporan.pembayaran');
        Route::get('/pembayaran/{pembayaran}/kuitansi', AdminKuitansiController::class)->name('pembayaran.kuitansi');
        Route::post('/pembayaran/{pembayaran}/batalkan', [AdminPembayaranController::class, 'batalkan'])->name('pembayaran.batalkan');
        Route::post('/pendaftaran/{pendaftaran}/batalkan', [AdminPendaftaranController::class, 'batalkan'])->name('pendaftaran.batalkan');
        Route::post('/pendaftaran/{pendaftaran}/aktifkan', [AdminPendaftaranController::class, 'aktifkan'])->name('pendaftaran.aktifkan');
        Route::get('/jadwal/{jadwal}/manifes', [AdminJadwalController::class, 'manifes'])->name('jadwal.manifes');
        Route::post('/dokumen/{dokumen}/verifikasi', [AdminDokumenController::class, 'verifikasiCepat'])->name('dokumen.verifikasi');
        Route::post('/perlengkapan/{perlengkapan}/lengkap', [AdminPerlengkapanController::class, 'tandaiLengkap'])->name('perlengkapan.lengkap');

        Route::get('/log-paket', [AdminLogPaketController::class, 'index'])->name('log-paket.index');
        Route::get('/berkas/{jenis}/{id}', [AdminBerkasController::class, 'show'])->name('berkas.show');

        // CRUD 12 Entitas (parameter eksplisit agar infleksi Bahasa Indonesia konsisten)
        Route::resource('paket', AdminPaketController::class)
            ->except(['show'])
            ->parameters(['paket' => 'paket']);

        Route::resource('hotel', AdminHotelController::class)
            ->except(['show'])
            ->parameters(['hotel' => 'hotel']);

        Route::resource('jadwal', AdminJadwalController::class)
            ->parameters(['jadwal' => 'jadwal']);

        Route::resource('jamaah', AdminJamaahController::class)
            ->parameters(['jamaah' => 'jamaah']);

        Route::resource('dokumen', AdminDokumenController::class)
            ->except(['show'])
            ->parameters(['dokumen' => 'dokumen']);

        Route::resource('pendaftaran', AdminPendaftaranController::class)
            ->parameters(['pendaftaran' => 'pendaftaran']);

        Route::resource('pembayaran', AdminPembayaranController::class)
            ->except(['show'])
            ->parameters(['pembayaran' => 'pembayaran']);

        Route::resource('perlengkapan', AdminPerlengkapanController::class)
            ->except(['show'])
            ->parameters(['perlengkapan' => 'perlengkapan']);

        Route::resource('maskapai', AdminMaskapaiController::class)
            ->except(['show'])
            ->parameters(['maskapai' => 'maskapai']);

        Route::resource('muthawwif', AdminMuthawwifController::class)
            ->except(['show'])
            ->parameters(['muthawwif' => 'muthawwif']);

        Route::resource('cabang', AdminCabangController::class)
            ->except(['show'])
            ->parameters(['cabang' => 'cabang']);

        Route::resource('staff', AdminStaffController::class)
            ->except(['show'])
            ->parameters(['staff' => 'staff']);
    });

// Pengarah rute /dashboard sesuai peran pengguna
Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    if ($user?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user?->isJamaah() && $user->id_jamaah !== null) {
        return redirect()->route('jamaah.dashboard');
    }

    return redirect()->route('beranda');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
