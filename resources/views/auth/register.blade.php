@extends('layouts.public')
@section('title', 'Daftar Akun Pemohon - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-lg mx-auto py-4" x-data="{ showPurpose: false }">
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] text-white p-6 flex items-center gap-4 border-b border-[#C9A227]/40">
            <x-logo size="lg" />
            <div>
                <p class="text-[12px] font-bold uppercase tracking-wider text-[#C9A227]">Unit Gakkum Satlantas Polres Bogor</p>
                <h1 class="text-[24px] font-bold leading-tight">Pendaftaran Akun Pemohon</h1>
            </div>
        </div>

        <div class="p-6 space-y-5">
            @if ($errors->any())
                <x-banner variant="danger" title="Periksa Kembali Data Anda">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-banner>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <x-input name="name"
                         label="Nama Lengkap (Sesuai KTP)"
                         placeholder="Contoh: Budi Santoso"
                         required
                         autofocus />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input name="email"
                             label="Alamat Email"
                             type="email"
                             placeholder="nama@email.com"
                             required />

                    <x-input name="no_hp"
                             label="No. Telepon / WhatsApp"
                             placeholder="081234567890" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input name="password"
                             label="Kata Sandi"
                             type="password"
                             minlength="12"
                             helper="Minimal 12 karakter: huruf besar, kecil, angka, dan simbol."
                             required />

                    <x-input name="password_confirmation"
                             label="Konfirmasi Kata Sandi"
                             type="password"
                             minlength="12"
                             required />
                </div>

                <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[13px] font-bold text-[#0B1F3A]">Persetujuan Pemrosesan Data Pribadi (UU No. 27 Tahun 2022)</p>
                        <button type="button"
                                @click="showPurpose = !showPurpose"
                                class="text-[13px] font-bold text-[#1D4ED8] hover:underline shrink-0">
                            <span x-text="showPurpose ? 'Tutup Rincian' : 'Tujuan Pemrosesan'"></span>
                        </button>
                    </div>

                    <div x-show="showPurpose" x-cloak class="text-[13px] text-[#5B6470] border-t border-[#E5E7EB] pt-2 max-w-[70ch]">
                        Data identitas Anda (nama, alamat email, dan nomor telepon) dikumpulkan khusus untuk autentikasi akun pemohon, komunikasi perbaikan berkas, serta penerbitan Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas oleh Unit Gakkum Satlantas Polres Bogor.
                    </div>

                    <label class="flex items-start gap-2.5 cursor-pointer min-h-[44px] pt-1">
                        <input type="checkbox" name="consent" value="1" {{ old('consent') ? 'checked' : '' }} required
                               class="mt-1 h-5 w-5 rounded border-[#E5E7EB] text-[#0B1F3A]">
                        <span class="text-[14px] text-[#1A1A1A]">
                            Saya telah membaca tujuan pemrosesan dan menyetujui pemrosesan data pribadi saya. <span class="text-[#B42318]">*</span>
                        </span>
                    </label>
                    @error('consent')
                        <p class="text-[13px] font-bold text-[#B42318]" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <x-button type="submit" variant="primary" :loading="true" class="w-full">
                    Daftar Akun Baru
                </x-button>
            </form>

            <div class="pt-4 border-t border-[#E5E7EB] text-center text-[14px] text-[#5B6470]">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-bold text-[#0B1F3A] hover:underline ml-1">Masuk ke Akun</a>
            </div>
        </div>
    </div>
</div>
@endsection
