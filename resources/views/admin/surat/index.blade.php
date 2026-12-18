@extends('layouts.admin')
@section('title', 'Daftar Surat Terbit - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Surat Terbit'],
    ]" />

    <div class="space-y-1">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Daftar Surat Keterangan Terbit</h1>
        <p class="text-[14px] text-[#5B6470]">Kelola, unduh, atau cabut surat keterangan resmi yang telah diterbitkan.</p>
    </div>

    <form method="GET" action="{{ route('admin.surat.index') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
        <x-select name="status" label="Filter Status" :value="$status" placeholder="Semua Status" :options="[
            'aktif' => 'Aktif',
            'dicabut' => 'Dicabut',
        ]" />
        <x-input name="from" label="Dari Tanggal Terbit" type="date" :value="$from" />
        <x-input name="to" label="Sampai Tanggal Terbit" type="date" :value="$to" />
        <div class="flex gap-2">
            <x-button type="submit" variant="primary" class="flex-1">Filter</x-button>
            <x-button :href="route('admin.surat.index')" variant="secondary">Reset</x-button>
        </div>
    </form>

    @if($surats->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Belum Ada Surat Terbit"
                           description="Tidak ada surat yang sesuai dengan filter status atau rentang tanggal." />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">Nomor Surat</th>
                <th class="py-3 px-4">No. Polisi</th>
                <th class="py-3 px-4">Pemilik</th>
                <th class="py-3 px-4">Tanggal Terbit</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($surats as $surat)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">{{ $surat->nomor_surat }}</td>
                    <td class="py-3.5 px-4 font-mono font-bold">{{ $surat->pengajuan->formatted_no_pol }}</td>
                    <td class="py-3.5 px-4">{{ $surat->pengajuan->nama_pemilik }}</td>
                    <td class="py-3.5 px-4 text-[#5B6470]">{{ $surat->tanggal_terbit->translatedFormat('d F Y') }}</td>
                    <td class="py-3.5 px-4"><x-status-badge :status="$surat->status" /></td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <x-button :href="route('surat.download', $surat)" variant="secondary" size="icon" title="Unduh PDF" aria-label="Unduh PDF">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </x-button>
                            @if(!$surat->isRevoked())
                                <x-confirm-modal :id="'revoke-' . $surat->id"
                                                 title="Cabut Surat {{ $surat->nomor_surat }}"
                                                 message="Surat yang dicabut akan langsung berstatus DICABUT pada halaman verifikasi QR."
                                                 :action="route('admin.surat.revoke', $surat)"
                                                 confirmLabel="Cabut Surat"
                                                 confirmVariant="danger"
                                                 :reasonRequired="true"
                                                 reasonName="revoke_reason"
                                                 reasonLabel="Alasan Pencabutan (Wajib)">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="danger" size="icon" title="Cabut Surat" aria-label="Cabut Surat">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                        </x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endif
                            <x-confirm-modal :id="'delete-' . $surat->id"
                                             title="Hapus Surat {{ $surat->nomor_surat }}"
                                             message="Surat, berkas PDF, dan data verifikasinya akan dihapus permanen. Pengajuan terkait akan dikembalikan ke status Siap Terbit sehingga dapat diterbitkan ulang."
                                             :action="route('admin.surat.destroy', $surat)"
                                             method="DELETE"
                                             confirmLabel="Hapus Surat"
                                             confirmVariant="danger">
                                <x-slot name="trigger">
                                    <x-button type="button" variant="danger" size="icon" title="Hapus Surat" aria-label="Hapus Surat">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </x-button>
                                </x-slot>
                            </x-confirm-modal>
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($surats as $surat)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $surat->nomor_surat }}</span>
                            <x-status-badge :status="$surat->status" />
                        </div>
                        <p class="text-[14px] text-[#5B6470]">{{ $surat->pengajuan->formatted_no_pol }} &middot; {{ $surat->pengajuan->nama_pemilik }}</p>
                        <div class="flex gap-2">
                            <x-button :href="route('surat.download', $surat)" variant="secondary" class="flex-1">Unduh PDF</x-button>
                            @if(!$surat->isRevoked())
                                <x-confirm-modal :id="'revoke-m-' . $surat->id"
                                                 title="Cabut Surat {{ $surat->nomor_surat }}"
                                                 message="Surat yang dicabut akan langsung berstatus DICABUT pada halaman verifikasi QR."
                                                 :action="route('admin.surat.revoke', $surat)"
                                                 confirmLabel="Cabut Surat"
                                                 confirmVariant="danger"
                                                 :reasonRequired="true"
                                                 reasonName="revoke_reason"
                                                 reasonLabel="Alasan Pencabutan (Wajib)">
                                    <x-slot name="trigger">
                                        <x-button type="button" variant="danger">Cabut</x-button>
                                    </x-slot>
                                </x-confirm-modal>
                            @endif
                        </div>
                        <x-confirm-modal :id="'delete-m-' . $surat->id"
                                         title="Hapus Surat {{ $surat->nomor_surat }}"
                                         message="Surat, berkas PDF, dan data verifikasinya akan dihapus permanen. Pengajuan terkait akan dikembalikan ke status Siap Terbit sehingga dapat diterbitkan ulang."
                                         :action="route('admin.surat.destroy', $surat)"
                                         method="DELETE"
                                         confirmLabel="Hapus Surat"
                                         confirmVariant="danger">
                            <x-slot name="trigger">
                                <x-button type="button" variant="danger" class="flex-1">Hapus</x-button>
                            </x-slot>
                        </x-confirm-modal>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$surats" />
    @endif
</div>
@endsection
