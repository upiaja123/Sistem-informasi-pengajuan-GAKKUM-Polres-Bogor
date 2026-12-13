@extends('layouts.admin')
@section('title', 'Detail Akun ' . $user->name . ' - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Pemohon', 'url' => route('admin.users.index')],
        ['label' => $user->name],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">{{ $user->name }}</h1>
            <p class="text-[14px] text-[#5B6470]">{{ $user->email }} &middot; Role: <strong class="uppercase">{{ $user->role }}</strong></p>
        </div>

        <div class="flex flex-wrap gap-2">
            @can('update', $user)
                <x-button :href="route('admin.users.edit', $user)" variant="primary">Ubah Akun</x-button>
            @endcan
            @can('delete', $user)
                <x-confirm-modal id="delete-user-detail"
                                 title="Hapus Akun Pemohon"
                                 message="Akun {{ $user->name }} akan dihapus secara permanen. Tindakan ini hanya tersedia untuk pemohon tanpa riwayat pengajuan."
                                 :action="route('admin.users.destroy', $user)"
                                 method="DELETE"
                                 confirmLabel="Ya, Hapus Akun"
                                 confirmVariant="danger">
                    <x-slot name="trigger">
                        <x-button type="button" variant="danger">Hapus Akun</x-button>
                    </x-slot>
                </x-confirm-modal>
            @endcan
            <x-button :href="route('admin.users.index')" variant="secondary">Kembali</x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3 text-[14px]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Informasi Akun</h2>
            <p><span class="text-[#5B6470]">Nama Lengkap:</span> <strong>{{ $user->name }}</strong></p>
            <p><span class="text-[#5B6470]">Alamat Email:</span> <strong>{{ $user->email }}</strong></p>
            <p><span class="text-[#5B6470]">No. HP / WhatsApp:</span> <strong>{{ $user->no_hp ?: '-' }}</strong></p>
            <p><span class="text-[#5B6470]">Verifikasi Akun:</span> <strong>{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum Terverifikasi' }}</strong></p>
            <p><span class="text-[#5B6470]">Status Akun:</span> <strong>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</strong></p>
            <p><span class="text-[#5B6470]">2FA Authenticator:</span> <strong>{{ $user->hasTwoFactorEnabled() ? 'Aktif' : 'Belum Diaktifkan' }}</strong></p>
            <p><span class="text-[#5B6470]">Terdaftar Sejak:</span> <strong>{{ $user->created_at?->translatedFormat('d F Y H:i') }}</strong></p>
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3 text-[14px]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Riwayat Pengajuan Terbaru</h2>
            @forelse($pengajuans as $item)
                <div class="p-3 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</p>
                        <p class="text-[12px] text-[#5B6470]">{{ $item->formatted_no_pol }} &middot; NIK: {{ $item->masked_nik }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :status="$item->status" />
                        <x-button :href="route('admin.pengajuan.show', $item)" variant="secondary">Periksa</x-button>
                    </div>
                </div>
            @empty
                <p class="text-[14px] text-[#5B6470]">Pemohon ini belum memiliki pengajuan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
