<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Jadwal;
use App\Models\Jamaah;
use App\Models\Pendaftaran;
use App\Models\StaffAgen;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PendaftaranService
{
    public function __construct(
        private readonly KodeGenerator $kodeGenerator,
        private readonly BiayaKamar $biayaKamar,
        private readonly PembayaranService $pembayaranService,
    ) {}

    /**
     * Pendaftaran mandiri oleh jamaah melalui website (R1, R2, R4, R7, R13).
     */
    public function daftarOnline(Jamaah $jamaah, Jadwal $jadwal, string $tipeKamar): Pendaftaran
    {
        $staffOnline = $this->resolveStaffOnline();

        return $this->buat(
            jamaah: $jamaah,
            jadwal: $jadwal,
            tipeKamar: $tipeKamar,
            sumberLead: 'Website',
            idStaff: $staffOnline->id_staff,
        );
    }

    /**
     * Membuat pendaftaran baru dalam transaksi terproteksi lockForUpdate (R1, R2, R4, R7).
     */
    public function buat(
        Jamaah $jamaah,
        Jadwal $jadwal,
        string $tipeKamar,
        string $sumberLead = 'Walk-in/CS',
        ?int $idStaff = null,
    ): Pendaftaran {
        return DB::transaction(function () use ($jamaah, $jadwal, $tipeKamar, $sumberLead, $idStaff): Pendaftaran {
            $jadwalLocked = Jadwal::with('paket')
                ->whereKey($jadwal->id_jadwal)
                ->lockForUpdate()
                ->firstOrFail();

            // R7: jadwal harus belum berangkat (tgl_berangkat > hari ini)
            if (! $jadwalLocked->tgl_berangkat->gt(today())) {
                throw ValidationException::withMessages([
                    'id_jadwal' => __('site.messages.jadwal_lewat'),
                ]);
            }

            // R4 & R7: tolak bila kuota tersedia sudah habis
            if ($jadwalLocked->kuota_tersedia <= 0) {
                throw ValidationException::withMessages([
                    'id_jadwal' => __('site.messages.kuota_habis'),
                ]);
            }

            // R7: satu jamaah tidak boleh punya dua pendaftaran non-Batal pada jadwal yang sama
            $sudahTerdaftar = Pendaftaran::query()
                ->where('id_jamaah', $jamaah->id_jamaah)
                ->where('id_jadwal', $jadwalLocked->id_jadwal)
                ->where('status_pendaftaran', '<>', 'Batal')
                ->lockForUpdate()
                ->exists();

            if ($sudahTerdaftar) {
                throw ValidationException::withMessages([
                    'id_jadwal' => __('site.messages.pendaftaran_ganda'),
                ]);
            }

            $staffId = $idStaff ?? $this->resolveStaffOnline()->id_staff;

            // R1: simpan total_biaya sebagai snapshot saat pendaftaran dibuat
            $totalBiaya = $this->biayaKamar->hitungTotal($jadwalLocked->paket->harga_paket, $tipeKamar);
            $noPendaftaran = $this->kodeGenerator->noPendaftaran((int) now()->format('Y'));

            $jadwalLocked->decrement('kuota_tersedia');

            return Pendaftaran::create([
                'no_pendaftaran' => $noPendaftaran,
                'id_jamaah' => $jamaah->id_jamaah,
                'id_jadwal' => $jadwalLocked->id_jadwal,
                'id_staff' => $staffId,
                'tgl_daftar' => today()->toDateString(),
                'sumber_lead' => $sumberLead,
                'tipe_kamar' => $tipeKamar,
                'total_biaya' => $totalBiaya,
                'status_pendaftaran' => 'Menunggu DP',
                'poin_diklaim' => false,
            ]);
        });
    }

    /**
     * Mengubah tipe kamar pendaftaran (oleh admin) dan menyelaraskan ulang status pembayaran.
     */
    public function ubahTipeKamar(Pendaftaran $pendaftaran, string $tipeKamar): Pendaftaran
    {
        return DB::transaction(function () use ($pendaftaran, $tipeKamar): Pendaftaran {
            $locked = Pendaftaran::with('jadwal.paket')
                ->whereKey($pendaftaran->no_pendaftaran)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->tipe_kamar = $tipeKamar;
            $locked->total_biaya = $this->biayaKamar->hitungTotal($locked->jadwal->paket->harga_paket, $tipeKamar);
            $locked->save();

            return $this->pembayaranService->sinkronkanStatusPendaftaran($locked);
        });
    }

    /**
     * Membatalkan pendaftaran dan mengembalikan 1 kuota jadwal (R4).
     */
    public function batalkan(Pendaftaran $pendaftaran): Pendaftaran
    {
        return DB::transaction(function () use ($pendaftaran): Pendaftaran {
            $locked = Pendaftaran::query()
                ->whereKey($pendaftaran->no_pendaftaran)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status_pendaftaran === 'Batal') {
                return $locked;
            }

            $jadwalLocked = Jadwal::query()
                ->whereKey($locked->id_jadwal)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->status_pendaftaran = 'Batal';
            $locked->save();

            $jadwalLocked->increment('kuota_tersedia');

            return $locked->refresh();
        });
    }

    /**
     * Mengaktifkan kembali pendaftaran berstatus Batal setelah memeriksa kuota & duplikasi (R4, R5, R7).
     */
    public function aktifkanKembali(Pendaftaran $pendaftaran): Pendaftaran
    {
        return DB::transaction(function () use ($pendaftaran): Pendaftaran {
            $locked = Pendaftaran::query()
                ->whereKey($pendaftaran->no_pendaftaran)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status_pendaftaran !== 'Batal') {
                return $locked;
            }

            $jadwalLocked = Jadwal::query()
                ->whereKey($locked->id_jadwal)
                ->lockForUpdate()
                ->firstOrFail();

            if ($jadwalLocked->kuota_tersedia <= 0) {
                throw ValidationException::withMessages([
                    'status_pendaftaran' => __('site.messages.kuota_habis'),
                ]);
            }

            $duplikatAktif = Pendaftaran::query()
                ->where('id_jamaah', $locked->id_jamaah)
                ->where('id_jadwal', $locked->id_jadwal)
                ->where('no_pendaftaran', '<>', $locked->no_pendaftaran)
                ->where('status_pendaftaran', '<>', 'Batal')
                ->lockForUpdate()
                ->exists();

            if ($duplikatAktif) {
                throw ValidationException::withMessages([
                    'status_pendaftaran' => __('site.messages.pendaftaran_ganda'),
                ]);
            }

            $jadwalLocked->decrement('kuota_tersedia');

            // Lepas status Batal terlebih dahulu, lalu hitung ulang status dari pembayaran Sah (R5)
            $locked->status_pendaftaran = 'Menunggu DP';
            $locked->save();

            return $this->pembayaranService->sinkronkanStatusPendaftaran($locked);
        });
    }

    private function resolveStaffOnline(): StaffAgen
    {
        $existing = StaffAgen::query()
            ->where('email', 'online@alsafar.test')
            ->orWhere('nama_staff', 'Pendaftaran Online')
            ->orderBy('id_staff')
            ->first();

        if ($existing) {
            return $existing;
        }

        $idCabang = Cabang::query()->orderBy('id_cabang')->value('id_cabang') ?? 1;

        return StaffAgen::firstOrCreate(
            ['email' => 'online@alsafar.test'],
            [
                'id_cabang' => $idCabang,
                'nama_staff' => 'Pendaftaran Online',
                'jabatan' => 'CS',
                'no_hp' => '-',
            ]
        );
    }
}
