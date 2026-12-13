@props([
    'loading' => false,
])

<div {{ $attributes->merge(['class' => 'bg-white border border-[#E5E7EB] rounded-[8px] shadow-sm overflow-hidden relative']) }}>
    @if($loading)
        <div class="absolute inset-0 bg-white/80 z-10 flex items-center justify-center">
            <div class="flex items-center gap-2 text-[14px] font-bold text-[#0B1F3A]">
                <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span>Memuat data...</span>
            </div>
        </div>
    @endif

    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse text-[14px]">
            @isset($head)
                <thead>
                    <tr class="bg-[#F5F7FA] border-b border-[#E5E7EB] text-[13px] font-bold uppercase text-[#5B6470]">
                        {{ $head }}
                    </tr>
                </thead>
            @endisset
            <tbody class="divide-y divide-[#E5E7EB]">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    @isset($mobile)
        <div class="md:hidden divide-y divide-[#E5E7EB]">
            {{ $mobile }}
        </div>
    @else
        <div class="md:hidden p-4 text-[14px] text-[#5B6470]">
            {{ $slot }}
        </div>
    @endisset
</div>
