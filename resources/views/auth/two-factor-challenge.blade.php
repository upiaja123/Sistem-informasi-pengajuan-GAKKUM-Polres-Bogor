@extends('layouts.public')
@section('title', 'Verifikasi Authenticator (2FA)')

@section('content')
<div class="fixed inset-0 z-50 bg-[#0B1F3A]/75 flex items-center justify-center p-3 sm:p-4">
    <div class="w-full max-w-sm max-h-[90vh] overflow-y-auto bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm" role="dialog" aria-modal="true" aria-labelledby="tfa-challenge-title">
        <div class="bg-[#0B1F3A] text-white px-5 py-3.5 flex items-center gap-3 border-b border-[#C9A227]/40">
            <x-logo size="sm" />
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Verifikasi Authenticator</p>
                <h1 id="tfa-challenge-title" class="text-[18px] font-bold leading-snug">Masukkan Kode 2FA</h1>
            </div>
        </div>

        <div class="p-4 sm:p-5 space-y-3.5">
            <p class="text-[13px] text-[#5B6470] leading-snug">
                Masukkan kode 6 digit dari Google Authenticator / Authy sebelum masuk ke halaman {{ auth()->user()->isAdmin() ? 'Admin' : 'Pemohon' }}.
            </p>

            @if ($errors->any())
                <x-banner variant="danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </x-banner>
            @endif

            <form method="POST" action="{{ route('2fa.challenge.verify') }}" class="space-y-3">
                @csrf
                <x-input name="code"
                         label="Kode Authenticator (6 Digit)"
                         inputmode="numeric"
                         pattern="[0-9]{6}"
                         maxlength="6"
                         placeholder="000000"
                         class="text-center font-mono text-[18px] tracking-widest"
                         required
                         autofocus />

                <x-button type="submit" variant="primary" :loading="true" class="w-full">
                    Verifikasi dan Masuk
                </x-button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-[#E5E7EB] text-center">
                @csrf
                <button type="submit" class="text-[13px] font-bold text-[#B42318] hover:underline">
                    Batalkan dan Keluar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
