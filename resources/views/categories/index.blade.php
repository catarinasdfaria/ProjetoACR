@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Categorias</h1>
    @can('admin')
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Nova categoria</a>
    @endcan
</div>

<div class="row g-3">
    @forelse ($categories as $category)
        <div class="col-6 col-lg-4">
            <div class="card h-100">
                <a href="{{ route('categories.show', $category) }}">
                    <img src="{{ $category->image_src }}" class="card-img-top" alt="{{ $category->name }}">
                </a>
                <div class="card-body d-flex flex-column">
                    <h2 class="h6">{{ $category->name }}</h2>
                    <p class="small flex-grow-1">{{ $category->description }}</p>
                    <p class="small text-muted mb-2">{{ $category->products_count }} {{ $category->products_count === 1 ? 'produto' : 'produtos' }}</p>
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-primary">Ver produtos</a>

                    @can('admin')
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Eliminar esta categoria?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Ainda não há categorias.</p>
    @endforelse
</div>

@include('partials.featured')
@endsection
