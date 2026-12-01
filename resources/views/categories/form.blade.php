{{-- Formulário usado para CRIAR (/categorias/nova) e EDITAR (/categorias/{id}/editar) --}}
@extends('layouts.app')

@section('title', $category->exists ? 'Editar categoria' : 'Nova categoria')

@section('content')
<h1 class="h3 mb-4">{{ $category->exists ? 'Editar categoria' : 'Nova categoria' }}</h1>

<form method="POST" enctype="multipart/form-data" novalidate
      action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
    @csrf
    @if ($category->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label for="image" class="form-label">Imagem (JPG, PNG ou WEBP, máximo 2 MB)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if ($category->exists)
                <img src="{{ $category->image_src }}" alt="Imagem atual" class="mt-2" style="height: 80px">
                <small class="text-muted d-block">Imagem atual. Deixe vazio para a manter.</small>
            @endif
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Descrição (opcional)</label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
