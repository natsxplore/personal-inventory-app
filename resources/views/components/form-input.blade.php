@props([
    'id',
    'name',
    'type' => 'text',
    'label',
    'placeholder' => '',
    'icon' => null,
    'value' => '',
    'autocomplete' => null,
    'inputmode' => null,
    'required' => false,
    'rightSlot' => null,
    'showError' => true,
])

@php
    $hasIcon = filled($icon);
    $hasRightSlot = filled($rightSlot);
@endphp

<div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <div class="relative">
        @if ($hasIcon)
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-base text-slate-400">{!! $icon !!}</span>
        @endif
        <input
            id="{{ $id }}"
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if($inputmode) inputmode="{{ $inputmode }}" @endif
            @if($required) required @endif
            {{ $attributes->class([
                'w-full rounded-xl border border-slate-300 bg-white py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-100',
                'pl-10' => $hasIcon,
                'pl-4' => !$hasIcon,
                'pr-10' => $hasRightSlot,
                'pr-4' => !$hasRightSlot,
            ]) }}
        />

        @if ($hasRightSlot)
            {!! $rightSlot !!}
        @endif
    </div>

    @if($showError)
        @error($name)
            <span class="mt-1 block text-xs font-medium text-orange-700">{{ $message }}</span>
        @enderror
    @endif
</div>
