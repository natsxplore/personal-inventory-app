<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sales\SaleStoreRequest;
use App\Services\Sales\SalesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function __construct(private readonly SalesService $salesService)
    {
    }

    public function index(): View
    {
        $sales = $this->salesService->getRecentSales();
        $summary = $this->salesService->getSalesSummary();

        return view('pages.sales.index', [
            'sales' => $sales,
            ...$summary,
        ]);
    }

    public function create(): View
    {
        return view('pages.sales.create');
    }

    public function itemOptions(Request $request): JsonResponse
    {
        $options = $this->salesService->getItemOptions(
            query: (string) $request->query('q', ''),
            page: (int) $request->query('page', 1),
            limit: (int) $request->query('limit', 15),
        );

        return response()->json($options);
    }

    public function store(SaleStoreRequest $request): RedirectResponse|JsonResponse
    {
        $sale = $this->salesService->createSale(
            validatedData: $request->validated(),
            userId: Auth::id(),
        );

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Sale completed successfully.',
                'sale' => $sale,
            ]);
        }

        return redirect()->route('sales.index')->with('success', 'Sale completed successfully.');
    }
}
