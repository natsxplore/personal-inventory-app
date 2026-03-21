<?php

namespace App\Http\Controllers\Pautang;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pautang\PautangPaymentRequest;
use App\Http\Requests\Pautang\PautangStoreRequest;
use App\Models\Pautang;
use App\Services\Pautang\PautangService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PautangController extends Controller
{
    public function __construct(private readonly PautangService $pautangService)
    {
    }

    public function index(): View
    {
        $pautangs = $this->pautangService->getRecentPautangs();

        return view('pages.pautang.index', compact('pautangs'));
    }

    public function itemOptions(Request $request): JsonResponse
    {
        $options = $this->pautangService->getItemOptions(
            query: (string) $request->query('q', ''),
            page: (int) $request->query('page', 1),
            limit: (int) $request->query('limit', 15),
        );

        return response()->json($options);
    }

    public function store(PautangStoreRequest $request): RedirectResponse|JsonResponse
    {
        $pautang = $this->pautangService->createPautang(
            validatedData: $request->validated(),
            userId: Auth::id(),
        );

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Pautang created successfully.',
                'pautang' => $pautang,
            ]);
        }

        return redirect()->route('pautang.index')->with('success', 'Pautang created successfully.');
    }

    public function pay(PautangPaymentRequest $request, Pautang $pautang): RedirectResponse|JsonResponse
    {
        $updated = $this->pautangService->addPayment(
            pautang: $pautang,
            amount: (float) $request->validated('amount'),
            note: $request->validated('note'),
            userId: Auth::id(),
        );

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Payment recorded successfully.',
                'pautang' => $updated,
            ]);
        }

        return redirect()->route('pautang.index')->with('success', 'Payment recorded successfully.');
    }
}
