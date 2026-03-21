<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Services\Reports\ReportsService;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function __construct(private readonly ReportsService $reportsService)
    {
    }

    public function index(): View
    {
        $overview = $this->reportsService->getOverview();
        $topItems = $this->reportsService->getTopSellingItems();
        $dailyTrend = $this->reportsService->getDailyTrend();
        $lowStockItems = $this->reportsService->getLowStockItems();

        return view('pages.reports.index', [
            ...$overview,
            'topItems' => $topItems,
            'dailyTrend' => $dailyTrend,
            'lowStockItems' => $lowStockItems,
        ]);
    }
}
