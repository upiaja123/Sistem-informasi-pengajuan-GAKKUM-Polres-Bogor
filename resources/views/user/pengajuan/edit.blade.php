@extends('layouts.pemohon')
@section('title', 'Ubah Pengajuan ' . $pengajuan->nomor_pengajuan)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Pengajuan', 'url' => route('user.pengajuan.index')],
        ['label' => $pengajuan->nomor_pengajuan, 'url' => route('user.pengajuan.show', $pengajuan)],
        ['label' => 'Ubah'],
    ]" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-[28px] font-bold text-[#0B1F3A]">Ubah Pengajuan {{ $pengajuan->nomor_pengajuan }}</h1>
            <p class="text-[14px] text-[#5B6470]">Perbarui data atau unggah ulang dokumen yang diminta untuk diajukan kembali.</p>
        </div>
        <x-button :href="route('user.pengajuan.show', $pengajuan)" variant="secondary">Kembali</x-button>
    </div>

    @if ($errors->any())
        <x-banner variant="danger" title="Periksa Kembali Data Anda">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-banner>
    @endif

    <form id="pengajuan-edit-form" method="POST" action="{{ route('user.pengajuan.update', $pengajuan) }}" enctype="multipart/form-data"
          class="bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-input name="nama_pemilik" label="Nama Pemilik" :value="$pengajuan->nama_pemilik" required />
            <x-input name="nik" label="NIK (16 Digit)" :value="$pengajuan->nik" maxlength="16" pattern="\d{16}" required />
            <x-input name="no_hp" label="No. HP / WhatsApp" :value="$pengajuan->no_hp" required />
            <x-input name="email" label="Alamat Email" type="email" :value="$pengajuan->email" required />
            <div class="sm:col-span-2">
                <x-input name="alamat" label="Alamat Lengkap" type="textarea" :value="$pengajuan->alamat" required />
            </div>
            <x-input name="no_pol" label="Nomor Polisi" :value="$pengajuan->formatted_no_pol" class="font-mono uppercase" required />
            <x-select name="jenis" label="Jenis Kendaraan" :value="$pengajuan->jenis" :options="['R2' => 'R2 (Sepeda Motor)', 'R4' => 'R4 (Mobil)', 'lainnya' => 'Lainnya']" required />
            <x-input name="merk" label="Merk" :value="$pengajuan->merk" required />
            <x-input name="tipe" label="Tipe" :value="$pengajuan->tipe" required />
            <x-input name="tahun" label="Tahun" type="number" :value="$pengajuan->tahun" min="1950" :max="date('Y')" required />
            <x-input name="warna" label="Warna" :value="$pengajuan->warna" required />
            <x-input name="nomor_rangka" label="Nomor Rangka" :value="$pengajuan->nomor_rangka" class="font-mono uppercase" required />
            <x-input name="nomor_mesin" label="Nomor Mesin" :value="$pengajuan->nomor_mesin" class="font-mono uppercase" required />
            <div class="sm:col-span-2">
                <x-input name="nomor_bpkb" label="Nomor BPKB (Opsional)" :value="$pengajuan->nomor_bpkb" class="font-mono uppercase" />
            </div>
        </div>

        <div class="space-y-4 pt-2 border-t border-[#E5E7EB]">
            <h2 class="text-[18px] font-bold text-[#0B1F3A]">Ganti Dokumen (Opsional Jika Sudah Sesuai)</h2>
            <div class="space-y-4">
                @foreach(\App\Models\Berkas::REQUIRED_TYPES as $docType)
                    <x-file-upload :name="$docType" :label="\App\Models\Berkas::labelForType($docType)" />
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button :href="route('user.pengajuan.show', $pengajuan)" variant="secondary">Batal</x-button>
            <x-button type="submit" variant="primary" :loading="true">Simpan dan Ajukan Ulang</x-button>
        </div>
    </form>
</div>
<script>
(() => {
    const form = document.getElementById('pengajuan-edit-form');
    if (!form) return;
    const key = 'pengajuan_edit_draft_{{ $pengajuan->id }}';
    const hasOld = @json(count(old()) > 0);
    if (!hasOld) {
        try {
            const raw = localStorage.getItem(key);
            if (raw) {
                const data = JSON.parse(raw);
                Object.entries(data).forEach(([name, val]) => {
                    const el = form.elements.namedItem(name);
                    if (el && el.type !== 'file' && el.type !== 'hidden' && el.type !== 'password') {
                        el.value = val;
                    }
                });
            }
        } catch (e) {}
    }
    const save = () => {
        try {
            const data = {};
            Array.from(form.elements).forEach((el) => {
                if (el.name && el.type !== 'file' && el.type !== 'hidden' && el.type !== 'password' && el.type !== 'submit') {
                    data[el.name] = el.value;
                }
            });
            localStorage.setItem(key, JSON.stringify(data));
        } catch (e) {}
    };
    form.addEventListener('input', save);
    form.addEventListener('change', save);
})();
</script>
@endsection
