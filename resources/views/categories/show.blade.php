@extends('layouts.app')

@section('title', $category->name)

@section('content')
<p><a href="{{ route('categories.index') }}">&larr; Voltar às categorias</a></p>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <img src="{{ $category->image_src }}" class="img-fluid rounded" alt="{{ $category->name }}">
    </div>
    <div class="col-md-8">
        <h1 class="h3">{{ $category->name }}</h1>
        <p>{{ $category->description }}</p>

        @can('admin')
            <div class="d-flex gap-2">
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-secondary">Editar</a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}"
                      onsubmit="return confirm('Eliminar esta categoria?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                </form>
            </div>
        @endcan
    </div>
</div>

{{-- Relação 1:N: produtos desta categoria --}}
<h2 class="h5 mb-3">Produtos desta categoria ({{ $products->total() }})</h2>
<div class="row g-3">
    @forelse ($products as $product)
        @include('partials.product-card', ['product' => $product, 'showCategory' => false])
    @empty
        <p class="text-muted">Esta categoria ainda não tem produtos.</p>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>

@include('partials.featured')
@endsection
