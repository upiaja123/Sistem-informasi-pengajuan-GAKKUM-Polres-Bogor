@props([
    'id' => 'confirm-modal',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'action' => '#',
    'method' => 'POST',
    'confirmLabel' => 'Ya, Lanjutkan',
    'confirmVariant' => 'primary',
    'reasonRequired' => false,
    'reasonName' => 'reason',
    'reasonLabel' => 'Alasan',
    'reasonPlaceholder' => 'Tuliskan alasan secara jelas...',
])

<div x-data="{ open: false, reason: '', submitting: false }"
     @open-modal-{{ $id }}.window="open = true; reason = ''; submitting = false"
     @keydown.escape.window="open = false"
     class="inline-block">
    <div @click="open = true">
        {{ $trigger }}
    </div>

    <template x-teleport="body">
        <div x-show="open"
             x-cloak
             style="display: none;"
             @click.self="open = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0B1F3A]/60 text-left"
             role="dialog"
             aria-modal="true"
             aria-labelledby="{{ $id }}-title">
            <div class="w-full max-w-lg bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm p-6 space-y-4">
            <div class="space-y-1">
                <h3 id="{{ $id }}-title" class="text-[20px] font-bold text-[#1A1A1A]">{{ $title }}</h3>
                <p class="text-[15px] text-[#5B6470] max-w-[70ch]">{{ $message }}</p>
            </div>

            <form method="POST"
                  action="{{ $action }}"
                  @submit="submitting = true"
                  class="space-y-4">
                @csrf
                @if(strtoupper($method) !== 'POST')
                    @method($method)
                @endif

                {{ $slot }}

                @if($reasonRequired)
                    <div class="space-y-1.5">
                        <label for="{{ $id }}-reason" class="block text-[14px] font-bold text-[#1A1A1A]">
                            {{ $reasonLabel }} <span class="text-[#B42318]" aria-hidden="true">*</span>
                        </label>
                        <textarea id="{{ $id }}-reason"
                                  name="{{ $reasonName }}"
                                  x-model="reason"
                                  required
                                  rows="3"
                                  placeholder="{{ $reasonPlaceholder }}"
                                  class="w-full px-3.5 py-2.5 bg-white border border-[#E5E7EB] rounded-[8px] text-[15px] text-[#1A1A1A]"></textarea>
                    </div>
                @endif

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2 border-t border-[#E5E7EB]">
                    <x-button type="button" variant="secondary" @click="open = false">
                        Batal
                    </x-button>
                    <x-button type="submit"
                              :variant="$confirmVariant"
                              x-bind:disabled="submitting || ({{ $reasonRequired ? 'reason.trim().length === 0' : 'false' }})">
                        {{ $confirmLabel }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
    </template>
</div>
