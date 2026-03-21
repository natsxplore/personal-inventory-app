<?php

namespace App\Http\Controllers\Returns;

use App\Http\Controllers\Controller;
use App\Http\Requests\Returns\SaleReturnStoreRequest;
use App\Services\Returns\ReturnsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReturnsController extends Controller
{
    public function __construct(private readonly ReturnsService $returnsService)
    {
    }

    public function index(): View
    {
        return view('pages.returns.index');
    }

    public function itemOptions(Request $request): JsonResponse
    {
        $options = $this->returnsService->getSaleItemOptions(
            query: (string) $request->query('q', ''),
            page: (int) $request->query('page', 1),
            limit: (int) $request->query('limit', 15),
        );

        return response()->json($options);
    }

    public function store(SaleReturnStoreRequest $request): RedirectResponse|JsonResponse
    {
        $saleReturn = $this->returnsService->createReturn(
            validatedData: $request->validated(),
            userId: Auth::id(),
        );

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Return processed successfully.',
                'return' => $saleReturn,
            ]);
        }

        return redirect()->route('returns.index')->with('success', 'Return processed successfully.');
    }
}
