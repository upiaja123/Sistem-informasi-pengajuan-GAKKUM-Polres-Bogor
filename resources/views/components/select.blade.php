@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'placeholder' => 'Pilih salah satu...',
    'helper' => null,
    'required' => false,
    'searchable' => false,
    'id' => null,
])

@php
    $selectId = $id ?? $name;
    $hasError = $errors->has($name);
    $selected = (string) old($name, $value ?? '');
@endphp

<div class="space-y-1.5" @if($searchable) x-data="{ query: '' }" @endif>
    <label for="{{ $selectId }}" class="block text-[14px] font-bold text-[#1A1A1A]">
        {{ $label }}
        @if($required)
            <span class="text-[#B42318]" aria-hidden="true">*</span>
            <span class="sr-only">(wajib diisi)</span>
        @endif
    </label>

    @if($searchable)
        <input type="search"
               x-model="query"
               placeholder="Cari {{ strtolower($label) }}..."
               aria-label="Cari {{ $label }}"
               class="w-full min-h-[44px] px-3.5 py-2 bg-[#F5F7FA] border border-[#E5E7EB] rounded-[8px] text-[14px] text-[#1A1A1A] mb-1.5">
    @endif

    <select id="{{ $selectId }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($hasError) aria-invalid="true" aria-describedby="{{ $selectId }}-error" @endif
            {{ $attributes->merge([
                'class' => 'w-full min-h-[44px] px-3.5 py-2 bg-white border rounded-[8px] text-[16px] text-[#1A1A1A] ' . ($hasError ? 'border-[#B42318]' : 'border-[#E5E7EB] focus:border-[#0B1F3A]')
            ]) }}>
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $optValue => $optLabel)
            <option value="{{ $optValue }}"
                    @if($selected === (string) $optValue) selected @endif
                    @if($searchable) x-show="query === '' || '{{ strtolower((string) $optLabel) }}'.includes(query.toLowerCase())" @endif>
                {{ $optLabel }}
            </option>
        @endforeach
        {{ $slot }}
    </select>

    @if($helper)
        <p class="text-[13px] text-[#5B6470]">{{ $helper }}</p>
    @endif

    @error($name)
        <p id="{{ $selectId }}-error" class="text-[13px] font-bold text-[#B42318]" role="alert">{{ $message }}</p>
    @enderror
</div>
