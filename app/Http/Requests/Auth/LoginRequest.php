<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um email válido.',
            'password.required' => 'Indique a palavra-passe.',
            // Regra geral (sem mensagem própria por campo)
            'string' => 'O campo :attribute tem de ser texto.',
        ];
    }

    /** Nomes dos campos usados no :attribute das mensagens. */
    public function attributes(): array
    {
        return [
            'email' => 'email',
            'password' => 'palavra-passe',
        ];
    }

    /** Tenta autenticar com as credenciais do pedido. */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
        if (! Auth::attempt($this->only('email', 'password'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Email ou palavra-passe incorretos.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /** Garante que o pedido não excedeu o limite de tentativas. */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Demasiadas tentativas de login. Tente novamente dentro de {$seconds} segundos.",
        ]);
    }

    /** Chave do limitador: email + IP. */
    // A chave do limitador é baseada no email e no IP do pedido, para evitar que um atacante consiga bloquear
    // a conta de outro utilizador apenas conhecendo o email.
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }
}
