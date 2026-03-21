<?php

namespace App\Services\Settings;

use App\Models\Item;
use App\Models\PriceHistory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemService
{
    public function getItems(): Collection
    {
        return Item::query()->latest()->get();
    }

    public function getPriceHistories(int $limit = 20): Collection
    {
        return PriceHistory::query()
            ->with('item:id,name')
            ->latest('changed_at')
            ->limit($limit)
            ->get();
    }

    public function searchItems(?string $query): Collection
    {
        $q = trim((string) $query);

        return Item::query()
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->get();
    }

    public function createItem(array $data): Item
    {
        return DB::transaction(function () use ($data) {
            $item = Item::create($data);

            PriceHistory::create([
                'item_id' => $item->id,
                'old_price' => null,
                'new_price' => $item->price,
                'changed_at' => now(),
                'note' => 'Initial price',
            ]);

            return $item;
        });
    }

    public function updateItem(Item $item, array $data): Item
    {
        return DB::transaction(function () use ($item, $data) {
            $oldPrice = $item->price;
            $item->update($data);

            if ((float) $oldPrice !== (float) $item->price) {
                PriceHistory::create([
                    'item_id' => $item->id,
                    'old_price' => $oldPrice,
                    'new_price' => $item->price,
                    'changed_at' => now(),
                    'note' => 'Updated via item edit',
                ]);
            }

            return $item;
        });
    }

    public function deleteItem(Item $item): void
    {
        DB::transaction(function () use ($item) {
            $item->delete();
        });
    }
}
