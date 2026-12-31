<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaStock - Controle de Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/pharmastock.css') }}">
</head>
<body>
    <aside class="ps-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="menu">
        <div class="d-flex flex-column h-100 w-100 p-3">
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <a class="ps-brand" href="{{ route('products.index') }}"><i class="bi bi-capsule"></i> Pharma<span>Stock</span></a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menu" aria-label="Fechar menu"></button>
            </div>
            <nav class="nav nav-pills flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><i class="bi bi-capsule-pill me-2"></i>Medicamentos</a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><i class="bi bi-grid me-2"></i>Categorias</a>
            </nav>
            <small class="mt-auto text-center text-secondary">Projeto de estudo</small>
        </div>
    </aside>

    <div class="ps-main">
        <header class="ps-topbar d-flex align-items-center gap-3 px-3 px-lg-4">
            <button class="btn btn-outline-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Abrir menu"><i class="bi bi-list"></i></button>
            <form action="{{ route('products.index') }}" method="GET" class="flex-grow-1" style="max-width: 520px;">
                <div class="input-group">
                    <button type="submit" class="input-group-text" aria-label="Buscar"><i class="bi bi-search"></i></button>
                    <input type="search" name="search" class="form-control" placeholder="Buscar medicamento, fabricante ou lote..." value="{{ request()->string('search') }}">
                </div>
            </form>
            <span class="text-white-50 ms-auto d-none d-md-inline">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="ms-auto ms-md-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm" aria-label="Sair"><i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Sair</span></button>
            </form>
        </header>

        <main class="p-3 p-lg-4">
            @foreach(['success' => 'success', 'error' => 'danger'] as $key => $color)
                @if(session($key))
                    <div class="alert alert-{{ $color }} alert-dismissible fade show" role="alert">
                        {{ session($key) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif
            @endforeach

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Corrija os campos abaixo:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
