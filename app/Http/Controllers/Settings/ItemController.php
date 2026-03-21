<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequest;
use App\Models\Item;
use App\Services\Settings\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(private readonly ItemService $itemService)
    {
    }

    public function index(): View
    {
        $items = $this->itemService->getItems();

        return view('pages.settings.items', compact('items'));
    }

    public function prices(): View
    {
        $priceHistories = $this->itemService->getPriceHistories();

        return view('pages.settings.prices', compact('priceHistories'));
    }

    public function search(Request $request): JsonResponse
    {
        $items = $this->itemService->searchItems($request->query('q'));

        return response()->json([
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('pages.settings.items-create');
    }

    public function store(ItemRequest $request): RedirectResponse|JsonResponse
    {
        $item = $this->itemService->createItem($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item added successfully.',
                'item' => $item,
            ]);
        }

        return redirect()->route('settings.items')->with('success', 'Item added successfully.');
    }

    public function edit(Item $item): View
    {
        return view('pages.settings.items-edit', compact('item'));
    }

    public function update(Request $request, Item $item): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $this->itemService->updateItem($item, $data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item updated successfully.',
                'item' => $item->fresh(),
            ]);
        }

        return redirect()->route('settings.items')->with('success', 'Item updated successfully.');
    }

    public function destroy(Request $request, Item $item): RedirectResponse|JsonResponse
    {
        $this->itemService->deleteItem($item);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item deleted successfully.',
                'id' => $item->id,
            ]);
        }

        return redirect()->route('settings.items')->with('success', 'Item deleted successfully.');
    }
}
