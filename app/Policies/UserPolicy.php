<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->isAdmin() || $actor->id === $target->id;
    }

    public function create(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->isAdmin() && $target->isPemohon();
    }

    public function delete(User $actor, User $target): bool
    {
        return $actor->isAdmin() && $target->isPemohon() && $actor->id !== $target->id;
    }

    public function deactivate(User $actor, User $target): bool
    {
        if (! $actor->isAdmin()) {
            return false;
        }

        if ($actor->id === $target->id) {
            return false;
        }

        if ($target->isAdmin()) {
            $activeAdminCount = User::where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return false;
            }
        }

        return true;
    }

    public function activate(User $actor, User $target): bool
    {
        return $actor->isAdmin() && $actor->id !== $target->id;
    }

    public function unlock(User $actor, User $target): bool
    {
        return $actor->isAdmin() && $actor->id !== $target->id;
    }
}
