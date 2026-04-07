<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản Lý Nhân Sự')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #eef3fb;
            --panel: #ffffff;
            --line: #dce5f2;
            --ink: #0f172a;
            --muted: #5f6f8a;
            --brand: #0f4ad8;
            --brand-2: #0e8f7f;
            --danger: #b42318;
            --success-bg: #dcfce7;
            --success-line: #86efac;
            --success-ink: #166534;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            font-family: "Manrope", sans-serif;
            background:
                radial-gradient(circle at -10% -20%, #d9e6ff 0%, transparent 50%),
                radial-gradient(circle at 115% 0%, #d9fff4 0%, transparent 42%),
                var(--bg);
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 280px 1fr;
        }

        .sidebar {
            padding: 24px 18px;
            border-right: 1px solid var(--line);
            background: linear-gradient(180deg, #0f1b35 0%, #132445 100%);
            color: #e2e8f0;
        }

        .brand-box {
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.02);
        }

        .brand-overline {
            margin: 0;
            font-size: 0.73rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            opacity: 0.78;
        }

        .brand-title {
            margin: 6px 0 0;
            font-size: 1.2rem;
            font-weight: 800;
            line-height: 1.35;
        }

        .nav-list {
            margin-top: 20px;
            display: grid;
            gap: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #c7d5ef;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .nav-item:hover {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-item.active {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.22);
            background: linear-gradient(120deg, rgba(15, 74, 216, 0.55), rgba(14, 143, 127, 0.45));
            box-shadow: 0 10px 18px rgba(10, 16, 32, 0.22);
        }

        .sidebar-note {
            margin-top: 18px;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 0.84rem;
            line-height: 1.5;
            color: #d7e0f4;
            background: rgba(255, 255, 255, 0.05);
        }

        .content-wrap {
            padding: 20px 26px 24px;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: end;
            gap: 14px;
            padding: 18px 20px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: 0 12px 24px rgba(15, 33, 62, 0.08);
        }

        .page-overline {
            margin: 0;
            color: var(--muted);
            font-size: 0.73rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-weight: 700;
        }

        .page-title {
            margin: 4px 0 0;
            font-size: clamp(1.3rem, 2.2vw, 1.9rem);
            font-weight: 800;
        }

        .main-content {
            margin-top: 16px;
        }

        .surface-card {
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--panel);
            box-shadow: 0 10px 18px rgba(16, 42, 79, 0.06);
        }

        .metric-card {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--panel);
            box-shadow: 0 10px 18px rgba(16, 42, 79, 0.06);
            min-height: 132px;
        }

        .metric-label {
            margin-bottom: 10px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .metric-value {
            margin-bottom: 4px;
            font-size: clamp(1.45rem, 2vw, 2rem);
            font-weight: 800;
        }

        .badge-soft {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #164e63;
            background: #d7f5ff;
            border: 1px solid #a5e4fc;
        }

        .table-modern thead th {
            font-size: 0.77rem;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #4f6486;
            background: #f5f8fd;
            border-bottom-width: 1px;
            white-space: nowrap;
        }

        .table-modern tbody td {
            vertical-align: middle;
        }

        .table-modern tbody tr:hover {
            background: #f8fbff;
        }

        .btn-brand {
            color: #fff;
            border: none;
            background: linear-gradient(120deg, var(--brand) 0%, var(--brand-2) 100%);
            box-shadow: 0 10px 18px rgba(15, 74, 216, 0.24);
        }

        .btn-brand:hover,
        .btn-brand:focus {
            color: #fff;
            filter: brightness(1.03);
        }

        .btn-light-border {
            color: #21314d;
            border: 1px solid var(--line);
            background: #fff;
        }

        .btn-light-border:hover {
            background: #f7faff;
            color: #0f2447;
        }

        .app-alert {
            margin-bottom: 16px;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid var(--success-line);
            color: var(--success-ink);
            background: var(--success-bg);
            font-weight: 600;
        }

        .footer-note {
            margin: 18px 2px 0;
            font-size: 0.82rem;
            color: var(--muted);
        }

        .fade-up {
            animation: fadeUp 0.45s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 992px) {
            .app-shell {
                display: block;
            }

            .sidebar {
                padding: 14px;
                border-right: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            }

            .nav-list {
                margin-top: 12px;
                display: flex;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .nav-item {
                white-space: nowrap;
            }

            .content-wrap {
                padding: 14px;
            }

            .topbar {
                padding: 14px;
                border-radius: 14px;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand-box">
            <p class="brand-overline">Quản trị nội bộ</p>
            <h1 class="brand-title">Quản Lý Nhân Sự</h1>
        </div>

        <nav class="nav-list">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Bảng điều khiển
            </a>
            <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                Quản lý nhân viên
            </a>
        </nav>

        <div class="sidebar-note">
            Hệ thống bài tập Chương 3 (Laravel MVC, CRUD, quan hệ, phân trang, dashboard).
        </div>
    </aside>

    <div class="content-wrap">
        <header class="topbar">
            <div>
                <p class="page-overline">@yield('eyebrow', 'Quản lý nhân sự')</p>
                <h2 class="page-title">@yield('page_title', 'Tổng quan hệ thống')</h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @yield('page_actions')
            </div>
        </header>

        <main class="main-content fade-up">
            @if (session('success'))
                <x-alert :message="session('success')" />
            @endif

            @yield('content')
        </main>

        <p class="footer-note">Cập nhật: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</div>
</body>
</html>
