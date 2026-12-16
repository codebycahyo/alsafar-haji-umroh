<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonfirmasiPembayaran extends Model
{
    protected $table = 'konfirmasi_pembayaran';

    protected $primaryKey = 'id';

    protected $fillable = [
        'no_pendaftaran',
        'nominal',
        'metode',
        'tgl_transfer',
        'bukti_path',
        'status',
        'catatan_admin',
        'id_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tgl_transfer' => 'date',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'no_pendaftaran', 'no_pendaftaran');
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}
