@extends('layouts.pemohon')
@section('title', 'Profil dan Keamanan - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Profil & Keamanan'],
    ]" />

    <h1 class="text-[28px] font-bold text-[#0B1F3A]">Profil dan Keamanan Akun</h1>

    @if ($errors->any())
        <x-banner variant="danger" title="Gagal Memperbarui">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    {{-- Ubah Data Profil --}}
    <form method="POST" action="{{ route('user.profile.update') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Informasi Akun</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="name" label="Nama Lengkap" :value="$user->name" required />
            <x-input name="no_hp" label="Nomor HP / WhatsApp" :value="$user->no_hp" />
        </div>
        <p class="text-[13px] text-[#5B6470]">Alamat email terdaftar: <strong>{{ $user->email }}</strong></p>

        <div class="flex justify-end">
            <x-button type="submit" variant="primary" :loading="true">Simpan Perubahan Profil</x-button>
        </div>
    </form>

    {{-- Ganti Kata Sandi --}}
    <form method="POST" action="{{ route('user.profile.password') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Ganti Kata Sandi</h2>

        <x-input name="current_password" label="Kata Sandi Saat Ini" type="password" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="password" label="Kata Sandi Baru" type="password" minlength="12" helper="Minimal 12 karakter: huruf besar, kecil, angka, dan simbol." required />
            <x-input name="password_confirmation" label="Konfirmasi Kata Sandi Baru" type="password" minlength="12" required />
        </div>

        <div class="flex justify-end">
            <x-button type="submit" variant="primary" :loading="true">Perbarui Kata Sandi</x-button>
        </div>
    </form>

    {{-- Autentikasi Dua Faktor (Opsional) --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-[20px] font-bold text-[#0B1F3A]">Autentikasi Dua Faktor (TOTP)</h2>
            <p class="text-[14px] text-[#5B6470]">
                Status saat ini: <strong>{{ $user->hasTwoFactorEnabled() ? 'Aktif' : 'Belum Diaktifkan (Opsional)' }}</strong>
            </p>
        </div>
        <x-button :href="route('2fa.setup')" variant="secondary">Kelola 2FA</x-button>
    </div>
</div>
@endsection
