@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'helper' => null,
    'required' => false,
    'id' => null,
])

@php
    $inputId = $id ?? $name;
    $hasError = $errors->has($name);
    $resolvedValue = old($name, $value);
@endphp

<div class="space-y-1.5">
    <label for="{{ $inputId }}" class="block text-[14px] font-bold text-[#1A1A1A]">
        {{ $label }}
        @if($required)
            <span class="text-[#B42318]" aria-hidden="true">*</span>
            <span class="sr-only">(wajib diisi)</span>
        @endif
    </label>

    @if($type === 'textarea')
        <textarea id="{{ $inputId }}"
                  name="{{ $name }}"
                  @if($required) required @endif
                  @if($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif($helper) aria-describedby="{{ $inputId }}-helper" @endif
                  {{ $attributes->merge([
                      'class' => 'w-full min-h-[88px] px-3.5 py-2.5 bg-white border rounded-[8px] text-[16px] text-[#1A1A1A] placeholder-[#5B6470] transition ' . ($hasError ? 'border-[#B42318]' : 'border-[#E5E7EB] focus:border-[#0B1F3A]')
                  ]) }}>{{ $resolvedValue }}</textarea>
    @else
        <input id="{{ $inputId }}"
               name="{{ $name }}"
               type="{{ $type }}"
               value="{{ $resolvedValue }}"
               @if($required) required @endif
               @if($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif($helper) aria-describedby="{{ $inputId }}-helper" @endif
               {{ $attributes->merge([
                   'class' => 'w-full min-h-[44px] px-3.5 py-2 bg-white border rounded-[8px] text-[16px] text-[#1A1A1A] placeholder-[#5B6470] transition ' . ($hasError ? 'border-[#B42318]' : 'border-[#E5E7EB] focus:border-[#0B1F3A]')
               ]) }}>
    @endif

    @if($helper)
        <p id="{{ $inputId }}-helper" class="text-[13px] text-[#5B6470]">{{ $helper }}</p>
    @endif

    @error($name)
        <p id="{{ $inputId }}-error" class="text-[13px] font-bold text-[#B42318]" role="alert">{{ $message }}</p>
    @enderror
</div>
