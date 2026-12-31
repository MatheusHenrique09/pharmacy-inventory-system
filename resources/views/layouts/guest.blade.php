<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaStock - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/pharmastock.css') }}">
</head>
<body class="d-flex align-items-center min-vh-100 ps-guest">
    <main class="container" style="max-width: 420px;">
        <div class="text-center mb-4"><span class="ps-brand"><i class="bi bi-capsule"></i> Pharma<span>Stock</span></span></div>
        <div class="card card-body p-4">
            <h1 class="h4 fw-bold mb-3">@yield('title')</h1>
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
