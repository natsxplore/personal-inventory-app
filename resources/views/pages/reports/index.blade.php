@extends('layouts.app')

@section('title', 'Reports — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<x-ui.seasonal-effects
    header-selector="#reportsHeader"
    info-selector="#reportsHeaderInfo"
/>

<x-ui.mobile-page
    eyebrow="Reports"
    title="Analytics"
    subtitle="Performance snapshot for sales, returns, utang, and top items."
    :back-href="route('dashboard')"
    headerId="reportsHeader"
    infoId="reportsHeaderInfo"
>
        <div class="mb-3 grid grid-cols-3 gap-2">
            <x-ui.stat-card label="Today Net" :value="'₱' . number_format($todayNet ?? 0, 2)" />
            <x-ui.stat-card label="Month Net" :value="'₱' . number_format($monthNet ?? 0, 2)" />
            <x-ui.stat-card label="Trn Month" :value="$monthTransactions ?? 0" />
        </div>

        <div class="mb-3 grid grid-cols-2 gap-2">
            <x-ui.stat-card label="Collections" :value="'₱' . number_format($collectionsMonth ?? 0, 2)" valueClass="text-emerald-700" />
            <x-ui.stat-card label="Active Utang" :value="'₱' . number_format($activeUtangBalance ?? 0, 2)" valueClass="text-brand-700" />
        </div>

        <x-ui.section-card title="7-Day Trend (Net)" bodyClass="divide-y divide-zinc-100" class="mb-3">
            @forelse ($dailyTrend as $row)
                <div class="flex items-center justify-between px-4 py-2.5 text-[12px]">
                    <span class="font-semibold text-zinc-700">{{ $row->date->format('D, M d') }}</span>
                    <div class="text-right">
                        <p class="font-bold text-zinc-900">₱{{ number_format($row->net, 2) }}</p>
                        <p class="text-[11px] text-zinc-500">Gross ₱{{ number_format($row->gross, 2) }} • Return ₱{{ number_format($row->returns, 2) }}</p>
                    </div>
                </div>
            @empty
                <div class="px-4 py-4 text-center text-xs text-zinc-400">No trend data yet.</div>
            @endforelse
        </x-ui.section-card>

        <x-ui.section-card title="Top Selling Items (This Month)" bodyClass="divide-y divide-zinc-100" class="mb-3">
            @forelse ($topItems as $item)
                <div class="flex items-center justify-between px-4 py-2.5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-zinc-900">{{ $item->item_name }}</p>
                        <p class="text-[11px] text-zinc-500">{{ (int) $item->units_sold }} units</p>
                    </div>
                    <p class="text-sm font-bold text-zinc-900">₱{{ number_format($item->total_sales, 2) }}</p>
                </div>
            @empty
                <div class="px-4 py-4 text-center text-xs text-zinc-400">No sales item data yet.</div>
            @endforelse
        </x-ui.section-card>

        <x-ui.section-card title="Low Stock Watch" bodyClass="divide-y divide-zinc-100">
            @forelse ($lowStockItems as $item)
                <div class="flex items-center justify-between px-4 py-2.5">
                    <p class="text-sm font-semibold text-zinc-900">{{ $item->name }}</p>
                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-bold text-red-600">{{ $item->stock }} left</span>
                </div>
            @empty
                <div class="px-4 py-4 text-center text-xs text-zinc-400">No low stock items right now.</div>
            @endforelse
        </x-ui.section-card>
</x-ui.mobile-page>
<x-mobile-bottom-nav />
@endsection
