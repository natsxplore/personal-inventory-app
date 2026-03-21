@extends('layouts.app')

@section('title', 'Sales — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<main class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-6 pt-12">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-orange-200/70">Sales</p>
        <div class="mt-1 flex items-center justify-between gap-3">
            <h1 style="font-family:'Playfair Display',serif;" class="text-2xl font-extrabold leading-tight text-white">
                Sales Ledger
            </h1>
            <div class="flex gap-2 shrink-0">
                <a href="{{ route('sales.create') }}"
                    class="flex items-center gap-1 rounded-xl bg-white px-3 py-2 text-[11px] font-bold text-orange-700 active:scale-95 transition-transform shadow-sm">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    New Sale
                </a>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-1 rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white active:scale-95 transition-transform">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                    Back
                </a>
            </div>
        </div>
        <p class="mt-2 max-w-xs text-xs leading-relaxed text-orange-100/90">
            Review recent transactions, monitor daily performance, and inspect sold items per invoice.
        </p>
    </div>

    <div class="px-4 pt-2">
        <div class="mb-3 grid grid-cols-4 gap-2">
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Gross</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">₱{{ number_format($todayGross ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Returns</p>
                <p class="mt-1 text-sm font-extrabold text-red-600">₱{{ number_format($todayReturns ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Net</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">₱{{ number_format($todayNet ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Txns</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $todayTransactions ?? 0 }}</p>
            </div>
        </div>

        <div class="mb-2 flex gap-2">
            <input id="salesSearchInput" type="search" placeholder="Search invoice or customer..."
                class="flex-1 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm outline-none" />
            <select id="salesDateFilter" class="rounded-xl border border-zinc-200 bg-white px-2 py-2 text-sm outline-none">
                <option value="">All</option>
                <option value="today">Today</option>
                <option value="month">This month</option>
            </select>
        </div>

        <div id="salesList" class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="grid grid-cols-[1.2fr_1fr_1fr_0.8fr] gap-2 border-b border-zinc-100 px-3 py-2 text-[10px] font-bold uppercase tracking-wide text-zinc-400">
                <span>Invoice</span>
                <span class="text-right">Total</span>
                <span class="text-right">Date</span>
                <span class="text-right">Items</span>
            </div>
            @forelse ($sales as $sale)
                <article class="sale-row border-b border-zinc-100 px-3 py-2 last:border-b-0"
                    data-search="{{ strtolower('sale #'.$sale->id.' '.($sale->customer_name ?? 'walk-in')) }}"
                    data-date="{{ optional($sale->sold_at)->format('Y-m-d') }}"
                    data-month="{{ optional($sale->sold_at)->format('Y-m') }}">
                    <div class="grid grid-cols-[1.2fr_1fr_1fr_0.8fr] gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-zinc-900">Sale #{{ $sale->id }}</p>
                            <p class="truncate text-[11px] text-zinc-500">{{ $sale->customer_name ?: 'Walk-in customer' }}</p>
                        </div>
                        <p class="text-right text-sm font-extrabold text-zinc-900">₱{{ number_format($sale->total, 2) }}</p>
                        <p class="text-right text-[11px] text-zinc-500">{{ optional($sale->sold_at)->format('M d, h:i A') }}</p>
                        <p class="text-right text-[11px] font-semibold text-orange-700">{{ $sale->items->sum('quantity') }}</p>
                    </div>
                    @if ($sale->items->isNotEmpty())
                        <div class="mt-2 rounded-xl bg-zinc-50 px-2.5 py-2">
                            <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Items</p>
                            <div class="space-y-1">
                                @foreach ($sale->items as $item)
                                    <div class="flex items-center justify-between text-[11px] text-zinc-600">
                                        <span>{{ $item->item_name }} x{{ $item->quantity }}</span>
                                        <span>₱{{ number_format($item->line_total, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>
            @empty
                <div class="px-4 py-6 text-center text-xs text-zinc-400">No sales transactions yet.</div>
            @endforelse
        </div>
    </div>
</main>
<x-mobile-bottom-nav />
@endsection

@push('scripts')
<script>
$(function () {
    const $search = $('#salesSearchInput');
    const $dateFilter = $('#salesDateFilter');

    function filterSalesRows() {
        const q = String($search.val() || '').toLowerCase().trim();
        const filter = String($dateFilter.val() || '');
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        const todayStr = `${yyyy}-${mm}-${dd}`;
        const monthStr = `${yyyy}-${mm}`;

        $('#salesList .sale-row').each(function () {
            const $row = $(this);
            const haystack = String($row.data('search') || '').toLowerCase();
            const rowDate = String($row.data('date') || '');
            const rowMonth = String($row.data('month') || '');

            const matchSearch = q === '' || haystack.includes(q);
            const matchDate = filter === ''
                || (filter === 'today' && rowDate === todayStr)
                || (filter === 'month' && rowMonth === monthStr);

            $row.toggleClass('hidden', !(matchSearch && matchDate));
        });
    }

    $search.on('input', filterSalesRows);
    $dateFilter.on('change', filterSalesRows);
    filterSalesRows();
});
</script>
@endpush
