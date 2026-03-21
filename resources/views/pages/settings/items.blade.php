@extends('layouts.app')

@section('title', 'Item List — Sophia Store')
@section('body_class', 'bg-[#f5f0eb]')

@section('content')
<x-ui.seasonal-effects
    header-selector="#settingsItemsHeader"
    info-selector="#settingsItemsHeaderInfo"
/>

<x-ui.mobile-page eyebrow="Settings" title="Item List" contentPaddingTop="pt-4" headerId="settingsItemsHeader" infoId="settingsItemsHeaderInfo">
    <x-slot:actions>
        <div class="flex shrink-0 gap-2">
            <button id="openAddItemModal" type="button"
                class="flex items-center gap-1 rounded-xl bg-white px-3 py-2 text-[11px] font-bold text-brand-700 shadow-sm transition-transform active:scale-95">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Add Item
            </button>
            <a href="{{ route('settings.index') }}"
                class="flex items-center gap-1 rounded-xl border border-white/30 bg-white/20 px-3 py-2 text-[11px] font-bold text-white transition-transform active:scale-95">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                Back
            </a>
        </div>
    </x-slot:actions>

    <div class="flex flex-col gap-3">

        {{-- Search bar --}}
        <div class="flex items-center gap-2 rounded-2xl bg-white px-4 py-3 shadow-sm shadow-black/5">
            <svg class="w-4 h-4 text-zinc-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
            <input
                id="searchInput"
                type="search"
                placeholder="Search items ..."
                class="flex-1 bg-transparent text-sm text-zinc-900 placeholder-zinc-400 outline-none"
            />
        </div>

        {{-- Item count --}}
        <p class="px-1 text-xs font-semibold text-zinc-400">
            <span id="itemCount">{{ $items->count() }}</span> item{{ $items->count() !== 1 ? 's' : '' }}
        </p>

        {{-- ── Item Cards ── --}}
        <div id="itemList" class="flex flex-col gap-3">

            @forelse ($items as $item)
                <div class="item-card overflow-hidden rounded-xl bg-white ring-1 ring-black/5"
                     data-item-id="{{ $item->id }}"
                     data-name="{{ strtolower($item->name) }}"
                     data-price="{{ $item->price }}">

                    {{-- Top row: icon + info + price --}}
                    <div class="flex items-center gap-2.5 px-3 py-2.5">

                        {{-- Initials badge --}}
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold text-brand-700">
                            {{ strtoupper(substr($item->name, 0, 2)) }}
                        </div>

                        {{-- Name + meta --}}
                        <div class="flex-1 min-w-0">
                            <p class="truncate text-sm font-semibold text-zinc-900">{{ $item->name }}</p>
                            <p class="mt-0.5 text-[11px] text-zinc-500">₱{{ number_format($item->price, 2) }}</p>
                        </div>
                    </div>

                    {{-- Bottom row: stock + actions --}}
                    <div class="flex items-center justify-between border-t border-zinc-100 px-3 py-2">

                        {{-- Stock indicator --}}
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold
                                    {{ $item->stock <= 10 ? 'text-red-600' : 'text-emerald-600' }}">
                            <span class="inline-block w-2 h-2 rounded-full
                                         {{ $item->stock <= 10 ? 'bg-red-500' : 'bg-emerald-500' }}"></span>
                            {{ $item->stock }} in stock
                            @if($item->stock <= 10)
                                <span class="ml-0.5 rounded-full bg-red-100 px-1.5 py-0.5 text-[10px] font-bold text-red-600">Low</span>
                            @endif
                        </div>

                        {{-- Action buttons --}}
                        <div class="flex gap-1.5">
                            <button
                                type="button"
                                class="openEditItemModal rounded-lg bg-brand-100 px-2.5 py-1.5 text-[10px] font-semibold text-brand-700 active:scale-95 transition-transform"
                                data-item-id="{{ $item->id }}"
                                data-update-url="{{ route('settings.items.update', $item) }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->price }}"
                                data-stock="{{ $item->stock }}"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                class="deleteItemBtn rounded-lg bg-red-50 px-2.5 py-1.5 text-[10px] font-semibold text-red-600 active:scale-95 transition-transform"
                                data-item-id="{{ $item->id }}"
                                data-delete-url="{{ route('settings.items.destroy', $item) }}"
                                data-name="{{ $item->name }}"
                            >
                                Delete
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <div id="emptyStateCard" class="empty-state-card flex flex-col items-center justify-center rounded-2xl bg-white py-12 text-center shadow-sm">
                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-100 text-2xl">📦</div>
                    <p class="text-sm font-semibold text-zinc-700">No items yet</p>
                    <p class="mt-1 text-xs text-zinc-400">Tap Add Item to create your first product.</p>
                </div>
            @endforelse

        </div>

    </div>
