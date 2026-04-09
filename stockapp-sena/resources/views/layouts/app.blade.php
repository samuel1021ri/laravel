<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - StockApp SENA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .navbar { background: linear-gradient(135deg, #1a1a2e, #16213e) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .navbar-brand { font-weight: 700; font-size: 1.3rem; color: #e94560 !important; }
        .nav-link { color: #a8b2d8 !important; transition: color 0.2s; }
        .nav-link:hover { color: #e94560 !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
        .table { border-radius: 12px; overflow: hidden; }
        .table thead { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; }
        .btn-primary { background: linear-gradient(135deg, #e94560, #c62a47); border: none; border-radius: 8px; }
        .btn-primary:hover { background: linear-gradient(135deg, #c62a47, #a01e35); }
        .btn-warning { border-radius: 8px; }
        .btn-danger { border-radius: 8px; }
        .btn-info { border-radius: 8px; }
        .alert { border-radius: 10px; border: none; }
        h2 { font-weight: 700; color: #1a1a2e; }
        .page-header { background: white; border-radius: 12px; padding: 20px 25px; margin-bottom: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-box-seam"></i> StockApp SENA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('subcategorias.index') }}"><i class="bi bi-tag"></i> Subcategorías</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('productos.index') }}"><i class="bi bi-box"></i> Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i> Proveedores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('entradas.index') }}"><i class="bi bi-arrow-down-circle"></i> Entradas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('salidas.index') }}"><i class="bi bi-arrow-up-circle"></i> Salidas</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('movimientos.index') }}"><i class="bi bi-clipboard-data"></i> Auditoría</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-light" style="font-size:0.85rem"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background:#e94560; color:white; border-radius:8px">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>