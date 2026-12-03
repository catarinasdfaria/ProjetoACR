<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /** Mostra o formulário de registo. */
    public function create(): View
    {
        return view('auth.register');
    }

    /** Valida e cria a conta. Quem se regista é sempre cliente (is_admin não é preenchível). */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Indique o seu nome.',
            'name.min' => 'O nome deve ter pelo menos :min caracteres.',
            'name.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um email válido.',
            'email.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'email.unique' => 'Já existe uma conta com este email.',
            'password.required' => 'Indique uma palavra-passe.',
            'password.min' => 'A palavra-passe deve ter pelo menos :min caracteres.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
            // Regras gerais (sem mensagem própria por campo)
            'string' => 'O campo :attribute tem de ser texto.',
            'lowercase' => 'O campo :attribute tem de estar em minúsculas.',
        ], [
            // Nomes dos campos usados no :attribute das mensagens
            'name' => 'nome',
            'email' => 'email',
            'password' => 'palavra-passe',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('home');
    }
}
