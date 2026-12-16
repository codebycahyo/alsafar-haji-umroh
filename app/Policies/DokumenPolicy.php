<?php

namespace App\Policies;

use App\Models\DokumenJamaah;
use App\Models\User;

class DokumenPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isJamaah() && $user->id_jamaah !== null);
    }

    public function view(User $user, DokumenJamaah $dokumen): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null && $dokumen->id_jamaah === $user->id_jamaah;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isJamaah() && $user->id_jamaah !== null);
    }

    public function update(User $user, DokumenJamaah $dokumen): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null && $dokumen->id_jamaah === $user->id_jamaah;
    }

    public function verify(User $user, DokumenJamaah $dokumen): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, DokumenJamaah $dokumen): bool
    {
        return $user->isAdmin();
    }
}
