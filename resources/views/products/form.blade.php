{{-- Formulário usado para CRIAR (/produtos/novo) e EDITAR (/produtos/{id}/editar) --}}
@extends('layouts.app')

@section('title', $product->exists ? 'Editar produto' : 'Novo produto')

@section('content')
<h1 class="h3 mb-4">{{ $product->exists ? 'Editar produto' : 'Novo produto' }}</h1>

<form method="POST" enctype="multipart/form-data" novalidate
      action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label for="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label for="category_id" class="form-label">Categoria</label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">Escolha uma categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Descrição</label>
            <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-6 col-md-4">
            <label for="price" class="form-label">Preço (€)</label>
            <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-6 col-md-4">
            <label for="pieces" class="form-label">Peças (opcional)</label>
            <input type="number" id="pieces" name="pieces" value="{{ old('pieces', $product->pieces) }}" class="form-control @error('pieces') is-invalid @enderror">
            @error('pieces') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-6 col-md-4">
            <label for="dimensions" class="form-label">Dimensões (opcional)</label>
            <input type="text" id="dimensions" name="dimensions" value="{{ old('dimensions', $product->dimensions) }}" class="form-control @error('dimensions') is-invalid @enderror">
            @error('dimensions') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="image" class="form-label">Imagem (JPG, PNG ou WEBP, máximo 2 MB)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($product->exists)
                <img src="{{ $product->image_src }}" alt="Imagem atual" class="mt-2" style="height: 80px">
                <small class="text-muted d-block">Imagem atual. Deixe vazio para a manter.</small>
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
