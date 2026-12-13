@extends('layouts.pemohon')
@section('title', 'Dashboard Pemohon - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="space-y-8">
    <div class="bg-[#0B1F3A] text-white rounded-[8px] border border-[#C9A227]/40 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
            <p class="text-[12px] font-bold uppercase tracking-wider text-[#C9A227]">Portal Layanan Pemohon</p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-tight">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="text-[15px] text-white/85 max-w-[70ch]">
                Kelola pengajuan Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas sebagai syarat pengurusan STNK pengganti di SAMSAT.
            </p>
        </div>
        <div class="shrink-0">
            <x-button :href="route('user.pengajuan.create')" variant="gold">
                Ajukan Permohonan Baru
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Total Pengajuan</p>
            <p class="text-[32px] font-bold text-[#0B1F3A]">{{ $stnkCount }}</p>
        </div>
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Pengajuan Aktif</p>
            <p class="text-[32px] font-bold text-[#1D4ED8]">{{ $activeCount }}</p>
        </div>
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Surat Terbit</p>
            <p class="text-[32px] font-bold text-[#137333]">{{ $issuedCount }}</p>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-[20px] font-bold text-[#0B1F3A]">Pengajuan Terbaru</h2>
            <x-button :href="route('user.pengajuan.index')" variant="link">Lihat Semua</x-button>
        </div>

        @if($stnkTerbaru->isEmpty())
            <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
                <x-empty-state title="Belum Ada Pengajuan"
                               description="Anda belum pernah mengajukan permohonan surat keterangan. Siapkan 4 dokumen wajib untuk memulai."
                               actionLabel="Ajukan Permohonan Baru"
                               :actionUrl="route('user.pengajuan.create')" />
            </div>
        @else
            <x-data-table>
                <x-slot name="head">
                    <th class="py-3 px-4">No. Pengajuan</th>
                    <th class="py-3 px-4">No. Polisi</th>
                    <th class="py-3 px-4">Kendaraan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Tindakan</th>
                </x-slot>

                @foreach($stnkTerbaru as $item)
                    <tr class="hover:bg-[#F5F7FA]">
                        <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</td>
                        <td class="py-3.5 px-4 font-mono font-bold text-[#1A1A1A]">{{ $item->formatted_no_pol }}</td>
                        <td class="py-3.5 px-4 text-[#5B6470]">{{ $item->jenis }} / {{ $item->merk }} {{ $item->tipe }}</td>
                        <td class="py-3.5 px-4"><x-status-badge :status="$item->status" /></td>
                        <td class="py-3.5 px-4 text-right">
                            <x-button :href="route('user.pengajuan.show', $item)" variant="secondary">Detail</x-button>
                        </td>
                    </tr>
                @endforeach

                <x-slot name="mobile">
                    @foreach($stnkTerbaru as $item)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</span>
                                <x-status-badge :status="$item->status" />
                            </div>
                            <p class="text-[14px] font-bold text-[#1A1A1A]">{{ $item->formatted_no_pol }} &middot; {{ $item->jenis }} / {{ $item->merk }} {{ $item->tipe }}</p>
                            <x-button :href="route('user.pengajuan.show', $item)" variant="secondary" class="w-full">Lihat Detail</x-button>
                        </div>
                    @endforeach
                </x-slot>
            </x-data-table>
        @endif
    </div>
</div>
@endsection
