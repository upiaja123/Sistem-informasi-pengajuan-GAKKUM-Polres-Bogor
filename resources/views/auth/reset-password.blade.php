@extends('layouts.public')
@section('title', 'Atur Ulang Kata Sandi - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-md mx-auto py-4">
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-5">
        <div class="space-y-1">
            <h1 class="text-[24px] font-bold text-[#0B1F3A]">Atur Ulang Kata Sandi</h1>
            <p class="text-[14px] text-[#5B6470]">
                Kata sandi baru minimal 12 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.
            </p>
        </div>

        @if ($errors->any())
            <x-banner variant="danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </x-banner>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <x-input name="email" label="Alamat Email" type="email" :value="$email" required />
            <x-input name="password" label="Kata Sandi Baru" type="password" minlength="12" required />
            <x-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" minlength="12" required />

            <x-button type="submit" variant="primary" :loading="true" class="w-full">
                Simpan Kata Sandi Baru
            </x-button>
        </form>
    </div>
</div>
@endsection
