@extends('layouts.app')

@section('title', 'Price List — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<x-ui.seasonal-effects
    header-selector="#settingsPricesHeader"
    info-selector="#settingsPricesHeaderInfo"
/>

<x-ui.mobile-page
    eyebrow="Settings"
    title="Price History"
    subtitle="Review all item price updates and change notes."
    :back-href="route('settings.index')"
    headerId="settingsPricesHeader"
    infoId="settingsPricesHeaderInfo"
>
        <div class="mb-3 grid grid-cols-3 gap-2">
            <x-ui.stat-card label="Entries" :value="$priceHistories->count()" />
            <x-ui.stat-card label="Initial" :value="$priceHistories->whereNull('old_price')->count()" />
            <x-ui.stat-card label="Updates" :value="$priceHistories->whereNotNull('old_price')->count()" />
        </div>

        <div class="mb-2">
            <input id="priceHistorySearchInput" type="search" placeholder="Search item or note..."
                class="w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 outline-none" />
        </div>

        <x-ui.section-card title="Recent Changes">
            <div id="priceHistoryList" class="divide-y divide-zinc-100">
            @forelse ($priceHistories as $history)
                @php
                    $isInitial = is_null($history->old_price);
                    $delta = $isInitial ? 0 : ((float) $history->new_price - (float) $history->old_price);
                    $isUp = $delta > 0;
                    $isDown = $delta < 0;
                @endphp
                <div class="price-history-row px-4 py-3"
                    data-search="{{ strtolower($history->item->name . ' ' . ($history->note ?? '') . ' ' . number_format($history->new_price, 2)) }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-zinc-800">{{ $history->item->name }}</p>
                            <p class="text-[11px] text-zinc-500">{{ $history->changed_at?->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-extrabold text-zinc-900">₱{{ number_format($history->new_price, 2) }}</p>
                            <p class="text-[11px] text-zinc-500">
                                @if (is_null($history->old_price))
                                    Initial
                                @else
                                    from ₱{{ number_format($history->old_price, 2) }}
                                @endif
                            </p>
                        </div>
                    </div>

                    @if (!$isInitial)
                        <div class="mt-1">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold
                                {{ $isUp ? 'bg-emerald-100 text-emerald-700' : ($isDown ? 'bg-red-100 text-red-700' : 'bg-zinc-100 text-zinc-600') }}">
                                @if ($isUp)
                                    +₱{{ number_format(abs($delta), 2) }}
                                @elseif ($isDown)
                                    -₱{{ number_format(abs($delta), 2) }}
                                @else
                                    No change
                                @endif
                            </span>
                        </div>
                    @endif

                    @if ($history->note)
                        <p class="mt-1 rounded-lg bg-zinc-50 px-2 py-1 text-[11px] text-zinc-500">{{ $history->note }}</p>
                    @endif
                </div>
            @empty
                <div class="px-4 py-6 text-center text-sm text-zinc-500">No price history yet.</div>
            @endforelse
            </div>
            <div id="priceHistoryEmptyFiltered" class="hidden px-4 py-6 text-center text-sm text-zinc-400">
                No matching history found.
            </div>
        </x-ui.section-card>
</x-ui.mobile-page>

<x-mobile-bottom-nav />
@endsection

@push('scripts')
<script>
$(function () {
    const $search = $('#priceHistorySearchInput');
    const $rows = $('#priceHistoryList .price-history-row');
    const $emptyFiltered = $('#priceHistoryEmptyFiltered');

    function filterHistory() {
        const q = String($search.val() || '').toLowerCase().trim();
        let visible = 0;

        $rows.each(function () {
            const $row = $(this);
            const text = String($row.data('search') || '').toLowerCase();
            const match = q === '' || text.includes(q);
            $row.toggleClass('hidden', !match);
            if (match) visible += 1;
        });

        $emptyFiltered.toggleClass('hidden', !(q !== '' && visible === 0));
    }

    $search.on('input', filterHistory);
});
</script>
@endpush
