@extends('layouts.app')

@section('title', 'Settings — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')

<div class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">

    {{-- ── Header ── --}}
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-14 pt-12">
        <p class="text-[10px] font-bold tracking-[0.2em] text-orange-200/70 uppercase">Sophia Store</p>
        <h1 style="font-family:'Playfair Display',serif;"
            class="mt-1 text-2xl font-extrabold text-white">
            Settings
        </h1>
    </div>

    <div class="flex flex-col gap-4 px-4 -mt-8">

        {{-- ── Profile card (overlaps header) ── --}}
        <div class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-md shadow-black/10">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-xl font-bold text-orange-700">
                {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="truncate text-sm font-bold text-zinc-900">{{ auth()->user()->name ?? 'Store Owner' }}</p>
                <p class="text-xs text-zinc-400 mt-0.5 uppercase">{{ auth()->user()->role ?? 'Admin' }}</p>
                <span class="mt-1 inline-block rounded-full bg-orange-100 px-2 py-0.5 text-[10px] font-semibold text-orange-700 uppercase">
                    Sophia Store
                </span>
            </div>
        </div>

        {{-- ── Store Management ── --}}
        <div>
            <p class="mb-2 px-1 text-[10px] font-bold uppercase tracking-[0.15em] text-orange-300/80">
                Store Management
            </p>
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5">

                {{-- Item List --}}
                <a href="{{ route('settings.items') }}"
                   class="flex items-center gap-3 px-4 py-3.5 border-b border-orange-50 active:bg-orange-50 transition-colors">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-100">
                        <svg class="w-4 h-4 text-orange-700" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-zinc-900">Item List</p>
                        <p class="text-xs text-zinc-400">Manage all store products</p>
                    </div>
                    @if(isset($itemCount))
                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-[10px] font-bold text-orange-700">
                            {{ $itemCount }}
                        </span>
                    @endif
                    <svg class="w-4 h-4 text-zinc-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </a>

                {{-- Price List --}}
                <a href="{{ route('settings.prices') }}"
                    class="flex items-center gap-3 px-4 py-3.5 active:bg-orange-50 transition-colors">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                        <svg class="w-4 h-4 text-emerald-700" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-zinc-900">Price List</p>
                        <p class="text-xs text-zinc-400">Update selling prices</p>
                    </div>
                    <svg class="w-4 h-4 text-zinc-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </a>

            </div>
        </div>

        {{-- ── Session ── --}}
        <div>
            <p class="mb-2 px-1 text-[10px] font-bold uppercase tracking-[0.15em] text-orange-300/80">
                Session
            </p>
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 px-4 py-3.5 active:bg-red-50 transition-colors text-left">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100">
                            <svg class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-red-600">Logout</p>
                            <p class="text-xs text-zinc-400">Sign out of Sophia Store</p>
                        </div>
                        <svg class="w-4 h-4 text-red-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- App version --}}
        <p class="text-center text-[10px] text-zinc-400 py-2">Sophia Store v1.0</p>

    </div>
</div>

<x-mobile-bottom-nav />

@endsection