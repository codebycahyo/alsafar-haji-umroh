<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPerubahanPaket extends Model
{
    protected $table = 'log_perubahan_paket';

    protected $primaryKey = 'id_log';

    public $timestamps = false;

    protected $fillable = [
        'kode_paket',
        'harga_lama',
        'harga_baru',
        'waktu_ubah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'harga_lama' => 'decimal:2',
            'harga_baru' => 'decimal:2',
            'waktu_ubah' => 'datetime',
        ];
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'kode_paket', 'kode_paket');
    }
}
