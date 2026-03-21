@props([
    'eyebrow',
    'title',
    'subtitle' => null,
    'backHref' => null,
    'backLabel' => 'Back',
    'headerPaddingBottom' => 'pb-6',
    'contentPaddingTop' => 'pt-3',
    'contentOffsetClass' => '-mt-3',
    'headerId' => null,
    'infoId' => null,
])

<main {{ $attributes->class('mx-auto flex min-h-svh w-full max-w-md flex-col pb-28') }}>
    <div id="{{ $headerId }}" class="rounded-b-[2rem] bg-brand-700 px-5 pt-10 text-white shadow-lg shadow-brand-900/20 {{ $headerPaddingBottom }}">
        <div class="flex items-start justify-between gap-3">
            <div id="{{ $infoId }}" class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brand-100">{{ $eyebrow }}</p>
                <h1 class="font-display mt-1 text-2xl font-bold leading-tight text-white">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-1 text-xs text-brand-100/90">{{ $subtitle }}</p>
                @endif
            </div>
            <div class="shrink-0">
                @if ($backHref)
                    <a href="{{ $backHref }}"
                        class="rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white transition-transform active:scale-95">
                        {{ $backLabel }}
                    </a>
                @endif
            </div>
        </div>
        @isset($actions)
            <div class="mt-2">{{ $actions }}</div>
        @endisset
    </div>

    <div class="px-4 {{ $contentOffsetClass }} {{ $contentPaddingTop }}">
        {{ $slot }}
    </div>
</main>
