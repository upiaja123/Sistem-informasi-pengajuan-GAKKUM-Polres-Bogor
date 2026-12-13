@extends('layouts.public')
@section('title', 'Style Guide Komponen - Lingkungan Lokal')

@section('content')
<div class="space-y-10">
    <div class="space-y-1">
        <p class="text-[13px] font-bold uppercase tracking-wider text-[#B54708]">Khusus Lingkungan Lokal</p>
        <h1 class="text-[32px] font-bold text-[#0B1F3A]">Style Guide Antarmuka Unit Gakkum</h1>
        <p class="text-[16px] text-[#5B6470] max-w-[70ch]">Dokumentasi visual token warna, tipografi Arial Black, dan seluruh komponen Blade yang dapat dipakai ulang.</p>
    </div>

    {{-- Logo & Warna --}}
    <section class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[24px] font-bold text-[#0B1F3A]">Logo dan Palet Warna</h2>
        <div class="flex flex-wrap items-center gap-6">
            <x-logo size="sm" />
            <x-logo size="md" />
            <x-logo size="lg" />
            <x-logo size="xl" />
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-[13px]">
            <div class="p-3 rounded-[8px] bg-[#0B1F3A] text-white font-bold">Primer Navy #0B1F3A</div>
            <div class="p-3 rounded-[8px] bg-[#C9A227] text-[#0B1F3A] font-bold">Aksen Emas #C9A227</div>
            <div class="p-3 rounded-[8px] bg-[#F5F7FA] text-[#1A1A1A] border border-[#E5E7EB] font-bold">Latar #F5F7FA</div>
            <div class="p-3 rounded-[8px] bg-[#137333] text-white font-bold">Sukses #137333</div>
        </div>
    </section>

    {{-- Tombol --}}
    <section class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[24px] font-bold text-[#0B1F3A]">Tombol (Tinggi Minimal 44px)</h2>
        <div class="flex flex-wrap gap-3">
            <x-button variant="primary">Tombol Primer</x-button>
            <x-button variant="secondary">Tombol Sekunder</x-button>
            <x-button variant="gold">Tombol Emas</x-button>
            <x-button variant="danger">Tombol Bahaya</x-button>
            <x-button variant="link" href="#">Tombol Tautan</x-button>
        </div>
    </section>

    {{-- Badge Status --}}
    <section class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[24px] font-bold text-[#0B1F3A]">Badge Status</h2>
        <div class="flex flex-wrap gap-2">
            @foreach(['diajukan', 'perbaikan_berkas', 'dalam_verifikasi', 'register_terdaftar', 'register_tidak_terdaftar', 'siap_terbit', 'diterbitkan', 'ditolak', 'dicabut'] as $st)
                <x-status-badge :status="$st" />
            @endforeach
        </div>
    </section>

    {{-- Banner --}}
    <section class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3">
        <h2 class="text-[24px] font-bold text-[#0B1F3A]">Banner Peringatan dan Informasi</h2>
        <x-banner variant="info" title="Informasi">Contoh banner informasi sistem.</x-banner>
        <x-banner variant="success" title="Berhasil">Contoh banner keberhasilan.</x-banner>
        <x-banner variant="warning" title="Peringatan">Contoh banner peringatan.</x-banner>
        <x-banner variant="danger" title="Bahaya">Contoh banner kesalahan atau bahaya.</x-banner>
    </section>

    {{-- Stepper & Timeline --}}
    <section class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-6">
        <h2 class="text-[24px] font-bold text-[#0B1F3A]">Stepper dan Timeline</h2>
        <x-stepper :steps="['Data Pemilik', 'Data Kendaraan', 'Dokumen Wajib', 'Tinjau dan Kirim']" :current="2" />
        <x-timeline :items="[
            ['title' => 'Pengajuan Dibuat', 'status' => 'diajukan', 'time' => '09 Des 2026 09:00', 'active' => false],
            ['title' => 'Dalam Verifikasi', 'status' => 'dalam_verifikasi', 'time' => '09 Des 2026 10:30', 'active' => true, 'note' => 'Dokumen dinyatakan lengkap oleh petugas.'],
        ]" />
    </section>

    {{-- Input & File Upload --}}
    <section class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[24px] font-bold text-[#0B1F3A]">Input dan Unggah Berkas</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="demo_text" label="Contoh Input Teks" helper="Teks bantuan di bawah field." required />
            <x-select name="demo_select" label="Contoh Dropdown Pencarian" :options="['R2' => 'Sepeda Motor (R2)', 'R4' => 'Mobil (R4)', 'lainnya' => 'Lainnya']" searchable />
        </div>
        <x-file-upload name="demo_file" label="Contoh Area Seret-Lepas Berkas" />
    </section>
</div>
@endsection
