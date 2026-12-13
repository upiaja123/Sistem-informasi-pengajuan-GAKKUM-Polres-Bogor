@extends('layouts.public')
@section('title', 'Pengaturan Autentikasi Dua Faktor (2FA)')

@section('content')
<div class="fixed inset-0 z-50 bg-[#0B1F3A]/75 flex items-center justify-center p-3 sm:p-4">
    <div class="w-full max-w-md max-h-[90vh] overflow-y-auto bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm" role="dialog" aria-modal="true" aria-labelledby="tfa-setup-title">
        <div class="bg-[#0B1F3A] text-white px-5 py-3.5 flex items-center gap-3 border-b border-[#C9A227]/40 sticky top-0 z-10">
            <x-logo size="sm" />
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Verifikasi Keamanan</p>
                <h1 id="tfa-setup-title" class="text-[18px] font-bold leading-snug">Aktivasi Google Authenticator</h1>
            </div>
        </div>

        <div class="p-4 sm:p-5 space-y-3.5">
            <p class="text-[13px] text-[#5B6470] leading-snug">
                @if($isMandatory)
                    Wajib diaktifkan sebelum mengakses Dashboard Admin Unit Gakkum.
                @else
                    Tambahkan keamanan ekstra menggunakan Google Authenticator atau Authy.
                @endif
            </p>

            @if (session('warning'))
                <x-banner variant="warning">{{ session('warning') }}</x-banner>
            @endif
            @if (session('success'))
                <x-banner variant="success">{{ session('success') }}</x-banner>
            @endif
            @if ($errors->any())
                <x-banner variant="danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </x-banner>
            @endif

            @if($isEnabled)
                <x-banner variant="success" title="Status 2FA Aktif">
                    Autentikasi dua faktor telah aktif pada akun Anda.
                </x-banner>

                <div class="flex flex-col sm:flex-row gap-2.5">
                    <x-button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard')" variant="primary" class="flex-1">
                        Kembali ke Dashboard
                    </x-button>
                    @if(!$isMandatory)
                        <form method="POST" action="{{ route('2fa.disable') }}" class="flex-1">
                            @csrf
                            <x-button type="submit" variant="danger" class="w-full">Nonaktifkan 2FA</x-button>
                        </form>
                    @endif
                </div>
            @else
                <div class="p-3.5 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-2.5">
                    <p class="text-[13px] font-bold text-[#0B1F3A]">1. Pindai QR Code atau salin Secret Key:</p>
                    @if(!empty($qrDataUri))
                        <div class="flex justify-center bg-white p-2 rounded-[8px] border border-[#E5E7EB]">
                            <img src="{{ $qrDataUri }}" alt="Kode QR Autentikasi Dua Faktor" class="w-32 h-32 object-contain">
                        </div>
                    @endif
                    <div class="space-y-1.5" x-data="{ copiedKey: false }">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[12px] text-[#5B6470]">Secret Key (Time-based):</span>
                            <button type="button"
                                    @click="navigator.clipboard.writeText(@js($secret)); copiedKey = true; setTimeout(() => copiedKey = false, 2000)"
                                    class="min-h-[30px] px-2.5 rounded-[8px] border border-[#0B1F3A] text-[12px] font-bold text-[#0B1F3A] hover:bg-white shrink-0">
                                <span x-text="copiedKey ? 'Tersalin' : 'Salin Kunci'"></span>
                            </button>
                        </div>
                        <div class="px-2.5 py-2 rounded-[8px] bg-white border border-[#E5E7EB] font-mono text-[13px] font-bold text-center tracking-wider text-[#1A1A1A] break-all select-all">{{ $secret }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('2fa.setup.store') }}" class="space-y-3">
                    @csrf
                    <x-input name="code"
                             label="2. Masukkan Kode 6 Digit"
                             inputmode="numeric"
                             pattern="[0-9]{6}"
                             maxlength="6"
                             placeholder="000000"
                             class="text-center font-mono text-[18px] tracking-widest"
                             required
                             autofocus />

                    <x-button type="submit" variant="primary" :loading="true" class="w-full">
                        Aktifkan dan Masuk
                    </x-button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-[#E5E7EB] text-center">
                    @csrf
                    <button type="submit" class="text-[13px] font-bold text-[#B42318] hover:underline">
                        Batalkan dan Keluar
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
