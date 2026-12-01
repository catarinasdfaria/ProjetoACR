@extends('layouts.app')

@section('title', $product->name)

@section('content')
<p><a href="{{ route('products.index') }}">&larr; Voltar aos produtos</a></p>

<div class="row g-4">
    <div class="col-md-6">
        <img src="{{ $product->image_src }}" class="img-fluid rounded" alt="{{ $product->name }}">
    </div>

    <div class="col-md-6">
        <p class="mb-1">
            Categoria: <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a>
        </p>
        <h1 class="h3">{{ $product->name }}</h1>
        <p class="fs-4 fw-bold">{{ $product->formatted_price }}</p>
        <p>{{ $product->description }}</p>

        <dl class="row">
            @if ($product->pieces)
                <dt class="col-sm-4">Peças</dt><dd class="col-sm-8">{{ $product->pieces }}</dd>
            @endif
            @if ($product->dimensions)
                <dt class="col-sm-4">Dimensões</dt><dd class="col-sm-8">{{ $product->dimensions }}</dd>
            @endif
        </dl>

        {{-- Permissões: visitante vê link para entrar, cliente compra, administrador gere (e não compra) --}}
        @guest
            <a href="{{ route('login') }}" class="btn btn-primary">Entre para comprar</a>
        @else
            @can('admin')
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary">Editar</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                          onsubmit="return confirm('Eliminar este produto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('products.buy', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Comprar</button>
                </form>
            @endcan
        @endguest
    </div>
</div>

@include('partials.featured')
@endsection
