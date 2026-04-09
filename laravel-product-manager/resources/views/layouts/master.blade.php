<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản Lý Sản Phẩm')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; }
        .sidebar a { color: #bdc3c7; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: #3d5166; border-radius: 6px; }
        .navbar-brand { font-weight: bold; font-size: 1.2rem; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,.08); border-radius: 12px; }
        .table th { background: #f1f3f5; }
        .badge-price { background: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Header --}}
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
        <i class="bi bi-box-seam"></i> ProductManager
    </a>
    <span class="text-secondary small">Laravel ORM System</span>
</nav>

<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <nav class="col-md-2 sidebar py-4 px-3">
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link px-3 py-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('products.index') }}"
                       class="nav-link px-3 py-2 {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="bi bi-box me-2"></i> Sản Phẩm
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('products.create') }}"
                       class="nav-link px-3 py-2">
                        <i class="bi bi-plus-circle me-2"></i> Thêm Sản Phẩm
                    </a>
                </li>
            </ul>
        </nav>

        {{-- Main content --}}
        <main class="col-md-10 py-4 px-4">

            {{-- Alert components --}}
            <x-alert />

            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
