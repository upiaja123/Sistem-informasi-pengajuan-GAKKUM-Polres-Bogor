@props([
    'steps' => [],
    'current' => 1,
])

<nav aria-label="Tahapan Pengajuan" class="bg-white border border-[#E5E7EB] rounded-[8px] p-4">
    <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach($steps as $index => $label)
            @php
                $stepNum = $index + 1;
                $isCurrent = $stepNum === (int) $current;
                $isDone = $stepNum < (int) $current;
            @endphp
            <li @if($isCurrent) aria-current="step" @endif
                class="flex items-center gap-3 p-2.5 rounded-[8px] border {{ $isCurrent ? 'border-[#0B1F3A] bg-[#F5F7FA]' : ($isDone ? 'border-[#137333] bg-[#ECFDF5]' : 'border-[#E5E7EB] bg-white') }}">
                <span class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[14px] font-bold shrink-0 {{ $isCurrent ? 'bg-[#0B1F3A] text-white' : ($isDone ? 'bg-[#137333] text-white' : 'bg-[#F5F7FA] text-[#5B6470] border border-[#E5E7EB]') }}">
                    {{ $stepNum }}
                </span>
                <span class="text-[14px] font-bold {{ $isCurrent ? 'text-[#0B1F3A]' : ($isDone ? 'text-[#137333]' : 'text-[#5B6470]') }}">
                    {{ $label }}
                </span>
            </li>
        @endforeach
    </ol>
</nav>
