@extends('layouts.app')

@section('title', 'Reports — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<main class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-6 pt-12">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-orange-200/70">Reports</p>
        <div class="mt-1 flex items-center justify-between gap-3">
            <h1 style="font-family:'Playfair Display',serif;" class="text-2xl font-extrabold leading-tight text-white">
                Analytics
            </h1>
            <a href="{{ route('dashboard') }}"
               class="rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white active:scale-95 transition-transform">
                Back
            </a>
        </div>
        <p class="mt-2 max-w-xs text-xs leading-relaxed text-orange-100/90">
            Performance snapshot for sales, returns, utang, and top items.
        </p>
    </div>

    <div class="px-4 pt-3">
        <div class="mb-3 grid grid-cols-3 gap-2">
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Today Net</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">₱{{ number_format($todayNet ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Month Net</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">₱{{ number_format($monthNet ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Txn Month</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $monthTransactions ?? 0 }}</p>
            </div>
        </div>

        <div class="mb-3 grid grid-cols-2 gap-2">
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Collections</p>
                <p class="mt-1 text-sm font-extrabold text-emerald-700">₱{{ number_format($collectionsMonth ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Active Utang</p>
                <p class="mt-1 text-sm font-extrabold text-orange-700">₱{{ number_format($activeUtangBalance ?? 0, 2) }}</p>
            </div>
        </div>

        <section class="mb-3 overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="border-b border-zinc-100 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">7-Day Trend (Net)</h2>
            </div>
            <div class="divide-y divide-zinc-100">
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
            </div>
        </section>

        <section class="mb-3 overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="border-b border-zinc-100 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">Top Selling Items (This Month)</h2>
            </div>
            <div class="divide-y divide-zinc-100">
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
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="border-b border-zinc-100 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">Low Stock Watch</h2>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse ($lowStockItems as $item)
                    <div class="flex items-center justify-between px-4 py-2.5">
                        <p class="text-sm font-semibold text-zinc-900">{{ $item->name }}</p>
                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-bold text-red-600">{{ $item->stock }} left</span>
                    </div>
                @empty
                    <div class="px-4 py-4 text-center text-xs text-zinc-400">No low stock items right now.</div>
                @endforelse
            </div>
        </section>
    </div>
</main>
<x-mobile-bottom-nav />
@endsection
