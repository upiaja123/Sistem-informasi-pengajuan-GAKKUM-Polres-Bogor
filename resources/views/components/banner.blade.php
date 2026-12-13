@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $styles = match ($variant) {
        'success' => 'bg-[#ECFDF5] border-[#137333] text-[#137333]',
        'warning' => 'bg-[#FEF3C7] border-[#B54708] text-[#B54708]',
        'danger' => 'bg-[#FEF2F2] border-[#B42318] text-[#B42318]',
        default => 'bg-[#EFF6FF] border-[#1D4ED8] text-[#1D4ED8]',
    };
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'p-4 rounded-[8px] border ' . $styles]) }}>
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            @if($variant === 'danger' || $variant === 'warning')
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            @elseif($variant === 'success')
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            @else
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            @endif
        </svg>
        <div class="space-y-1 text-[14px] max-w-[70ch]">
            @if($title)
                <p class="font-bold">{{ $title }}</p>
            @endif
            <div class="text-[#1A1A1A] font-normal">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
