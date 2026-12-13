@extends('layouts.pemohon')
@section('title', 'Daftar Pengajuan - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Pengajuan'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Daftar Pengajuan Saya</h1>
            <p class="text-[14px] text-[#5B6470]">Pantau status verifikasi, catatan perbaikan, dan penerbitan surat keterangan Anda.</p>
        </div>
        <x-button :href="route('user.pengajuan.create')" variant="primary">
            Ajukan Permohonan Baru
        </x-button>
    </div>

    @if($pengajuans->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Belum Ada Pengajuan"
                           description="Silakan ajukan permohonan baru dengan melampirkan surat keterangan tidak terdaftar tilang, BPKB, KTP, dan KK."
                           actionLabel="Ajukan Permohonan Baru"
                           :actionUrl="route('user.pengajuan.create')" />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">No. Pengajuan</th>
                <th class="py-3 px-4">No. Polisi</th>
                <th class="py-3 px-4">Kendaraan</th>
                <th class="py-3 px-4">Pemilik (NIK)</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($pengajuans as $item)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</td>
                    <td class="py-3.5 px-4 font-mono font-bold text-[#1A1A1A]">{{ $item->formatted_no_pol }}</td>
                    <td class="py-3.5 px-4 text-[#5B6470]">{{ $item->jenis }} / {{ $item->merk }} {{ $item->tipe }} ({{ $item->tahun }})</td>
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-[#1A1A1A]">{{ $item->nama_pemilik }}</div>
                        <div class="text-[12px] font-mono text-[#5B6470]">NIK: {{ $item->masked_nik }}</div>
                    </td>
                    <td class="py-3.5 px-4"><x-status-badge :status="$item->status" /></td>
                    <td class="py-3.5 px-4 text-right space-x-2">
                        <x-button :href="route('user.pengajuan.show', $item)" variant="secondary">Detail</x-button>
                        @if($item->isEditableByPemohon())
                            <x-button :href="route('user.pengajuan.edit', $item)" variant="primary">Ubah</x-button>
                        @endif
                    </td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($pengajuans as $item)
                    <div class="p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</span>
                            <x-status-badge :status="$item->status" />
                        </div>
                        <div class="text-[14px] space-y-0.5">
                            <p class="font-bold text-[#1A1A1A]">{{ $item->formatted_no_pol }} &middot; {{ $item->jenis }} / {{ $item->merk }} {{ $item->tipe }}</p>
                            <p class="text-[#5B6470]">{{ $item->nama_pemilik }} (NIK: {{ $item->masked_nik }})</p>
                        </div>
                        <div class="flex gap-2">
                            <x-button :href="route('user.pengajuan.show', $item)" variant="secondary" class="flex-1">Detail</x-button>
                            @if($item->isEditableByPemohon())
                                <x-button :href="route('user.pengajuan.edit', $item)" variant="primary" class="flex-1">Ubah</x-button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$pengajuans" />
    @endif
</div>
@endsection
