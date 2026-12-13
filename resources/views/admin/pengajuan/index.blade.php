@extends('layouts.admin')
@section('title', 'Daftar Pengajuan - Admin Unit Gakkum')

@section('content')
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Pengajuan'],
    ]" />

    <div class="space-y-1">
        <h1 class="text-[28px] font-bold text-[#0B1F3A]">Daftar Pengajuan Surat Keterangan</h1>
        <p class="text-[14px] text-[#5B6470]">Filter status, cari nomor polisi atau nama pemilik, dan urutkan pengajuan.</p>
    </div>

    {{-- Filter, Pencarian, & Pengurutan --}}
    <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="bg-white border border-[#E5E7EB] rounded-[8px] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
        <x-input name="q" label="Cari No. Polisi / Nama / No. Reg" :value="$search" placeholder="F2280FKO atau nama..." />

        <x-select name="status" label="Filter Status" :value="$status" placeholder="Semua Status" :options="[
            'diajukan' => 'Diajukan',
            'perbaikan_berkas' => 'Perbaikan Berkas',
            'dalam_verifikasi' => 'Dalam Verifikasi',
            'siap_terbit' => 'Siap Terbit',
            'diterbitkan' => 'Diterbitkan',
            'ditolak' => 'Ditolak',
            'dicabut' => 'Dicabut',
        ]" />

        <x-select name="sort" label="Urutkan" :value="$sort" :placeholder="null" :options="[
            'latest' => 'Terbaru',
            'oldest' => 'Terlama',
            'no_pol' => 'Nomor Polisi (A-Z)',
        ]" />

        <div class="flex gap-2">
            <x-button type="submit" variant="primary" class="flex-1">Terapkan</x-button>
            <x-button :href="route('admin.pengajuan.index')" variant="secondary">Reset</x-button>
        </div>
    </form>

    @if($pengajuans->isEmpty())
        <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
            <x-empty-state title="Pengajuan Tidak Ditemukan"
                           description="Tidak ada pengajuan yang sesuai dengan filter atau kata kunci pencarian Anda."
                           actionLabel="Reset Filter"
                           :actionUrl="route('admin.pengajuan.index')" />
        </div>
    @else
        <x-data-table>
            <x-slot name="head">
                <th class="py-3 px-4">No. Pengajuan</th>
                <th class="py-3 px-4">Pemilik (NIK Masked)</th>
                <th class="py-3 px-4">No. Polisi</th>
                <th class="py-3 px-4">Kendaraan</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Tindakan</th>
            </x-slot>

            @foreach($pengajuans as $item)
                <tr class="hover:bg-[#F5F7FA]">
                    <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</td>
                    <td class="py-3.5 px-4">
                        <div class="font-bold text-[#1A1A1A]">{{ $item->nama_pemilik }}</div>
                        <div class="text-[12px] font-mono text-[#5B6470]">NIK: {{ $item->masked_nik }}</div>
                    </td>
                    <td class="py-3.5 px-4 font-mono font-bold">{{ $item->formatted_no_pol }}</td>
                    <td class="py-3.5 px-4 text-[#5B6470]">{{ $item->jenis }} / {{ $item->merk }} {{ $item->tipe }} ({{ $item->tahun }})</td>
                    <td class="py-3.5 px-4"><x-status-badge :status="$item->status" /></td>
                    <td class="py-3.5 px-4 text-right">
                        <x-button :href="route('admin.pengajuan.show', $item)" variant="primary" size="icon" title="Periksa Pengajuan" aria-label="Periksa Pengajuan">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </x-button>
                    </td>
                </tr>
            @endforeach

            <x-slot name="mobile">
                @foreach($pengajuans as $item)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</span>
                            <x-status-badge :status="$item->status" />
                        </div>
                        <p class="text-[14px] font-bold text-[#1A1A1A]">{{ $item->formatted_no_pol }} &middot; {{ $item->nama_pemilik }}</p>
                        <p class="text-[12px] font-mono text-[#5B6470]">NIK: {{ $item->masked_nik }} &middot; {{ $item->jenis }} / {{ $item->merk }} {{ $item->tipe }}</p>
                        <x-button :href="route('admin.pengajuan.show', $item)" variant="primary" class="w-full">Periksa</x-button>
                    </div>
                @endforeach
            </x-slot>
        </x-data-table>

        <x-pagination :paginator="$pengajuans" />
    @endif
</div>
@endsection
