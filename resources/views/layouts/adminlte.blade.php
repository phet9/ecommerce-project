<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="/admin/dist/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <style>
        .admin-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 240px 1fr;
            background: #f4f6f9;
        }
        .admin-nav {
            background: #111827;
            color: #e5e7eb;
            padding: 24px 18px;
        }
        .admin-nav a {
            color: #e5e7eb;
            text-decoration: none;
            display: block;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .admin-nav a.active,
        .admin-nav a:hover {
            background: rgba(59, 130, 246, 0.2);
        }
        .admin-content {
            padding: 0 28px 28px;
        }
        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 18px 28px;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .admin-title {
            font-size: 22px;
            margin: 0;
        }
        .admin-subtitle {
            color: #6b7280;
            font-size: 13px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .flash {
            background: #dbeafe;
            color: #1e3a8a;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
        }
        .form-control, .form-select {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-nav">
            <h4 class="mb-1">Admin Panel</h4>
            <div class="admin-subtitle mb-4">Ecommerce</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Products
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt me-2"></i> Orders
            </a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-person-check me-2"></i> User Registrations
            </a>
            <form method="post" action="{{ route('admin.logout') }}" class="mt-4">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100" type="submit">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </aside>
        <div>
            <header class="admin-topbar d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="admin-title">@yield('page_title', 'Dashboard')</h1>
                    <div class="admin-subtitle">@yield('page_subtitle', 'Manage your store data')</div>
                </div>
                <div>
                    @yield('page_actions')
                </div>
            </header>
            <main class="admin-content">
                @if (session('success'))
                    <div class="flash">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="error">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
