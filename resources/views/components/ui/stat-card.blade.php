@props([
    'label',
    'value',
    'valueId' => null,
    'valueClass' => 'text-zinc-900',
])

<div {{ $attributes->class('rounded-2xl bg-white p-3 shadow-sm shadow-black/5') }}>
    <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">{{ $label }}</p>
    <p @if ($valueId) id="{{ $valueId }}" @endif class="mt-1 text-sm font-extrabold {{ $valueClass }}">{{ $value }}</p>
</div>
