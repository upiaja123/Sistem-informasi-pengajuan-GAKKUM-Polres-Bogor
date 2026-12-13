@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia saat ini.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="py-12 px-6 text-center space-y-3">
    <div class="mx-auto w-12 h-12 rounded-[8px] bg-[#F5F7FA] border border-[#E5E7EB] flex items-center justify-center text-[#5B6470]">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
    </div>
    <h3 class="text-[18px] font-bold text-[#1A1A1A]">{{ $title }}</h3>
    <p class="text-[14px] text-[#5B6470] max-w-[55ch] mx-auto">{{ $description }}</p>
    @if($actionLabel && $actionUrl)
        <div class="pt-2">
            <x-button :href="$actionUrl" variant="primary">{{ $actionLabel }}</x-button>
        </div>
    @endif
</div>
