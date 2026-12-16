<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Maskapai extends Model
{
    protected $table = 'maskapai';

    protected $primaryKey = 'id_maskapai';

    public $timestamps = false;

    protected $fillable = [
        'kode_iata',
        'nama_maskapai',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_maskapai', 'id_maskapai');
    }
}