</x-ui.mobile-page>

{{-- ── Add Item Modal ── --}}
<x-modal id="addItemModal" title="Add Item" closeButtonId="closeAddItemModal">
    <div id="addItemError" class="mb-2 hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"></div>
    <form id="addItemForm" method="POST" action="{{ route('settings.items.store') }}" class="space-y-3">
        @csrf
        <x-form-input id="name"     name="name"     label="Item Name"     value="{{ old('name') }}" :showError="false" />
        <div class="grid grid-cols-2 gap-3">
            <x-form-input id="price" name="price" label="Price (₱)" value="{{ old('price') }}" :showError="false" />
            <x-form-input id="stock" name="stock" label="Stock"      value="{{ old('stock') }}" :showError="false" />
        </div>
        <x-form-button type="submit" id="saveItemBtn">
            <span id="btnText">Save Item</span>
            <span id="btnArrow">→</span>
        </x-form-button>
    </form>
</x-modal>

<x-modal id="editItemModal" title="Edit Item" closeButtonId="closeEditItemModal">
    <div id="editItemError" class="mb-2 hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700"></div>
    <form id="editItemForm" class="space-y-3">
        @csrf
        <input type="hidden" id="editItemUrl" value="">
        <x-form-input id="edit_name" name="name" label="Item Name" :showError="false" />
        <div class="grid grid-cols-2 gap-3">
            <x-form-input id="edit_price" name="price" label="Price (₱)" :showError="false" />
            <x-form-input id="edit_stock" name="stock" label="Stock" :showError="false" />
        </div>
        <x-form-button type="submit" id="updateItemBtn">
            <span id="editBtnText">Update Item</span>
            <span id="editBtnArrow">→</span>
        </x-form-button>
    </form>
</x-modal>

