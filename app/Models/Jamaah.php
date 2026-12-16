<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jamaah extends Model
{
    protected $table = 'jamaah';

    protected $primaryKey = 'id_jamaah';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_jamaah',
        'nik',
        'no_paspor',
        'nama_lengkap',
        'jenis_kelamin',
        'tgl_lahir',
        'status_pernikahan',
        'status_keluarga',
        'no_hp',
        'poin_loyalitas',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
            'poin_loyalitas' => 'integer',
        ];
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_jamaah', 'id_jamaah');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenJamaah::class, 'id_jamaah', 'id_jamaah');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_jamaah', 'id_jamaah');
    }
}
