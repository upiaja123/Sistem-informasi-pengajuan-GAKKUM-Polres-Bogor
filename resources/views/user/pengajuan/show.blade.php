@extends('layouts.pemohon')
@section('title', 'Detail Pengajuan ' . $pengajuan->nomor_pengajuan)

@section('content')
@if(session('success'))
<script>
try {
    localStorage.removeItem('pengajuan_wizard_draft_{{ auth()->id() }}');
    localStorage.removeItem('pengajuan_edit_draft_{{ $pengajuan->id }}');
} catch (e) {}
</script>
@endif
<div class="space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Pengajuan', 'url' => route('user.pengajuan.index')],
        ['label' => $pengajuan->nomor_pengajuan],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-[28px] font-bold text-[#0B1F3A]">{{ $pengajuan->nomor_pengajuan }}</h1>
                <x-status-badge :status="$pengajuan->status" />
            </div>
            <p class="text-[14px] text-[#5B6470]">Diajukan pada {{ $pengajuan->created_at->translatedFormat('d F Y H:i') }} WIB</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if($pengajuan->isEditableByPemohon())
                <x-button :href="route('user.pengajuan.edit', $pengajuan)" variant="primary">Ubah Data Pengajuan</x-button>
            @endif
            <x-button :href="route('user.pengajuan.index')" variant="secondary">Kembali</x-button>
        </div>
    </div>

    @if($pengajuan->status === \App\Models\Pengajuan::STATUS_PERBAIKAN_BERKAS && $pengajuan->catatan_perbaikan)
        <x-banner variant="warning" title="Permintaan Perbaikan Berkas dari Petugas">
            <p>{{ $pengajuan->catatan_perbaikan }}</p>
            <p class="mt-1 text-[13px] font-bold">Silakan unggah ulang dokumen yang diminta pada bagian di bawah atau ubah data pengajuan.</p>
        </x-banner>
    @endif

    @if($pengajuan->surat)
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <h2 class="text-[20px] font-bold text-[#0B1F3A]">Surat Keterangan Resmi</h2>
                    <x-status-badge :status="$pengajuan->surat->status" />
                </div>
                <p class="text-[14px] text-[#1A1A1A]">Nomor Surat: <strong>{{ $pengajuan->surat->nomor_surat }}</strong></p>
                <p class="text-[13px] text-[#5B6470]">Tanggal Terbit: {{ $pengajuan->surat->tanggal_terbit->translatedFormat('d F Y') }}</p>
            </div>
            @if($pengajuan->status === \App\Models\Pengajuan::STATUS_DITERBITKAN)
                <x-button :href="route('surat.download', $pengajuan->surat)" variant="primary">Unduh Surat PDF</x-button>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3 text-[14px]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Identitas Pemilik</h2>
            <p><span class="text-[#5B6470]">Nama Pemilik:</span> <strong>{{ $pengajuan->nama_pemilik }}</strong></p>
            <p><span class="text-[#5B6470]">NIK:</span> <strong class="font-mono">{{ $pengajuan->masked_nik }}</strong></p>
            <p><span class="text-[#5B6470]">No. HP:</span> <strong>{{ $pengajuan->no_hp }}</strong></p>
            <p><span class="text-[#5B6470]">Email:</span> <strong>{{ $pengajuan->email }}</strong></p>
            <p><span class="text-[#5B6470]">Alamat:</span> <strong>{{ $pengajuan->alamat }}</strong></p>
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3 text-[14px]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Identitas Kendaraan</h2>
            <p><span class="text-[#5B6470]">No. Polisi:</span> <strong class="font-mono">{{ $pengajuan->formatted_no_pol }}</strong></p>
            <p><span class="text-[#5B6470]">Jenis / Merk / Tipe:</span> <strong>{{ $pengajuan->jenis }} / {{ $pengajuan->merk }} {{ $pengajuan->tipe }}</strong></p>
            <p><span class="text-[#5B6470]">Tahun / Warna:</span> <strong>{{ $pengajuan->tahun }} / {{ $pengajuan->warna }}</strong></p>
            <p><span class="text-[#5B6470]">No. Rangka:</span> <strong class="font-mono">{{ $pengajuan->nomor_rangka }}</strong></p>
            <p><span class="text-[#5B6470]">No. Mesin:</span> <strong class="font-mono">{{ $pengajuan->nomor_mesin }}</strong></p>
            <p><span class="text-[#5B6470]">No. BPKB:</span> <strong class="font-mono">{{ $pengajuan->nomor_bpkb ?: '-' }}</strong></p>
        </div>
    </div>

    {{-- Dokumen & Unggah Ulang Per Dokumen --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Dokumen Persyaratan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($pengajuan->berkas as $berkas)
                <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[14px] font-bold text-[#1A1A1A]">{{ $berkas->label() }}</p>
                            <p class="text-[12px] text-[#5B6470]">
                                {{ number_format($berkas->size / 1024, 1) }} KB &middot; Diunggah {{ $berkas->uploaded_at->diffForHumans() }}
                            </p>
                        </div>
                        @if($berkas->deleted_at === null)
                            <x-button :href="route('berkas.download', $berkas)" variant="secondary">Unduh</x-button>
                        @else
                            <span class="text-[12px] text-[#5B6470]">Dihapus (Retensi)</span>
                        @endif
                    </div>

                    @if($pengajuan->isEditableByPemohon())
                        <form method="POST" action="{{ route('user.pengajuan.upload-berkas', $pengajuan) }}" enctype="multipart/form-data" class="pt-2 border-t border-[#E5E7EB] space-y-2">
                            @csrf
                            <input type="hidden" name="jenis" value="{{ $berkas->jenis }}">
                            <label class="block text-[12px] font-bold text-[#0B1F3A]">Unggah Ulang Berkas Ini</label>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="file" name="berkas" accept=".pdf,.jpg,.jpeg,.png" required class="flex-1 text-[13px] text-[#5B6470]">
                                <x-button type="submit" variant="primary" :loading="true">Ganti</x-button>
                            </div>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Timeline Status --}}
    @php
        $timelineItems = [
            [
                'title' => 'Pengajuan Dibuat',
                'status' => 'diajukan',
                'time' => $pengajuan->created_at->translatedFormat('d F Y H:i') . ' WIB',
                'active' => $pengajuan->status === 'diajukan',
            ],
        ];
        if ($pengajuan->status === 'perbaikan_berkas') {
            $timelineItems[] = [
                'title' => 'Diminta Perbaikan Berkas',
                'status' => 'perbaikan_berkas',
                'note' => $pengajuan->catatan_perbaikan,
                'active' => true,
            ];
        }
        if (in_array($pengajuan->status, ['dalam_verifikasi', 'ditolak', 'siap_terbit', 'diterbitkan', 'dicabut'], true)) {
            $timelineItems[] = [
                'title' => 'Verifikasi & Pemeriksaan Register',
                'status' => 'dalam_verifikasi',
                'active' => $pengajuan->status === 'dalam_verifikasi',
            ];
        }
        if ($pengajuan->status === 'ditolak') {
            $timelineItems[] = [
                'title' => 'Pengajuan Ditolak',
                'status' => 'ditolak',
                'active' => true,
            ];
        }
        if (in_array($pengajuan->status, ['siap_terbit', 'diterbitkan', 'dicabut'], true)) {
            $timelineItems[] = [
                'title' => 'Siap Diterbitkan',
                'status' => 'siap_terbit',
                'active' => $pengajuan->status === 'siap_terbit',
            ];
        }
        if (in_array($pengajuan->status, ['diterbitkan', 'dicabut'], true) && $pengajuan->surat) {
            $timelineItems[] = [
                'title' => 'Surat Diterbitkan (' . $pengajuan->surat->nomor_surat . ')',
                'status' => 'diterbitkan',
                'time' => $pengajuan->surat->tanggal_terbit->translatedFormat('d F Y H:i') . ' WIB',
                'active' => $pengajuan->status === 'diterbitkan',
            ];
        }
        if ($pengajuan->status === 'dicabut' && $pengajuan->surat) {
            $timelineItems[] = [
                'title' => 'Surat Dicabut',
                'status' => 'dicabut',
                'time' => $pengajuan->surat->revoked_at?->translatedFormat('d F Y H:i') . ' WIB',
                'active' => true,
            ];
        }
    @endphp

    <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Riwayat Status Pengajuan</h2>
        <x-timeline :items="$timelineItems" />
    </div>
</div>
@endsection
