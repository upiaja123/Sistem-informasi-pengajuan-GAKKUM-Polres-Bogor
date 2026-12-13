@extends('layouts.admin')
@section('title', 'Detail Penandatangan - Admin Unit Gakkum')

@section('content')
<div class="space-y-6 max-w-3xl">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Penandatangan', 'url' => route('admin.penandatangan.index')],
        ['label' => $signer->nama],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Detail Profil Penandatangan</h1>
            <p class="text-[14px] text-[#5B6470]">{{ $signer->pangkat }} NRP {{ $signer->nrp }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('update', $signer)
                <x-button :href="route('admin.penandatangan.edit', $signer)" variant="secondary" size="sm">Ubah Profil</x-button>
            @endcan
            @if(! $signer->is_active)
                @can('activate', $signer)
                    <x-confirm-modal :id="'act-signer-show-' . $signer->id"
                                     :action="route('admin.penandatangan.activate', $signer)"
                                     title="Aktifkan Penandatangan"
                                     message="Aktifkan {{ $signer->nama }} sebagai penandatangan aktif? Profil yang saat ini aktif akan dinonaktifkan."
                                     confirmLabel="Aktifkan"
                                     confirmVariant="primary">
                        <x-slot name="trigger">
                            <x-button type="button" variant="primary" size="sm">Aktifkan</x-button>
                        </x-slot>
                    </x-confirm-modal>
                @endcan
                @can('delete', $signer)
                    <x-confirm-modal :id="'del-signer-show-' . $signer->id"
                                     :action="route('admin.penandatangan.destroy', $signer)"
                                     method="DELETE"
                                     title="Hapus Penandatangan"
                                     message="Profil {{ $signer->nama }} dan gambar tanda tangannya akan dihapus permanen. Lanjutkan?"
                                     confirmLabel="Hapus"
                                     confirmVariant="danger">
                        <x-slot name="trigger">
                            <x-button type="button" variant="danger" size="sm">Hapus</x-button>
                        </x-slot>
                    </x-confirm-modal>
                @endcan
            @endif
        </div>
    </div>

    <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14px]">
            <div>
                <dt class="text-[#5B6470] text-[13px]">Nama Lengkap</dt>
                <dd class="font-bold text-[#0B1F3A]">{{ $signer->nama }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Status</dt>
                <dd class="mt-1">
                    @if($signer->is_active)
                        <x-status-badge status="aktif" />
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#E5E7EB] bg-[#F5F7FA] text-[13px] font-bold text-[#5B6470]">Nonaktif</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Pangkat</dt>
                <dd class="font-bold text-[#1A1A1A]">{{ $signer->pangkat }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">NRP</dt>
                <dd class="font-mono text-[#1A1A1A]">{{ $signer->nrp }}</dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">Masa Berlaku</dt>
                <dd class="text-[#1A1A1A]">
                    {{ $signer->valid_from->translatedFormat('d M Y') }} &ndash; {{ $signer->valid_to ? $signer->valid_to->translatedFormat('d M Y') : 'Sekarang' }}
                </dd>
            </div>
            <div>
                <dt class="text-[#5B6470] text-[13px]">SHA-256 Gambar Tanda Tangan</dt>
                <dd class="font-mono text-[12px] text-[#5B6470] break-all">{{ $signer->signature_image_sha256 }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-[#5B6470] text-[13px]">Blok Jabatan</dt>
                <dd class="whitespace-pre-line font-medium text-[#1A1A1A] mt-1">{{ $signer->jabatan_blok }}</dd>
            </div>
        </dl>

        <div class="pt-4 border-t border-[#E5E7EB] space-y-2">
            <h2 class="text-[14px] font-bold text-[#0B1F3A]">Pratinjau Gambar Tanda Tangan (Disk Privat)</h2>
            <div class="inline-block p-4 bg-[#F5F7FA] border border-[#E5E7EB] rounded-[8px]">
                <img src="{{ route('admin.penandatangan.signature', $signer) }}"
                     alt="Tanda Tangan {{ $signer->nama }}"
                     class="h-20 w-auto max-w-[240px] object-contain">
            </div>
        </div>
    </div>

    <div>
        <x-button :href="route('admin.penandatangan.index')" variant="secondary" size="sm">Kembali ke Daftar Penandatangan</x-button>
    </div>
</div>
@endsection
