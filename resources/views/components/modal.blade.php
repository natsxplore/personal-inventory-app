@props([
    'id',
    'title' => 'Modal',
    'closeButtonId' => null,
    'maxWidth' => 'max-w-md',
])

<div id="{{ $id }}" class="fixed inset-0 z-40 hidden items-center justify-center bg-black/40 px-4 py-6">
    <div class="w-full {{ $maxWidth }} rounded-2xl bg-white p-4 shadow-xl">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">{{ $title }}</h2>
            @if ($closeButtonId)
                <button id="{{ $closeButtonId }}" type="button" class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">
                    Close
                </button>
            @endif
        </div>

        {{ $slot }}
    </div>
</div>
    