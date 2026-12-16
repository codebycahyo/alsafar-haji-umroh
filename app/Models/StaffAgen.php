<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StaffAgen extends Model
{
    protected $table = 'staff_agen';

    protected $primaryKey = 'id_staff';

    public $timestamps = false;

    protected $fillable = [
        'id_cabang',
        'nama_staff',
        'jabatan',
        'email',
        'no_hp',
    ];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_staff', 'id_staff');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_staff', 'id_staff');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_staff', 'id_staff');
    }
}
