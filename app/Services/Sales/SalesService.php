<?php

namespace App\Services\Sales;

use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleReturn;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesService
{
    public function getRecentSales(?int $limit = null): Collection
    {
        $query = Sale::query()
            ->with(['items:id,sale_id,item_name,quantity,line_total'])
            ->latest('sold_at');

        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function getSalesSummary(): array
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $todayGross = (float) Sale::query()
            ->whereBetween('sold_at', [$today, $tomorrow])
            ->sum('total');

        $todayReturns = (float) SaleReturn::query()
            ->whereBetween('returned_at', [$today, $tomorrow])
            ->sum('total_refund');

        $todayTransactions = (int) Sale::query()
            ->whereBetween('sold_at', [$today, $tomorrow])
            ->count();

        $monthGross = (float) Sale::query()
            ->whereBetween('sold_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total');

        return [
            'todayGross' => $todayGross,
            'todayReturns' => $todayReturns,
            'todayNet' => max(0, $todayGross - $todayReturns),
            'todayTransactions' => $todayTransactions,
            'monthGross' => $monthGross,
        ];
    }

    public function getItemOptions(string $query = '', int $page = 1, int $limit = 15): array
    {
        $q = trim($query);
        $safePage = max($page, 1);
        $safeLimit = max(min($limit, 50), 1);
        $offset = ($safePage - 1) * $safeLimit;

        $baseQuery = Item::query()
            ->select(['id', 'name', 'price', 'stock'])
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where('name', 'like', "%{$q}%");
            });

        $total = (clone $baseQuery)->count();
        $items = $baseQuery
            ->orderBy('name')
            ->offset($offset)
            ->limit($safeLimit)
            ->get();

        return [
            'results' => $items->map(fn ($item) => [
                'id' => $item->id,
                'text' => "{$item->name} ({$item->stock} stock)",
                'name' => $item->name,
                'price' => (float) $item->price,
                'stock' => (int) $item->stock,
            ])->values(),
            'pagination' => [
                'more' => ($offset + $items->count()) < $total,
            ],
            'meta' => [
                'page' => $safePage,
                'limit' => $safeLimit,
                'offset' => $offset,
                'total' => $total,
            ],
        ];
    }

    public function createSale(array $validatedData, ?int $userId): Sale
    {
        $discount = (float) ($validatedData['discount'] ?? 0);
        $customerName = trim((string) ($validatedData['customer_name'] ?? '')) ?: null;
        $requestedItems = collect($validatedData['items'])
            ->groupBy('item_id')
            ->map(fn ($rows) => $rows->sum('quantity'));

        return DB::transaction(function () use ($requestedItems, $discount, $customerName, $userId) {
            $lockedItems = Item::query()
                ->whereIn('id', $requestedItems->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $saleLines = [];

            foreach ($requestedItems as $itemId => $quantity) {
                $item = $lockedItems->get((int) $itemId);
                if (!$item) {
                    throw ValidationException::withMessages([
                        'items' => ['One of the selected items does not exist.'],
                    ]);
                }

                if ($item->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for {$item->name}. Available: {$item->stock}."],
                    ]);
                }

                $lineTotal = (float) $item->price * (int) $quantity;
                $subtotal += $lineTotal;

                $saleLines[] = [
                    'item' => $item,
                    'quantity' => (int) $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => ['Discount cannot be greater than subtotal.'],
                ]);
            }

            $sale = Sale::create([
                'customer_name' => $customerName,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $subtotal - $discount,
                'sold_at' => now(),
                'created_by' => $userId,
            ]);

            foreach ($saleLines as $line) {
                $sale->items()->create([
                    'item_id' => $line['item']->id,
                    'item_name' => $line['item']->name,
                    'unit_price' => $line['item']->price,
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);

                $line['item']->decrement('stock', $line['quantity']);
            }

            return $sale->load('items');
        });
    }
}
