@extends('layouts.admin')
@section('title', 'Detail Pengajuan ' . $pengajuan->nomor_pengajuan)

@section('content')
<div class="space-y-6" x-data="{ tab: 'data', dupChecked: false }">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Pengajuan', 'url' => route('admin.pengajuan.index')],
        ['label' => $pengajuan->nomor_pengajuan],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-[28px] font-bold text-[#0B1F3A]">{{ $pengajuan->nomor_pengajuan }}</h1>
                <x-status-badge :status="$pengajuan->status" />
            </div>
            <p class="text-[14px] text-[#5B6470]">Akun Pemohon: {{ $pengajuan->user->name }} ({{ $pengajuan->user->email }})</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if($pengajuan->status === \App\Models\Pengajuan::STATUS_SIAP_TERBIT)
                <x-button :href="route('admin.surat.create', $pengajuan)" variant="primary">Buat dan Terbitkan Surat</x-button>
            @elseif($pengajuan->surat)
                <x-button :href="route('surat.download', $pengajuan->surat)" variant="primary">Unduh Surat PDF</x-button>
            @endif
            <x-button :href="route('admin.pengajuan.index')" variant="secondary">Kembali</x-button>
        </div>
    </div>

    @if ($errors->any())
        <x-banner variant="danger" title="Terjadi Kesalahan">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    @if(!empty($duplicateWarnings))
        <x-banner variant="warning" title="Peringatan Deteksi Duplikat ({{ count($duplicateWarnings) }} Temuan)">
            <p>Buka tab <strong>Duplikat</strong> untuk meninjau rincian temuan sebelum menerbitkan surat.</p>
        </x-banner>
    @endif

    {{-- Tab Navigation --}}
    <div role="tablist" aria-label="Bagian Detail Pengajuan" class="flex flex-wrap gap-2 border-b border-[#E5E7EB] pb-3">
        @foreach([
            'data' => 'Data Pemilik & Kendaraan',
            'berkas' => 'Berkas (' . $pengajuan->berkas->count() . ')',
            'verifikasi' => 'Verifikasi',
            'register' => 'Pemeriksaan Register',
            'duplikat' => 'Duplikat (' . count($duplicateWarnings) . ')',
        ] as $key => $label)
            <button type="button"
                    role="tab"
                    :aria-selected="(tab === '{{ $key }}').toString()"
                    @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}' ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-white text-[#1A1A1A] border-[#E5E7EB] hover:bg-[#F5F7FA]'"
                    class="min-h-[44px] px-4 rounded-[8px] border text-[14px] font-bold transition">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Tab 1: Data --}}
    <section x-show="tab === 'data'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3 text-[14px]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Data Pemilik</h2>
            <p><span class="text-[#5B6470]">Nama Pemilik:</span> <strong>{{ $pengajuan->nama_pemilik }}</strong></p>
            <p><span class="text-[#5B6470]">NIK (Masked):</span> <strong class="font-mono">{{ $pengajuan->masked_nik }}</strong></p>
            <p><span class="text-[#5B6470]">No. HP:</span> <strong>{{ $pengajuan->no_hp }}</strong></p>
            <p><span class="text-[#5B6470]">Email:</span> <strong>{{ $pengajuan->email }}</strong></p>
            <p><span class="text-[#5B6470]">Alamat:</span> <strong>{{ $pengajuan->alamat }}</strong></p>
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-3 text-[14px]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Data Kendaraan</h2>
            <p><span class="text-[#5B6470]">No. Polisi:</span> <strong class="font-mono">{{ $pengajuan->formatted_no_pol }}</strong></p>
            <p><span class="text-[#5B6470]">Jenis / Merk / Tipe:</span> <strong>{{ $pengajuan->jenis }} / {{ $pengajuan->merk }} {{ $pengajuan->tipe }}</strong></p>
            <p><span class="text-[#5B6470]">Tahun / Warna:</span> <strong>{{ $pengajuan->tahun }} / {{ $pengajuan->warna }}</strong></p>
            <p><span class="text-[#5B6470]">No. Rangka:</span> <strong class="font-mono">{{ $pengajuan->nomor_rangka }}</strong></p>
            <p><span class="text-[#5B6470]">No. Mesin:</span> <strong class="font-mono">{{ $pengajuan->nomor_mesin }}</strong></p>
            <p><span class="text-[#5B6470]">No. BPKB:</span> <strong class="font-mono">{{ $pengajuan->nomor_bpkb ?: '-' }}</strong></p>
        </div>
    </section>

    {{-- Tab 2: Berkas (Pratinjau/Unduh Aman via Controller) --}}
    <section x-show="tab === 'berkas'" x-cloak class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Dokumen Persyaratan (Disk Privat)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($pengajuan->berkas as $berkas)
                <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] flex items-center justify-between gap-3">
                    <div class="min-w-0 space-y-0.5">
                        <p class="text-[14px] font-bold text-[#1A1A1A] truncate">{{ $berkas->label() }}</p>
                        <p class="text-[12px] text-[#5B6470]">{{ number_format($berkas->size / 1024, 1) }} KB &middot; {{ $berkas->mime_type }}</p>
                        <p class="text-[12px] font-mono text-[#5B6470]">SHA-256: {{ substr($berkas->sha256, 0, 16) }}...</p>
                    </div>
                    @if($berkas->deleted_at === null)
                        <x-button :href="route('berkas.download', $berkas)" variant="primary">Unduh Aman</x-button>
                    @else
                        <span class="text-[12px] text-[#5B6470]">Dihapus (Retensi)</span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tab 3: Verifikasi Berkas --}}
    <section x-show="tab === 'verifikasi'" x-cloak class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-6">
        <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Daftar Periksa Kelengkapan Dokumen</h2>

        <div class="space-y-2.5" x-data="{ checks: {} }">
            @foreach(\App\Models\Berkas::REQUIRED_TYPES as $docType)
                @php $uploaded = $pengajuan->berkas->firstWhere('jenis', $docType); @endphp
                <label class="flex items-center justify-between gap-3 p-3.5 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] cursor-pointer min-h-[44px]">
                    <span class="flex items-center gap-3 text-[14px] font-bold text-[#1A1A1A]">
                        <input type="checkbox" class="h-5 w-5 rounded border-[#E5E7EB] text-[#0B1F3A]">
                        <span>{{ \App\Models\Berkas::labelForType($docType) }}</span>
                    </span>
                    <span class="text-[13px] font-bold {{ $uploaded ? 'text-[#137333]' : 'text-[#B42318]' }}">
                        {{ $uploaded ? 'Terunggah' : 'Belum Ada' }}
                    </span>
                </label>
            @endforeach
        </div>

        @if($pengajuan->status === \App\Models\Pengajuan::STATUS_DIAJUKAN)
            <div class="flex flex-wrap gap-3 pt-2 border-t border-[#E5E7EB]">
                <form method="POST" action="{{ route('admin.pengajuan.start-verification', $pengajuan) }}">
                    @csrf
                    <x-button type="submit" variant="primary" :loading="true">Dokumen Lengkap, Lanjut Verifikasi</x-button>
                </form>

                <x-confirm-modal id="request-revision"
                                 title="Minta Perbaikan Berkas"
                                 message="Pengajuan akan dikembalikan ke pemohon dengan catatan perbaikan berikut."
                                 :action="route('admin.pengajuan.request-revision', $pengajuan)"
                                 confirmLabel="Kirim Permintaan Perbaikan"
                                 confirmVariant="danger"
                                 :reasonRequired="true"
                                 reasonName="catatan_perbaikan"
                                 reasonLabel="Catatan Perbaikan (Wajib)"
                                 reasonPlaceholder="Tuliskan berkas mana yang perlu diperbaiki pemohon...">
                    <x-slot name="trigger">
                        <x-button type="button" variant="danger">Minta Perbaikan Berkas</x-button>
                    </x-slot>
                </x-confirm-modal>
            </div>
        @else
            <p class="text-[14px] text-[#5B6470]">Tahap verifikasi kelengkapan dokumen sudah diproses (status saat ini: <strong>{{ $pengajuan->statusLabel() }}</strong>).</p>
        @endif

        @if($pengajuan->surat && !$pengajuan->surat->isRevoked())
            <div class="pt-4 border-t border-[#E5E7EB] flex items-center justify-between gap-4">
                <div class="text-[14px]">
                    <p class="font-bold text-[#B42318]">Pencabutan Surat Resmi ({{ $pengajuan->surat->nomor_surat }})</p>
                    <p class="text-[#5B6470]">Tindakan ini tidak dapat dibatalkan dan akan mengubah status verifikasi QR menjadi DICABUT.</p>
                </div>
                <x-confirm-modal id="revoke-letter"
                                 title="Cabut Surat Resmi"
                                 message="Surat yang dicabut akan langsung menampilkan status DICABUT pada halaman verifikasi QR."
                                 :action="route('admin.surat.revoke', $pengajuan->surat)"
                                 confirmLabel="Cabut Surat"
                                 confirmVariant="danger"
                                 :reasonRequired="true"
                                 reasonName="revoke_reason"
                                 reasonLabel="Alasan Pencabutan (Wajib, Hanya Terlihat Admin)">
                    <x-slot name="trigger">
                        <x-button type="button" variant="danger">Cabut Surat</x-button>
                    </x-slot>
                </x-confirm-modal>
            </div>
        @endif
    </section>

    {{-- Tab 4: Pemeriksaan Register Manual --}}
    <section x-show="tab === 'register'" x-cloak class="space-y-6">
        @if($pengajuan->status === \App\Models\Pengajuan::STATUS_DALAM_VERIFIKASI)
            <form method="POST" action="{{ route('admin.pengajuan.register-check', $pengajuan) }}" enctype="multipart/form-data"
                  class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
                @csrf
                <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Catat Hasil Pemeriksaan Register Kecelakaan (Manual)</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-select name="hasil" label="Hasil Pemeriksaan" :options="[
                        'tidak_terdaftar' => 'Tidak Terdaftar (Lanjut Siap Terbit)',
                        'terdaftar' => 'Terdaftar Kecelakaan (Tolak Pengajuan)',
                    ]" required />
                    <x-input name="sistem_diperiksa" label="Sistem yang Diperiksa" placeholder="Contoh: IRSMS / Register Laka Satlantas" required />
                    <x-input name="tanggal_pemeriksaan" label="Tanggal Pemeriksaan" type="date" :value="date('Y-m-d')" :max="date('Y-m-d')" required />
                    <x-file-upload name="bukti_pemeriksaan" label="Bukti Pemeriksaan (Opsional)" />
                    <div class="sm:col-span-2">
                        <x-input name="catatan" label="Catatan Pemeriksaan" type="textarea" />
                    </div>
                </div>

                <div class="flex justify-end">
                    <x-button type="submit" variant="primary" :loading="true">Simpan Hasil Pemeriksaan</x-button>
                </div>
            </form>
        @endif

        <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
            <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Riwayat Pemeriksaan Register</h2>
            @forelse($pengajuan->pemeriksaanRegisters as $reg)
                <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1 text-[14px]">
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="'register_' . $reg->hasil" />
                            <strong>{{ $reg->sistem_diperiksa }}</strong>
                        </div>
                        <p class="text-[13px] text-[#5B6470]">
                            Tanggal: {{ $reg->tanggal_pemeriksaan->translatedFormat('d F Y') }} &middot; Pemeriksa: {{ $reg->checker->name ?? '-' }}
                            @if($reg->catatan) &middot; Catatan: {{ $reg->catatan }} @endif
                        </p>
                    </div>
                    @if($reg->bukti_path)
                        <x-button :href="route('admin.register-evidence.download', $reg)" variant="secondary">Unduh Bukti</x-button>
                    @endif
                </div>
            @empty
                <p class="text-[14px] text-[#5B6470]">Belum ada catatan pemeriksaan register.</p>
            @endforelse
        </div>
    </section>

    {{-- Tab 5: Duplikat --}}
    <section x-show="tab === 'duplikat'" x-cloak class="bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
        <h2 class="text-[18px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Panel Deteksi Duplikat</h2>
        @if(empty($duplicateWarnings))
            <x-banner variant="success" title="Tidak Ada Temuan Duplikat">
                Nomor polisi, nomor rangka, nomor mesin, dan NIK tidak bertentangan dengan data pengajuan atau surat lain.
            </x-banner>
        @else
            <x-banner variant="warning" title="Ditemukan Potensi Duplikat">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($duplicateWarnings as $warning)
                        <li>{{ $warning['message'] }}</li>
                    @endforeach
                </ul>
            </x-banner>

            <label class="flex items-start gap-2.5 p-3 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] cursor-pointer min-h-[44px]">
                <input type="checkbox" x-model="dupChecked" class="mt-1 h-5 w-5 rounded border-[#E5E7EB] text-[#0B1F3A]">
                <span class="text-[14px] font-bold text-[#1A1A1A]">Saya sudah memeriksa temuan duplikat di atas. (Konfirmasi final dan alasan wajib diisi pada formulir penerbitan surat.)</span>
            </label>
        @endif
    </section>
</div>
@endsection
