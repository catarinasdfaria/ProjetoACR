<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/**
 * Páginas que não pertencem a nenhum Model: página inicial e contactos.
 */
class PageController extends Controller
{
    public function home()
    {
        // Destaques aleatórios: 4 produtos diferentes a cada refresh
        $products = Product::with('category')->inRandomOrder()->take(4)->get();
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('home', compact('products', 'categories'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Indique o seu nome.',
            'name.min' => 'O nome deve ter pelo menos :min caracteres.',
            'email.required' => 'Indique o seu email.',
            'email.email' => 'Indique um email válido.',
            'message.required' => 'Escreva a sua mensagem.',
            'message.min' => 'A mensagem deve ter pelo menos :min caracteres.',
        ]);

        try {
            Mail::raw(
                "Mensagem de {$data['name']} <{$data['email']}>:\n\n{$data['message']}",
                function ($mail) use ($data) {
                    $mail->to(config('mail.from.address'))
                        ->replyTo($data['email'], $data['name'])
                        ->subject('Contacto Rolife Shop - ' . $data['name']);
                }
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Não foi possível enviar a mensagem. Tente mais tarde.');
        }

        return back()->with('success', 'Mensagem enviada. Obrigado pelo contacto.');
    }
}
