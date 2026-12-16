<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerlengkapanJamaah extends Model
{
    protected $table = 'perlengkapan_jamaah';

    protected $primaryKey = 'id_perlengkapan';

    public $timestamps = false;

    protected $fillable = [
        'no_pendaftaran',
        'status_koper',
        'status_ihram',
        'status_buku',
        'tgl_ambil',
    ];

    protected function casts(): array
    {
        return [
            'tgl_ambil' => 'date',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'no_pendaftaran', 'no_pendaftaran');
    }
}
