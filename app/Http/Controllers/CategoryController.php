<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // ---- Público ----

    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        $featured = Product::inRandomOrder()->first();   // destaque aleatório

        return view('categories.index', compact('categories', 'featured'));
    }

    public function show(Category $category)
    {
        // Relação 1:N: lista dos produtos desta categoria
        $products = $category->products()->orderBy('name')->paginate(6);
        $featured = Product::inRandomOrder()->first();

        return view('categories.show', compact('category', 'products', 'featured'));
    }

    // ---- Admin ----

    // cria categorias
    public function create()
    {
        return view('categories.form', ['category' => new Category]);
    }

    // guarda a categoria
    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return redirect()->route('categories.show', $category)
            ->with('success', "Categoria «{$category->name}» criada.");
    }

    // edita categorias
    public function edit(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    // guarda alterações à categoria
    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('categories.show', $category)
            ->with('success', "Categoria «{$category->name}» atualizada.");
    }

    // elimina categorias
    public function destroy(Category $category)
    {
        // não se apaga uma categoria que ainda tem produtos
        if ($category->products()->exists()) {
            return back()->with('error', "A categoria «{$category->name}» ainda tem produtos. Mude ou elimine esses produtos primeiro.");
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', "Categoria «{$category->name}» eliminada.");
    }

    /** Validação (usada no store e no update) + upload da imagem. */
    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('categories', 'name')->ignore($category)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Indique o nome da categoria.',
            'name.min' => 'O nome deve ter pelo menos :min caracteres.',
            'name.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'name.unique' => 'Já existe uma categoria com este nome.',
            'description.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'image.image' => 'O ficheiro tem de ser uma imagem.',
            'image.mimes' => 'A imagem tem de ser JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode ter mais de 2 MB.',
            'image.uploaded' => 'Não foi possível enviar a imagem (máximo 2 MB).',
            // Regra geral (sem mensagem própria por campo)
            'string' => 'O campo :attribute tem de ser texto.',
        ], [
            // Nomes dos campos usados no :attribute das mensagens
            'name' => 'nome',
            'description' => 'descrição',
            'image' => 'imagem',
        ]);

        unset($data['image']);

        // Se houver imagem, faz upload e guarda o caminho no campo image_url
        if ($request->hasFile('image')) {
            $data['image_url'] = Category::uploadImage($request->file('image'), 'categories');
        }

        return $data;
    }
}
