@extends('layouts.app')

@section('title', 'New Sale — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<x-ui.seasonal-effects
    header-selector="#salesCreateHeader"
    info-selector="#salesCreateHeaderInfo"
/>

<x-ui.mobile-page
    eyebrow="Sales"
    title="Create Sale"
    subtitle="Build a new transaction by selecting items, adjusting quantity, and confirming payment."
    :back-href="route('sales.index')"
    contentPaddingTop="pt-4"
    headerId="salesCreateHeader"
    infoId="salesCreateHeaderInfo"
>
    <form id="saleForm" method="POST" action="{{ route('sales.store') }}" class="flex flex-col gap-3">
        @csrf
        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <p class="text-xs font-semibold text-zinc-500">Customer</p>
            <div class="mt-2 flex items-center gap-2 rounded-xl bg-zinc-50 px-3 py-2">
                <svg class="h-4 w-4 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21a8 8 0 1 0-16 0"/><circle cx="12" cy="7" r="4"/>
                </svg>
                <input id="customerName" name="customer_name" type="text" placeholder="Walk-in customer"
                        class="w-full bg-transparent text-sm text-zinc-900 placeholder-zinc-400 outline-none" />
            </div>
        </div>

        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-zinc-500">Items</p>
                <span id="selectedCount" class="text-[11px] font-semibold text-zinc-400">0 selected</span>
            </div>

            <div class="mt-3 grid grid-cols-[1fr_auto_auto] gap-2">
                <select id="itemSelect"
                        class="rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-800 outline-none focus:border-brand-300">
                    <option value="">Select item...</option>
                </select>
                <input id="itemQty" type="number" min="1" value="1"
                        class="w-20 rounded-xl border border-zinc-200 px-2 py-2 text-center text-sm outline-none focus:border-brand-300" />
                <button id="addItemBtn" type="button"
                        class="rounded-xl bg-brand-100 px-3 py-2 text-[11px] font-semibold text-brand-700">
                    + Add
                </button>
            </div>

            <div id="saleItemsList" class="mt-3 space-y-2"></div>
            <div id="saleItemsEmpty" class="mt-3 rounded-xl border border-dashed border-zinc-200 px-3 py-3 text-center text-xs text-zinc-400">
                No items selected yet.
            </div>
            <div id="itemsPayload"></div>
        </div>

        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <p class="text-xs font-semibold text-zinc-500">Payment Summary</p>
            <div class="mt-2 space-y-1.5 text-sm">
                <div class="flex items-center justify-between text-zinc-600">
                    <span>Subtotal</span>
                    <span id="subtotalText">₱0.00</span>
                </div>
                <div class="flex items-center justify-between text-zinc-600">
                    <span>Discount</span>
                    <input id="discountInput" name="discount" type="number" step="0.01" min="0" value="0"
                            class="w-24 rounded-lg border border-zinc-200 px-2 py-1 text-right text-sm outline-none focus:border-brand-300" />
                </div>
                <div class="flex items-center justify-between border-t border-zinc-100 pt-1.5 font-bold text-zinc-900">
                    <span>Total</span>
                    <span id="totalText">₱0.00</span>
                </div>
            </div>

            <div class="mt-3 grid grid-cols-2 gap-2">
                <button type="button" id="clearSaleBtn"
                        class="rounded-xl bg-zinc-100 px-3 py-2 text-sm font-semibold text-zinc-700">
                    Clear
                </button>
                <button type="submit" id="completeSaleBtn"
                        class="rounded-xl bg-brand-600 px-3 py-2 text-sm font-semibold text-white disabled:opacity-60">
                    Complete Sale
                </button>
            </div>
        </div>

        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center justify-center rounded-xl bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white">
            Back to dashboard
        </a>
    </form>
</x-ui.mobile-page>
<x-mobile-bottom-nav />
@endsection

@push('scripts')
<script>
    $(function () {
    
        const selectedItems = new Map();
    
        const $itemSelectDropdown = $('#itemSelect');
        const $itemQuantityInput = $('#itemQty');
        const $addItemButton = $('#addItemBtn');
        const $selectedItemsContainer = $('#saleItemsList');
        const $emptyStateMessage = $('#saleItemsEmpty');
        const $selectedItemCountText = $('#selectedCount');
        const $subtotalDisplay = $('#subtotalText');
        const $totalDisplay = $('#totalText');
        const $discountInput = $('#discountInput');
        const $hiddenItemsContainer = $('#itemsPayload');
        const $saleForm = $('#saleForm');
        const $submitSaleButton = $('#completeSaleBtn');
        const $clearSaleButton = $('#clearSaleBtn');
    
        $itemSelectDropdown.select2({
            placeholder: 'Select item...',
            allowClear: true,
            width: '100%',
            ajax: {
                url: '{{ route('sales.items.options') }}',
                delay: 250,
                cache: true,
                data: function (params) {
                    return {
                        q: params.term || '',
                        page: params.page || 1,
                        limit: 15
                    };
                },
                processResults: function (response) {
                    return {
                        results: response.results || [],
                        pagination: response.pagination || { more: false }
                    };
                }
            }
        });
    
        const formatCurrency = window.formatCurrency2026;
        const escapeHtml = window.escapeHtml2026;
        const showAlert = window.showAlert2026;
        const computeSaleTotals = window.computeSaleTotals2026;
    
        function renderSelectedItems() {
            let itemsHtml = '';
            let hiddenInputsHtml = '';
            let index = 0;
    
            selectedItems.forEach(function (row, itemId) {
                const item = row.item;
                const quantity = row.quantity;
                const lineTotal = item.price * quantity;
    
                itemsHtml += `
                    <div class="rounded-xl border px-3 py-2">
                        <div class="flex justify-between">
                            <p class="truncate text-sm font-semibold">${escapeHtml(item.name)}</p>
                            <p class="text-sm font-bold">${formatCurrency(item.price)}</p>
                        </div>
    
                        <div class="text-xs text-zinc-500 mt-1 flex justify-between">
                            <span>Stock: ${item.stock}</span>
                            <span>Subtotal: ${formatCurrency(lineTotal)}</span>
                        </div>
    
                        <div class="flex justify-between mt-2">
                            <div class="flex gap-1 bg-zinc-100 p-1 rounded">
                                <button type="button" class="decrease-quantity px-2" data-item-id="${itemId}">-</button>
                                <span>${quantity}</span>
                                <button type="button" class="increase-quantity px-2" data-item-id="${itemId}">+</button>
                            </div>
    
                            <button type="button" class="remove-item text-red-600 text-xs" data-item-id="${itemId}">
                                Remove
                            </button>
                        </div>
                    </div>
                `;
    
                hiddenInputsHtml += `
                    <input type="hidden" name="items[${index}][item_id]" value="${item.id}">
                    <input type="hidden" name="items[${index}][quantity]" value="${quantity}">
                `;
    
                index++;
            });
    
            $selectedItemsContainer.html(itemsHtml);
            $hiddenItemsContainer.html(hiddenInputsHtml);
    
            const hasItems = selectedItems.size > 0;
    
            $emptyStateMessage.toggleClass('hidden', hasItems);
            $selectedItemCountText.text(`${selectedItems.size} selected`);
            $submitSaleButton.prop('disabled', !hasItems);
    
            const totals = computeSaleTotals(selectedItems, $discountInput.val());
            $subtotalDisplay.text(formatCurrency(totals.subtotal));
            $totalDisplay.text(formatCurrency(totals.total));
        }
    
        $addItemButton.on('click', function () {
            const selectedData = $itemSelectDropdown.select2('data')[0];
    
            if (!selectedData) {
                return showAlert('error', 'Please select an item.');
            }
    
            const item = {
                id: Number(selectedData.id),
                name: selectedData.name || selectedData.text,
                price: Number(selectedData.price || 0),
                stock: Number(selectedData.stock || 0)
            };
    
            const quantityToAdd = Math.max(1, Number($itemQuantityInput.val() || 1));
            const existingQuantity = selectedItems.get(item.id)?.quantity || 0;
    
            if (existingQuantity + quantityToAdd > item.stock) {
                return showAlert('error', `Only ${item.stock} available for ${item.name}`);
            }
    
            selectedItems.set(item.id, {
                item: item,
                quantity: existingQuantity + quantityToAdd
            });
    
            $itemSelectDropdown.val(null).trigger('change');
            $itemQuantityInput.val(1);
    
            renderSelectedItems();
        });
    
        $selectedItemsContainer.on('click', 'button', function () {
            const itemId = Number($(this).data('item-id'));
            const selectedRow = selectedItems.get(itemId);
    
            if (!selectedRow) return;
    
            if ($(this).hasClass('remove-item')) {
                selectedItems.delete(itemId);
            }
    
            if ($(this).hasClass('increase-quantity')) {
                if (selectedRow.quantity >= selectedRow.item.stock) {
                    return showAlert('error', `Max stock is ${selectedRow.item.stock}`);
                }
                selectedRow.quantity++;
            }
    
            if ($(this).hasClass('decrease-quantity')) {
                selectedRow.quantity--;
                if (selectedRow.quantity <= 0) {
                    selectedItems.delete(itemId);
                }
            }
    
            renderSelectedItems();
        });
    
        $discountInput.on('input', renderSelectedItems);
    
        $clearSaleButton.on('click', function () {
            selectedItems.clear();
            $discountInput.val(0);
            renderSelectedItems();
        });
    
        $saleForm.on('submit', async function (event) {
            event.preventDefault();
    
            if (!selectedItems.size) {
                return showAlert('error', 'Please add at least one item.');
            }
    
            $submitSaleButton.prop('disabled', true).text('Saving...');
            showBlockUI({ title: 'Saving sale', subtitle: 'Please wait...' });
    
            try {
                const response = await axios.post(this.action, new FormData(this), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                hideBlockUI();
    
                await showAlert('success', response.data?.message || 'Sale completed.');
                window.location.href = '{{ route('sales.index') }}';
    
            } catch (error) {
                hideBlockUI();
                const message = error?.response?.data?.errors
                    ? Object.values(error.response.data.errors).flat()[0]
                    : error?.response?.data?.message;
    
                await showAlert('error', message || 'Failed to complete sale.');
    
            } finally {
                $submitSaleButton.prop('disabled', false).text('Complete Sale');
            }
        });
    
        renderSelectedItems();
    });
    </script>
@endpush
