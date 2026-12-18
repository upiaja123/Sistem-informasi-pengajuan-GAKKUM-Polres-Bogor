@extends('layouts.admin')
@section('title', 'Buat dan Terbitkan Surat - ' . $pengajuan->nomor_pengajuan)

@section('content')
<div class="space-y-6" x-data="{ mobileTab: 'form', showPublishModal: false }">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Pengajuan', 'url' => route('admin.pengajuan.index')],
        ['label' => $pengajuan->nomor_pengajuan, 'url' => route('admin.pengajuan.show', $pengajuan)],
        ['label' => 'Buat Surat'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Buat dan Terbitkan Surat Keterangan</h1>
            <p class="text-[14px] text-[#5B6470]">
                Perkiraan Nomor Surat Berikutnya: <strong class="font-mono text-[#0B1F3A]">{{ $previewNomor }}</strong> (belum dikunci sebelum terbit)
            </p>
        </div>
        <x-button :href="route('admin.pengajuan.show', $pengajuan)" variant="secondary">Kembali</x-button>
    </div>

    @if ($errors->any())
        <x-banner variant="danger" title="Gagal Memproses Surat">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    @if($activeSigners->isEmpty())
        <x-banner variant="warning" title="Profil Penandatangan Aktif Belum Tersedia">
            Aktifkan profil penandatangan terlebih dahulu sebelum menerbitkan surat.
            <a href="{{ route('admin.penandatangan.create') }}" class="font-bold underline ml-1">Tambah Penandatangan</a>
        </x-banner>
    @endif

    {{-- Mobile Tab Switcher --}}
    <div class="lg:hidden flex gap-2">
        <button type="button" @click="mobileTab = 'form'"
                :class="mobileTab === 'form' ? 'bg-[#0B1F3A] text-white' : 'bg-white text-[#1A1A1A] border border-[#E5E7EB]'"
                class="flex-1 min-h-[44px] rounded-[8px] text-[14px] font-bold">
            Formulir Input
        </button>
        <button type="button" @click="mobileTab = 'preview'"
                :class="mobileTab === 'preview' ? 'bg-[#0B1F3A] text-white' : 'bg-white text-[#1A1A1A] border border-[#E5E7EB]'"
                class="flex-1 min-h-[44px] rounded-[8px] text-[14px] font-bold">
            Pratinjau Surat
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Formulir Input --}}
        <form id="issue-letter-form"
              method="POST"
              action="{{ route('admin.surat.store', $pengajuan) }}"
              :class="mobileTab === 'form' ? 'block' : 'hidden lg:block'"
              class="lg:col-span-6 bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
            @csrf

            <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Formulir Data Surat</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="tanggal_surat" label="Tanggal Surat" type="date" :value="$formInput['tanggal_surat'] ?? date('Y-m-d')" required />
                <div class="space-y-1.5">
                    <label for="penandatangan_id" class="block text-[14px] font-bold text-[#1A1A1A]">Penandatangan Aktif <span class="text-[#B42318]">*</span></label>
                    <select id="penandatangan_id" name="penandatangan_id" required class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-[#E5E7EB] rounded-[8px] text-[15px]">
                        @foreach($activeSigners as $signer)
                            <option value="{{ $signer->id }}" {{ (string) old('penandatangan_id', $formInput['penandatangan_id'] ?? '') === (string) $signer->id ? 'selected' : '' }}>
                                {{ $signer->nama }} ({{ $signer->pangkat }} NRP {{ $signer->nrp }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-input name="nama_pemilik" label="Atas Nama (Pemilik)" :value="$formInput['nama_pemilik'] ?? $pengajuan->nama_pemilik" required />
                <x-input name="no_pol" label="No. Polisi" :value="$formInput['no_pol'] ?? $pengajuan->formatted_no_pol" class="font-mono uppercase" required />
                <x-select name="jenis" label="Jenis Kendaraan" :value="$formInput['jenis'] ?? $pengajuan->jenis" :options="['R2' => 'R2', 'R4' => 'R4', 'lainnya' => 'Lainnya']" required />
                <x-input name="merk" label="Merk" :value="$formInput['merk'] ?? $pengajuan->merk" required />
                <x-input name="tipe" label="Tipe" :value="$formInput['tipe'] ?? $pengajuan->tipe" required />
                <x-input name="tahun" label="Tahun" type="number" :value="$formInput['tahun'] ?? $pengajuan->tahun" min="1950" :max="date('Y')" required />
                <x-input name="warna" label="Warna" :value="$formInput['warna'] ?? $pengajuan->warna" required />
                <x-input name="nomor_rangka" label="No. Rangka" :value="$formInput['nomor_rangka'] ?? $pengajuan->nomor_rangka" class="font-mono uppercase" required />
                <x-input name="nomor_mesin" label="No. Mesin" :value="$formInput['nomor_mesin'] ?? $pengajuan->nomor_mesin" class="font-mono uppercase" required />
                <div class="sm:col-span-2">
                    <x-input name="alamat" label="Alamat" type="textarea" :value="$formInput['alamat'] ?? $pengajuan->alamat" required />
                </div>
            </div>

            @if(!empty($duplicateWarnings))
                <div class="p-4 rounded-[8px] bg-[#FEF3C7] border border-[#B54708] space-y-3">
                    <p class="text-[14px] font-bold text-[#B54708]">Peringatan Deteksi Duplikat</p>
                    <ul class="list-disc list-inside text-[13px] text-[#1A1A1A] space-y-1">
                        @foreach($duplicateWarnings as $warning)
                            <li>{{ $warning['message'] }}</li>
                        @endforeach
                    </ul>
                    <label class="flex items-start gap-2.5 cursor-pointer min-h-[44px]">
                        <input type="checkbox" name="duplicate_confirmed" value="1" {{ old('duplicate_confirmed') ? 'checked' : '' }} class="mt-1 h-5 w-5 rounded border-[#B54708]">
                        <span class="text-[14px] font-bold text-[#1A1A1A]">Saya sudah memeriksa temuan duplikat ini sebelum menerbitkan surat.</span>
                    </label>
                    <x-input name="duplicate_reason" label="Alasan Tetap Menerbitkan Surat (Wajib Saat Terbit)" type="textarea" placeholder="Tuliskan alasan atau hasil verifikasi duplikat..." />
                </div>
            @endif

            <div class="flex flex-wrap gap-3 pt-2 border-t border-[#E5E7EB]">
                <x-button type="submit" formaction="{{ route('admin.surat.preview', $pengajuan) }}" variant="secondary">
                    Perbarui Pratinjau
                </x-button>
                <x-button type="button" variant="primary" @click="showPublishModal = true" :disabled="$activeSigners->isEmpty()">
                    Terbitkan Surat
                </x-button>
            </div>
        </form>

        {{-- Kolom Kanan: Pratinjau Surat Resmi --}}
        @php
            $pv = $previewData ?? [
                'nomor_surat' => $previewNomor,
                'no_pol' => $pengajuan->formatted_no_pol,
                'jenis' => $pengajuan->jenis,
                'merk' => $pengajuan->merk,
                'tipe' => $pengajuan->tipe,
                'tahun' => $pengajuan->tahun,
                'warna' => $pengajuan->warna,
                'nama_pemilik' => $pengajuan->nama_pemilik,
                'alamat' => $pengajuan->alamat,
                'tanggal_surat' => $formInput['tanggal_surat'] ?? date('Y-m-d'),
                'signer' => $activeSigners->first()?->toSnapshotArray() ?? [
                    'jabatan_blok' => \App\Models\Penandatangan::DEFAULT_JABATAN_BLOK,
                    'nama' => '[PENANDATANGAN AKTIF]',
                    'pangkat' => '[PANGKAT]',
                    'nrp' => '[NRP]',
                ],
            ];
        @endphp
        <div :class="mobileTab === 'preview' ? 'block' : 'hidden lg:block'"
             class="lg:col-span-6 bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 sm:p-8 space-y-4 font-ui-arial text-[13px] text-[#000000]">
            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
                <span class="text-[12px] font-bold uppercase text-[#1D4ED8]">Pratinjau Dokumen Resmi</span>
                <span class="text-[12px] text-[#5B6470]">Nomor belum dikunci</span>
            </div>

            <div class="text-left">
                <div class="inline-block text-center leading-snug border-b border-[#000000] px-3 pb-1">
                    <div>KEPOLISIAN DAERAH JAWA BARAT</div>
                    <div>RESOR BOGOR</div>
                    <div>SATUAN LALU LINTAS</div>
                </div>
            </div>

            <div class="flex justify-center py-1">
                <img src="{{ asset('images/logo/polri.png') }}" alt="Logo Polri" class="h-14 w-auto object-contain grayscale contrast-125">
            </div>

            <div class="text-center space-y-0.5 pb-2">
                <div class="inline-block font-bold text-[14px] border-b border-[#000000] px-6 pb-0.5">SURAT KETERANGAN</div>
                <div class="font-bold">Nomor : {{ $pv['nomor_surat'] }}</div>
            </div>

            <p class="indent-10">Yang bertanda tangan dibawah ini menerangkan Kendaraan dengan identitas :</p>

            <table class="w-full text-left border-collapse">
                <tr><td class="w-7 py-0.5">1.</td><td class="w-28 py-0.5">No.Pol</td><td class="w-4">:</td><td>{{ $pv['no_pol'] }}</td></tr>
                <tr><td class="py-0.5">2.</td><td class="py-0.5">Jenis Merk</td><td>:</td><td>{{ $pv['jenis'] }} / {{ $pv['merk'] }} {{ $pv['tipe'] }}</td></tr>
                <tr><td class="py-0.5">3.</td><td class="py-0.5">Tahun</td><td>:</td><td>{{ $pv['tahun'] }}</td></tr>
                <tr><td class="py-0.5">4.</td><td class="py-0.5">Warna</td><td>:</td><td>{{ $pv['warna'] }}</td></tr>
                <tr><td class="py-0.5">5.</td><td class="py-0.5">Atas nama</td><td>:</td><td>{{ $pv['nama_pemilik'] }}</td></tr>
                <tr><td class="py-0.5">6.</td><td class="py-0.5">Alamat</td><td>:</td><td>{{ $pv['alamat'] }}</td></tr>
            </table>

            <p class="text-justify">
                Bahwa Kendaraan dan Surat-suratnya tersebut <span class="font-bold italic">TIDAK TERDAFTAR DALAM REGISTER KENDARAAN YANG TERLIBAT KECELAKAAN LALU LINTAS.</span>
            </p>
            <p>Demikian Surat Keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

            <div class="flex justify-end pt-4 text-center">
                <div class="inline-block min-w-[220px] max-w-[260px]">
                    <div class="mb-3">Bogor, {{ \Carbon\Carbon::parse($pv['tanggal_surat'])->locale('id')->translatedFormat('d F Y') }}</div>
                    <div class="whitespace-pre-line font-bold leading-snug relative" style="z-index: 2;">{{ $pv['signer']['jabatan_blok'] }}</div>
                    @php
                        $selectedSigner = $activeSigners->firstWhere('id', (int) old('penandatangan_id', $formInput['penandatangan_id'] ?? $activeSigners->first()?->id));
                        $stampFilename = collect(['stample.png', 'stempel.png', 'stample.svg', 'stempel.svg'])
                            ->first(fn ($file) => is_file(public_path('images/logo/'.$file)));
                        $stampAsset = $stampFilename ? asset('images/logo/'.$stampFilename) : null;
                    @endphp
                    @if($selectedSigner)
                        <div class="relative mx-auto flex items-center justify-center" style="width: 210px; height: 72px; margin-top: 6px; margin-bottom: 6px; overflow: visible;">
                            @if($stampAsset)
                                <img src="{{ $stampAsset }}"
                                     alt="Stempel Resmi"
                                     class="mix-blend-multiply"
                                     style="position: absolute; top: -24px; left: 4px; width: 118px; height: 118px; z-index: 1; opacity: 0.85; pointer-events: none;">
                            @endif
                            <img src="{{ route('admin.penandatangan.signature', $selectedSigner) }}"
                                 alt="Tanda Tangan {{ $selectedSigner->nama }}"
                                 class="mix-blend-multiply"
                                 style="position: relative; z-index: 2; height: 66px; width: auto; max-width: 210px; object-fit: contain;">
                        </div>
                    @else
                        <div style="height: 72px;"></div>
                    @endif
                    <div class="font-bold underline relative" style="z-index: 2;">{{ $pv['signer']['nama'] }}</div>
                    <div class="font-bold relative" style="z-index: 2;">{{ $pv['signer']['pangkat'] }} NRP {{ $pv['signer']['nrp'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Penerbitan --}}
    <div x-show="showPublishModal"
         x-cloak
         style="display: none;"
         @click.self="showPublishModal = false"
         @keydown.escape.window="showPublishModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B1F3A]/60"
         role="dialog"
         aria-modal="true"
         aria-labelledby="publish-modal-title">
        <div class="w-full max-w-md bg-white border border-[#E5E7EB] rounded-[8px] p-6 space-y-4">
            <h3 id="publish-modal-title" class="text-[20px] font-bold text-[#0B1F3A]">Konfirmasi Penerbitan Surat</h3>
            <p class="text-[14px] text-[#5B6470]">
                Anda akan menerbitkan surat resmi dengan nomor perkiraan <strong class="font-mono text-[#0B1F3A]">{{ $previewNomor }}</strong>. Nomor urut akan dikunci secara permanen setelah PDF berhasil dibuat.
            </p>
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2 border-t border-[#E5E7EB]">
                <x-button type="button" variant="secondary" @click="showPublishModal = false">Batal</x-button>
                <x-button type="submit" form="issue-letter-form" variant="primary" :loading="true">Ya, Terbitkan Sekarang</x-button>
            </div>
        </div>
    </div>
</div>
@endsection
