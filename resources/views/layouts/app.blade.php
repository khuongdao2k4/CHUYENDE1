<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản lý nhân viên')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-ink: #132a3f;
            --brand-blue: #1f6aa5;
            --brand-cyan: #15a7a0;
            --brand-surface: #f5f9fc;
            --brand-line: #d8e6f2;
        }

        body {
            min-height: 100vh;
            font-family: "Be Vietnam Pro", sans-serif;
            color: var(--brand-ink);
            background: radial-gradient(circle at 15% -10%, #d9efff 0%, transparent 42%),
                        radial-gradient(circle at 100% 0%, #d5fff4 0%, transparent 35%),
                        linear-gradient(180deg, #eef5fb 0%, #f8fbff 100%);
        }

        .header-shell {
            margin-top: 2rem;
            margin-bottom: 1.5rem;
            padding: 1.25rem;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.65);
            background: linear-gradient(120deg, rgba(31, 106, 165, 0.96) 0%, rgba(21, 167, 160, 0.93) 100%);
            box-shadow: 0 12px 40px rgba(22, 66, 101, 0.25);
            color: #fff;
        }

        .eyebrow {
            margin: 0;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-size: 0.72rem;
            opacity: 0.84;
        }

        .site-title {
            margin: 0.35rem 0 0;
            font-size: clamp(1.35rem, 3vw, 2rem);
            font-weight: 800;
        }

        .shell-card {
            border: 1px solid var(--brand-line);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 10px 26px rgba(31, 73, 114, 0.08);
        }

        .btn-brand {
            border: none;
            color: #fff;
            background: linear-gradient(120deg, #1f6aa5 0%, #1574ab 45%, #149f99 100%);
            box-shadow: 0 8px 18px rgba(20, 102, 153, 0.22);
        }

        .btn-brand:hover,
        .btn-brand:focus {
            color: #fff;
            filter: saturate(1.06) brightness(0.98);
        }

        .table > :not(caption) > * > * {
            padding-top: 0.9rem;
            padding-bottom: 0.9rem;
        }

        .employee-table {
            table-layout: fixed;
        }

        .employee-table th,
        .employee-table td {
            vertical-align: middle;
        }

        .employee-table .btn {
            min-width: 44px;
        }

        .header-shell .btn {
            min-width: 140px;
            font-weight: 600;
        }

        .form-control-lg {
            border-radius: 10px;
        }

        .pagination {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .header-shell {
                padding: 1rem;
                border-radius: 14px;
            }
        }
    </style>
</head>
<body>
<header class="container">
    <div class="header-shell">
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-end">
            <div>
                <p class="eyebrow">Ứng dụng Laravel</p>
                <h1 class="site-title">Quản lý nhân viên</h1>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @yield('header_actions')
            </div>
        </div>
    </div>
</header>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
