@props([
    'href' => '#',
    'title',
    'description' => null,
    'badge' => null,
    'iconBgClass' => 'bg-brand-100',
    'iconColorClass' => 'text-brand-700',
    'bordered' => true,
    'arrowClass' => 'text-zinc-300',
])

<a href="{{ $href }}"
    class="flex items-center gap-3 px-4 py-3.5 transition-colors active:bg-brand-50 {{ $bordered ? 'border-b border-brand-50' : '' }}">
    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $iconBgClass }}">
        <span class="{{ $iconColorClass }}">{{ $slot }}</span>
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-sm font-semibold text-zinc-900">{{ $title }}</p>
        @if ($description)
            <p class="text-xs text-zinc-400">{{ $description }}</p>
        @endif
    </div>
    @if (filled($badge))
        <span class="rounded-full bg-brand-100 px-2 py-0.5 text-[10px] font-bold text-brand-700">{{ $badge }}</span>
    @endif
    <svg class="h-4 w-4 {{ $arrowClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M9 18l6-6-6-6" />
    </svg>
</a>
