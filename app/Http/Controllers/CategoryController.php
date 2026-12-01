<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD de categorias.
 * index/show são públicos; create/store/edit/update/destroy só para admin (ver routes/web.php).
 */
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

    public function create()
    {
        return view('categories.form', ['category' => new Category]);
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return redirect()->route('categories.show', $category)
            ->with('success', "Categoria «{$category->name}» criada.");
    }

    public function edit(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('categories.show', $category)
            ->with('success', "Categoria «{$category->name}» atualizada.");
    }

    public function destroy(Category $category)
    {
        // Regra de negócio: não se apaga uma categoria que ainda tem produtos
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
            'name.unique' => 'Já existe uma categoria com este nome.',
            'image.image' => 'O ficheiro tem de ser uma imagem.',
            'image.mimes' => 'A imagem tem de ser JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode ter mais de 2 MB.',
            'image.uploaded' => 'Não foi possível enviar a imagem (máximo 2 MB).',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_url'] = Category::uploadImage($request->file('image'), 'categories');
        }

        return $data;
    }
}
