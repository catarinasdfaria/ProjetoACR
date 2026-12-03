<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // ---- Público ----

    /** Lista com pesquisa por nome, filtro por categoria, ordenação e paginação. */
    public function index(Request $request)
    {
        // Só aceita campos conhecidos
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

    /// Mostra detalhes do produto, com destaque aleatório de outro produto.
    public function show(Product $product)
    {
        $product->load('category');
        $featured = Product::inRandomOrder()->first();

        return view('products.show', compact('product', 'featured'));
    }

    // Compra de produto (apenas para clientes, não para admin) e com apenas uma mensagem de sucesso
    public function buy(Request $request, Product $product)
    {
        if ($request->user()->is_admin) {
            return back()->with('error', 'As contas de administrador não podem comprar.');
        }

        return back()->with('success', "Compra de «{$product->name}» efetuada com sucesso!");
    }

    // ---- Admin ----

    // cria produtos
    public function create()
    {
        return view('products.form', [
            'product' => new Product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // guarda o produto
    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        return redirect()->route('products.show', $product)
            ->with('success', "Produto «{$product->name}» criado.");
    }

    // edita produtos
    public function edit(Product $product)
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // guarda alterações ao produto
    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('products.show', $product)
            ->with('success', "Produto «{$product->name}» atualizado.");
    }

    // elimina produtos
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
            'name.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'name.unique' => 'Já existe um produto com este nome.',
            'description.required' => 'Escreva uma descrição.',
            'description.min' => 'A descrição deve ter pelo menos :min caracteres.',
            'description.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'price.required' => 'Indique o preço.',
            'price.numeric' => 'O preço tem de ser um número.',
            'price.min' => 'O preço não pode ser negativo.',
            'price.max' => 'O campo :attribute não pode ser superior a :max.',
            'pieces.min' => 'O campo :attribute tem de ser pelo menos :min.',
            'pieces.max' => 'O campo :attribute não pode ser superior a :max.',
            'dimensions.max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'image.image' => 'O ficheiro tem de ser uma imagem.',
            'image.mimes' => 'A imagem tem de ser JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode ter mais de 2 MB.',
            'image.uploaded' => 'Não foi possível enviar a imagem (máximo 2 MB).',
            // Regras gerais (sem mensagem própria por campo)
            'string' => 'O campo :attribute tem de ser texto.',
            'integer' => 'O campo :attribute tem de ser um número inteiro.',
        ], [
            // Nomes dos campos usados no :attribute das mensagens
            'category_id' => 'categoria',
            'name' => 'nome',
            'description' => 'descrição',
            'price' => 'preço',
            'pieces' => 'número de peças',
            'dimensions' => 'dimensões',
            'image' => 'imagem',
        ]);

        unset($data['image']);

        // Se houver imagem, faz upload e guarda o caminho no campo image_url
        if ($request->hasFile('image')) {
            $data['image_url'] = Product::uploadImage($request->file('image'), 'products');
        }

        return $data;
    }
}
