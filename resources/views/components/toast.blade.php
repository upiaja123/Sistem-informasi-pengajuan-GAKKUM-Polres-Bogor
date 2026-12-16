@php
    $toastType = null;
    $toastMessage = null;

    if (session('success')) {
        $toastType = 'success';
        $toastMessage = session('success');
    } elseif (session('error')) {
        $toastType = 'danger';
        $toastMessage = session('error');
    } elseif ($errors->any()) {
        $toastType = 'danger';
        $toastMessage = $errors->first();
    } elseif (session('warning')) {
        $toastType = 'warning';
        $toastMessage = session('warning');
    } elseif (session('status')) {
        $toastType = 'info';
        $toastMessage = session('status');
    }

    if (is_string($toastMessage) && $toastMessage !== '' && $toastType === 'danger') {
        $technicalPatterns = [
            'SQLSTATE',
            'Exception',
            'Illuminate\\',
            'App\\',
            'vendor/',
            'vendor\\',
            'Stack trace',
            'C:\\',
            '/var/',
            '/home/',
            'Call to undefined',
            'Trying to access',
            'Undefined ',
            'syntax error',
            'file_get_contents(',
        ];

        $isTechnical = false;
        foreach ($technicalPatterns as $pattern) {
            if (stripos($toastMessage, $pattern) !== false) {
                $isTechnical = true;
                break;
            }
        }

        if ($isTechnical || str_starts_with($toastMessage, 'validation.')) {
            $toastMessage = 'Terjadi kendala saat memproses permintaan. Silakan periksa kembali data yang Anda masukkan atau coba beberapa saat lagi.';
        } else {
            $fieldLabels = [
                'nama_pemilik' => 'Nama Pemilik',
                'no_hp' => 'Nomor HP / WhatsApp',
                'no_pol' => 'Nomor Polisi',
                'nomor_rangka' => 'Nomor Rangka',
                'nomor_mesin' => 'Nomor Mesin',
                'nomor_bpkb' => 'Nomor BPKB',
                'email_code' => 'Kode Verifikasi Email',
                'otp_code' => 'Kode OTP WhatsApp',
                'surat_tidak_terdaftar_tilang' => 'Surat Tidak Terdaftar Tilang',
                'foto_bpkb' => 'Foto BPKB',
                'foto_ktp' => 'Foto KTP',
                'foto_kk' => 'Foto KK',
                'signature_image' => 'Gambar Tanda Tangan',
                'jabatan_blok' => 'Blok Jabatan',
                'valid_from' => 'Tanggal Mulai Berlaku',
                'valid_to' => 'Tanggal Berakhir',
                'tanggal_surat' => 'Tanggal Surat',
                'penandatangan_id' => 'Penandatangan',
                'revoke_reason' => 'Alasan Pencabutan',
            ];
            $toastMessage = str_replace(array_keys($fieldLabels), array_values($fieldLabels), $toastMessage);
        }
    }
@endphp

@if($toastMessage)
<div x-data="{
        show: true,
        type: '{{ $toastType ?? 'info' }}',
        message: @js($toastMessage ?? ''),
        init() {
            setTimeout(() => this.show = false, 7000);
        }
     }"
     x-show="show"
     x-cloak
     role="alert"
     aria-live="assertive"
     class="fixed top-4 right-4 z-50 max-w-md w-[calc(100%-2rem)]">
    <div :class="{
            'border-[#137333] bg-[#ECFDF5] text-[#137333]': type === 'success',
            'border-[#B42318] bg-[#FEF2F2] text-[#B42318]': type === 'danger',
            'border-[#B54708] bg-[#FEF3C7] text-[#B54708]': type === 'warning',
            'border-[#1D4ED8] bg-[#EFF6FF] text-[#1D4ED8]': type === 'info'
         }"
         class="flex items-start justify-between gap-3 p-4 rounded-[8px] border shadow-md">
        <div class="space-y-0.5">
            <p class="text-[12px] font-bold uppercase tracking-wider"
               x-text="type === 'danger' ? 'Gagal / Kesalahan' : (type === 'warning' ? 'Peringatan' : (type === 'success' ? 'Berhasil' : 'Informasi'))"></p>
            <p class="text-[14px] font-bold" x-text="message"></p>
        </div>
        <button type="button"
                @click="show = false"
                aria-label="Tutup pemberitahuan"
                class="min-h-[32px] min-w-[32px] inline-flex items-center justify-center rounded-[8px] hover:bg-black/5 shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>
@endif
