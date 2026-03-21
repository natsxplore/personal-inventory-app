<?php

namespace App\Services\Reports;

use App\Models\Item;
use App\Models\Pautang;
use App\Models\PautangPayment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportsService
{
    public function getOverview(): array
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $todayGross = (float) Sale::query()
            ->whereBetween('sold_at', [$today, $tomorrow])
            ->sum('total');

        $todayReturns = (float) SaleReturn::query()
            ->whereBetween('returned_at', [$today, $tomorrow])
            ->sum('total_refund');

        $monthGross = (float) Sale::query()
            ->whereBetween('sold_at', [$monthStart, $monthEnd])
            ->sum('total');

        $monthReturns = (float) SaleReturn::query()
            ->whereBetween('returned_at', [$monthStart, $monthEnd])
            ->sum('total_refund');

        $monthTransactions = (int) Sale::query()
            ->whereBetween('sold_at', [$monthStart, $monthEnd])
            ->count();

        $unitsSoldMonth = (int) SaleItem::query()
            ->whereHas('sale', function ($query) use ($monthStart, $monthEnd) {
                $query->whereBetween('sold_at', [$monthStart, $monthEnd]);
            })
            ->sum('quantity');

        $activeUtangBalance = (float) Pautang::query()
            ->whereIn('status', ['unpaid', 'partial'])
            ->sum('balance_amount');

        $collectionsMonth = (float) PautangPayment::query()
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->sum('amount');

        return [
            'todayGross' => $todayGross,
            'todayReturns' => $todayReturns,
            'todayNet' => max(0, $todayGross - $todayReturns),
            'monthGross' => $monthGross,
            'monthReturns' => $monthReturns,
            'monthNet' => max(0, $monthGross - $monthReturns),
            'monthTransactions' => $monthTransactions,
            'unitsSoldMonth' => $unitsSoldMonth,
            'activeUtangBalance' => $activeUtangBalance,
            'collectionsMonth' => $collectionsMonth,
        ];
    }

    public function getTopSellingItems(int $limit = 5): Collection
    {
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        return SaleItem::query()
            ->select([
                'item_name',
                DB::raw('SUM(quantity) as units_sold'),
                DB::raw('SUM(line_total) as total_sales'),
            ])
            ->whereHas('sale', function ($query) use ($monthStart, $monthEnd) {
                $query->whereBetween('sold_at', [$monthStart, $monthEnd]);
            })
            ->groupBy('item_name')
            ->orderByDesc('units_sold')
            ->limit($limit)
            ->get();
    }

    public function getDailyTrend(int $days = 7): Collection
    {
        $end = Carbon::today();
        $start = $end->copy()->subDays($days - 1);

        $sales = Sale::query()
            ->selectRaw('DATE(sold_at) as d, SUM(total) as amount')
            ->whereBetween('sold_at', [$start, $end->copy()->addDay()])
            ->groupBy('d')
            ->pluck('amount', 'd');

        $returns = SaleReturn::query()
            ->selectRaw('DATE(returned_at) as d, SUM(total_refund) as amount')
            ->whereBetween('returned_at', [$start, $end->copy()->addDay()])
            ->groupBy('d')
            ->pluck('amount', 'd');

        $rows = collect();
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->toDateString();
            $gross = (float) ($sales[$key] ?? 0);
            $refund = (float) ($returns[$key] ?? 0);
            $rows->push((object) [
                'date' => $date->copy(),
                'gross' => $gross,
                'returns' => $refund,
                'net' => max(0, $gross - $refund),
            ]);
        }

        return $rows;
    }

    public function getLowStockItems(int $limit = 5): Collection
    {
        return Item::query()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit($limit)
            ->get(['id', 'name', 'stock']);
    }
}
