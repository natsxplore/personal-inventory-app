@extends('layouts.app')

@section('title', 'Inventory — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<main class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-6 pt-12">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-orange-200/70">Inventory</p>
        <div class="mt-1 flex items-center justify-between gap-3">
            <h1 style="font-family:'Playfair Display',serif;" class="text-2xl font-extrabold leading-tight text-white">
                Stock Control
            </h1>
            <div class="flex gap-2 shrink-0">
                <a href="{{ route('settings.items') }}"
                    class="flex items-center gap-1 rounded-xl bg-white px-3 py-2 text-[11px] font-bold text-orange-700 active:scale-95 transition-transform shadow-sm">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Add Item
                </a>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-1 rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white active:scale-95 transition-transform">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                    Back
                </a>
            </div>
        </div>
        <p class="mt-2 max-w-xs text-xs leading-relaxed text-orange-100/90">
            Monitor stock levels, detect low inventory, and update quantity quickly.
        </p>
    </div>

    <div class="px-4 pt-2">
        <div class="mb-3 grid grid-cols-4 gap-2">
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Items</p>
                <p id="summaryItems" class="mt-1 text-sm font-extrabold text-zinc-900">{{ $totalItems ?? 0 }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Units</p>
                <p id="summaryUnits" class="mt-1 text-sm font-extrabold text-zinc-900">{{ $totalUnits ?? 0 }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Low</p>
                <p id="summaryLow" class="mt-1 text-sm font-extrabold text-orange-700">{{ $lowStockCount ?? 0 }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Out</p>
                <p id="summaryOut" class="mt-1 text-sm font-extrabold text-red-600">{{ $outOfStockCount ?? 0 }}</p>
            </div>
        </div>

        <div class="mb-2 flex gap-2">
            <input id="inventorySearchInput" type="search" placeholder="Search item..."
                class="flex-1 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm outline-none" />
            <select id="inventoryStatusFilter" class="rounded-xl border border-zinc-200 bg-white px-2 py-2 text-sm outline-none">
                <option value="">All</option>
                <option value="low">Low (1-10)</option>
                <option value="out">Out (0)</option>
                <option value="ok">Healthy (11+)</option>
            </select>
        </div>

        <div id="inventoryList" class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="grid grid-cols-[1.4fr_0.8fr_0.8fr_0.8fr] gap-2 border-b border-zinc-100 px-3 py-2 text-[10px] font-bold uppercase tracking-wide text-zinc-400">
                <span>Item</span>
                <span class="text-right">Price</span>
                <span class="text-right">Stock</span>
                <span class="text-right">Action</span>
            </div>
            @forelse ($items as $item)
                @php
                    $status = $item->stock === 0 ? 'out' : ($item->stock <= 10 ? 'low' : 'ok');
                @endphp
                <article class="inventory-row border-b border-zinc-100 px-3 py-2 last:border-b-0"
                    data-item-id="{{ $item->id }}"
                    data-name="{{ strtolower($item->name) }}"
                    data-stock="{{ $item->stock }}"
                    data-price="{{ $item->price }}"
                    data-status="{{ $status }}">
                    <div class="grid grid-cols-[1.4fr_0.8fr_0.8fr_0.8fr] gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-zinc-900">{{ $item->name }}</p>
                            <p class="text-[11px] text-zinc-500">Updated {{ optional($item->updated_at)->format('M d, h:i A') }}</p>
                        </div>
                        <p class="text-right text-[11px] font-semibold text-zinc-700">₱{{ number_format($item->price, 2) }}</p>
                        <p class="item-stock text-right text-sm font-extrabold {{ $status === 'out' ? 'text-red-600' : ($status === 'low' ? 'text-orange-700' : 'text-emerald-700') }}">
                            {{ $item->stock }}
                        </p>
                        <div class="text-right">
                            <button type="button" class="openStockModalBtn rounded-lg bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-700">
                                Update
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="px-4 py-6 text-center text-xs text-zinc-400">No inventory items yet.</div>
            @endforelse
        </div>
    </div>
</main>

<x-modal id="updateStockModal" title="Update Stock" closeButtonId="closeStockModal">
    <form id="updateStockForm" class="space-y-3">
        <input type="hidden" id="stockItemId" value="">
        <p id="stockItemName" class="text-sm font-semibold text-zinc-900">Item</p>
        <div class="rounded-xl bg-zinc-50 px-3 py-2">
            <p class="text-[11px] text-zinc-500">Current stock</p>
            <p id="currentStockText" class="text-sm font-bold text-zinc-900">0</p>
        </div>
        <div>
            <label for="newStockInput" class="mb-1 block text-xs font-semibold text-zinc-500">New stock quantity</label>
            <input id="newStockInput" type="number" min="0"
                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
        </div>
        <div>
            <label for="stockNoteInput" class="mb-1 block text-xs font-semibold text-zinc-500">Note (optional)</label>
            <input id="stockNoteInput" type="text" maxlength="255"
                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
        </div>
        <div class="flex gap-2">
            <button type="button" id="cancelStockModalBtn"
                class="flex-1 rounded-xl bg-zinc-100 px-3 py-2 text-sm font-semibold text-zinc-700">Cancel</button>
            <button type="submit" id="saveStockBtn"
                class="flex-1 rounded-xl bg-orange-600 px-3 py-2 text-sm font-semibold text-white">Save</button>
        </div>
    </form>
</x-modal>
<x-mobile-bottom-nav />
@endsection

@push('scripts')
<script>
$(function () {
    const showAlert = window.showAlert2026;
    const $search = $('#inventorySearchInput');
    const $status = $('#inventoryStatusFilter');
    const $stockModal = $('#updateStockModal');
    const $stockForm = $('#updateStockForm');
    const $stockItemId = $('#stockItemId');
    const $stockItemName = $('#stockItemName');
    const $currentStockText = $('#currentStockText');
    const $newStockInput = $('#newStockInput');
    const $stockNoteInput = $('#stockNoteInput');
    const $saveStockBtn = $('#saveStockBtn');

    function filterRows() {
        const q = String($search.val() || '').toLowerCase().trim();
        const status = String($status.val() || '').toLowerCase().trim();

        $('#inventoryList .inventory-row').each(function () {
            const $row = $(this);
            const name = String($row.data('name') || '').toLowerCase();
            const rowStatus = String($row.data('status') || '').toLowerCase();
            const matchName = q === '' || name.includes(q);
            const matchStatus = status === '' || rowStatus === status;
            $row.toggleClass('hidden', !(matchName && matchStatus));
        });
    }

    function openStockModal() {
        $stockModal.removeClass('hidden').addClass('flex');
    }

    function closeStockModal() {
        $stockModal.addClass('hidden').removeClass('flex');
        $stockItemId.val('');
        $stockItemName.text('Item');
        $currentStockText.text('0');
        $newStockInput.val('');
        $stockNoteInput.val('');
    }

    function recalcSummaryFromRows() {
        let totalItems = 0;
        let totalUnits = 0;
        let low = 0;
        let out = 0;

        $('#inventoryList .inventory-row').each(function () {
            totalItems += 1;
            const stock = Number($(this).data('stock') || 0);
            totalUnits += stock;
            if (stock === 0) out += 1;
            if (stock >= 1 && stock <= 10) low += 1;
        });

        $('#summaryItems').text(totalItems);
        $('#summaryUnits').text(totalUnits);
        $('#summaryLow').text(low);
        $('#summaryOut').text(out);
    }

    $search.on('input', filterRows);
    $status.on('change', filterRows);

    $('#inventoryList').on('click', '.openStockModalBtn', function () {
        const $row = $(this).closest('.inventory-row');
        const itemId = Number($row.data('item-id'));
        const name = $row.find('p.text-sm.font-semibold').first().text().trim();
        const stock = Number($row.data('stock') || 0);

        $stockItemId.val(String(itemId));
        $stockItemName.text(name || 'Item');
        $currentStockText.text(String(stock));
        $newStockInput.val(String(stock));
        openStockModal();
    });

    $('#closeStockModal, #cancelStockModalBtn').on('click', closeStockModal);
    $stockModal.on('click', function (event) {
        if (event.target === $stockModal[0]) closeStockModal();
    });

    $stockForm.on('submit', async function (event) {
        event.preventDefault();
        const itemId = Number($stockItemId.val() || 0);
        const stock = Number($newStockInput.val() || -1);
        if (!itemId) return showAlert('error', 'Invalid item selected.');
        if (!Number.isInteger(stock) || stock < 0) return showAlert('error', 'Stock must be 0 or more.');

        try {
            $saveStockBtn.prop('disabled', true).text('Saving...');
            const response = await axios.post(`/inventory/items/${itemId}/stock`, {
                _method: 'PUT',
                stock: stock,
                note: $stockNoteInput.val()
            }, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            const item = response?.data?.item;
            const $row = $(`#inventoryList .inventory-row[data-item-id="${itemId}"]`);
            if ($row.length && item) {
                $row.data('stock', item.stock);
                const status = item.stock === 0 ? 'out' : (item.stock <= 10 ? 'low' : 'ok');
                $row.data('status', status);
                $row.find('.item-stock')
                    .text(item.stock)
                    .removeClass('text-red-600 text-orange-700 text-emerald-700')
                    .addClass(status === 'out' ? 'text-red-600' : (status === 'low' ? 'text-orange-700' : 'text-emerald-700'));
            }

            recalcSummaryFromRows();
            filterRows();
            await showAlert('success', response?.data?.message || 'Stock updated successfully.');
            closeStockModal();
        } catch (error) {
            const message = error?.response?.data?.errors
                ? Object.values(error.response.data.errors).flat()[0]
                : error?.response?.data?.message;
            await showAlert('error', message || 'Failed to update stock.');
        } finally {
            $saveStockBtn.prop('disabled', false).text('Save');
        }
    });

    filterRows();
});
</script>
@endpush
