<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    protected $table = 'cabang';

    protected $primaryKey = 'id_cabang';

    public $timestamps = false;

    protected $fillable = [
        'kode_cabang',
        'nama_cabang',
        'kota',
        'alamat',
    ];

    public function staffAgen(): HasMany
    {
        return $this->hasMany(StaffAgen::class, 'id_cabang', 'id_cabang');
    }
}
