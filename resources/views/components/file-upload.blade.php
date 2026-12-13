@props([
    'name',
    'label',
    'helper' => 'Format yang diterima: PDF, JPG, atau PNG. Ukuran maksimal 5 MB.',
    'accept' => '.pdf,.jpg,.jpeg,.png',
    'maxMb' => 5,
    'required' => false,
    'id' => null,
])

@php
    $inputId = $id ?? $name;
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5"
     x-data="{
        dragging: false,
        fileName: '',
        fileSize: '',
        fileType: '',
        clientError: '',
        maxBytes: {{ (int) $maxMb * 1024 * 1024 }},
        allowedTypes: ['application/pdf', 'image/jpeg', 'image/png'],
        handleFile(file) {
            this.clientError = '';
            if (!file) {
                this.fileName = '';
                this.fileSize = '';
                this.fileType = '';
                return;
            }
            if (!this.allowedTypes.includes(file.type) && !/\.(pdf|jpe?g|png)$/i.test(file.name)) {
                this.clientError = 'Tipe berkas tidak diizinkan. Gunakan PDF, JPG, atau PNG.';
                this.$refs.fileInput.value = '';
                this.fileName = '';
                return;
            }
            if (file.size > this.maxBytes) {
                this.clientError = 'Ukuran berkas melebihi batas maksimal {{ $maxMb }} MB.';
                this.$refs.fileInput.value = '';
                this.fileName = '';
                return;
            }
            this.fileName = file.name;
            this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
            this.fileType = file.type || 'Berkas valid';
        }
     }">
    <label for="{{ $inputId }}" class="block text-[14px] font-bold text-[#1A1A1A]">
        {{ $label }}
        @if($required)
            <span class="text-[#B42318]" aria-hidden="true">*</span>
            <span class="sr-only">(wajib diisi)</span>
        @endif
    </label>

    <div @dragover.prevent="dragging = true"
         @dragleave.prevent="dragging = false"
         @drop.prevent="dragging = false; if ($event.dataTransfer.files.length) { $refs.fileInput.files = $event.dataTransfer.files; handleFile($event.dataTransfer.files[0]); }"
         :class="dragging ? 'border-[#0B1F3A] bg-[#F5F7FA]' : 'border-[#E5E7EB] bg-white'"
         class="relative border-2 border-dashed rounded-[8px] p-4 transition">
        <input x-ref="fileInput"
               id="{{ $inputId }}"
               name="{{ $name }}"
               type="file"
               accept="{{ $accept }}"
               @change="handleFile($event.target.files[0])"
               class="sr-only">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-1">
                <p class="text-[14px] font-bold text-[#1A1A1A]" x-show="!fileName">
                    Seret dan lepas berkas di sini, atau pilih dari perangkat.
                </p>
                <div x-show="fileName" x-cloak class="text-[14px] text-[#1A1A1A]">
                    <span class="font-bold" x-text="fileName"></span>
                    <span class="text-[13px] text-[#5B6470]" x-text="' (' + fileSize + ' · ' + fileType + ')'"></span>
                </div>
                <p class="text-[13px] text-[#5B6470]">{{ $helper }}</p>
            </div>

            <button type="button"
                    @click="$refs.fileInput.click()"
                    class="min-h-[44px] px-4 py-2 rounded-[8px] border border-[#0B1F3A] bg-white hover:bg-[#F5F7FA] text-[#0B1F3A] text-[14px] font-bold shrink-0">
                Pilih Berkas
            </button>
        </div>
    </div>

    <p x-show="clientError" x-cloak x-text="clientError" class="text-[13px] font-bold text-[#B42318]" role="alert"></p>

    @error($name)
        <p class="text-[13px] font-bold text-[#B42318]" role="alert">{{ $message }}</p>
    @enderror
</div>
