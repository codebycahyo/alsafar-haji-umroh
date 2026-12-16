<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isJamaah() && $user->id_jamaah !== null);
    }

    public function view(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null
            && $pembayaran->pendaftaran?->id_jamaah === $user->id_jamaah;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isAdmin();
    }

    /**
     * Aturan R14: pembayaran tidak pernah dihapus fisik, hanya dibatalkan (Batal).
     */
    public function delete(User $user, Pembayaran $pembayaran): bool
    {
        return false;
    }
}
