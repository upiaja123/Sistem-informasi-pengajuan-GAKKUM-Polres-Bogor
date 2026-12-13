@extends('layouts.admin')
@section('title', 'Dashboard Admin - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-[28px] sm:text-[32px] font-bold text-[#0B1F3A]">Dashboard Unit Gakkum</h1>
            <p class="text-[14px] text-[#5B6470]">Ringkasan antrean verifikasi, penerbitan surat keterangan, dan peringatan duplikat.</p>
        </div>
        <x-button :href="route('admin.pengajuan.index')" variant="primary">Lihat Semua Pengajuan</x-button>
    </div>

    {{-- 4 Kartu Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Diajukan</p>
            <p class="text-[32px] font-bold text-[#1D4ED8]">{{ $countDiajukan }}</p>
            <a href="{{ route('admin.pengajuan.index', ['status' => 'diajukan']) }}" class="text-[13px] font-bold text-[#0B1F3A] hover:underline">Periksa antrean</a>
        </div>
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Dalam Verifikasi</p>
            <p class="text-[32px] font-bold text-[#0B1F3A]">{{ $countDalamVerifikasi }}</p>
            <a href="{{ route('admin.pengajuan.index', ['status' => 'dalam_verifikasi']) }}" class="text-[13px] font-bold text-[#0B1F3A] hover:underline">Lihat verifikasi</a>
        </div>
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Siap Terbit</p>
            <p class="text-[32px] font-bold text-[#B54708]">{{ $countSiapTerbit }}</p>
            <a href="{{ route('admin.pengajuan.index', ['status' => 'siap_terbit']) }}" class="text-[13px] font-bold text-[#0B1F3A] hover:underline">Terbitkan surat</a>
        </div>
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-1">
            <p class="text-[13px] font-bold uppercase text-[#5B6470]">Diterbitkan Hari Ini</p>
            <p class="text-[32px] font-bold text-[#137333]">{{ $countDiterbitkanHariIni }}</p>
            <a href="{{ route('admin.surat.index') }}" class="text-[13px] font-bold text-[#0B1F3A] hover:underline">Lihat surat terbit</a>
        </div>
    </div>

    {{-- Peringatan Duplikat Belum Ditinjau --}}
    @if(!empty($pendingDuplicates))
        <div class="bg-white border border-[#B54708] rounded-[8px] p-6 space-y-4">
            <div class="space-y-1">
                <h2 class="text-[20px] font-bold text-[#B54708]">Peringatan Duplikat yang Perlu Ditinjau</h2>
                <p class="text-[14px] text-[#5B6470]">Pengajuan aktif berikut memiliki kecocokan nomor polisi, nomor rangka/mesin, atau NIK dengan data lain.</p>
            </div>
            <div class="divide-y divide-[#E5E7EB]">
                @foreach($pendingDuplicates as $dup)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <p class="text-[14px] font-bold text-[#0B1F3A]">
                                {{ $dup['pengajuan']->nomor_pengajuan }} &middot; {{ $dup['pengajuan']->formatted_no_pol }} ({{ $dup['pengajuan']->nama_pemilik }})
                            </p>
                            <p class="text-[13px] text-[#B54708]">{{ $dup['warnings'][0]['message'] }}</p>
                        </div>
                        <x-button :href="route('admin.pengajuan.show', $dup['pengajuan'])" variant="secondary">Tinjau</x-button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Daftar Pengajuan Terbaru --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-[20px] font-bold text-[#0B1F3A]">Pengajuan Terbaru</h2>
            <x-button :href="route('admin.pengajuan.index')" variant="link">Buka Daftar Lengkap</x-button>
        </div>

        @if($pengajuanTerbaru->isEmpty())
            <div class="bg-white border border-[#E5E7EB] rounded-[8px]">
                <x-empty-state title="Belum Ada Pengajuan Masuk"
                               description="Pengajuan baru dari pemohon akan muncul di sini." />
            </div>
        @else
            <x-data-table>
                <x-slot name="head">
                    <th class="py-3 px-4">No. Pengajuan</th>
                    <th class="py-3 px-4">No. Polisi</th>
                    <th class="py-3 px-4">Pemilik (NIK Masked)</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Tindakan</th>
                </x-slot>

                @foreach($pengajuanTerbaru as $item)
                    <tr class="hover:bg-[#F5F7FA]">
                        <td class="py-3.5 px-4 font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</td>
                        <td class="py-3.5 px-4 font-mono font-bold">{{ $item->formatted_no_pol }}</td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-[#1A1A1A]">{{ $item->nama_pemilik }}</div>
                            <div class="text-[12px] font-mono text-[#5B6470]">NIK: {{ $item->masked_nik }}</div>
                        </td>
                        <td class="py-3.5 px-4"><x-status-badge :status="$item->status" /></td>
                        <td class="py-3.5 px-4 text-right">
                            <x-button :href="route('admin.pengajuan.show', $item)" variant="secondary">Periksa</x-button>
                        </td>
                    </tr>
                @endforeach

                <x-slot name="mobile">
                    @foreach($pengajuanTerbaru as $item)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[14px] font-bold text-[#0B1F3A]">{{ $item->nomor_pengajuan }}</span>
                                <x-status-badge :status="$item->status" />
                            </div>
                            <p class="text-[14px] font-bold text-[#1A1A1A]">{{ $item->formatted_no_pol }} &middot; {{ $item->nama_pemilik }}</p>
                            <p class="text-[12px] font-mono text-[#5B6470]">NIK: {{ $item->masked_nik }}</p>
                            <x-button :href="route('admin.pengajuan.show', $item)" variant="secondary" class="w-full">Periksa</x-button>
                        </div>
                    @endforeach
                </x-slot>
            </x-data-table>
        @endif
    </div>
</div>
@endsection
