<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $login = (string) $request->input('login');
        $password = (string) $request->input('password');
        $remember = $request->boolean('remember');

        $this->authService->login($login, $password, $remember);
        $request->session()->regenerate();

        $redirectTo = route('dashboard');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Login successful.',
                'redirect' => $redirectTo,
            ]);
        }

        return redirect()->intended($redirectTo);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
