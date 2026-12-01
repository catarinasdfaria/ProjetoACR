<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Registo, login e logout num só controller (substitui os vários controllers do Breeze).
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um email válido.',
            'password.required' => 'Indique a palavra-passe.',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email ou palavra-passe incorretos.']);
        }

        $request->session()->regenerate();

        // Volta à página que o utilizador queria abrir, ou à página inicial
        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Indique o seu nome.',
            'name.min' => 'O nome deve ter pelo menos :min caracteres.',
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um email válido.',
            'email.unique' => 'Já existe uma conta com este email.',
            'password.required' => 'Indique uma palavra-passe.',
            'password.min' => 'A palavra-passe deve ter pelo menos :min caracteres.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
        ]);

        // is_admin não é preenchível aqui: quem se regista é sempre cliente
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
