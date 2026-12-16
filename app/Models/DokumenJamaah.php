<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenJamaah extends Model
{
    public const JENIS = ['KTP', 'KK', 'Paspor', 'Vaksin', 'Visa'];

    protected $table = 'dokumen_jamaah';

    protected $primaryKey = 'id_dokumen';

    public $timestamps = false;

    protected $fillable = [
        'id_jamaah',
        'jenis_dokumen',
        'status_verifikasi',
        'file_path',
        'catatan_verifikasi',
        'diunggah_at',
    ];

    protected function casts(): array
    {
        return [
            'diunggah_at' => 'datetime',
        ];
    }

    public function jamaah(): BelongsTo
    {
        return $this->belongsTo(Jamaah::class, 'id_jamaah', 'id_jamaah');
    }
}
