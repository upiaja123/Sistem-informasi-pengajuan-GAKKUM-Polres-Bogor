@extends('layouts.public')
@section('title', 'Verifikasi Akun - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-lg mx-auto py-4">
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-6">
        <div class="flex items-center gap-3 pb-3 border-b border-[#E5E7EB]">
            <x-logo size="md" />
            <div>
                <h1 class="text-[24px] font-bold text-[#0B1F3A]">Verifikasi Akun Pemohon</h1>
                <p class="text-[13px] text-[#5B6470]">Pilih verifikasi melalui tautan Email atau kode OTP WhatsApp.</p>
            </div>
        </div>

        @if (session('success'))
            <x-banner variant="success">{{ session('success') }}</x-banner>
        @endif
        @if (session('error'))
            <x-banner variant="danger">{{ session('error') }}</x-banner>
        @endif
        @if ($errors->any())
            <x-banner variant="danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </x-banner>
        @endif

        {{-- Opsi 1: Verifikasi Email --}}
        <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-4">
            <h2 class="text-[16px] font-bold text-[#0B1F3A]">Opsi 1: Verifikasi Melalui Email</h2>
            <p class="text-[14px] text-[#5B6470]">
                Kode verifikasi 6 digit dan tautan telah dikirim ke <strong>{{ $user->email }}</strong>. Periksa kotak masuk atau folder spam Anda.
            </p>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-button type="submit" variant="secondary" :loading="true" class="w-full">
                    Kirim Ulang Kode &amp; Tautan ke Email
                </x-button>
            </form>

            <form method="POST" action="{{ route('verification.email.code') }}" class="pt-3 border-t border-[#E5E7EB] space-y-3">
                @csrf
                <x-input name="email_code"
                         label="Masukkan Kode 6 Digit dari Email"
                         inputmode="numeric"
                         pattern="[0-9]{6}"
                         maxlength="6"
                         placeholder="000000"
                         class="text-center font-mono text-[18px] tracking-widest"
                         required />
                <x-button type="submit" variant="primary" :loading="true" class="w-full">
                    Verifikasi Kode Email
                </x-button>
            </form>
        </div>

        {{-- Opsi 2: Verifikasi WhatsApp (No. HP) --}}
        <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-4">
            <h2 class="text-[16px] font-bold text-[#0B1F3A]">Opsi 2: Verifikasi Melalui WhatsApp</h2>
            <p class="text-[14px] text-[#5B6470]">
                Kirim kode verifikasi 6 digit langsung ke nomor WhatsApp Anda.
            </p>

            <form method="POST" action="{{ route('verification.whatsapp.send') }}" class="space-y-3">
                @csrf
                <x-input name="no_hp"
                         label="Nomor WhatsApp"
                         :value="$user->no_hp"
                         placeholder="081234567890"
                         required />
                <x-button type="submit" variant="primary" :loading="true" class="w-full">
                    Kirim Kode OTP ke WhatsApp
                </x-button>
            </form>

            <form method="POST" action="{{ route('verification.whatsapp.verify') }}" class="pt-3 border-t border-[#E5E7EB] space-y-3">
                @csrf
                <x-input name="otp_code"
                         label="Masukkan Kode 6 Digit dari WhatsApp"
                         inputmode="numeric"
                         pattern="[0-9]{6}"
                         maxlength="6"
                         placeholder="000000"
                         class="text-center font-mono text-[18px] tracking-widest"
                         required />
                <x-button type="submit" variant="gold" :loading="true" class="w-full">
                    Verifikasi Kode WhatsApp
                </x-button>
            </form>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-[#E5E7EB] text-center">
            @csrf
            <button type="submit" class="text-[14px] font-bold text-[#B42318] hover:underline">
                Keluar dari Akun
            </button>
        </form>
    </div>
</div>
@endsection
