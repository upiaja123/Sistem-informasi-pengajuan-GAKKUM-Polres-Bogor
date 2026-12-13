@extends('layouts.admin')
@section('title', 'Buat Akun Admin - Admin Unit Gakkum')

@section('content')
<div class="space-y-6 max-w-2xl">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Admin', 'url' => route('admin.admins.index')],
        ['label' => 'Buat Akun Admin'],
    ]" />

    <div>
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Buat Akun Admin Baru</h1>
        <p class="text-[14px] text-[#5B6470]">Admin baru wajib mengaktifkan autentikasi dua faktor (2FA) TOTP saat pertama kali masuk.</p>
    </div>

    @if ($errors->any())
        <x-banner variant="danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-banner>
    @endif

    <form method="POST" action="{{ route('admin.admins.store') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        @csrf

        <x-input name="name" label="Nama Lengkap" required />
        <x-input name="email" type="email" label="Alamat Email" required />
        <x-input name="no_hp" label="Nomor HP / WhatsApp (Opsional)" placeholder="081234567890" />
        <x-input name="password" type="password" label="Kata Sandi" helper="Minimal 12 karakter (kombinasi huruf besar, huruf kecil, angka, dan simbol)." required />
        <x-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" required />

        <div class="flex items-center gap-3 pt-2">
            <x-button type="submit" variant="primary" :loading="true">Simpan Akun Admin</x-button>
            <x-button :href="route('admin.admins.index')" variant="secondary">Batal</x-button>
        </div>
    </form>
</div>
@endsection
