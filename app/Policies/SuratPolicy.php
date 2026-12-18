<?php

namespace App\Policies;

use App\Models\Surat;
use App\Models\User;

class SuratPolicy
{
    public function view(User $actor, Surat $surat): bool
    {
        return $actor->isAdmin() || $surat->pengajuan->user_id === $actor->id;
    }

    public function download(User $actor, Surat $surat): bool
    {
        return $this->view($actor, $surat);
    }

    public function revoke(User $actor, Surat $surat): bool
    {
        return $actor->isAdmin() && ! $surat->isRevoked();
    }

    public function delete(User $actor, Surat $surat): bool
    {
        return $actor->isAdmin();
    }
}
