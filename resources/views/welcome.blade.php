@extends('layouts.public')
@section('title', 'Beranda - Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas')

@section('content')
<div class="space-y-12">
    {{-- Hero Navy --}}
    <section class="bg-[#0B1F3A] text-white rounded-[8px] border border-[#C9A227]/40 p-6 sm:p-10">
        <div class="flex flex-col md:flex-row md:items-center gap-8">
            <div class="flex items-center gap-4 shrink-0">
                <div class="bg-white/10 p-3 rounded-[8px] border border-[#C9A227]/40">
                    <x-logo size="xl" alt="Logo Resmi Kepolisian Negara Republik Indonesia" />
                </div>
            </div>

            <div class="space-y-4">
                <p class="text-[13px] font-bold uppercase tracking-wider text-[#C9A227]">
                    Unit Gakkum &middot; Satuan Lalu Lintas &middot; Polres Bogor
                </p>
                <h1 class="text-[28px] sm:text-[32px] font-bold leading-[1.2]">
                    Sistem Pengajuan dan Penerbitan Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas
                </h1>
                <p class="text-[16px] text-white/90 max-w-[70ch]">
                    Layanan resmi untuk pengurusan Surat Tanda Nomor Kendaraan (STNK) pengganti di SAMSAT setelah STNK hilang.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-button :href="auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.pengajuan.create')) : route('register')" variant="gold">
                        Ajukan Permohonan
                    </x-button>
                    @guest
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[8px] border border-white text-white text-[15px] font-bold hover:bg-white/10 transition">
                            Masuk
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    {{-- Alur 5 Langkah --}}
    <section aria-labelledby="heading-alur" class="space-y-6">
        <div class="space-y-1">
            <h2 id="heading-alur" class="text-[24px] font-bold text-[#0B1F3A]">Alur Pengajuan Layanan</h2>
            <p class="text-[15px] text-[#5B6470] max-w-[70ch]">Ikuti lima langkah berurutan berikut untuk memperoleh surat keterangan resmi.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @php
                $steps = [
                    ['no' => '01', 'title' => 'Daftar & Verifikasi', 'desc' => 'Buat akun pemohon dan verifikasi alamat email Anda.'],
                    ['no' => '02', 'title' => 'Isi Formulir', 'desc' => 'Lengkapi identitas pemilik, data kendaraan, dan unggah 4 dokumen wajib.'],
                    ['no' => '03', 'title' => 'Verifikasi Berkas', 'desc' => 'Petugas Unit Gakkum memeriksa kelengkapan dan kejelasan berkas Anda.'],
                    ['no' => '04', 'title' => 'Cek Register Manual', 'desc' => 'Petugas memeriksa data kendaraan pada register kecelakaan lalu lintas.'],
                    ['no' => '05', 'title' => 'Unduh Surat Terbit', 'desc' => 'Surat keterangan resmi diterbitkan dalam format PDF ber-QR verifikasi.'],
                ];
            @endphp
            @foreach($steps as $s)
                <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 space-y-2">
                    <span class="block text-[28px] font-bold text-[#C9A227] leading-none">{{ $s['no'] }}</span>
                    <h3 class="text-[18px] font-bold text-[#0B1F3A]">{{ $s['title'] }}</h3>
                    <p class="text-[14px] text-[#5B6470]">{{ $s['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Syarat Dokumen --}}
    <section aria-labelledby="heading-syarat" class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 sm:p-8 space-y-5">
        <div class="space-y-1">
            <h2 id="heading-syarat" class="text-[24px] font-bold text-[#0B1F3A]">Persyaratan Dokumen Wajib</h2>
            <p class="text-[15px] text-[#5B6470] max-w-[70ch]">Seluruh dokumen diunggah dalam format PDF, JPG, atau PNG dengan ukuran maksimal 5 MB per berkas.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-1">
                <p class="text-[15px] font-bold text-[#0B1F3A]">1. Surat Tidak Terdaftar Register Tilang</p>
                <p class="text-[14px] text-[#5B6470]">Surat keterangan dari Unit Tilang yang menyatakan STNK tidak berada dalam register tilang.</p>
            </div>
            <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-1">
                <p class="text-[15px] font-bold text-[#0B1F3A]">2. Foto atau Scan BPKB</p>
                <p class="text-[14px] text-[#5B6470]">Halaman identitas kendaraan dan pemilik pada Buku Pemilik Kendaraan Bermotor (BPKB).</p>
            </div>
            <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-1">
                <p class="text-[15px] font-bold text-[#0B1F3A]">3. Foto atau Scan KTP Pemilik</p>
                <p class="text-[14px] text-[#5B6470]">Kartu Tanda Penduduk (KTP) pemilik kendaraan sesuai data BPKB.</p>
            </div>
            <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-1">
                <p class="text-[15px] font-bold text-[#0B1F3A]">4. Foto atau Scan Kartu Keluarga (KK)</p>
                <p class="text-[14px] text-[#5B6470]">Halaman utama Kartu Keluarga (KK) yang terbaca jelas.</p>
            </div>
        </div>
    </section>

    {{-- Kontak & Jam Layanan --}}
    <section aria-labelledby="heading-kontak" class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 sm:p-8 space-y-4">
        <h2 id="heading-kontak" class="text-[24px] font-bold text-[#0B1F3A]">Kontak dan Jam Layanan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[15px]">
            <div class="space-y-1">
                <p class="font-bold text-[#0B1F3A]">Lokasi Pelayanan</p>
                <p class="text-[#5B6470]">Unit Gakkum, Satuan Lalu Lintas, Polres Bogor</p>
                <p class="text-[#5B6470]">Jl. Tegar Beriman, Cibinong, Kabupaten Bogor, Jawa Barat</p>
            </div>
            <div class="space-y-1">
                <p class="font-bold text-[#0B1F3A]">Jam Operasional Verifikasi</p>
                <p class="text-[#5B6470]">Senin &ndash; Jumat: 08.00 &ndash; 15.00 WIB (menunggu konfirmasi resmi instansi)</p>
                <p class="text-[#5B6470]">Pengajuan daring tersedia setiap hari; pemrosesan dilakukan pada jam kerja.</p>
            </div>
        </div>
    </section>
</div>
@endsection
