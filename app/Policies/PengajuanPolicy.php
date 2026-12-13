<?php

namespace App\Policies;

use App\Models\Pengajuan;
use App\Models\User;

class PengajuanPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin() || $actor->isPemohon();
    }

    public function view(User $actor, Pengajuan $pengajuan): bool
    {
        return $actor->isAdmin() || $pengajuan->user_id === $actor->id;
    }

    public function create(User $actor): bool
    {
        return $actor->isPemohon();
    }

    public function update(User $actor, Pengajuan $pengajuan): bool
    {
        return $actor->isPemohon()
            && $pengajuan->user_id === $actor->id
            && $pengajuan->isEditableByPemohon();
    }

    public function uploadDocument(User $actor, Pengajuan $pengajuan): bool
    {
        return $this->update($actor, $pengajuan);
    }

    public function verify(User $actor): bool
    {
        return $actor->isAdmin();
    }
}
