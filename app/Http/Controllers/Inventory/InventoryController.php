<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\UpdateStockRequest;
use App\Models\Item;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(): View
    {
        $items = $this->inventoryService->getItems();
        $summary = $this->inventoryService->getSummary();

        return view('pages.inventory.index', [
            'items' => $items,
            ...$summary,
        ]);
    }

    public function updateStock(UpdateStockRequest $request, Item $item): JsonResponse
    {
        $updated = $this->inventoryService->updateStock(
            item: $item,
            stock: (int) $request->validated('stock'),
            note: $request->validated('note'),
        );

        return response()->json([
            'message' => 'Stock updated successfully.',
            'item' => $updated,
        ]);
    }
}
