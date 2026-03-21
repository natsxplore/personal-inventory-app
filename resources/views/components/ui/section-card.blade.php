@props([
    'title' => null,
    'bodyClass' => '',
])

<section {{ $attributes->class('overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5') }}>
    @if ($title)
        <div class="border-b border-zinc-100 px-4 py-2.5">
            <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">{{ $title }}</h2>
        </div>
    @endif
    <div class="{{ $bodyClass }}">
        {{ $slot }}
    </div>
</section>