<x-mobile-bottom-nav />

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    /* ── Modal ── */
    const $modal   = $('#addItemModal');
    const $editModal = $('#editItemModal');
    const $openBtn = $('#openAddItemModal');
    const $closeBtn= $('#closeAddItemModal');
    const $closeEditBtn = $('#closeEditItemModal');
    const $form    = $('#addItemForm');
    const $editForm = $('#editItemForm');
    const $itemList = $('#itemList');
    const $itemCount = $('#itemCount');
    const csrfToken = '{{ csrf_token() }}';
    let currentEditItemId = null;

    const openModal  = () => $modal.removeClass('hidden').addClass('flex');
    const resetForm  = () => { $form[0].reset(); $form.find('input:not([type=hidden])').val(''); };
    const closeModal = () => {
        $modal.addClass('hidden').removeClass('flex');
        resetForm();
        $('#addItemError').addClass('hidden').text('');
    };
    const openEditModal = () => $editModal.removeClass('hidden').addClass('flex');
    const closeEditModal = () => {
        $editModal.addClass('hidden').removeClass('flex');
        $('#editItemError').addClass('hidden').text('');
        $editForm[0].reset();
        currentEditItemId = null;
    };

    const escapeHtml = (value) => {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    };

    const formatMoney = (value) => `₱${Number(value || 0).toFixed(2)}`;

    const toLower = (value) => String(value ?? '').toLowerCase();

    const getInitials = (name) => String(name ?? '').trim().slice(0, 2).toUpperCase() || 'IT';

    const cardHtml = (item) => {
        const lowStock = Number(item.stock) <= 10;
        const categoryTag = item.category
            ? `<span class="rounded-full bg-[#f5f0eb] px-2 py-0.5 text-[10px] font-semibold text-zinc-500">${escapeHtml(item.category)}</span>`
            : '';

        return `
            <div class="item-card overflow-hidden rounded-xl bg-white ring-1 ring-black/5"
                 data-item-id="${item.id}"
                 data-name="${escapeHtml(toLower(item.name))}"
                 data-price="${escapeHtml(item.price)}">
                <div class="flex items-center gap-2.5 px-3 py-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold text-brand-700">
                        ${escapeHtml(getInitials(item.name))}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="truncate text-sm font-semibold text-zinc-900">${escapeHtml(item.name)}</p>
                        <p class="mt-0.5 text-[11px] text-zinc-500">${formatMoney(item.price)}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between border-t border-zinc-100 px-3 py-2">
                    <div class="flex items-center gap-1.5 text-[11px] font-semibold ${lowStock ? 'text-red-600' : 'text-emerald-600'}">
                        <span class="inline-block w-2 h-2 rounded-full ${lowStock ? 'bg-red-500' : 'bg-emerald-500'}"></span>
                        ${escapeHtml(item.stock)} in stock
                        ${lowStock ? '<span class="ml-0.5 rounded-full bg-red-100 px-1.5 py-0.5 text-[10px] font-bold text-red-600">Low</span>' : ''}
                    </div>
                    <div class="flex gap-1.5">
                        <button
                            type="button"
                            class="openEditItemModal rounded-lg bg-brand-100 px-2.5 py-1.5 text-[10px] font-semibold text-brand-700 active:scale-95 transition-transform"
                            data-item-id="${item.id}"
                            data-update-url="/settings/items/${item.id}"
                            data-name="${escapeHtml(item.name)}"
                            data-price="${escapeHtml(item.price)}"
                            data-stock="${escapeHtml(item.stock)}"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            class="deleteItemBtn rounded-lg bg-red-50 px-2.5 py-1.5 text-[10px] font-semibold text-red-600 active:scale-95 transition-transform"
                            data-item-id="${item.id}"
                            data-delete-url="/settings/items/${item.id}"
                            data-name="${escapeHtml(item.name)}"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        `;
    };

    const syncEmptyState = () => {
        const hasCards = $itemList.find('.item-card').length > 0;
        const $emptyState = $itemList.find('.empty-state-card');
        $emptyState.toggleClass('hidden', hasCards);
    };

    const refreshVisibleCount = () => {
        const visible = $('.item-card').not('.hidden').length;
        $itemCount.text(visible);
        syncEmptyState();
    };

    const appendItemCard = (item) => {
        $itemList.prepend(cardHtml(item));
        refreshVisibleCount();
    };

    const replaceItemCard = (item) => {
        const $existing = $itemList.find(`.item-card[data-item-id="${item.id}"]`);
        if ($existing.length) {
            $existing.replaceWith(cardHtml(item));
        }
        refreshVisibleCount();
    };

    const removeItemCard = (id) => {
        $itemList.find(`.item-card[data-item-id="${id}"]`).remove();
        refreshVisibleCount();
    };

    const renderItems = (items) => {
        if (!Array.isArray(items) || !items.length) {
            $itemList.html(`
                <div class="flex flex-col items-center justify-center rounded-2xl bg-white py-12 text-center shadow-sm">
                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-100 text-2xl">📦</div>
                    <p class="text-sm font-semibold text-zinc-700">No matching items</p>
                    <p class="mt-1 text-xs text-zinc-400">Try another keyword.</p>
                </div>
            `);
            $itemCount.text(0);
            return;
        }

        $itemList.html(items.map(cardHtml).join(''));
        $itemCount.text(items.length);
    };

    const extractValidationMessages = (err) => {
        const errors = err?.response?.data?.errors;
        if (!errors || typeof errors !== 'object') return [];
        return Object.values(errors).flat().filter(Boolean);
    };

    const showValidationAlert = async (title, err) => {
        const messages = extractValidationMessages(err);
        const fallback = err?.response?.data?.message || 'Please check your input and try again.';
        const html = messages.length
            ? `<ul style="text-align:left;padding-left:1rem;margin:0;">${messages.map(m => `<li>${escapeHtml(m)}</li>`).join('')}</ul>`
            : `<p>${escapeHtml(fallback)}</p>`;

        await Swal.fire({
            icon: 'error',
            title,
            html,
            confirmButtonText: 'OK'
        });
    };

    $openBtn.on('click', openModal);
    $closeBtn.on('click', closeModal);
    $closeEditBtn.on('click', closeEditModal);
    $modal.on('click', e => { if (e.target === $modal[0]) closeModal(); });
    $editModal.on('click', e => { if (e.target === $editModal[0]) closeEditModal(); });

    @if ($errors->any())
        openModal();
    @endif

    $form.on('submit', async function (e) {
        e.preventDefault();
        $('#addItemError').addClass('hidden').text('');
        $('#btnText').text('Saving...');
        $('#btnArrow').hide();
        $('#saveItemBtn').prop('disabled', true);
        showBlockUI({ title: 'Saving item', subtitle: 'Please wait...' });

        try {
            const formData = new FormData($form[0]);
            const response = await axios.post('{{ route('settings.items.store') }}', formData, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            hideBlockUI();
            closeModal();
            if (response?.data?.item) {
                appendItemCard(response.data.item);
            }
            await Swal.fire({
                icon: 'success',
                title: 'Saved',
                text: response?.data?.message || 'Item added successfully.',
                timer: 1400,
                showConfirmButton: false
            });
        } catch (err) {
            hideBlockUI();
            await showValidationAlert('Add item failed', err);
        } finally {
            $('#btnText').text('Save Item');
            $('#btnArrow').show();
            $('#saveItemBtn').prop('disabled', false);
        }
    });

    $(document).on('click', '.openEditItemModal', function () {
        const $btn = $(this);
        currentEditItemId = Number($btn.data('item-id'));
        $('#editItemUrl').val($btn.data('update-url'));
        $('#edit_name').val($btn.data('name'));
        $('#edit_price').val($btn.data('price'));
        $('#edit_stock').val($btn.data('stock'));
        openEditModal();
    });

    $editForm.on('submit', async function (e) {
        e.preventDefault();
        const url = $('#editItemUrl').val();
        $('#editItemError').addClass('hidden').text('');
        $('#editBtnText').text('Updating...');
        $('#editBtnArrow').hide();
        $('#updateItemBtn').prop('disabled', true);
        showBlockUI({ title: 'Updating item', subtitle: 'Please wait...' });

        try {
            const response = await axios.post(url, {
                _method: 'PUT',
                _token: csrfToken,
                name: $('#edit_name').val(),
                price: $('#edit_price').val(),
                stock: $('#edit_stock').val(),
            }, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            hideBlockUI();
            closeEditModal();
            if (response?.data?.item) {
                replaceItemCard(response.data.item);
            }
            await Swal.fire({
                icon: 'success',
                title: 'Updated',
                text: response?.data?.message || 'Item updated successfully.',
                timer: 1400,
                showConfirmButton: false
            });
        } catch (err) {
            hideBlockUI();
            await showValidationAlert('Update item failed', err);
        } finally {
            $('#editBtnText').text('Update Item');
            $('#editBtnArrow').show();
            $('#updateItemBtn').prop('disabled', false);
        }
    });

    $(document).on('click', '.deleteItemBtn', async function () {
        const $btn = $(this);
        const url = $btn.data('delete-url');
        const name = $btn.data('name');
        const itemId = Number($btn.data('item-id'));

        const result = await Swal.fire({
            title: 'Delete item?',
            text: `Delete ${name}? This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc2626'
        });
        if (!result.isConfirmed) return;

        try {
            showBlockUI({ title: 'Deleting item', subtitle: 'Please wait...' });
            const response = await axios.post(url, {
                _method: 'DELETE',
                _token: csrfToken,
            }, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            hideBlockUI();
            removeItemCard(itemId || response?.data?.id);
            await Swal.fire({
                icon: 'success',
                title: 'Deleted',
                text: response?.data?.message || 'Item deleted successfully.',
                timer: 1300,
                showConfirmButton: false
            });
        } catch (err) {
            hideBlockUI();
            await Swal.fire({
                icon: 'error',
                title: 'Delete failed',
                text: 'Failed to delete item.'
            });
        }
    });

    /* ── Live search (AJAX) ── */
    let searchTimer = null;
    $('#searchInput').on('input', function () {
        const q = $(this).val().trim();
        clearTimeout(searchTimer);

        searchTimer = setTimeout(async () => {
            try {
                showBlockUI({ title: 'Searching items', subtitle: 'Please wait...' });
                const response = await axios.get('{{ route('settings.items.search') }}', {
                    params: { q },
                    headers: { 'Accept': 'application/json' }
                });
                hideBlockUI();
                renderItems(response?.data?.items || []);
            } catch (err) {
                hideBlockUI();
                await Swal.fire({
                    icon: 'error',
                    title: 'Search failed',
                    text: 'Unable to load search results.'
                });
            }
        }, 250);
    });

});
</script>
@endpush