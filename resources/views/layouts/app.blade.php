{{-- Layout único: todas as páginas fazem @extends('layouts.app') e preenchem @section('content') --}}
<!doctype html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rolife Shop') | Rolife Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/rolife.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-md border-bottom">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Rolife Shop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produtos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categorias</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contactos</a></li>

                {{-- Ligações só visíveis para administradores --}}
                @can('admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.create') }}">Novo produto</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('categories.create') }}">Nova categoria</a></li>
                @endcan
            </ul>

            {{-- Visitante: Entrar / Registar. Utilizador autenticado: nome + Sair --}}
            @guest
                <a class="btn btn-outline-primary btn-sm me-2" href="{{ route('login') }}">Entrar</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Registar</a>
            @else
                <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm">Sair</button>
                </form>
            @endguest
        </div>
    </div>
</nav>

<main class="container py-4">
    {{-- Mensagens de sucesso / erro (ex.: compra efetuada, produto criado) --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-top py-3 mt-5">
    <div class="container small">
        © {{ date('Y') }} Rolife Shop · Projeto de Aplicações Centradas em Redes
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
