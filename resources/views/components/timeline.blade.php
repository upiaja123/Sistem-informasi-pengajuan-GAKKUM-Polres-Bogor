@props([
    'items' => [],
])

<ol class="relative border-l-2 border-[#E5E7EB] ml-3 space-y-5 py-1">
    @forelse($items as $item)
        <li class="pl-6 relative">
            <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 border-white {{ !empty($item['active']) ? 'bg-[#0B1F3A]' : 'bg-[#5B6470]' }}"></span>
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-[15px] font-bold text-[#1A1A1A]">{{ $item['title'] }}</p>
                    @if(!empty($item['status']))
                        <x-status-badge :status="$item['status']" />
                    @endif
                </div>
                @if(!empty($item['time']))
                    <p class="text-[13px] text-[#5B6470]">{{ $item['time'] }}</p>
                @endif
                @if(!empty($item['note']))
                    <p class="text-[14px] text-[#1A1A1A] max-w-[70ch]">{{ $item['note'] }}</p>
                @endif
            </div>
        </li>
    @empty
        <li class="pl-6 text-[14px] text-[#5B6470]">Belum ada riwayat status.</li>
    @endforelse
</ol>
