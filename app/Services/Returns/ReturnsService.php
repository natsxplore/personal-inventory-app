<?php

namespace App\Services\Returns;

use App\Models\Item;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnsService
{
    public function getSaleItemOptions(string $query = '', int $page = 1, int $limit = 15): array
    {
        $q = trim($query);
        $safePage = max($page, 1);
        $safeLimit = max(min($limit, 50), 1);
        $offset = ($safePage - 1) * $safeLimit;

        $baseQuery = SaleItem::query()
            ->with(['sale:id,customer_name,sold_at'])
            ->withSum('returnItems as returned_qty', 'quantity')
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where(function ($inner) use ($q) {
                    $inner->where('item_name', 'like', "%{$q}%")
                        ->orWhereHas('sale', function ($saleQuery) use ($q) {
                            $saleQuery->where('customer_name', 'like', "%{$q}%");
                        });
                });
            });

        $total = (clone $baseQuery)->count();
        $rows = $baseQuery
            ->latest('id')
            ->offset($offset)
            ->limit($safeLimit)
            ->get();

        $results = $rows
            ->map(function (SaleItem $saleItem) {
                $returnedQty = (int) ($saleItem->returned_qty ?? 0);
                $availableQty = max(0, (int) $saleItem->quantity - $returnedQty);
                if ($availableQty <= 0) {
                    return null;
                }

                $customer = $saleItem->sale?->customer_name ?: 'Walk-in';
                $soldAt = optional($saleItem->sale?->sold_at)->format('M d, Y H:i');

                return [
                    'id' => $saleItem->id,
                    'text' => "{$saleItem->item_name} ({$availableQty} returnable)",
                    'sale_item_id' => $saleItem->id,
                    'sale_id' => $saleItem->sale_id,
                    'item_id' => $saleItem->item_id,
                    'item_name' => $saleItem->item_name,
                    'customer_name' => $saleItem->sale?->customer_name,
                    'unit_price' => (float) $saleItem->unit_price,
                    'sold_quantity' => (int) $saleItem->quantity,
                    'returned_quantity' => $returnedQty,
                    'available_quantity' => $availableQty,
                    'sold_at' => $soldAt,
                    'meta' => "Sale #{$saleItem->sale_id} • {$customer}",
                ];
            })
            ->filter()
            ->values();

        return [
            'results' => $results,
            'pagination' => [
                'more' => ($offset + $rows->count()) < $total,
            ],
        ];
    }

    public function createReturn(array $validatedData, ?int $userId): SaleReturn
    {
        $reason = trim((string) ($validatedData['reason'] ?? '')) ?: null;
        $requested = collect($validatedData['items'])
            ->groupBy('sale_item_id')
            ->map(fn ($rows) => $rows->sum('quantity'));

        return DB::transaction(function () use ($requested, $reason, $userId) {
            $saleItems = SaleItem::query()
                ->with('sale:id,customer_name')
                ->whereIn('id', $requested->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineData = [];
            $totalRefund = 0.0;
            $saleId = null;
            $customerName = null;

            foreach ($requested as $saleItemId => $quantity) {
                $saleItem = $saleItems->get((int) $saleItemId);
                if (!$saleItem) {
                    throw ValidationException::withMessages([
                        'items' => ['One selected sale item is invalid.'],
                    ]);
                }

                $alreadyReturned = (int) SaleReturnItem::query()
                    ->where('sale_item_id', $saleItem->id)
                    ->sum('quantity');
                $availableQty = (int) $saleItem->quantity - $alreadyReturned;

                if ($availableQty <= 0 || $quantity > $availableQty) {
                    throw ValidationException::withMessages([
                        'items' => ["Invalid return quantity for {$saleItem->item_name}. Returnable: {$availableQty}."],
                    ]);
                }

                if ($saleId === null) {
                    $saleId = $saleItem->sale_id;
                    $customerName = $saleItem->sale?->customer_name;
                }

                $lineRefund = (float) $saleItem->unit_price * (int) $quantity;
                $totalRefund += $lineRefund;

                $lineData[] = [
                    'sale_item_id' => $saleItem->id,
                    'item_id' => $saleItem->item_id,
                    'item_name' => $saleItem->item_name,
                    'unit_price' => $saleItem->unit_price,
                    'quantity' => (int) $quantity,
                    'line_refund' => $lineRefund,
                ];

                Item::query()->whereKey($saleItem->item_id)->increment('stock', (int) $quantity);
            }

            $saleReturn = SaleReturn::create([
                'sale_id' => $saleId,
                'customer_name' => $customerName,
                'total_refund' => $totalRefund,
                'reason' => $reason,
                'returned_at' => now(),
                'created_by' => $userId,
            ]);

            foreach ($lineData as $line) {
                $saleReturn->items()->create($line);
            }

            return $saleReturn->load('items');
        });
    }
}
