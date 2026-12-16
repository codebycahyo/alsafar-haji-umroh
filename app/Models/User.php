<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Nilai default atribut model selaras dengan DEFAULT kolom role di database.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'jamaah',
    ];

    /**
     * Kolom role sengaja TIDAK dimasukkan ke $fillable agar aman dari mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'id_jamaah',
        'id_staff',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'id_staff' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isJamaah(): bool
    {
        return $this->role === 'jamaah';
    }

    public function jamaah(): BelongsTo
    {
        return $this->belongsTo(Jamaah::class, 'id_jamaah', 'id_jamaah');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(StaffAgen::class, 'id_staff', 'id_staff');
    }
}
