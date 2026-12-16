<?php

namespace App\Services;

use App\Models\KonfirmasiPembayaran;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\PerlengkapanJamaah;
use App\Models\StaffAgen;
use App\Models\User;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PembayaranService
{
    public const METODE = [
        'Transfer Bank',
        'Virtual Account',
        'Tunai',
        'Kartu Debit',
    ];

    public function __construct(
        private readonly KodeGenerator $kodeGenerator,
    ) {}

    /**
     * Menghitung total pembayaran berstatus Sah pada satu pendaftaran.
     */
    public function totalDibayarSah(Pendaftaran|string $pendaftaran): float
    {
        $noPendaftaran = $pendaftaran instanceof Pendaftaran
            ? $pendaftaran->no_pendaftaran
            : $pendaftaran;

        $total = Pembayaran::query()
            ->where('no_pendaftaran', $noPendaftaran)
            ->where('status_pembayaran', 'Sah')
            ->sum('nominal_bayar');

        return round((float) $total, 2);
    }

    /**
     * Menghitung sisa tagihan = total_biaya - total pembayaran Sah (R6).
     */
    public function sisaTagihan(Pendaftaran $pendaftaran): float
    {
        $sisa = (float) $pendaftaran->total_biaya - $this->totalDibayarSah($pendaftaran);

        return max(0.0, round($sisa, 2));
    }

    /**
     * Menghitung ulang status pendaftaran dari pembayaran Sah (R5) dan menyiapkan perlengkapan (R10).
     * Status Batal tidak pernah ditimpa.
     */
    public function sinkronkanStatusPendaftaran(Pendaftaran $pendaftaran): Pendaftaran
    {
        return DB::transaction(function () use ($pendaftaran): Pendaftaran {
            $locked = Pendaftaran::query()
                ->whereKey($pendaftaran->no_pendaftaran)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status_pendaftaran === 'Batal') {
                return $locked;
            }

            $totalSah = (float) Pembayaran::query()
                ->where('no_pendaftaran', $locked->no_pendaftaran)
                ->where('status_pembayaran', 'Sah')
                ->lockForUpdate()
                ->sum('nominal_bayar');

            $totalBiaya = (float) $locked->total_biaya;

            if ($totalSah <= 0) {
                $statusBaru = 'Menunggu DP';
            } elseif ($totalSah < $totalBiaya) {
                $statusBaru = 'Cicilan';
            } else {
                $statusBaru = 'Lunas';
            }

            if ($locked->status_pendaftaran !== $statusBaru) {
                $locked->status_pendaftaran = $statusBaru;
                $locked->save();
            }

            // R10: inisialisasi catatan perlengkapan saat status mencapai Cicilan atau Lunas
            if (in_array($statusBaru, ['Cicilan', 'Lunas'], true)) {
                PerlengkapanJamaah::firstOrCreate(
                    ['no_pendaftaran' => $locked->no_pendaftaran],
                    [
                        'status_koper' => 'Belum Diambil',
                        'status_ihram' => 'Belum Diambil',
                        'status_buku' => 'Belum Diambil',
                    ]
                );
            }

            return $locked->refresh();
        });
    }

    /**
     * Jamaah mengirim konfirmasi pembayaran beserta bukti transfer ke disk private.
     */
    public function kirimKonfirmasi(
        Pendaftaran $pendaftaran,
        float|int|string $nominal,
        string $metode,
        DateTimeInterface|string $tglTransfer,
        UploadedFile $bukti,
    ): KonfirmasiPembayaran {
        if ($pendaftaran->status_pendaftaran === 'Batal') {
            throw ValidationException::withMessages([
                'no_pendaftaran' => __('site.messages.form_error'),
            ]);
        }

        $nominalFloat = round((float) $nominal, 2);
        if ($nominalFloat <= 0) {
            throw ValidationException::withMessages([
                'nominal' => __('site.messages.form_error'),
            ]);
        }

        if (! in_array($metode, self::METODE, true)) {
            throw ValidationException::withMessages([
                'metode' => __('site.messages.form_error'),
            ]);
        }

        $this->validasiBerkasBukti($bukti, 'bukti');

        $tanggal = $tglTransfer instanceof DateTimeInterface
            ? Carbon::instance($tglTransfer)->toDateString()
            : Carbon::parse($tglTransfer)->toDateString();

        $buktiPath = $bukti->store("bukti/{$pendaftaran->no_pendaftaran}", 'local');

        try {
            return KonfirmasiPembayaran::create([
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                'nominal' => $nominalFloat,
                'metode' => $metode,
                'tgl_transfer' => $tanggal,
                'bukti_path' => $buktiPath,
                'status' => 'Menunggu',
            ]);
        } catch (\Throwable $e) {
            if ($buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }
            throw $e;
        }
    }

    /**
     * Admin menyetujui konfirmasi pembayaran: buat pembayaran Sah + kuitansi + hitung status (R5, R9).
     */
    public function setujuiKonfirmasi(
        KonfirmasiPembayaran $konfirmasi,
        User $admin,
        ?string $catatan = null,
    ): Pembayaran {
        return DB::transaction(function () use ($konfirmasi, $admin, $catatan): Pembayaran {
            $locked = KonfirmasiPembayaran::with('pendaftaran')
                ->whereKey($konfirmasi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'Menunggu') {
                throw ValidationException::withMessages([
                    'status' => __('site.messages.form_error'),
                ]);
            }

            $idStaff = $this->resolveStaffAdmin($admin);
            $noKuitansi = $this->kodeGenerator->noKuitansi((int) now()->format('Y'));
            $tglBayar = Carbon::parse($locked->tgl_transfer)->setTimeFrom(now());

            $pembayaran = Pembayaran::create([
                'no_pendaftaran' => $locked->no_pendaftaran,
                'id_staff' => $idStaff,
                'no_kuitansi' => $noKuitansi,
                'tgl_bayar' => $tglBayar,
                'nominal_bayar' => $locked->nominal,
                'metode' => $locked->metode,
                'status_pembayaran' => 'Sah',
                'bukti_bayar' => $locked->bukti_path,
            ]);

            $locked->status = 'Disetujui';
            $locked->catatan_admin = $catatan;
            $locked->id_pembayaran = $pembayaran->id_pembayaran;
            $locked->save();

            $this->sinkronkanStatusPendaftaran($locked->pendaftaran);

            return $pembayaran;
        });
    }

    /**
     * Admin menolak konfirmasi pembayaran tanpa membuat baris pembayaran (R9).
     */
    public function tolakKonfirmasi(
        KonfirmasiPembayaran $konfirmasi,
        ?string $catatan = null,
    ): KonfirmasiPembayaran {
        return DB::transaction(function () use ($konfirmasi, $catatan): KonfirmasiPembayaran {
            $locked = KonfirmasiPembayaran::query()
                ->whereKey($konfirmasi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'Menunggu') {
                throw ValidationException::withMessages([
                    'status' => __('site.messages.form_error'),
                ]);
            }

            $locked->status = 'Ditolak';
            $locked->catatan_admin = $catatan;
            $locked->save();

            return $locked->refresh();
        });
    }

    /**
     * Admin mencatat pembayaran langsung melalui dasbor admin.
     */
    public function catatManual(
        Pendaftaran $pendaftaran,
        float|int|string $nominal,
        string $metode,
        int $idStaff,
        DateTimeInterface|string|null $tglBayar = null,
        ?UploadedFile $bukti = null,
    ): Pembayaran {
        $nominalFloat = round((float) $nominal, 2);
        if ($nominalFloat <= 0 || ! in_array($metode, self::METODE, true)) {
            throw ValidationException::withMessages([
                'nominal_bayar' => __('site.messages.form_error'),
            ]);
        }

        $buktiPath = null;
        if ($bukti !== null) {
            $this->validasiBerkasBukti($bukti, 'bukti_bayar');
            $buktiPath = $bukti->store("bukti/{$pendaftaran->no_pendaftaran}", 'local');
        }

        try {
            return DB::transaction(function () use ($pendaftaran, $nominalFloat, $metode, $idStaff, $tglBayar, $buktiPath): Pembayaran {
                $noKuitansi = $this->kodeGenerator->noKuitansi((int) now()->format('Y'));
                $waktu = $tglBayar ? Carbon::parse($tglBayar) : now();

                $pembayaran = Pembayaran::create([
                    'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                    'id_staff' => $idStaff,
                    'no_kuitansi' => $noKuitansi,
                    'tgl_bayar' => $waktu,
                    'nominal_bayar' => $nominalFloat,
                    'metode' => $metode,
                    'status_pembayaran' => 'Sah',
                    'bukti_bayar' => $buktiPath,
                ]);

                $this->sinkronkanStatusPendaftaran($pendaftaran);

                return $pembayaran;
            });
        } catch (\Throwable $e) {
            if ($buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }
            throw $e;
        }
    }

    /**
     * Membatalkan pembayaran tanpa menghapus baris agar nomor kuitansi tetap utuh (R5, R14).
     */
    public function batalkanPembayaran(Pembayaran $pembayaran): Pembayaran
    {
        return DB::transaction(function () use ($pembayaran): Pembayaran {
            $locked = Pembayaran::with('pendaftaran')
                ->whereKey($pembayaran->id_pembayaran)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status_pembayaran !== 'Batal') {
                $locked->status_pembayaran = 'Batal';
                $locked->save();
            }

            if ($locked->pendaftaran) {
                $this->sinkronkanStatusPendaftaran($locked->pendaftaran);
            }

            return $locked->refresh();
        });
    }

    private function validasiBerkasBukti(UploadedFile $berkas, string $field): void
    {
        if (preg_match('/\.(php\d*|phtml|phar|exe|sh|bat|cmd|js|html?)\./i', $berkas->getClientOriginalName())) {
            throw ValidationException::withMessages([
                $field => __('site.messages.berkas_tidak_valid'),
            ]);
        }

        $validator = Validator::make(
            [$field => $berkas],
            [
                $field => [
                    'required',
                    'file',
                    'max:4096',
                    'mimes:pdf,jpg,jpeg,png',
                    'mimetypes:application/pdf,image/jpeg,image/png',
                ],
            ],
            [
                "{$field}.*" => __('site.messages.berkas_tidak_valid'),
            ]
        );

        if ($validator->fails()) {
            throw ValidationException::withMessages([
                $field => __('site.messages.berkas_tidak_valid'),
            ]);
        }

        // Inspeksi magic bytes nyata via finfo untuk menolak berkas dengan MIME palsu
        $realPath = $berkas->getRealPath();
        $detectedMime = $realPath ? (new \finfo(FILEINFO_MIME_TYPE))->file($realPath) : false;

        if (! in_array($detectedMime, ['application/pdf', 'image/jpeg', 'image/png'], true)) {
            throw ValidationException::withMessages([
                $field => __('site.messages.berkas_tidak_valid'),
            ]);
        }
    }

    private function resolveStaffAdmin(User $admin): int
    {
        if ($admin->id_staff !== null) {
            return (int) $admin->id_staff;
        }

        $idStaff = StaffAgen::query()
            ->where('jabatan', 'Admin')
            ->orderBy('id_staff')
            ->value('id_staff')
            ?? StaffAgen::query()->orderBy('id_staff')->value('id_staff');

        return (int) $idStaff;
    }
}
