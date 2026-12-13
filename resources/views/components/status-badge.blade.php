@props([
    'status',
])

@php
    $normalized = strtolower(trim((string) $status));

    $map = [
        'diajukan' => [
            'label' => 'Diajukan',
            'classes' => 'bg-[#EFF6FF] text-[#1D4ED8] border-[#BFDBFE]',
        ],
        'perbaikan_berkas' => [
            'label' => 'Perbaikan Berkas',
            'classes' => 'bg-[#FEF3C7] text-[#B54708] border-[#FDE68A]',
        ],
        'dalam_verifikasi' => [
            'label' => 'Dalam Verifikasi',
            'classes' => 'bg-[#EFF6FF] text-[#0B1F3A] border-[#BFDBFE]',
        ],
        'register_terdaftar' => [
            'label' => 'Register Terdaftar',
            'classes' => 'bg-[#FEF2F2] text-[#B42318] border-[#FECACA]',
        ],
        'register_tidak_terdaftar' => [
            'label' => 'Register Tidak Terdaftar',
            'classes' => 'bg-[#ECFDF5] text-[#137333] border-[#A7F3D0]',
        ],
        'siap_terbit' => [
            'label' => 'Siap Terbit',
            'classes' => 'bg-[#FEF9C3] text-[#0B1F3A] border-[#C9A227]',
        ],
        'diterbitkan' => [
            'label' => 'Diterbitkan',
            'classes' => 'bg-[#ECFDF5] text-[#137333] border-[#A7F3D0]',
        ],
        'aktif' => [
            'label' => 'Aktif',
            'classes' => 'bg-[#ECFDF5] text-[#137333] border-[#A7F3D0]',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'classes' => 'bg-[#FEF2F2] text-[#B42318] border-[#FECACA]',
        ],
        'dicabut' => [
            'label' => 'Dicabut',
            'classes' => 'bg-[#FEF2F2] text-[#B42318] border-[#FECACA]',
        ],
    ];

    $meta = $map[$normalized] ?? [
        'label' => ucfirst(str_replace('_', ' ', $normalized)),
        'classes' => 'bg-[#F5F7FA] text-[#1A1A1A] border-[#E5E7EB]',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-1 rounded-[8px] border text-[13px] font-bold leading-none whitespace-nowrap ' . $meta['classes']]) }}>
    {{ $meta['label'] }}
</span>
