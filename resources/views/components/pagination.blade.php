@props([
    'paginator',
])

@if($paginator->hasPages())
    <div class="px-4 py-3 border-t border-[#E5E7EB] bg-white">
        {{ $paginator->links() }}
    </div>
@endif
