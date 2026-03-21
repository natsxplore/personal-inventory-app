<?php

namespace App\Services\Inventory;

use App\Models\Item;
use Illuminate\Support\Collection;

class InventoryService
{
    public function getItems(): Collection
    {
        return Item::query()
            ->latest()
            ->get(['id', 'name', 'price', 'stock', 'updated_at']);
    }

    public function getSummary(): array
    {
        return [
            'totalItems' => (int) Item::query()->count(),
            'totalUnits' => (int) Item::query()->sum('stock'),
            'lowStockCount' => (int) Item::query()->whereBetween('stock', [1, 10])->count(),
            'outOfStockCount' => (int) Item::query()->where('stock', 0)->count(),
        ];
    }

    public function updateStock(Item $item, int $stock, ?string $note = null): Item
    {
        $item->update(['stock' => $stock]);

        return $item->fresh();
    }
}
