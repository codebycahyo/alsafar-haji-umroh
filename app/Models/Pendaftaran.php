<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $primaryKey = 'no_pendaftaran';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'no_pendaftaran',
        'id_jamaah',
        'id_jadwal',
        'id_staff',
        'tgl_daftar',
        'sumber_lead',
        'tipe_kamar',
        'total_biaya',
        'status_pendaftaran',
        'poin_diklaim',
    ];

    protected function casts(): array
    {
        return [
            'tgl_daftar' => 'date',
            'total_biaya' => 'decimal:2',
            'poin_diklaim' => 'boolean',
        ];
    }

    public function jamaah(): BelongsTo
    {
        return $this->belongsTo(Jamaah::class, 'id_jamaah', 'id_jamaah');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(StaffAgen::class, 'id_staff', 'id_staff');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'no_pendaftaran', 'no_pendaftaran');
    }

    public function konfirmasiPembayaran(): HasMany
    {
        return $this->hasMany(KonfirmasiPembayaran::class, 'no_pendaftaran', 'no_pendaftaran');
    }

    public function perlengkapan(): HasOne
    {
        return $this->hasOne(PerlengkapanJamaah::class, 'no_pendaftaran', 'no_pendaftaran');
    }
}
