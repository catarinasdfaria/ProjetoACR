<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD de produtos + compra simplificada.
 * index/show são públicos; create/store/edit/update/destroy só para admin; buy só para clientes.
 */
class ProductController extends Controller
{
    // ---- Público ----

    /** Lista com pesquisa por nome, filtro por categoria, ordenação e paginação. */
    public function index(Request $request)
    {
        // Só aceita campos/direções conhecidos (evita ordenar por colunas arbitrárias)
        $sort = in_array($request->query('sort'), ['name', 'price'], true) ? $request->query('sort') : 'name';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $products = Product::with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%' . $request->query('q') . '%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->query('category')))
            ->orderBy($sort, $dir)
            ->paginate(9)
            ->withQueryString();   // mantém os filtros ao mudar de página

        $categories = Category::orderBy('name')->get();
        $featured = Product::inRandomOrder()->first();   // destaque aleatório

        return view('products.index', compact('products', 'categories', 'sort', 'dir', 'featured'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $featured = Product::inRandomOrder()->first();

        return view('products.show', compact('product', 'featured'));
    }

    /** Compra simplificada: não há carrinho, só uma mensagem de sucesso. */
    public function buy(Request $request, Product $product)
    {
        if ($request->user()->is_admin) {
            return back()->with('error', 'As contas de administrador não podem comprar.');
        }

        return back()->with('success', "Compra de «{$product->name}» efetuada com sucesso!");
    }

    // ---- Admin ----

    public function create()
    {
        return view('products.form', [
            'product' => new Product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        return redirect()->route('products.show', $product)
            ->with('success', "Produto «{$product->name}» criado.");
    }

    public function edit(Product $product)
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('products.show', $product)
            ->with('success', "Produto «{$product->name}» atualizado.");
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Produto «{$product->name}» eliminado.");
    }

    /** Validação (usada no store e no update) + upload da imagem. */
    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:3', 'max:120', Rule::unique('products', 'name')->ignore($product)],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'pieces' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Escolha uma categoria.',
            'category_id.exists' => 'A categoria escolhida não existe.',
            'name.required' => 'Indique o nome do produto.',
            'name.min' => 'O nome deve ter pelo menos :min caracteres.',
            'name.unique' => 'Já existe um produto com este nome.',
            'description.required' => 'Escreva uma descrição.',
            'description.min' => 'A descrição deve ter pelo menos :min caracteres.',
            'price.required' => 'Indique o preço.',
            'price.numeric' => 'O preço tem de ser um número.',
            'price.min' => 'O preço não pode ser negativo.',
            'image.image' => 'O ficheiro tem de ser uma imagem.',
            'image.mimes' => 'A imagem tem de ser JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode ter mais de 2 MB.',
            'image.uploaded' => 'Não foi possível enviar a imagem (máximo 2 MB).',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_url'] = Product::uploadImage($request->file('image'), 'products');
        }

        return $data;
    }
}
