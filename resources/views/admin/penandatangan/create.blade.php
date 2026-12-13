@extends('layouts.admin')
@section('title', 'Tambah / Aktifkan Penandatangan - Admin Unit Gakkum')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{ showConfirm: false }">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Penandatangan', 'url' => route('admin.penandatangan.index')],
        ['label' => 'Tambah Penandatangan'],
    ]" />

    <div class="flex items-center justify-between">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Aktifkan Profil Penandatangan Baru</h1>
        <x-button :href="route('admin.penandatangan.index')" variant="secondary">Kembali</x-button>
    </div>

    @if ($errors->any())
        <x-banner variant="danger" title="Periksa Kembali Data Penandatangan">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    <form id="signer-form"
          method="POST"
          action="{{ route('admin.penandatangan.store') }}"
          enctype="multipart/form-data"
          class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
        @csrf

        <x-input name="nama" label="Nama Lengkap Penandatangan" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="pangkat" label="Pangkat" placeholder="AIPTU / BRIPKA" required />
            <x-input name="nrp" label="NRP" class="font-mono" required />
        </div>
        <x-input name="jabatan_blok" label="Blok Jabatan (Sesuai Templat Resmi)" type="textarea" :value="$defaultJabatanBlok" required />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="valid_from" label="Berlaku Mulai" type="date" :value="date('Y-m-d')" required />
            <x-input name="valid_to" label="Berlaku Sampai (Opsional)" type="date" />
        </div>

        <x-file-upload name="signature_image"
                       label="Gambar Tanda Tangan (PNG/JPG, Maks. 2 MB)"
                       accept=".png,.jpg,.jpeg"
                       maxMb="2"
                       helper="Disimpan di disk privat. Format PNG transparan disarankan."
                       required />

        <div class="flex items-center justify-end gap-3 pt-2">
            <x-button :href="route('admin.penandatangan.index')" variant="secondary">Batal</x-button>
            <x-button type="button"
                      variant="primary"
                      @click="const f = document.getElementById('signer-form'); if (f && f.reportValidity()) { showConfirm = true; }">
                Simpan dan Aktifkan Penandatangan
            </x-button>
        </div>
    </form>

    <div x-show="showConfirm" x-cloak style="display: none;" @click.self="showConfirm = false" @keydown.escape.window="showConfirm = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B1F3A]/60" role="dialog" aria-modal="true">
        <div class="w-full max-w-md bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
            <h3 class="text-[20px] font-bold text-[#0B1F3A]">Konfirmasi Aktivasi Penandatangan</h3>
            <p class="text-[14px] text-[#5B6470]">
                Mengaktifkan profil penandatangan baru akan menonaktifkan profil aktif sebelumnya. Surat yang sudah terbit sebelumnya tetap memakai snapshot penandatangan lama.
            </p>
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2 border-t border-[#E5E7EB]">
                <x-button type="button" variant="secondary" @click="showConfirm = false">Batal</x-button>
                <x-button type="button" variant="primary" @click="document.getElementById('signer-form').submit()">Ya, Aktifkan</x-button>
            </div>
        </div>
    </div>
</div>
@endsection
