@extends('layouts.app')

@section('title', 'Contactos')

@section('content')
<h1 class="h3 mb-4">Contactos</h1>

<div class="row g-4">
    <div class="col-md-5">
        <p>Para dúvidas sobre produtos ou encomendas, contacte-nos.</p>
        <ul class="list-unstyled">
            <li>Morada: Rua das Miniaturas, 12, 9000-000 Funchal</li>
            <li>Telefone: +351 291 000 000</li>
            <li>Email: geral@rolifeshop.pt</li>
            <li>Horário: segunda a sexta, 9h às 18h</li>
        </ul>
    </div>

    <div class="col-md-7">
        <form method="POST" action="{{ route('contact.send') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Mensagem</label>
                <textarea id="message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>
</div>
@endsection
