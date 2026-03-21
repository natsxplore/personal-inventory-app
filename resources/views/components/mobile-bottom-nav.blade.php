<nav class="fixed bottom-0 left-1/2 z-30 flex w-full max-w-md -translate-x-1/2
            items-end justify-around
            border-t border-orange-100 bg-white/95 backdrop-blur
            px-2 pb-5 pt-2
            shadow-[0_-4px_24px_rgba(0,0,0,0.07)]">

    {{-- Home --}}
    <a href="{{ route('dashboard') }}"
       class="flex flex-col items-center gap-1 px-2 py-1 rounded-xl transition-colors
              {{ request()->routeIs('dashboard') ? 'text-orange-700' : 'text-slate-400' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
        </svg>
        <span class="text-[9px] font-semibold tracking-wide">Home</span>
        <span class="w-1 h-1 rounded-full {{ request()->routeIs('dashboard') ? 'bg-orange-600' : 'bg-transparent' }}"></span>
    </a>

    {{-- Inventory --}}
    <a href="{{ route('inventory.index') }}"
       class="flex flex-col items-center gap-1 px-2 py-1 rounded-xl transition-colors
              {{ request()->routeIs('inventory.*') ? 'text-orange-700' : 'text-slate-400' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M20 6h-2.18c.07-.44.18-.88.18-1.35C18 2.99 16.66 2 15 2c-1.01 0-1.76.39-2.37.93L12 3.5l-.63-.57C10.76 2.39 10.01 2 9 2 7.34 2 6 2.99 6 4.65c0 .47.1.91.17 1.35H4C2.9 6 2 6.9 2 8v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-5-2.5c.83 0 1.5.45 1.5 1.15 0 .7-1.5 2.01-1.5 2.01S13.5 5.35 13.5 4.65c0-.7.67-1.15 1.5-1.15zM9 3.5c.83 0 1.5.45 1.5 1.15 0 .7-1.5 2.01-1.5 2.01S7.5 5.35 7.5 4.65C7.5 3.95 8.17 3.5 9 3.5zM20 20H4v-2h16v2zm0-5H4V8h5.08L7 10.83 8.62 12 11 8.76l1-1.36 1 1.36L15.38 12 17 10.83 14.92 8H20v7z"/>
        </svg>
        <span class="text-[9px] font-semibold tracking-wide">Inventory</span>
        <span class="w-1 h-1 rounded-full {{ request()->routeIs('inventory.*') ? 'bg-orange-600' : 'bg-transparent' }}"></span>
    </a>

    {{-- Pautang --}}
    <a href="{{ route('pautang.index') }}"
       class="flex flex-col items-center gap-1 px-2 py-1 rounded-xl transition-colors
              {{ request()->routeIs('pautang.*') ? 'text-orange-700' : 'text-slate-400' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21 5c-1.11-.35-2.33-.5-3.5-.5-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .65.73.45.75.45C2.2 20.9 4.05 20.5 6 20.5c1.95 0 3.8.4 5.25 1.5l.75.5.75-.5C14.2 20.9 16.05 20.5 18 20.5c1.95 0 3.8.4 5.25 1.45.02.05.25.05.25-.45V6c-.62-.45-1.38-.75-2.5-1zm0 13.5c-1.1-.35-2.33-.5-3.5-.5-1.95 0-3.8.4-5.25 1.45V8c1.45-1.05 3.3-1.5 5.25-1.5 1.17 0 2.4.15 3.5.5v11.5z"/>
        </svg>
        <span class="text-[9px] font-semibold tracking-wide">Pautang</span>
        <span class="w-1 h-1 rounded-full {{ request()->routeIs('pautang.*') ? 'bg-orange-600' : 'bg-transparent' }}"></span>
    </a>

    {{-- Sales — raised FAB in the center --}}
    <a href="{{ route('sales.create') }}"
       class="flex flex-col items-center gap-1 -mt-5">
        <div class="w-13 h-13 flex items-center justify-center rounded-[18px]
                    bg-gradient-to-br from-orange-700 to-orange-500
                    shadow-lg shadow-orange-600/35
                    active:scale-95 transition-transform">
            <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
            </svg>
        </div>
        <span class="text-[9px] font-semibold tracking-wide text-orange-700">Sales</span>
    </a>

    {{-- Returns --}}
    <a href="{{ route('returns.index') }}"
       class="flex flex-col items-center gap-1 px-2 py-1 rounded-xl transition-colors
              {{ request()->routeIs('returns.*') ? 'text-orange-700' : 'text-slate-400' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 5V1L7 6l5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/>
        </svg>
        <span class="text-[9px] font-semibold tracking-wide">Returns</span>
        <span class="w-1 h-1 rounded-full {{ request()->routeIs('returns.*') ? 'bg-orange-600' : 'bg-transparent' }}"></span>
    </a>

    {{-- Reports --}}
    <a href="{{ route('reports.index') }}"
       class="flex flex-col items-center gap-1 px-2 py-1 rounded-xl transition-colors
              {{ request()->routeIs('reports.*') ? 'text-orange-700' : 'text-slate-400' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
        </svg>
        <span class="text-[9px] font-semibold tracking-wide">Reports</span>
        <span class="w-1 h-1 rounded-full {{ request()->routeIs('reports.*') ? 'bg-orange-600' : 'bg-transparent' }}"></span>
    </a>

    {{-- Settings --}}
    <a href="{{ route('settings.index') }}"
       class="flex flex-col items-center gap-1 px-2 py-1 rounded-xl transition-colors
              {{ request()->routeIs('settings.*') ? 'text-orange-700' : 'text-slate-400' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M19.14 12.94c.04-.3.06-.61.06-.94s-.02-.64-.07-.94l2.03-1.58a.49.49 0 0 0 .12-.61l-1.92-3.32a.49.49 0 0 0-.59-.22l-2.39.96a6.956 6.956 0 0 0-1.62-.94l-.36-2.54a.484.484 0 0 0-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96a.48.48 0 0 0-.59.22L2.74 8.87a.47.47 0 0 0 .12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58a.49.49 0 0 0-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32a.47.47 0 0 0-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
        </svg>
        <span class="text-[9px] font-semibold tracking-wide">Settings</span>
        <span class="w-1 h-1 rounded-full {{ request()->routeIs('settings.*') ? 'bg-orange-600' : 'bg-transparent' }}"></span>
    </a>

</nav>