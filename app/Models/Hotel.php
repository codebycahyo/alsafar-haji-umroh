<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $table = 'hotel';

    protected $primaryKey = 'id_hotel';

    public $timestamps = false;

    protected $fillable = [
        'nama_hotel',
        'kota',
        'bintang',
        'jarak_masjid',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'bintang' => 'integer',
            'jarak_masjid' => 'integer',
        ];
    }

    public function jadwalMakkah(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_hotel_makkah', 'id_hotel');
    }

    public function jadwalMadinah(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_hotel_madinah', 'id_hotel');
    }
}
