<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Todas as rotas da loja num só ficheiro (já não existe routes/auth.php)
|--------------------------------------------------------------------------
*/

// ---------- Área pública: qualquer visitante ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contactos', [PageController::class, 'contact'])->name('contact');
Route::post('/contactos', [PageController::class, 'sendContact'])->name('contact.send');

Route::get('/produtos', [ProductController::class, 'index'])->name('products.index');
Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');

// ---------- Autenticação ----------
Route::middleware('guest')->group(function () {
    Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/entrar', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/registar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registar', [AuthController::class, 'register']);
});
Route::post('/sair', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Administração: só utilizadores autenticados E administradores ----------
// "can:admin" usa a permissão definida em AppServiceProvider (Gate::define('admin', ...))
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/produtos/novo', [ProductController::class, 'create'])->name('products.create');
    Route::post('/produtos', [ProductController::class, 'store'])->name('products.store');
    Route::get('/produtos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produtos/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produtos/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/categorias/nova', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categorias', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categorias/{category}/editar', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categorias/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorias/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

// ---------- Páginas de detalhe (públicas) ----------
// whereNumber evita que "/produtos/novo" seja confundido com "/produtos/{id}"
Route::get('/produtos/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');
Route::get('/categorias/{category}', [CategoryController::class, 'show'])->whereNumber('category')->name('categories.show');

// ---------- Compra (simplificada): só utilizadores autenticados ----------
Route::post('/produtos/{product}/comprar', [ProductController::class, 'buy'])->middleware('auth')->name('products.buy');
