@props([
    'type' => 'button',
    'variant' => 'primary',
    'fullWidth' => true,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-base font-semibold transition active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60';

    $variantClasses = match ($variant) {
        'primary' => 'bg-gradient-to-r from-orange-700 to-orange-500 text-white shadow-lg shadow-orange-700/30',
        'secondary' => 'bg-slate-200 text-slate-800',
        default => 'bg-orange-600 text-white',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([
        $baseClasses,
        $variantClasses,
        'w-full' => $fullWidth,
    ]) }}
>
    {{ $slot }}
</button>
