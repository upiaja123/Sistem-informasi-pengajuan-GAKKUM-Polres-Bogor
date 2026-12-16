@extends('layouts.pemohon')
@section('title', 'Ajukan Permohonan Baru - Unit Gakkum Satlantas Polres Bogor')

@section('content')
<div class="max-w-4xl mx-auto space-y-6"
     x-data="{
        draftKey: 'pengajuan_wizard_draft_{{ auth()->id() }}',
        draftSaved: false,
        step: {{ $errors->hasAny(['no_pol', 'jenis', 'merk', 'tipe', 'tahun', 'warna', 'nomor_rangka', 'nomor_mesin', 'nomor_bpkb']) ? 2 : ($errors->hasAny(['surat_tidak_terdaftar_tilang', 'foto_bpkb', 'foto_ktp', 'foto_kk']) ? 3 : ($errors->has('consent') ? 4 : 1)) }},
        hasOldInput: @js(count(old()) > 0),
        form: {
            nama_pemilik: @js(old('nama_pemilik', '')),
            nik: @js(old('nik', '')),
            no_hp: @js(old('no_hp', auth()->user()->no_hp ?? '')),
            email: @js(old('email', auth()->user()->email ?? '')),
            alamat: @js(old('alamat', '')),
            no_pol: @js(old('no_pol', '')),
            jenis: @js(old('jenis', 'R2')),
            merk: @js(old('merk', '')),
            tipe: @js(old('tipe', '')),
            tahun: @js(old('tahun', '')),
            warna: @js(old('warna', '')),
            nomor_rangka: @js(old('nomor_rangka', '')),
            nomor_mesin: @js(old('nomor_mesin', '')),
            nomor_bpkb: @js(old('nomor_bpkb', '')),
        },
        init() {
            if (!this.hasOldInput) {
                try {
                    const raw = localStorage.getItem(this.draftKey);
                    if (raw) {
                        const saved = JSON.parse(raw);
                        if (saved && saved.form) {
                            this.form = { ...this.form, ...saved.form };
                            if (saved.step >= 1 && saved.step <= 4) {
                                this.step = saved.step;
                            }
                            this.draftSaved = true;
                        }
                    }
                } catch (e) {}
            }
            this.$watch('form', () => this.persistDraft(), { deep: true });
            this.$watch('step', () => this.persistDraft());
        },
        persistDraft() {
            try {
                localStorage.setItem(this.draftKey, JSON.stringify({ step: this.step, form: this.form }));
                this.draftSaved = true;
            } catch (e) {}
        },
        clearDraft() {
            try { localStorage.removeItem(this.draftKey); } catch (e) {}
            this.draftSaved = false;
            this.step = 1;
            this.form = {
                nama_pemilik: '', nik: '',
                no_hp: @js(auth()->user()->no_hp ?? ''),
                email: @js(auth()->user()->email ?? ''),
                alamat: '', no_pol: '', jenis: 'R2', merk: '', tipe: '',
                tahun: '', warna: '', nomor_rangka: '', nomor_mesin: '', nomor_bpkb: '',
            };
        },
        normalizePlateInput() {
            this.form.no_pol = (this.form.no_pol || '').toUpperCase().replace(/[\s-]+/g, '');
        },
        formattedPlate() {
            const clean = (this.form.no_pol || '').toUpperCase().replace(/[\s-]+/g, '');
            const m = clean.match(/^([A-Z]{1,2})(\d{1,4})([A-Z]{1,3})$/);
            return m ? (m[1] + '-' + m[2] + '-' + m[3]) : clean;
        }
     }">

    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Pengajuan', 'url' => route('user.pengajuan.index')],
        ['label' => 'Ajukan Permohonan Baru'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Formulir Pengajuan Surat Keterangan</h1>
            <p class="text-[14px] text-[#5B6470]">Lengkapi keempat langkah di bawah ini dengan data yang sesuai dokumen kendaraan.</p>
            <p x-show="draftSaved" x-cloak class="text-[12px] font-bold text-[#137333] mt-1">
                Draf isian tersimpan otomatis di perangkat ini.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" x-show="draftSaved" x-cloak @click="clearDraft()"
                    class="min-h-[36px] px-3 py-1.5 rounded-[8px] border border-[#E5E7EB] bg-white text-[13px] font-bold text-[#5B6470] hover:text-[#B42318]">
                Bersihkan Draf
            </button>
            <x-button :href="route('user.pengajuan.index')" variant="secondary">Batal</x-button>
        </div>
    </div>

    {{-- Stepper --}}
    <nav aria-label="Tahapan Pengajuan" class="bg-white border border-[#E5E7EB] rounded-[8px] p-4">
        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach(['Data Pemilik', 'Data Kendaraan', 'Dokumen Wajib', 'Tinjau dan Kirim'] as $idx => $label)
                @php $n = $idx + 1; @endphp
                <li :aria-current="step === {{ $n }} ? 'step' : null"
                    :class="step === {{ $n }} ? 'border-[#0B1F3A] bg-[#F5F7FA]' : (step > {{ $n }} ? 'border-[#137333] bg-[#ECFDF5]' : 'border-[#E5E7EB] bg-white')"
                    class="flex items-center gap-3 p-2.5 rounded-[8px] border">
                    <span :class="step === {{ $n }} ? 'bg-[#0B1F3A] text-white' : (step > {{ $n }} ? 'bg-[#137333] text-white' : 'bg-[#F5F7FA] text-[#5B6470] border border-[#E5E7EB]')"
                          class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[14px] font-bold shrink-0">
                        {{ $n }}
                    </span>
                    <span :class="step === {{ $n }} ? 'text-[#0B1F3A]' : (step > {{ $n }} ? 'text-[#137333]' : 'text-[#5B6470]')"
                          class="text-[14px] font-bold">
                        {{ $label }}
                    </span>
                </li>
            @endforeach
        </ol>
    </nav>

    @if ($errors->any())
        <x-banner variant="danger" title="Periksa Kembali Data Pengajuan Anda">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    <form method="POST"
          action="{{ route('user.pengajuan.store') }}"
          enctype="multipart/form-data"
          novalidate
          class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 sm:p-8 space-y-6">
        @csrf

        {{-- Langkah 1: Data Pemilik --}}
        <section x-show="step === 1" class="space-y-5">
            <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Langkah 1: Data Pemilik Kendaraan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="nama_pemilik" label="Nama Pemilik (Sesuai STNK/BPKB)" x-model="form.nama_pemilik" required />
                <x-input name="nik" label="Nomor Induk Kependudukan (NIK)" x-model="form.nik" maxlength="16" pattern="\d{16}" helper="16 digit angka sesuai KTP. Disimpan terenkripsi." required />
                <x-input name="no_hp" label="Nomor HP / WhatsApp" x-model="form.no_hp" required />
                <x-input name="email" label="Alamat Email" type="email" x-model="form.email" required />
                <div class="sm:col-span-2">
                    <x-input name="alamat" label="Alamat Lengkap" type="textarea" x-model="form.alamat" required />
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <x-button type="button" variant="primary" @click="step = 2">Lanjut ke Data Kendaraan</x-button>
            </div>
        </section>

        {{-- Langkah 2: Data Kendaraan --}}
        <section x-show="step === 2" x-cloak class="space-y-5">
            <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Langkah 2: Data Kendaraan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="no_pol" class="block text-[14px] font-bold text-[#1A1A1A]">Nomor Polisi <span class="text-[#B42318]">*</span></label>
                    <input id="no_pol" name="no_pol" type="text" x-model="form.no_pol" @input="normalizePlateInput()" required placeholder="F2280FKO"
                           class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-[#E5E7EB] focus:border-[#0B1F3A] rounded-[8px] text-[16px] font-mono uppercase">
                    <p class="text-[13px] text-[#5B6470]">
                        Dinormalisasi otomatis tanpa spasi/tanda hubung. Tampilan resmi: <strong class="text-[#0B1F3A]" x-text="formattedPlate() || '-'"></strong>
                    </p>
                </div>

                <x-select name="jenis" label="Jenis Kendaraan" x-model="form.jenis" :options="['R2' => 'R2 (Sepeda Motor)', 'R4' => 'R4 (Mobil)', 'lainnya' => 'Lainnya']" required />
                <x-input name="merk" label="Merk Kendaraan" x-model="form.merk" placeholder="HONDA" required />
                <x-input name="tipe" label="Tipe Kendaraan" x-model="form.tipe" placeholder="VARIO 125" required />
                <x-input name="tahun" label="Tahun Pembuatan" type="number" x-model="form.tahun" min="1950" :max="date('Y')" required />
                <x-input name="warna" label="Warna Kendaraan" x-model="form.warna" required />
                <x-input name="nomor_rangka" label="Nomor Rangka" x-model="form.nomor_rangka" class="font-mono uppercase" required />
                <x-input name="nomor_mesin" label="Nomor Mesin" x-model="form.nomor_mesin" class="font-mono uppercase" required />
                <div class="sm:col-span-2">
                    <x-input name="nomor_bpkb" label="Nomor BPKB (Opsional)" x-model="form.nomor_bpkb" class="font-mono uppercase" />
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between gap-3 pt-2">
                <x-button type="button" variant="secondary" @click="step = 1">Kembali</x-button>
                <x-button type="button" variant="primary" @click="step = 3">Lanjut ke Dokumen Wajib</x-button>
            </div>
        </section>

        {{-- Langkah 3: Dokumen Wajib --}}
        <section x-show="step === 3" x-cloak class="space-y-5">
            <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Langkah 3: Unggah 4 Dokumen Wajib</h2>

            @php
                $docDescriptions = [
                    \App\Models\Berkas::TYPE_TILANG => 'Surat keterangan resmi dari Unit Tilang yang menyatakan STNK tidak berada dalam register tilang.',
                    \App\Models\Berkas::TYPE_BPKB => 'Foto atau hasil pindai halaman identitas pemilik dan kendaraan pada Buku Pemilik Kendaraan Bermotor (BPKB).',
                    \App\Models\Berkas::TYPE_KTP => 'Foto atau hasil pindai Kartu Tanda Penduduk (KTP) pemilik kendaraan yang masih berlaku dan terbaca jelas.',
                    \App\Models\Berkas::TYPE_KK => 'Foto atau hasil pindai halaman utama Kartu Keluarga (KK) pemilik kendaraan.',
                ];
            @endphp

            <div class="space-y-4">
                @foreach(\App\Models\Berkas::REQUIRED_TYPES as $docType)
                    <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-2">
                        <p class="text-[13px] text-[#5B6470]">{{ $docDescriptions[$docType] ?? '' }}</p>
                        <x-file-upload :name="$docType" :label="\App\Models\Berkas::labelForType($docType)" required />
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row justify-between gap-3 pt-2">
                <x-button type="button" variant="secondary" @click="step = 2">Kembali</x-button>
                <x-button type="button" variant="primary" @click="step = 4">Lanjut ke Tinjau dan Kirim</x-button>
            </div>
        </section>

        {{-- Langkah 4: Tinjau dan Kirim --}}
        <section x-show="step === 4" x-cloak class="space-y-5">
            <h2 class="text-[20px] font-bold text-[#0B1F3A] border-b border-[#E5E7EB] pb-2">Langkah 4: Tinjau Data dan Kirim</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-[14px]">
                <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-1.5">
                    <h3 class="text-[16px] font-bold text-[#0B1F3A]">Ringkasan Pemilik</h3>
                    <p><span class="text-[#5B6470]">Nama Pemilik:</span> <strong x-text="form.nama_pemilik || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">NIK:</span> <strong class="font-mono" x-text="form.nik || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">No. HP:</span> <strong x-text="form.no_hp || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">Email:</span> <strong x-text="form.email || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">Alamat:</span> <strong x-text="form.alamat || '-'"></strong></p>
                </div>

                <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-1.5">
                    <h3 class="text-[16px] font-bold text-[#0B1F3A]">Ringkasan Kendaraan</h3>
                    <p><span class="text-[#5B6470]">No. Polisi:</span> <strong class="font-mono" x-text="formattedPlate() || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">Jenis / Merk / Tipe:</span> <strong x-text="form.jenis + ' / ' + form.merk + ' ' + form.tipe"></strong></p>
                    <p><span class="text-[#5B6470]">Tahun / Warna:</span> <strong x-text="form.tahun + ' / ' + form.warna"></strong></p>
                    <p><span class="text-[#5B6470]">No. Rangka:</span> <strong class="font-mono" x-text="form.nomor_rangka || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">No. Mesin:</span> <strong class="font-mono" x-text="form.nomor_mesin || '-'"></strong></p>
                    <p><span class="text-[#5B6470]">No. BPKB:</span> <strong class="font-mono" x-text="form.nomor_bpkb || '-'"></strong></p>
                </div>
            </div>

            <div class="p-4 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] space-y-2.5">
                <p class="text-[13px] text-[#5B6470] max-w-[70ch]">
                    <strong>Pernyataan Pelindungan Data Pribadi (UU No. 27 Tahun 2022):</strong> Seluruh data pemilik, NIK, kendaraan, dan dokumen unggahan digunakan terbatas untuk proses verifikasi berkas, pengecekan register kecelakaan lalu lintas, dan penerbitan surat keterangan resmi oleh Unit Gakkum Satlantas Polres Bogor.
                </p>
                <label class="flex items-start gap-2.5 cursor-pointer min-h-[44px]">
                    <input type="checkbox" name="consent" value="1" required class="mt-1 h-5 w-5 rounded border-[#E5E7EB] text-[#0B1F3A]">
                    <span class="text-[14px] font-bold text-[#1A1A1A]">
                        Saya menyatakan data dan dokumen yang disampaikan benar serta menyetujui pemrosesan data tersebut. <span class="text-[#B42318]">*</span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col sm:flex-row justify-between gap-3 pt-2">
                <x-button type="button" variant="secondary" @click="step = 3">Kembali</x-button>
                <x-button type="submit" variant="primary" :loading="true">Kirim Pengajuan</x-button>
            </div>
        </section>
    </form>
</div>
@endsection
