<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Login e logout (estrutura do Laravel Breeze).
 */
class AuthenticatedSessionController extends Controller
{
    /** Mostra o formulário de login. */
    public function create(): View
    {
        return view('auth.login');
    }

    /** Processa o login. */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Volta à página que o utilizador queria abrir, ou à página inicial
        return redirect()->intended(route('home'));
    }

    /** Termina a sessão. */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
