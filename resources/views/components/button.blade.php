@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'loading' => false,
])

@php
    $sizes = [
        'sm' => 'min-h-[36px] px-3 py-1.5 text-[13px]',
        'md' => 'min-h-[40px] px-4 py-2 text-[14px]',
        'icon' => 'h-9 w-9 p-0 text-[13px] shrink-0',
    ];

    $base = 'inline-flex items-center justify-center gap-1.5 rounded-[8px] font-bold transition duration-150 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer select-none ' . ($sizes[$size] ?? $sizes['md']);

    $variants = [
        'primary' => 'bg-[#0B1F3A] text-white hover:bg-[#132E54] border border-[#0B1F3A]',
        'secondary' => 'bg-white text-[#0B1F3A] border border-[#0B1F3A] hover:bg-[#F5F7FA]',
        'gold' => 'bg-[#C9A227] text-[#0B1F3A] border border-[#C9A227] hover:bg-[#B8921F]',
        'danger' => 'bg-[#B42318] text-white border border-[#B42318] hover:bg-[#911C13]',
        'link' => 'bg-transparent text-[#0B1F3A] hover:underline px-2 border border-transparent',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
            @if($loading)
                x-data="{ submitting: false }"
                @click="const f = $el.form; if (!f || f.hasAttribute('novalidate') || f.checkValidity()) { setTimeout(() => { submitting = true; }, 10); }"
                :disabled="submitting"
            @endif
            {{ $attributes->merge(['class' => $classes]) }}>
        @if($loading)
            <svg x-show="submitting" x-cloak style="display: none;" class="animate-spin h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
