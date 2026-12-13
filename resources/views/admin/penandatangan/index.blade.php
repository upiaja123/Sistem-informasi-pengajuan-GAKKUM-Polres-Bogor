@extends('layouts.admin')
@section('title', 'Profil Penandatangan - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Penandatangan'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Profil Penandatangan Surat</h1>
            <p class="text-[14px] text-[#5B6470] max-w-[70ch]">Hanya satu profil penandatangan yang aktif pada satu waktu. Mengaktifkan profil baru akan menonaktifkan profil lama dan tetap menyimpannya sebagai arsip.</p>
        </div>
        <x-button :href="route('admin.penandatangan.create')" variant="primary" size="sm">Tambah Penandatangan</x-button>
    </div>

    @if ($errors->any())
        <x-banner variant="danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-banner>
    @endif

    @if($signers->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Belum Ada Profil Penandatangan"
                           description="Tambahkan profil penandatangan resmi beserta gambar tanda tangan untuk menerbitkan surat."
                           actionLabel="Tambah Penandatangan"
                           :actionUrl="route('admin.penandatangan.create')" />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">Nama / Pangkat / NRP</th>
                <th class="py-3 px-4">Blok Jabatan</th>
                <th class="py-3 px-4">Masa Berlaku</th>
                <th class="py-3 px-4">SHA-256</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($signers as $signer)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-[#0B1F3A]">{{ $signer->nama }}</div>
                        <div class="text-[13px] text-[#5B6470]">{{ $signer->pangkat }} NRP {{ $signer->nrp }}</div>
                    </td>
                    <td class="py-3.5 px-4 text-[13px] text-[#5B6470] whitespace-pre-line">{{ $signer->jabatan_blok }}</td>
                    <td class="py-3.5 px-4 text-[13px] text-[#5B6470]">
                        {{ $signer->valid_from->translatedFormat('d M Y') }} &ndash; {{ $signer->valid_to ? $signer->valid_to->translatedFormat('d M Y') : 'Sekarang' }}
                    </td>
                    <td class="py-3.5 px-4 font-mono text-[12px] text-[#5B6470]">{{ substr($signer->signature_image_sha256, 0, 12) }}...</td>
                    <td class="py-3.5 px-4">
                        @if($signer->is_active)
                            <x-status-badge status="aktif" />
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] border border-[#E5E7EB] bg-[#F5F7FA] text-[13px] font-bold text-[#5B6470]">Nonaktif</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <x-button :href="route('admin.penandatangan.signature', $signer)" target="_blank" variant="secondary" size="icon" title="Lihat Gambar Tanda Tangan" aria-label="Lihat Gambar Tanda Tangan">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </x-button>

                            <x-button :href="route('admin.penandatangan.show', $signer)" variant="secondary" size="icon" title="Detail Penandatangan" aria-label="Detail Penandatangan">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </x-button>

                            @can('update', $signer)
                                <x-button :href="route('admin.penandatangan.edit', $signer)" variant="secondary" size="icon" title="Ubah Penandatangan" aria-label="Ubah Penandatangan">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </x-button>
                            @endcan

                            @if(! $signer->is_active)
                                @can('activate', $signer)
                                    <x-confirm-modal :id="'act-signer-' . $signer->id"
                                                     :action="route('admin.penandatangan.activate', $signer)"
                                                     title="Aktifkan Penandatangan"
                                                     message="Aktifkan {{ $signer->nama }} sebagai penandatangan aktif?"
                                                     confirmLabel="Aktifkan"
                                                     confirmVariant="primary">
                                        <x-slot name="trigger">
                                            <x-button type="button" variant="primary" size="icon" title="Aktifkan Penandatangan" aria-label="Aktifkan Penandatangan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </x-button>
                                        </x-slot>
                                    </x-confirm-modal>
                                @endcan

                                @can('delete', $signer)
                                    <x-confirm-modal :id="'del-signer-' . $signer->id"
                                                     :action="route('admin.penandatangan.destroy', $signer)"
                                                     method="DELETE"
                                                     title="Hapus Penandatangan"
                                                     message="Profil {{ $signer->nama }} akan dihapus permanen. Lanjutkan?"
                                                     confirmLabel="Hapus"
                                                     confirmVariant="danger">
                                        <x-slot name="trigger">
                                            <x-button type="button" variant="danger" size="icon" title="Hapus Penandatangan" aria-label="Hapus Penandatangan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </x-button>
                                        </x-slot>
                                    </x-confirm-modal>
                                @endcan
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($signers as $signer)
                    <div class="p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $signer->nama }}</span>
                            @if($signer->is_active)
                                <x-status-badge status="aktif" />
                            @else
                                <span class="text-[12px] font-bold text-[#5B6470]">Nonaktif</span>
                            @endif
                        </div>
                        <p class="text-[13px] text-[#5B6470]">{{ $signer->pangkat }} NRP {{ $signer->nrp }}</p>
                        <div class="flex items-center gap-2 pt-1">
                            <x-button :href="route('admin.penandatangan.signature', $signer)" target="_blank" variant="secondary" size="icon" title="Lihat Tanda Tangan" aria-label="Lihat Tanda Tangan">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </x-button>
                            <x-button :href="route('admin.penandatangan.show', $signer)" variant="secondary" size="icon" title="Detail" aria-label="Detail">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </x-button>
                            <x-button :href="route('admin.penandatangan.edit', $signer)" variant="secondary" size="icon" title="Ubah" aria-label="Ubah">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </x-button>
                            @if(! $signer->is_active)
                                <form method="POST" action="{{ route('admin.penandatangan.activate', $signer) }}">@csrf
                                    <x-button type="submit" variant="primary" size="icon" title="Aktifkan" aria-label="Aktifkan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </x-button>
                                </form>
                                <form method="POST" action="{{ route('admin.penandatangan.destroy', $signer) }}">@csrf @method('DELETE')
                                    <x-button type="submit" variant="danger" size="icon" title="Hapus" aria-label="Hapus">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </x-button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>
    @endif
</div>
@endsection
