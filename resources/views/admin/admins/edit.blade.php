@extends('layouts.admin')
@section('title', 'Ubah Akun Admin - Admin Unit Gakkum')

@section('content')
<div class="space-y-6 max-w-2xl">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Admin', 'url' => route('admin.admins.index')],
        ['label' => 'Ubah Akun'],
    ]" />

    <div>
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Ubah Data Akun Admin</h1>
        <p class="text-[14px] text-[#5B6470]">Kosongkan kata sandi jika tidak ingin mengubahnya.</p>
    </div>

    @if ($errors->any())
        <x-banner variant="danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-banner>
    @endif

    <form method="POST" action="{{ route('admin.admins.update', $adminUser) }}" class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        @csrf
        @method('PUT')

        <x-input name="name" label="Nama Lengkap" :value="$adminUser->name" required />
        <x-input name="email" type="email" label="Alamat Email" :value="$adminUser->email" required />
        <x-input name="no_hp" label="Nomor HP / WhatsApp (Opsional)" :value="$adminUser->no_hp" />
        <x-input name="password" type="password" label="Kata Sandi Baru (Opsional)" helper="Minimal 12 karakter jika ingin mengganti kata sandi." />
        <x-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi Baru" />

        <div class="flex items-center gap-3 pt-2">
            <x-button type="submit" variant="primary" :loading="true">Simpan Perubahan</x-button>
            <x-button :href="route('admin.admins.show', $adminUser)" variant="secondary">Batal</x-button>
        </div>
    </form>
</div>
@endsection
