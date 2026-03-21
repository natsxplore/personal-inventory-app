<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Pautang;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $todaySales = (float) Sale::query()
            ->whereBetween('sold_at', [$today, $tomorrow])
            ->sum('total');

        $todayReturns = (float) SaleReturn::query()
            ->whereBetween('returned_at', [$today, $tomorrow])
            ->sum('total_refund');

        $todayTransactions = (int) Sale::query()
            ->whereBetween('sold_at', [$today, $tomorrow])
            ->count();

        $itemsSold = (int) SaleItem::query()
            ->whereHas('sale', function ($query) use ($today, $tomorrow) {
                $query->whereBetween('sold_at', [$today, $tomorrow]);
            })
            ->sum('quantity');

        $activeUtangCount = (int) Pautang::query()
            ->whereIn('status', ['unpaid', 'partial'])
            ->count();

        $activeUtangBalance = (float) Pautang::query()
            ->whereIn('status', ['unpaid', 'partial'])
            ->sum('balance_amount');

        $dueTodayCount = (int) Pautang::query()
            ->whereDate('due_date', $today->toDateString())
            ->whereIn('status', ['unpaid', 'partial'])
            ->count();

        $lowStockItems = Item::query()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit(5)
            ->get(['id', 'name', 'stock']);

        $recentTransactions = Sale::query()
            ->latest('sold_at')
            ->limit(6)
            ->get(['id', 'total', 'sold_at'])
            ->map(function (Sale $sale) {
                return (object) [
                    'label' => 'Sale #' . $sale->id,
                    'created_at' => $sale->sold_at,
                    'total' => (float) $sale->total,
                ];
            });

        return view('pages.dashboard', [
            'todaySales' => $todaySales,
            'todayReturns' => $todayReturns,
            'todayTransactions' => $todayTransactions,
            'itemsSold' => $itemsSold,
            'netSales' => max(0, $todaySales - $todayReturns),
            'activeUtangCount' => $activeUtangCount,
            'activeUtangBalance' => $activeUtangBalance,
            'dueTodayCount' => $dueTodayCount,
            'lowStockItems' => $lowStockItems,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
