@extends('layouts.pemohon')
@section('title', 'Daftar Surat Terbit - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Surat Terbit'],
    ]" />

    <div class="space-y-1">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Daftar Surat Terbit</h1>
        <p class="text-[14px] text-[#5B6470]">Unduh Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas yang telah diterbitkan.</p>
    </div>

    @if($surats->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Belum Ada Surat Terbit"
                           description="Surat keterangan akan muncul di sini setelah pengajuan Anda selesai diverifikasi dan diterbitkan oleh Unit Gakkum."
                           actionLabel="Lihat Pengajuan Saya"
                           :actionUrl="route('user.pengajuan.index')" />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">Nomor Surat</th>
                <th class="py-3 px-4">No. Polisi</th>
                <th class="py-3 px-4">Tanggal Terbit</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($surats as $surat)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">{{ $surat->nomor_surat }}</td>
                    <td class="py-3.5 px-4 font-mono font-bold">{{ $surat->pengajuan->formatted_no_pol }}</td>
                    <td class="py-3.5 px-4 text-[#5B6470]">{{ $surat->tanggal_terbit->translatedFormat('d F Y') }}</td>
                    <td class="py-3.5 px-4"><x-status-badge :status="$surat->status" /></td>
                    <td class="py-3.5 px-4 text-right">
                        @if(!$surat->isRevoked())
                            <x-button :href="route('surat.download', $surat)" variant="primary">Unduh PDF</x-button>
                        @else
                            <span class="text-[13px] font-bold text-[#B42318]">Dicabut</span>
                        @endif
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
                        <p class="text-[14px] text-[#5B6470]">
                            {{ $surat->pengajuan->formatted_no_pol }} &middot; Terbit {{ $surat->tanggal_terbit->translatedFormat('d F Y') }}
                        </p>
                        @if(!$surat->isRevoked())
                            <x-button :href="route('surat.download', $surat)" variant="primary" class="w-full">Unduh PDF</x-button>
                        @endif
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$surats" />
    @endif
</div>
@endsection
