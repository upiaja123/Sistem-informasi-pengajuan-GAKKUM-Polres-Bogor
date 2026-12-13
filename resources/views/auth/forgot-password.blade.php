@extends('layouts.public')
@section('title', 'Lupa Kata Sandi - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-md mx-auto py-4">
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-5">
        <div class="space-y-1">
            <h1 class="text-[24px] font-bold text-[#0B1F3A]">Lupa Kata Sandi</h1>
            <p class="text-[14px] text-[#5B6470] max-w-[70ch]">
                Masukkan alamat email Anda untuk menerima tautan pengaturan ulang kata sandi (berlaku 60 menit).
            </p>
        </div>

        @if (session('status'))
            <x-banner variant="success">{{ session('status') }}</x-banner>
        @endif

        @if ($errors->any())
            <x-banner variant="danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </x-banner>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <x-input name="email" label="Alamat Email" type="email" required autofocus />

            <x-button type="submit" variant="primary" :loading="true" class="w-full">
                Kirim Tautan Pengaturan Ulang
            </x-button>
        </form>

        <div class="pt-4 border-t border-[#E5E7EB] text-center">
            <a href="{{ route('login') }}" class="text-[14px] font-bold text-[#0B1F3A] hover:underline">
                Kembali ke Halaman Masuk
            </a>
        </div>
    </div>
</div>
@endsection
