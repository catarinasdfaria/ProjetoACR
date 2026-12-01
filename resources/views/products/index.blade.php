@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Produtos</h1>
    @can('admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary">Novo produto</a>
    @endcan
</div>

{{-- Pesquisa por nome e filtro por categoria (GET: os valores ficam no URL) --}}
<form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Pesquisar por nome">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">Todas as categorias</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        {{-- Mantém a ordenação escolhida ao filtrar --}}
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Limpar</a>
    </div>
</form>

{{-- Botões de ordenação (ascendente / descendente) --}}
@php
    $sortOptions = [
        ['name', 'asc', 'Nome A-Z'],
        ['name', 'desc', 'Nome Z-A'],
        ['price', 'asc', 'Preço ↑'],
        ['price', 'desc', 'Preço ↓'],
    ];
@endphp
<div class="mb-4">
    <span class="small text-muted me-1">Ordenar:</span>
    @foreach ($sortOptions as [$field, $direction, $label])
        <a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'dir' => $direction, 'page' => null]) }}"
           class="btn btn-sm {{ $sort === $field && $dir === $direction ? 'btn-primary' : 'btn-outline-primary' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="row g-3">
    @forelse ($products as $product)
        @include('partials.product-card', ['product' => $product])
    @empty
        <p class="text-muted">Não foram encontrados produtos.</p>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>

@include('partials.featured')
@endsection
