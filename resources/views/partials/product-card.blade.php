{{--
    Cartão de produto, usado na página inicial, na lista de produtos e na página da categoria.
    Variáveis: $product (obrigatória), $cols (classes de coluna), $showCategory (mostrar o nome da categoria).
--}}
<div class="{{ $cols ?? 'col-6 col-lg-4' }}">
    <div class="card h-100">
        <a href="{{ route('products.show', $product) }}">
            <img src="{{ $product->image_src }}" class="card-img-top" alt="{{ $product->name }}">
        </a>
        <div class="card-body d-flex flex-column">
            @if ($showCategory ?? true)
                <small class="text-muted">{{ $product->category->name }}</small>
            @endif
            <h2 class="h6 mt-1">{{ $product->name }}</h2>
            <p class="fw-bold mt-auto mb-2">{{ $product->formatted_price }}</p>
            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">Ver detalhes</a>

            {{-- Botões só para administradores --}}
            @can('admin')
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                          onsubmit="return confirm('Eliminar este produto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</div>
