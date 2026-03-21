@extends('layouts.app')

@section('title', 'Sales Returns — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    #returnForm .select2-container {
        width: 100% !important;
    }
    #returnForm .select2-container .select2-selection--single {
        height: 40px;
        border-radius: 0.85rem;
        border: 1px solid rgb(228 228 231);
        background: rgb(250 250 250);
    }
    #returnForm .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
        padding-left: 0.75rem;
        padding-right: 2rem;
        font-size: 0.875rem;
        color: rgb(39 39 42);
    }
    #returnForm .select2-dropdown {
        border: 1px solid rgb(228 228 231);
        border-radius: 0.85rem;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
    }
</style>
@endpush

@section('content')
<main class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-6 pt-12">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-orange-200/70">Returns</p>
        <div class="mt-1 flex items-center justify-between gap-3">
            <h1 style="font-family:'Playfair Display',serif;" class="text-2xl font-extrabold leading-tight text-white">
                Sales Return
            </h1>
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-1 rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white active:scale-95 transition-transform">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                Back
            </a>
        </div>
        <p class="mt-2 max-w-xs text-xs leading-relaxed text-orange-100/90">
            Select sold items, set return quantity, and process refund safely.
        </p>
    </div>

    <form id="returnForm" method="POST" action="{{ route('returns.store') }}" class="flex flex-col gap-3 px-4 pt-4">
        @csrf
        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-zinc-500">Returned items</p>
                <span id="selectedReturnCount" class="text-[11px] font-semibold text-zinc-400">0 selected</span>
            </div>
            <div class="mt-3 grid grid-cols-[1fr_auto_auto] gap-2">
                <select id="returnItemSelect" class="rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-800">
                    <option value="">Search sold item...</option>
                </select>
                <input id="returnQty" type="number" min="1" value="1"
                       class="w-20 rounded-xl border border-zinc-200 px-2 py-2 text-center text-sm outline-none" />
                <button id="addReturnItemBtn" type="button"
                        class="rounded-xl bg-orange-100 px-3 py-2 text-[11px] font-semibold text-orange-700">+ Add</button>
            </div>
            <div id="returnItemsList" class="mt-3 space-y-2"></div>
            <div id="returnItemsEmpty" class="mt-3 rounded-xl border border-dashed border-zinc-200 px-3 py-3 text-center text-xs text-zinc-400">
                No return items selected yet.
            </div>
            <div id="returnItemsPayload"></div>
        </div>

        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <p class="text-xs font-semibold text-zinc-500">Reason</p>
            <textarea id="returnReason" name="reason" rows="3" placeholder="Optional reason (damaged, wrong item, expired...)"
                      class="mt-2 w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none"></textarea>
        </div>

        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <p class="text-xs font-semibold text-zinc-500">Refund summary</p>
            <div class="mt-2 flex items-center justify-between text-sm">
                <span class="text-zinc-600">Total refund</span>
                <span id="totalRefundText" class="font-bold text-zinc-900">₱0.00</span>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <button id="clearReturnBtn" type="button"
                        class="rounded-xl bg-zinc-100 px-3 py-2 text-sm font-semibold text-zinc-700">Clear</button>
                <button id="submitReturnBtn" type="submit"
                        class="rounded-xl bg-orange-600 px-3 py-2 text-sm font-semibold text-white disabled:opacity-60">Process Return</button>
            </div>
        </div>
    </form>
