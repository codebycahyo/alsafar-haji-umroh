<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Muthawwif extends Model
{
    protected $table = 'muthawwif';

    protected $primaryKey = 'id_muthawwif';

    public $timestamps = false;

    protected $fillable = [
        'nama_muthawwif',
        'bahasa',
        'no_hp',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_muthawwif', 'id_muthawwif');
    }
}
