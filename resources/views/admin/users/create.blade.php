@extends('layouts.admin')
@section('title', 'Buat Akun Pemohon - Admin Unit Gakkum')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Akun Pemohon', 'url' => route('admin.users.index')],
        ['label' => 'Buat Akun Pemohon'],
    ]" />

    <div class="flex items-center justify-between">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Buat Akun Pemohon</h1>
        <x-button :href="route('admin.users.index')" variant="secondary">Kembali</x-button>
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

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        @csrf
        <x-input name="name" label="Nama Lengkap" required />
        <x-input name="email" label="Alamat Email" type="email" required />
        <x-input name="no_hp" label="Nomor HP (Opsional)" />
        <x-input name="password" label="Kata Sandi" type="password" minlength="12" helper="Minimal 12 karakter: huruf besar, kecil, angka, dan simbol." required />
        <x-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" minlength="12" required />

        <div class="flex justify-end gap-3 pt-2">
            <x-button :href="route('admin.users.index')" variant="secondary">Batal</x-button>
            <x-button type="submit" variant="primary" :loading="true">Simpan Akun Pemohon</x-button>
        </div>
    </form>
</div>
@endsection
