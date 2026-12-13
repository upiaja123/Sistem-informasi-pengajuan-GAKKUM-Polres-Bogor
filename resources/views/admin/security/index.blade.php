@extends('layouts.admin')
@section('title', 'Keamanan Admin - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Keamanan Admin'],
    ]" />

    <h1 class="text-[28px] font-bold text-[#0B1F3A]">Keamanan Akun Admin</h1>

    @if ($errors->any())
        <x-banner variant="danger" title="Terjadi Kesalahan">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    {{-- Autentikasi Dua Faktor --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-[20px] font-bold text-[#0B1F3A]">Autentikasi Dua Faktor (TOTP)</h2>
            <p class="text-[14px] text-[#5B6470]">
                Status: <strong class="text-[#137333]">{{ $user->hasTwoFactorEnabled() ? 'Aktif dan Terverifikasi (Wajib untuk Admin)' : 'Belum Aktif' }}</strong>
            </p>
        </div>
        <x-button :href="route('2fa.setup')" variant="secondary">Lihat Pengaturan 2FA</x-button>
    </div>

    {{-- Ganti Kata Sandi --}}
    <form method="POST" action="{{ route('admin.security.password') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Ganti Kata Sandi Admin</h2>

        <x-input name="current_password" label="Kata Sandi Saat Ini" type="password" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="password" label="Kata Sandi Baru" type="password" minlength="12" helper="Minimal 12 karakter: huruf besar, kecil, angka, dan simbol." required />
            <x-input name="password_confirmation" label="Konfirmasi Kata Sandi Baru" type="password" minlength="12" required />
        </div>

        <div class="flex justify-end">
            <x-button type="submit" variant="primary" :loading="true">Perbarui Kata Sandi</x-button>
        </div>
    </form>

    {{-- Daftar Sesi Aktif --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E5E7EB] pb-3">
            <div>
                <h2 class="text-[20px] font-bold text-[#0B1F3A]">Daftar Sesi Aktif</h2>
                <p class="text-[13px] text-[#5B6470]">Sesi admin berakhir otomatis setelah 15 menit tidak aktif.</p>
            </div>
            @if($sessions->count() > 1)
                <x-confirm-modal id="revoke-sessions"
                                 title="Hentikan Sesi Lain"
                                 message="Seluruh sesi login Anda pada perangkat lain akan dihentikan."
                                 :action="route('admin.security.revoke-sessions')"
                                 confirmLabel="Hentikan Sesi Lain"
                                 confirmVariant="danger">
                    <x-slot name="trigger">
                        <x-button type="button" variant="danger">Hentikan Sesi Lain</x-button>
                    </x-slot>
                </x-confirm-modal>
            @endif
        </div>

        <div class="divide-y divide-[#E5E7EB] text-[14px]">
            @forelse($sessions as $s)
                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="space-y-0.5">
                        <p class="font-bold text-[#1A1A1A]">
                            IP: {{ $s['ip_address'] ?: '-' }}
                            @if($s['is_current'])
                                <span class="ml-2 px-2 py-0.5 rounded-[8px] bg-[#ECFDF5] text-[#137333] text-[12px]">Sesi Saat Ini</span>
                            @endif
                        </p>
                        <p class="text-[12px] text-[#5B6470] break-all">{{ $s['user_agent'] ?: 'Perangkat tidak diketahui' }}</p>
                    </div>
                    <span class="text-[13px] text-[#5B6470] shrink-0">Aktif {{ $s['last_activity']->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-[14px] text-[#5B6470]">Daftar sesi tersedia saat menggunakan driver sesi database.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
