@props([
    'type' => 'button',
    'variant' => 'primary',
    'fullWidth' => true,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-base font-semibold transition active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60';

    $variantClasses = match ($variant) {
        'primary' => 'bg-brand-700 text-white shadow-lg shadow-brand-900/20',
        'secondary' => 'bg-slate-200 text-slate-800',
        default => 'bg-brand-600 text-white',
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
