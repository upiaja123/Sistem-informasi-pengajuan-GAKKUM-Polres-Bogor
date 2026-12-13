<?php

namespace App\Policies;

use App\Models\Berkas;
use App\Models\User;

class BerkasPolicy
{
    public function view(User $actor, Berkas $berkas): bool
    {
        return $actor->isAdmin() || $berkas->pengajuan->user_id === $actor->id;
    }

    public function download(User $actor, Berkas $berkas): bool
    {
        return $this->view($actor, $berkas);
    }
}
