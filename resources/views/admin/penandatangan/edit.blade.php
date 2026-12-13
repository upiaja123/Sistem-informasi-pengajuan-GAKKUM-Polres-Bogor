@extends('layouts.admin')
@section('title', 'Ubah Penandatangan - Admin Unit Gakkum')

@section('content')
<div class="space-y-6 max-w-2xl">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Penandatangan', 'url' => route('admin.penandatangan.index')],
        ['label' => 'Ubah Profil'],
    ]" />

    <div>
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Ubah Profil Penandatangan</h1>
        <p class="text-[14px] text-[#5B6470]">Perbarui data penandatangan. Unggah gambar tanda tangan baru hanya jika ingin mengganti gambar saat ini.</p>
    </div>

    @if ($errors->any())
        <x-banner variant="danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-banner>
    @endif

    <form method="POST"
          action="{{ route('admin.penandatangan.update', $signer) }}"
          enctype="multipart/form-data"
          class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-5">
        @csrf
        @method('PUT')

        <x-input name="nama" label="Nama Lengkap Penandatangan" :value="$signer->nama" required />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="pangkat" label="Pangkat" :value="$signer->pangkat" required />
            <x-input name="nrp" label="NRP" :value="$signer->nrp" required />
        </div>

        <x-input name="jabatan_blok"
                 label="Blok Jabatan Resmi"
                 type="textarea"
                 :value="$signer->jabatan_blok"
                 required />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="valid_from" type="date" label="Berlaku Mulai" :value="$signer->valid_from?->format('Y-m-d')" required />
            <x-input name="valid_to" type="date" label="Berlaku Sampai (Opsional)" :value="$signer->valid_to?->format('Y-m-d')" />
        </div>

        <div class="space-y-2">
            <p class="text-[13px] font-bold text-[#0B1F3A]">Gambar Tanda Tangan Saat Ini</p>
            <div class="inline-block p-3 bg-[#F5F7FA] border border-[#E5E7EB] rounded-[8px]">
                <img src="{{ route('admin.penandatangan.signature', $signer) }}"
                     alt="Tanda Tangan Saat Ini"
                     class="h-16 w-auto max-w-[200px] object-contain">
            </div>
        </div>

        <x-file-upload name="signature_image"
                       label="Ganti Gambar Tanda Tangan (Opsional, PNG/JPG maks. 2 MB)"
                       accept=".png,.jpg,.jpeg"
                       maxMb="2"
                       helper="Kosongkan jika tidak ingin mengubah gambar tanda tangan." />

        <div class="flex items-center gap-3 pt-2">
            <x-button type="submit" variant="primary" :loading="true">Simpan Perubahan</x-button>
            <x-button :href="route('admin.penandatangan.index')" variant="secondary">Batal</x-button>
        </div>
    </form>
</div>
@endsection
