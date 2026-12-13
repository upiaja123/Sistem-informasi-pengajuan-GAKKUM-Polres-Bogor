@extends('layouts.public')
@section('title', 'Masuk - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-md mx-auto py-4">
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] text-white p-6 flex items-center gap-4 border-b border-[#C9A227]/40">
            <x-logo size="lg" />
            <div>
                <p class="text-[12px] font-bold uppercase tracking-wider text-[#C9A227]">Unit Gakkum Satlantas Polres Bogor</p>
                <h1 class="text-[24px] font-bold leading-tight">Masuk ke Sistem</h1>
            </div>
        </div>

        <div class="p-6 space-y-5">
            @if ($errors->any())
                <x-banner variant="danger" title="Gagal Masuk">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-banner>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <x-input name="email"
                         label="Alamat Email"
                         type="email"
                         placeholder="nama@email.com"
                         required
                         autofocus />

                <div x-data="{ showPass: false }" class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-[14px] font-bold text-[#1A1A1A]">
                            Kata Sandi <span class="text-[#B42318]" aria-hidden="true">*</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-[13px] font-bold text-[#0B1F3A] hover:underline">
                            Lupa Kata Sandi?
                        </a>
                    </div>
                    <div class="relative">
                        <input id="password"
                               name="password"
                               :type="showPass ? 'text' : 'password'"
                               required
                               class="w-full min-h-[44px] px-3.5 pr-20 py-2 bg-white border border-[#E5E7EB] focus:border-[#0B1F3A] rounded-[8px] text-[16px] text-[#1A1A1A]">
                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute inset-y-0 right-0 px-3 text-[13px] font-bold text-[#5B6470] hover:text-[#0B1F3A]"
                                x-text="showPass ? 'Sembunyikan' : 'Tampilkan'">
                        </button>
                    </div>
                </div>

                <x-button type="submit" variant="primary" :loading="true" class="w-full">
                    Masuk
                </x-button>
            </form>

            <div class="pt-4 border-t border-[#E5E7EB] text-center text-[14px] text-[#5B6470]">
                Belum memiliki akun pemohon?
                <a href="{{ route('register') }}" class="font-bold text-[#0B1F3A] hover:underline ml-1">Daftar Akun</a>
            </div>
        </div>
    </div>
</div>
@endsection
