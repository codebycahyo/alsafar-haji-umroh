<?php

namespace App\Policies;

use App\Models\KonfirmasiPembayaran;
use App\Models\User;

class KonfirmasiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isJamaah() && $user->id_jamaah !== null);
    }

    public function view(User $user, KonfirmasiPembayaran $konfirmasi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null
            && $konfirmasi->pendaftaran?->id_jamaah === $user->id_jamaah;
    }

    public function create(User $user): bool
    {
        return $user->isJamaah() && $user->id_jamaah !== null;
    }

    public function review(User $user, KonfirmasiPembayaran $konfirmasi): bool
    {
        return $user->isAdmin();
    }
}
