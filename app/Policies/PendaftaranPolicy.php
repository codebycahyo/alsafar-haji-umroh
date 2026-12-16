<?php

namespace App\Policies;

use App\Models\Pendaftaran;
use App\Models\User;

class PendaftaranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isJamaah() && $user->id_jamaah !== null);
    }

    public function view(User $user, Pendaftaran $pendaftaran): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null && $pendaftaran->id_jamaah === $user->id_jamaah;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isJamaah() && $user->id_jamaah !== null);
    }

    public function update(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->isAdmin();
    }
}
