<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'paket';

    protected $primaryKey = 'id_paket';

    public $timestamps = false;

    protected $fillable = [
        'kode_paket',
        'nama_paket',
        'jenis_paket',
        'harga_paket',
        'estimasi_biaya',
        'durasi_hari',
        'fasilitas',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga_paket' => 'decimal:2',
            'estimasi_biaya' => 'decimal:2',
            'durasi_hari' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode_paket';
    }

    /**
     * Memecah kolom fasilitas yang dipisahkan tanda koma menjadi array bersih.
     *
     * @return list<string>
     */
    public function daftarFasilitas(): array
    {
        if (! $this->fasilitas) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->fasilitas))));
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_paket', 'id_paket');
    }

    public function logPerubahan(): HasMany
    {
        return $this->hasMany(LogPerubahanPaket::class, 'kode_paket', 'kode_paket');
    }
}
