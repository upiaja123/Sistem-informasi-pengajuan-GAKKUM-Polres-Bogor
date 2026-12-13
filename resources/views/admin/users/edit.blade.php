@extends('layouts.admin')
@section('title', 'Ubah Akun Pemohon - Admin Unit Gakkum')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Pemohon', 'url' => route('admin.users.index')],
        ['label' => $user->name, 'url' => route('admin.users.show', $user)],
        ['label' => 'Ubah'],
    ]" />

    <div class="flex items-center justify-between">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Ubah Akun Pemohon</h1>
        <x-button :href="route('admin.users.show', $user)" variant="secondary">Kembali</x-button>
    </div>

    @if ($errors->any())
        <x-banner variant="danger" title="Periksa Kembali Data">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <x-input name="name" label="Nama Lengkap" :value="$user->name" required />
        <x-input name="email" label="Alamat Email" type="email" :value="$user->email" required />
        <x-input name="no_hp" label="Nomor HP / WhatsApp (Opsional)" :value="$user->no_hp" />

        <div class="pt-3 border-t border-[#E5E7EB] space-y-4">
            <p class="text-[13px] font-bold text-[#5B6470]">Kosongkan kata sandi jika tidak ingin menggantinya.</p>
            <x-input name="password" label="Kata Sandi Baru (Opsional)" type="password" minlength="12" helper="Minimal 12 karakter: huruf besar, kecil, angka, dan simbol." />
            <x-input name="password_confirmation" label="Konfirmasi Kata Sandi Baru" type="password" minlength="12" />
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <x-button :href="route('admin.users.show', $user)" variant="secondary">Batal</x-button>
            <x-button type="submit" variant="primary" :loading="true">Simpan Perubahan</x-button>
        </div>
    </form>
</div>
@endsection
