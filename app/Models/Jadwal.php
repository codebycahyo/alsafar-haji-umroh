<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal_keberangkatan';

    protected $primaryKey = 'id_jadwal';

    public $timestamps = false;

    protected $fillable = [
        'kode_kloter',
        'id_paket',
        'id_maskapai',
        'id_muthawwif',
        'id_hotel_makkah',
        'id_hotel_madinah',
        'tgl_berangkat',
        'kuota_total',
        'kuota_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'tgl_berangkat' => 'date',
            'kuota_total' => 'integer',
            'kuota_tersedia' => 'integer',
        ];
    }

    public function scopeMendatang(Builder $query): Builder
    {
        return $query->whereDate('tgl_berangkat', '>', now()->toDateString());
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }

    public function maskapai(): BelongsTo
    {
        return $this->belongsTo(Maskapai::class, 'id_maskapai', 'id_maskapai');
    }

    public function muthawwif(): BelongsTo
    {
        return $this->belongsTo(Muthawwif::class, 'id_muthawwif', 'id_muthawwif');
    }

    public function hotelMakkah(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'id_hotel_makkah', 'id_hotel');
    }

    public function hotelMadinah(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'id_hotel_madinah', 'id_hotel');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_jadwal', 'id_jadwal');
    }
}
