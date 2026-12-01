@extends('layouts.app')

@section('title', 'Início')

@section('content')
<h1 class="h2">Rolife Shop</h1>
<p class="mb-4">Loja online de produtos Rolife: casas em miniatura, book nooks, caixas de música e puzzles 3D para montar.</p>

{{-- Produtos aleatórios: mudam a cada vez que a página é carregada --}}
<h2 class="h4 mb-3">Destaques</h2>
<div class="row g-3">
    @forelse ($products as $product)
        @include('partials.product-card', ['product' => $product, 'cols' => 'col-6 col-lg-3'])
    @empty
        <p class="text-muted">Ainda não há produtos.</p>
    @endforelse
</div>

<h2 class="h4 mt-5 mb-3">Categorias</h2>
<div class="d-flex flex-wrap gap-2">
    @foreach ($categories as $category)
        <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-primary">
            {{ $category->name }} ({{ $category->products_count }})
        </a>
    @endforeach
</div>
@endsection