</main>
<x-mobile-bottom-nav />
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    const formatCurrency = window.formatCurrency2026;
    const escapeHtml = window.escapeHtml2026;
    const showAlert = window.showAlert2026;
    const selectedReturns = new Map();

    const $itemSelect = $('#returnItemSelect');
    const $qtyInput = $('#returnQty');
    const $addBtn = $('#addReturnItemBtn');
    const $itemsList = $('#returnItemsList');
    const $itemsEmpty = $('#returnItemsEmpty');
    const $itemsPayload = $('#returnItemsPayload');
    const $selectedCount = $('#selectedReturnCount');
    const $totalRefund = $('#totalRefundText');
    const $form = $('#returnForm');
    const $submitBtn = $('#submitReturnBtn');
    const $clearBtn = $('#clearReturnBtn');

    $itemSelect.select2({
        placeholder: 'Search sold item...',
        allowClear: true,
        width: '100%',
        ajax: {
            url: '{{ route('returns.items.options') }}',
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

    function computeRefundTotal() {
        let total = 0;
        selectedReturns.forEach(function (row) {
            total += Number(row.unit_price || 0) * Number(row.quantity || 0);
        });
        return total;
    }

    function renderReturnItems() {
        let listHtml = '';
        let payloadHtml = '';
        let idx = 0;

        selectedReturns.forEach(function (row, saleItemId) {
            const lineRefund = Number(row.unit_price) * Number(row.quantity);
            listHtml += `
                <div class="rounded-xl border border-zinc-100 px-3 py-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="truncate text-sm font-semibold text-zinc-900">${escapeHtml(row.item_name)}</p>
                        <p class="text-sm font-bold text-zinc-900">${formatCurrency(lineRefund)}</p>
                    </div>
                    <p class="mt-1 text-[11px] text-zinc-500">${escapeHtml(row.meta || '')}</p>
                    <div class="mt-2 flex items-center justify-between text-[11px] text-zinc-500">
                        <span>Returnable: ${row.available_quantity}</span>
                        <span>Unit: ${formatCurrency(row.unit_price)}</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between">
                        <div class="inline-flex items-center gap-1 rounded-lg bg-zinc-100 p-1">
                            <button type="button" class="dec-return rounded-md bg-white px-2 py-0.5 text-xs font-bold text-zinc-700" data-sale-item-id="${saleItemId}">-</button>
                            <span class="min-w-6 text-center text-xs font-semibold text-zinc-700">${row.quantity}</span>
                            <button type="button" class="inc-return rounded-md bg-white px-2 py-0.5 text-xs font-bold text-zinc-700" data-sale-item-id="${saleItemId}">+</button>
                        </div>
                        <button type="button" class="remove-return text-xs font-semibold text-red-600" data-sale-item-id="${saleItemId}">Remove</button>
                    </div>
                </div>
            `;

            payloadHtml += `
                <input type="hidden" name="items[${idx}][sale_item_id]" value="${row.sale_item_id}">
                <input type="hidden" name="items[${idx}][quantity]" value="${row.quantity}">
            `;
            idx += 1;
        });

        $itemsList.html(listHtml);
        $itemsPayload.html(payloadHtml);
        $itemsEmpty.toggleClass('hidden', selectedReturns.size > 0);
        $selectedCount.text(`${selectedReturns.size} selected`);
        $submitBtn.prop('disabled', selectedReturns.size === 0);
        $totalRefund.text(formatCurrency(computeRefundTotal()));
    }

    $addBtn.on('click', function () {
        const selectedData = $itemSelect.select2('data')[0];
        if (!selectedData) {
            return showAlert('error', 'Please select a sold item first.');
        }

        const saleItemId = Number(selectedData.sale_item_id || selectedData.id);
        const quantityToAdd = Math.max(1, Number($qtyInput.val() || 1));
        const row = {
            sale_item_id: saleItemId,
            item_name: selectedData.item_name || selectedData.text,
            unit_price: Number(selectedData.unit_price || 0),
            available_quantity: Number(selectedData.available_quantity || 0),
            quantity: 0,
            meta: selectedData.meta || '',
        };

        const current = selectedReturns.get(saleItemId);
        const newQuantity = (current?.quantity || 0) + quantityToAdd;
        if (newQuantity > row.available_quantity) {
            return showAlert('error', `Only ${row.available_quantity} returnable for this item.`);
        }

        selectedReturns.set(saleItemId, {
            ...row,
            quantity: newQuantity,
        });

        $itemSelect.val(null).trigger('change');
        $qtyInput.val(1);
        renderReturnItems();
    });

    $itemsList.on('click', 'button[data-sale-item-id]', function () {
        const saleItemId = Number($(this).data('sale-item-id'));
        const row = selectedReturns.get(saleItemId);
        if (!row) return;

        if ($(this).hasClass('remove-return')) {
            selectedReturns.delete(saleItemId);
        }

        if ($(this).hasClass('inc-return')) {
            if (row.quantity >= row.available_quantity) {
                return showAlert('error', `Max returnable quantity is ${row.available_quantity}.`);
            }
            row.quantity += 1;
        }

        if ($(this).hasClass('dec-return')) {
            row.quantity -= 1;
            if (row.quantity <= 0) {
                selectedReturns.delete(saleItemId);
            }
        }

        renderReturnItems();
    });

    $clearBtn.on('click', function () {
        selectedReturns.clear();
        $('#returnReason').val('');
        renderReturnItems();
    });

    $form.on('submit', async function (event) {
        event.preventDefault();
        if (!selectedReturns.size) {
            return showAlert('error', 'Please add at least one return item.');
        }

        $submitBtn.prop('disabled', true).text('Processing...');
        try {
            const response = await axios.post(this.action, new FormData(this), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            await showAlert('success', response?.data?.message || 'Return processed successfully.');
            window.location.href = '{{ route('returns.index') }}';
        } catch (error) {
            const message = error?.response?.data?.errors
                ? Object.values(error.response.data.errors).flat()[0]
                : error?.response?.data?.message;
            await showAlert('error', message || 'Failed to process return.');
        } finally {
            $submitBtn.prop('disabled', false).text('Process Return');
        }
    });

    renderReturnItems();
});
</script>
@endpush
