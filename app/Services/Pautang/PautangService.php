<?php

namespace App\Services\Pautang;

use App\Models\Item;
use App\Models\Pautang;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PautangService
{
    public function getRecentPautangs(?int $limit = null): Collection
    {
        $query = Pautang::query()
            ->with(['items:id,pautang_id,item_name,quantity,line_total'])
            // Show unpaid/partial first so active utang is easy to track.
            ->orderByRaw("case when status = 'unpaid' then 0 when status = 'partial' then 1 else 2 end")
            ->latest();

        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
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
                'item_id' => $item->id,
                'name' => $item->name,
                'price' => (float) $item->price,
                'stock' => (int) $item->stock,
            ])->values(),
            'pagination' => [
                'more' => ($offset + $items->count()) < $total,
            ],
        ];
    }

    public function createPautang(array $validatedData, ?int $userId): Pautang
    {
        $customerName = trim((string) $validatedData['customer_name']);
        $note = trim((string) ($validatedData['note'] ?? '')) ?: null;
        $dueDate = $validatedData['due_date'] ?? null;
        $initialPayment = (float) ($validatedData['initial_payment'] ?? 0);
        $requestedItems = collect($validatedData['items'])
            ->groupBy('item_id')
            ->map(fn ($rows) => $rows->sum('quantity'));

        return DB::transaction(function () use ($customerName, $note, $dueDate, $initialPayment, $requestedItems, $userId) {
            $lockedItems = Item::query()
                ->whereIn('id', $requestedItems->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0.0;
            $lines = [];

            foreach ($requestedItems as $itemId => $quantity) {
                $item = $lockedItems->get((int) $itemId);
                if (!$item) {
                    throw ValidationException::withMessages([
                        'items' => ['One selected item is invalid.'],
                    ]);
                }

                if ($item->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for {$item->name}. Available: {$item->stock}."],
                    ]);
                }

                $lineTotal = (float) $item->price * (int) $quantity;
                $total += $lineTotal;

                $lines[] = [
                    'item' => $item,
                    'quantity' => (int) $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            if ($initialPayment > $total) {
                throw ValidationException::withMessages([
                    'initial_payment' => ['Initial payment cannot be greater than total amount.'],
                ]);
            }

            $balance = $total - $initialPayment;
            $status = $balance <= 0 ? 'paid' : ($initialPayment > 0 ? 'partial' : 'unpaid');

            $pautang = Pautang::create([
                'customer_name' => $customerName,
                'total_amount' => $total,
                'paid_amount' => $initialPayment,
                'balance_amount' => $balance,
                'status' => $status,
                'due_date' => $dueDate,
                'note' => $note,
                'created_by' => $userId,
            ]);

            foreach ($lines as $line) {
                $pautang->items()->create([
                    'item_id' => $line['item']->id,
                    'item_name' => $line['item']->name,
                    'unit_price' => $line['item']->price,
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);

                $line['item']->decrement('stock', $line['quantity']);
            }

            if ($initialPayment > 0) {
                $pautang->payments()->create([
                    'amount' => $initialPayment,
                    'paid_at' => now(),
                    'note' => 'Initial payment',
                    'created_by' => $userId,
                ]);
            }

            return $pautang->load(['items', 'payments']);
        });
    }

    public function addPayment(Pautang $pautang, float $amount, ?string $note, ?int $userId): Pautang
    {
        return DB::transaction(function () use ($pautang, $amount, $note, $userId) {
            $fresh = Pautang::query()->lockForUpdate()->findOrFail($pautang->id);

            if ($fresh->balance_amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => ['This pautang is already fully paid.'],
                ]);
            }

            if ($amount > (float) $fresh->balance_amount) {
                throw ValidationException::withMessages([
                    'amount' => ['Payment cannot exceed remaining balance.'],
                ]);
            }

            $fresh->payments()->create([
                'amount' => $amount,
                'paid_at' => now(),
                'note' => $note ?: null,
                'created_by' => $userId,
            ]);

            $paidAmount = (float) $fresh->paid_amount + $amount;
            $balanceAmount = max(0, (float) $fresh->total_amount - $paidAmount);
            $status = $balanceAmount <= 0 ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

            $fresh->update([
                'paid_amount' => $paidAmount,
                'balance_amount' => $balanceAmount,
                'status' => $status,
            ]);

            return $fresh->fresh();
        });
    }
}
