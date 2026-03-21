@extends('layouts.app')

@section('title', 'Dashboard — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<x-ui.seasonal-effects />

<section class="mx-auto min-h-[100dvh] w-full max-w-md bg-[#f5f0eb] pb-24">
    <header id="dashHeader" class="rounded-b-[2rem] bg-brand-700 px-5 pb-7 pt-10 text-white shadow-lg shadow-brand-900/20">
        <div class="flex items-start justify-between gap-3">
            <div id="dashHeaderInfo">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brand-100">Today</p>
                <h1 class="mt-1 text-2xl font-bold">Sophia Store</h1>
                <p class="mt-1 text-xs text-brand-100/90">{{ now()->format('l, F j Y') }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl bg-white/20 px-3 py-2 text-xs font-semibold backdrop-blur active:scale-95 transition-transform">
                    Logout
                </button>
            </form>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-2">
            <div class="rounded-xl bg-white/15 px-3 py-2 backdrop-blur">
                <p class="text-[10px] uppercase tracking-wide text-brand-100/80">Net Sales</p>
                <p class="mt-0.5 text-sm font-bold">₱{{ number_format($netSales ?? 0, 2) }}</p>
            </div>
            <div class="rounded-xl bg-white/15 px-3 py-2 backdrop-blur">
                <p class="text-[10px] uppercase tracking-wide text-brand-100/80">Utang</p>
                <p class="mt-0.5 text-sm font-bold">{{ $activeUtangCount ?? 0 }}</p>
            </div>
            <div class="rounded-xl bg-white/15 px-3 py-2 backdrop-blur">
                <p class="text-[10px] uppercase tracking-wide text-brand-100/80">Due Today</p>
                <p class="mt-0.5 text-sm font-bold">{{ $dueTodayCount ?? 0 }}</p>
            </div>
        </div>
    </header>

    <main class="-mt-3 space-y-3 px-4">
        <div class="grid grid-cols-2 gap-2.5">
            <article class="rounded-2xl bg-white p-3.5 shadow-sm shadow-black/5 ring-1 ring-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Today's Sales</p>
                <p class="mt-1 text-lg font-extrabold text-zinc-900">₱{{ number_format($todaySales ?? 0, 2) }}</p>
            </article>
            <article class="rounded-2xl bg-white p-3.5 shadow-sm shadow-black/5 ring-1 ring-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Returns</p>
                <p class="mt-1 text-lg font-extrabold text-red-600">₱{{ number_format($todayReturns ?? 0, 2) }}</p>
            </article>
            <article class="rounded-2xl bg-white p-3.5 shadow-sm shadow-black/5 ring-1 ring-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Transactions</p>
                <p class="mt-1 text-lg font-extrabold text-zinc-900">{{ $todayTransactions ?? 0 }}</p>
            </article>
            <article class="rounded-2xl bg-white p-3.5 shadow-sm shadow-black/5 ring-1 ring-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Items Sold</p>
                <p class="mt-1 text-lg font-extrabold text-zinc-900">{{ $itemsSold ?? 0 }}</p>
            </article>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <a href="{{ route('sales.create') }}" class="flex items-center justify-center rounded-xl bg-brand-600 py-2.5 text-xs font-bold text-white shadow-sm active:scale-95 transition-transform">+ New Sale</a>
            <a href="{{ route('pautang.index') }}" class="flex items-center justify-center rounded-xl bg-brand-700 py-2.5 text-xs font-bold text-white shadow-sm active:scale-95 transition-transform">Manage Utang</a>
        </div>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">Low Stock Alerts</h2>
                <a href="{{ route('inventory.index') }}" class="text-xs font-semibold text-brand-600">See all</a>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse ($lowStockItems ?? [] as $item)
                    <div class="flex items-center justify-between px-4 py-2.5">
                        <div>
                            <p class="text-sm font-medium text-zinc-800">{{ $item->name }}</p>
                            <p class="text-[11px] text-zinc-500">Critical stock</p>
                        </div>
                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-bold text-red-600">{{ $item->stock }} left</span>
                    </div>
                @empty
                    <div class="px-4 py-4 text-center text-xs text-zinc-400">No low-stock items right now.</div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500">Recent Transactions</h2>
                <a href="{{ route('sales.index') }}" class="text-xs font-semibold text-brand-600">See all</a>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse ($recentTransactions ?? [] as $tx)
                    <div class="flex items-center justify-between px-4 py-2.5">
                        <div>
                            <p class="text-sm font-medium text-zinc-800">{{ $tx->label ?? 'Sale' }}</p>
                            <p class="text-[11px] text-zinc-500">{{ optional($tx->created_at)->format('M d, h:i A') }}</p>
                        </div>
                        <p class="text-sm font-bold text-zinc-900">₱{{ number_format($tx->total, 2) }}</p>
                    </div>
                @empty
                    <div class="px-4 py-4 text-center text-xs text-zinc-400">No transactions yet for today.</div>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl bg-white p-3.5 shadow-sm shadow-black/5 ring-1 ring-black/5">
            <p class="text-xs font-bold uppercase tracking-wide text-zinc-500">Utang Overview</p>
            <div class="mt-2 grid grid-cols-2 gap-2">
                <div class="rounded-xl bg-zinc-50 px-3 py-2">
                    <p class="text-[10px] text-zinc-400">Active Balance</p>
                    <p class="text-sm font-extrabold text-zinc-900">₱{{ number_format($activeUtangBalance ?? 0, 2) }}</p>
                </div>
                <div class="rounded-xl bg-zinc-50 px-3 py-2">
                    <p class="text-[10px] text-zinc-400">Accounts</p>
                    <p class="text-sm font-extrabold text-zinc-900">{{ $activeUtangCount ?? 0 }}</p>
                </div>
            </div>
        </section>
    </main>

    <x-mobile-bottom-nav />
</section>

@endsection