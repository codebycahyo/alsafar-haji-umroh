<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'no_pendaftaran',
        'id_staff',
        'no_kuitansi',
        'tgl_bayar',
        'nominal_bayar',
        'metode',
        'status_pembayaran',
        'bukti_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tgl_bayar' => 'datetime',
            'nominal_bayar' => 'decimal:2',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'no_pendaftaran', 'no_pendaftaran');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(StaffAgen::class, 'id_staff', 'id_staff');
    }

    public function konfirmasi(): HasOne
    {
        return $this->hasOne(KonfirmasiPembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}
