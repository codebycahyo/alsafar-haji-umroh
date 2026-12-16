<?php

namespace App\Policies;

use App\Models\Jamaah;
use App\Models\User;

class JamaahPolicy
{
    public function view(User $user, Jamaah $jamaah): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null && $jamaah->id_jamaah === $user->id_jamaah;
    }

    public function update(User $user, Jamaah $jamaah): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id_jamaah !== null && $jamaah->id_jamaah === $user->id_jamaah;
    }
}
