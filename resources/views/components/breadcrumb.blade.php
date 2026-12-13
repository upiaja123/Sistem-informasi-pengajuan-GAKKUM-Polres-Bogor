@props([
    'items' => [],
])

<nav aria-label="Breadcrumb" class="mb-4">
    <ol class="flex flex-wrap items-center gap-2 text-[13px] text-[#5B6470]">
        @foreach($items as $index => $item)
            @if($index > 0)
                <li aria-hidden="true">/</li>
            @endif
            <li>
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-[#0B1F3A] hover:underline">{{ $item['label'] }}</a>
                @else
                    <span class="font-bold text-[#1A1A1A]" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
