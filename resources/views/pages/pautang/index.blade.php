@extends('layouts.app')

@section('title', 'Pautang — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    #pautangForm .select2-container {
        width: 100% !important;
    }
    #pautangForm .select2-container .select2-selection--single {
        height: 40px;
        border-radius: 0.85rem;
        border: 1px solid rgb(228 228 231);
        background: rgb(250 250 250);
    }
    #pautangForm .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
        padding-left: 0.75rem;
        font-size: 0.875rem;
    }
    .utang-status-badge {
        border-radius: 9999px;
        padding: 0.125rem 0.5rem;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .utang-status-unpaid { background: rgb(254 226 226); color: rgb(185 28 28); }
    .utang-status-partial { background: rgb(255 237 213); color: rgb(154 52 18); }
    .utang-status-paid { background: rgb(220 252 231); color: rgb(22 101 52); }
</style>
@endpush

@section('content')
<main class="mx-auto flex min-h-svh w-full max-w-md flex-col pb-28">
    <div class="bg-gradient-to-br from-orange-900 to-orange-500 px-5 pb-6 pt-12">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-orange-200/70">Pautang</p>
        <div class="mt-1 flex items-center justify-between gap-3">
            <h1 style="font-family:'Playfair Display',serif;" class="text-2xl font-extrabold leading-tight text-white">
                Customer Credit
            </h1>
            <div class="flex gap-2 shrink-0">
                <button id="openAddPautangModal" type="button"
                    class="flex items-center gap-1 rounded-xl bg-white px-3 py-2 text-[11px] font-bold text-orange-700 active:scale-95 transition-transform shadow-sm">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Add Utang
                </button>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-1 rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white active:scale-95 transition-transform">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                    Back
                </a>
            </div>
        </div>
        <p class="mt-2 max-w-xs text-xs leading-relaxed text-orange-100/90">
            Create customer credit records and collect partial payments.
        </p>
    </div>

    <div class="px-4 pt-2">
        <div class="mb-3 grid grid-cols-3 gap-2">
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Total Utang</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">₱{{ number_format($pautangs->sum('balance_amount'), 2) }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Active</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $pautangs->whereIn('status', ['unpaid', 'partial'])->count() }}</p>
            </div>
            <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Paid</p>
                <p class="mt-1 text-sm font-extrabold text-zinc-900">{{ $pautangs->where('status', 'paid')->count() }}</p>
            </div>
        </div>

        <div class="mb-2 flex items-center justify-between">
            <p class="text-xs font-semibold text-zinc-400">Utang list</p>
        </div>
        <div class="mb-2 flex gap-2">
            <input id="utangSearchInput" type="search" placeholder="Search customer..."
                class="flex-1 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm outline-none" />
            <select id="utangStatusFilter" class="rounded-xl border border-zinc-200 bg-white px-2 py-2 text-sm outline-none">
                <option value="">All</option>
                <option value="unpaid">Unpaid</option>
                <option value="partial">Partial</option>
                <option value="paid">Paid</option>
            </select>
        </div>

        <div id="recentPautangList" class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-black/5 ring-1 ring-black/5">
            <div class="grid grid-cols-[1.3fr_1fr_1fr_0.9fr] gap-2 border-b border-zinc-100 px-3 py-2 text-[10px] font-bold uppercase tracking-wide text-zinc-400">
                <span>Customer</span>
                <span class="text-right">Balance</span>
                <span class="text-right">Due</span>
                <span class="text-right">Action</span>
            </div>
            @forelse ($pautangs as $pautang)
                <article class="utang-row border-b border-zinc-100 px-3 py-2 last:border-b-0"
                    data-pautang-id="{{ $pautang->id }}"
                    data-balance="{{ $pautang->balance_amount }}"
                    data-customer="{{ strtolower($pautang->customer_name) }}"
                    data-status="{{ $pautang->status }}">
                    <div class="grid grid-cols-[1.3fr_1fr_1fr_0.9fr] gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-zinc-900">{{ $pautang->customer_name }}</p>
                            <span class="utang-status-badge utang-status-{{ $pautang->status }}">{{ $pautang->status }}</span>
                        </div>
                        <p class="text-right text-sm font-extrabold text-orange-700">₱{{ number_format($pautang->balance_amount, 2) }}</p>
                        <p class="text-right text-[11px] text-zinc-500">{{ $pautang->due_date ? $pautang->due_date->format('M d, Y') : '-' }}</p>
                        <div class="text-right">
                            <button type="button" class="recordPaymentBtn rounded-lg bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700">
                                Pay
                            </button>
                        </div>
                    </div>
                    <div class="mt-1 flex justify-between text-[11px] text-zinc-500">
                        <span>Total: ₱{{ number_format($pautang->total_amount, 2) }}</span>
                        <span>Paid: ₱{{ number_format($pautang->paid_amount, 2) }}</span>
                        <span>Created: {{ $pautang->created_at->format('M d, Y') }}</span>
                    </div>
                    @if ($pautang->items->isNotEmpty())
                        <div class="mt-2 rounded-xl bg-zinc-50 px-2.5 py-2">
                            <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide text-zinc-400">Items</p>
                            <div class="space-y-1">
                                @foreach ($pautang->items as $item)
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
                <div class="px-4 py-6 text-center text-xs text-zinc-400">
                    No pautang records yet.
                </div>
            @endforelse
        </div>
    </div>
</main>

<x-modal id="addPautangModal" title="Save Pautang" closeButtonId="closeAddPautangModal">
    <form id="pautangForm" method="POST" action="{{ route('pautang.store') }}" class="flex flex-col gap-3">
        @csrf
        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <p class="text-xs font-semibold text-zinc-500">Customer details</p>
            <div class="mt-2 grid grid-cols-1 gap-2">
                <input id="customerName" name="customer_name" type="text" placeholder="Customer name"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
                <div class="grid grid-cols-2 gap-2">
                    <input id="dueDate" name="due_date" type="date"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
                    <input id="initialPayment" name="initial_payment" type="number" step="0.01" min="0" value="0" placeholder="Initial payment"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
                </div>
                <input id="pautangNote" name="note" type="text" placeholder="Optional note"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
            </div>
        </div>

        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-zinc-500">Items</p>
                <span id="selectedItemCount" class="text-[11px] font-semibold text-zinc-400">0 selected</span>
            </div>
            <div class="mt-3 grid grid-cols-[1fr_auto_auto] gap-2">
                <select id="pautangItemSelect" class="rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm">
                    <option value="">Search item...</option>
                </select>
                <input id="itemQty" type="number" min="1" value="1"
                        class="w-20 rounded-xl border border-zinc-200 px-2 py-2 text-center text-sm outline-none" />
                <button id="addPautangItemBtn" type="button"
                        class="rounded-xl bg-orange-100 px-3 py-2 text-[11px] font-semibold text-orange-700">+ Add</button>
            </div>
            <div id="pautangItemsList" class="mt-3 space-y-2"></div>
            <div id="pautangItemsEmpty" class="mt-3 rounded-xl border border-dashed border-zinc-200 px-3 py-3 text-center text-xs text-zinc-400">
                No items selected yet.
            </div>
            <div id="pautangItemsPayload"></div>
        </div>

        <div class="rounded-2xl bg-white p-3 shadow-sm shadow-black/5">
            <p class="text-xs font-semibold text-zinc-500">Summary</p>
            <div class="mt-2 space-y-1.5 text-sm">
                <div class="flex items-center justify-between text-zinc-600">
                    <span>Total</span>
                    <span id="totalAmountText">₱0.00</span>
                </div>
                <div class="flex items-center justify-between text-zinc-600">
                    <span>Initial payment</span>
                    <span id="paidAmountText">₱0.00</span>
                </div>
                <div class="flex items-center justify-between border-t border-zinc-100 pt-1.5 font-bold text-zinc-900">
                    <span>Balance</span>
                    <span id="balanceAmountText">₱0.00</span>
                </div>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <button id="clearPautangBtn" type="button" class="rounded-xl bg-zinc-100 px-3 py-2 text-sm font-semibold text-zinc-700">Clear</button>
                <button id="savePautangBtn" type="submit" class="rounded-xl bg-orange-600 px-3 py-2 text-sm font-semibold text-white disabled:opacity-60">Save Pautang</button>
            </div>
        </div>
    </form>
</x-modal>

<x-modal id="recordPaymentModal" title="Record Utang Payment" closeButtonId="closePaymentModal">
    <form id="paymentModalForm" class="space-y-3">
        <input type="hidden" id="paymentPautangId" value="">
        <div class="rounded-xl bg-zinc-50 px-3 py-2">
            <p class="text-[11px] text-zinc-500">Customer</p>
            <p id="paymentCustomerName" class="text-sm font-semibold text-zinc-900">-</p>
        </div>
        <div class="rounded-xl bg-zinc-50 px-3 py-2">
            <p class="text-[11px] text-zinc-500">Remaining balance</p>
            <p id="paymentRemainingBalance" class="text-sm font-bold text-orange-700">₱0.00</p>
        </div>
        <div>
            <label for="paymentAmountInput" class="mb-1 block text-xs font-semibold text-zinc-500">Payment amount</label>
            <input id="paymentAmountInput" type="number" step="0.01" min="0.01"
                   class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm outline-none" />
        </div>
        <div class="flex gap-2">
            <button type="button" id="cancelPaymentModalBtn"
                    class="flex-1 rounded-xl bg-zinc-100 px-3 py-2 text-sm font-semibold text-zinc-700">Cancel</button>
            <button type="submit" id="savePaymentModalBtn"
                    class="flex-1 rounded-xl bg-emerald-600 px-3 py-2 text-sm font-semibold text-white">Save Payment</button>
        </div>
    </form>
</x-modal>
<x-mobile-bottom-nav />
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    const formatCurrency = window.formatCurrency2026;
    const escapeHtml = window.escapeHtml2026;
    const showAlert = window.showAlert2026;
    const computeSaleTotals = window.computeSaleTotals2026;
    const selectedItems = new Map();

    const $itemSelect = $('#pautangItemSelect');
    const $itemQty = $('#itemQty');
    const $itemsList = $('#pautangItemsList');
    const $itemsPayload = $('#pautangItemsPayload');
    const $itemsEmpty = $('#pautangItemsEmpty');
    const $selectedCount = $('#selectedItemCount');
    const $initialPayment = $('#initialPayment');
    const $totalAmountText = $('#totalAmountText');
    const $paidAmountText = $('#paidAmountText');
    const $balanceAmountText = $('#balanceAmountText');
    const $form = $('#pautangForm');
    const $saveBtn = $('#savePautangBtn');
    const $addPautangModal = $('#addPautangModal');
    const $paymentModal = $('#recordPaymentModal');
    const $paymentPautangId = $('#paymentPautangId');
    const $paymentCustomerName = $('#paymentCustomerName');
    const $paymentRemainingBalance = $('#paymentRemainingBalance');
    const $paymentAmountInput = $('#paymentAmountInput');
    const $paymentForm = $('#paymentModalForm');
    const $savePaymentBtn = $('#savePaymentModalBtn');
    const $utangSearchInput = $('#utangSearchInput');
    const $utangStatusFilter = $('#utangStatusFilter');

    function filterUtangRows() {
        const q = String($utangSearchInput.val() || '').toLowerCase().trim();
        const status = String($utangStatusFilter.val() || '').toLowerCase().trim();

        $('#recentPautangList .utang-row').each(function () {
            const $row = $(this);
            const customer = String($row.data('customer') || '').toLowerCase();
            const rowStatus = String($row.data('status') || '').toLowerCase();

            const matchesSearch = q === '' || customer.includes(q);
            const matchesStatus = status === '' || rowStatus === status;
            $row.toggleClass('hidden', !(matchesSearch && matchesStatus));
        });
    }

    function openPaymentModal() {
        $paymentModal.removeClass('hidden').addClass('flex');
    }

    function openAddPautangModal() {
        $addPautangModal.removeClass('hidden').addClass('flex');
    }

    function closePaymentModal() {
        $paymentModal.addClass('hidden').removeClass('flex');
        $paymentPautangId.val('');
        $paymentCustomerName.text('-');
        $paymentRemainingBalance.text(formatCurrency(0));
        $paymentAmountInput.val('');
    }

    function closeAddPautangModal() {
        $addPautangModal.addClass('hidden').removeClass('flex');
    }

    $itemSelect.select2({
        placeholder: 'Search item...',
        allowClear: true,
        width: '100%',
        dropdownParent: $addPautangModal,
        ajax: {
            url: '{{ route('pautang.items.options') }}',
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

    function renderItems() {
        let html = '';
        let payload = '';
        let idx = 0;

        selectedItems.forEach(function (row, itemId) {
            const lineTotal = row.price * row.quantity;
            html += `
                <div class="rounded-xl border border-zinc-100 px-3 py-2">
                    <div class="flex items-center justify-between">
                        <p class="truncate text-sm font-semibold text-zinc-900">${escapeHtml(row.name)}</p>
                        <p class="text-sm font-bold text-zinc-900">${formatCurrency(lineTotal)}</p>
                    </div>
                    <div class="mt-1 flex items-center justify-between text-[11px] text-zinc-500">
                        <span>Stock: ${row.stock}</span>
                        <span>Qty: ${row.quantity}</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between">
                        <div class="inline-flex items-center gap-1 rounded-lg bg-zinc-100 p-1">
                            <button type="button" class="dec-item rounded-md bg-white px-2 py-0.5 text-xs font-bold text-zinc-700" data-item-id="${itemId}">-</button>
                            <span class="min-w-6 text-center text-xs font-semibold text-zinc-700">${row.quantity}</span>
                            <button type="button" class="inc-item rounded-md bg-white px-2 py-0.5 text-xs font-bold text-zinc-700" data-item-id="${itemId}">+</button>
                        </div>
                        <button type="button" class="remove-item text-xs font-semibold text-red-600" data-item-id="${itemId}">Remove</button>
                    </div>
                </div>
            `;

            payload += `
                <input type="hidden" name="items[${idx}][item_id]" value="${row.id}">
                <input type="hidden" name="items[${idx}][quantity]" value="${row.quantity}">
            `;
            idx += 1;
        });

        $itemsList.html(html);
        $itemsPayload.html(payload);
        $itemsEmpty.toggleClass('hidden', selectedItems.size > 0);
        $selectedCount.text(`${selectedItems.size} selected`);
        $saveBtn.prop('disabled', selectedItems.size === 0);

        const totals = computeSaleTotals(selectedItems, $initialPayment.val());
        $totalAmountText.text(formatCurrency(totals.subtotal));
        $paidAmountText.text(formatCurrency(totals.discount));
        $balanceAmountText.text(formatCurrency(totals.total));
    }

    $('#addPautangItemBtn').on('click', function () {
        const selectedData = $itemSelect.select2('data')[0];
        if (!selectedData) {
            return showAlert('error', 'Please select an item.');
        }

        const item = {
            id: Number(selectedData.item_id || selectedData.id),
            name: selectedData.name || selectedData.text,
            price: Number(selectedData.price || 0),
            stock: Number(selectedData.stock || 0),
            quantity: 0,
        };
        const qtyToAdd = Math.max(1, Number($itemQty.val() || 1));
        const currentQty = selectedItems.get(item.id)?.quantity || 0;
        if (currentQty + qtyToAdd > item.stock) {
            return showAlert('error', `Only ${item.stock} stock available for ${item.name}`);
        }

        selectedItems.set(item.id, {
            ...item,
            quantity: currentQty + qtyToAdd,
        });

        $itemSelect.val(null).trigger('change');
        $itemQty.val(1);
        renderItems();
    });

    $itemsList.on('click', 'button[data-item-id]', function () {
        const itemId = Number($(this).data('item-id'));
        const row = selectedItems.get(itemId);
        if (!row) return;

        if ($(this).hasClass('remove-item')) {
            selectedItems.delete(itemId);
        }
        if ($(this).hasClass('inc-item')) {
            if (row.quantity >= row.stock) {
                return showAlert('error', `Max stock is ${row.stock}`);
            }
            row.quantity += 1;
        }
        if ($(this).hasClass('dec-item')) {
            row.quantity -= 1;
            if (row.quantity <= 0) {
                selectedItems.delete(itemId);
            }
        }

        renderItems();
    });

    $initialPayment.on('input', renderItems);

    $('#clearPautangBtn').on('click', function () {
        selectedItems.clear();
        $form[0].reset();
        renderItems();
    });

    $form.on('submit', async function (event) {
        event.preventDefault();
        if (!selectedItems.size) {
            return showAlert('error', 'Please add at least one item.');
        }
        if (!$('#customerName').val().trim()) {
            return showAlert('error', 'Customer name is required.');
        }

        $saveBtn.prop('disabled', true).text('Saving...');
        try {
            const response = await axios.post(this.action, new FormData(this), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            await showAlert('success', response?.data?.message || 'Pautang created.');
            closeAddPautangModal();
            window.location.reload();
        } catch (error) {
            const message = error?.response?.data?.errors
                ? Object.values(error.response.data.errors).flat()[0]
                : error?.response?.data?.message;
            await showAlert('error', message || 'Failed to save pautang.');
        } finally {
            $saveBtn.prop('disabled', false).text('Save Pautang');
        }
    });

    $('#closePaymentModal, #cancelPaymentModalBtn').on('click', closePaymentModal);
    $utangSearchInput.on('input', filterUtangRows);
    $utangStatusFilter.on('change', filterUtangRows);
    $('#openAddPautangModal').on('click', openAddPautangModal);
    $('#closeAddPautangModal').on('click', closeAddPautangModal);
    $addPautangModal.on('click', function (event) {
        if (event.target === $addPautangModal[0]) {
            closeAddPautangModal();
        }
    });
    $paymentModal.on('click', function (event) {
        if (event.target === $paymentModal[0]) {
            closePaymentModal();
        }
    });

    $('#recentPautangList').on('click', '.recordPaymentBtn', async function () {
        const $card = $(this).closest('.utang-row');
        const pautangId = Number($card.data('pautang-id'));
        const balance = Number($card.data('balance') || 0);
        const customerName = $card.find('p.text-sm.font-semibold').first().text().trim() || 'Customer';
        if (!pautangId || balance <= 0) {
            return showAlert('error', 'No remaining balance for this record.');
        }

        $paymentPautangId.val(String(pautangId));
        $paymentCustomerName.text(customerName);
        $paymentRemainingBalance.text(formatCurrency(balance));
        $paymentAmountInput.val('');
        $paymentAmountInput.attr('max', balance.toFixed(2));
        openPaymentModal();
    });

    $paymentForm.on('submit', async function (event) {
        event.preventDefault();
        const pautangId = Number($paymentPautangId.val() || 0);
        const amount = Number($paymentAmountInput.val() || 0);
        const balanceText = $paymentRemainingBalance.text().replace(/[^\d.]/g, '');
        const balance = Number(balanceText || 0);

        if (!pautangId) {
            return showAlert('error', 'Invalid utang record.');
        }
        if (!amount || amount <= 0) {
            return showAlert('error', 'Enter a valid payment amount.');
        }
        if (amount > balance) {
            return showAlert('error', 'Payment cannot exceed remaining balance.');
        }

        try {
            $savePaymentBtn.prop('disabled', true).text('Saving...');
            const response = await axios.post(`/pautang/${pautangId}/pay`, { amount }, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            await showAlert('success', response?.data?.message || 'Payment recorded.');
            closePaymentModal();
            window.location.reload();
        } catch (error) {
            const message = error?.response?.data?.errors
                ? Object.values(error.response.data.errors).flat()[0]
                : error?.response?.data?.message;
            await showAlert('error', message || 'Failed to record payment.');
        } finally {
            $savePaymentBtn.prop('disabled', false).text('Save Payment');
        }
    });

    renderItems();
    filterUtangRows();
});
</script>
@endpush
