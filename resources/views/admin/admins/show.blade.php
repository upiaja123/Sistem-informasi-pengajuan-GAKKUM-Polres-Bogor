@extends('layouts.admin')
@section('title', 'Detail Akun Admin - Admin Unit Gakkum')

@section('content')
<div class="space-y-6 max-w-3xl">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Admin', 'url' => route('admin.admins.index')],
        ['label' => $adminUser->name],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Detail Akun Admin</h1>
            <p class="text-[14px] text-[#5B6470]">{{ $adminUser->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button :href="route('admin.admins.edit', $adminUser)" variant="secondary" size="sm">Ubah Data</x-button>
            @if($adminUser->id !== auth()->id())
                <x-confirm-modal :id="'del-admin-show-' . $adminUser->id"
                                 title="Hapus Akun Admin"
                                 message="Akun admin {{ $adminUser->name }} akan dihapus permanen. Lanjutkan?"
                                 :action="route('admin.admins.destroy', $adminUser)"
                                 method="DELETE"
                                 confirmLabel="Hapus"
                                 confirmVariant="danger">
                    <x-slot name="trigger">
                        <x-button type="button" variant="danger" size="sm">Hapus Akun</x-button>
                    </x-slot>
                </x-confirm-modal>
            @endif
        </div>
    </div>

    <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14px]">
            <div>
                <dt class="text-[#5B6470] text-[13px]">Nama Lengkap</dt>
                <dd class="font-bold text-[#0B1F3A]">{{ $adminUser->name }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Email</dt>
                <dd class="font-bold text-[#1A1A1A]">{{ $adminUser->email }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">No. HP / WhatsApp</dt>
                <dd class="font-mono text-[#1A1A1A]">{{ $adminUser->no_hp ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Status Akun</dt>
                <dd class="font-bold {{ $adminUser->is_active ? 'text-[#137333]' : 'text-[#B42318]' }}">
                    {{ $adminUser->is_active ? 'Aktif' : 'Nonaktif' }}
                </dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Autentikasi Dua Faktor (2FA)</dt>
                <dd class="text-[#1A1A1A]">{{ $adminUser->hasTwoFactorEnabled() ? 'Aktif' : 'Belum diaktifkan' }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Terdaftar Sejak</dt>
                <dd class="text-[#1A1A1A]">{{ $adminUser->created_at?->translatedFormat('d M Y H:i') }}</dd>
            </div>
        </dl>
    </div>

    <div>
        <x-button :href="route('admin.admins.index')" variant="secondary" size="sm">Kembali ke Daftar Akun Admin</x-button>
    </div>
</div>
@endsection
