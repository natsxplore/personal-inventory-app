@extends('layouts.app')

@section('title', 'Price List — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<main class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-6 pt-12">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-orange-200/70">Settings</p>
        <div class="mt-1 flex items-center justify-between gap-3">
            <div>
                <h1 style="font-family:'Playfair Display',serif;" class="text-2xl font-extrabold leading-tight text-white">
                    Price History
                </h1>
                <p class="mt-1 text-[11px] text-orange-100/90">
                    Review all item price updates and change notes.
                </p>
            </div>
            <a href="{{ route('settings.index') }}"
               class="rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white active:scale-95 transition-transform">
                Back
            </a>
        </div>
    </div>

    <div class="px-4 pt-3">
        <div class="mb-3 grid grid-cols-3 gap-2">
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Entries</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $priceHistories->count() }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Initial</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $priceHistories->whereNull('old_price')->count() }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Updates</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $priceHistories->whereNotNull('old_price')->count() }}</p>
            </div>
        </div>

        <div class="mb-2">
            <input id="priceHistorySearchInput" type="search" placeholder="Search item or note..."
                class="w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 outline-none" />
        </div>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="border-b border-zinc-100 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">Recent Changes</h2>
            </div>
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
        </section>
    </div>
</main>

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
