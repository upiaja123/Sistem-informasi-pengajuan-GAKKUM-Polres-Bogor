<?php

namespace App\Policies;

use App\Models\Penandatangan;
use App\Models\User;

class PenandatanganPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function view(User $actor, Penandatangan $penandatangan): bool
    {
        return $actor->isAdmin();
    }

    public function create(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function update(User $actor, Penandatangan $penandatangan): bool
    {
        return $actor->isAdmin();
    }

    public function activate(User $actor, Penandatangan $penandatangan): bool
    {
        return $actor->isAdmin();
    }

    public function delete(User $actor, Penandatangan $penandatangan): bool
    {
        return $actor->isAdmin() && ! $penandatangan->is_active;
    }

    public function viewSignature(User $actor, Penandatangan $penandatangan): bool
    {
        return $actor->isAdmin();
    }
}
