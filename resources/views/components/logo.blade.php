@props([
    'size' => 'md',
    'alt' => 'Logo Kepolisian Negara Republik Indonesia',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'h-10 w-10',
        'lg' => 'h-16 w-16',
        'xl' => 'h-20 w-20',
        default => 'h-12 w-12',
    };
@endphp

<img src="{{ asset('images/logo/polri.png') }}"
     alt="{{ $alt }}"
     {{ $attributes->merge(['class' => $sizeClasses . ' object-contain shrink-0']) }}>
