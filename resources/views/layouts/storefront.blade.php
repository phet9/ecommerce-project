<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shop')</title>
    <link rel="shortcut icon" href="/frontend/images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/frontend/images/apple-touch-icon.png">
    <link rel="stylesheet" href="/frontend/css/bootstrap.min.css">
    <link rel="stylesheet" href="/frontend/css/style.css">
    <link rel="stylesheet" href="/frontend/css/responsive.css">
    <link rel="stylesheet" href="/frontend/css/custom.css">
    <style>
        .sf-header {
            background: #1f2937;
            color: #fff;
            padding: 18px 0;
        }
        .sf-header a {
            color: #fff;
            text-decoration: none;
            margin-right: 16px;
        }
        .sf-card {
            border-radius: 12px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            background: #fff;
            padding: 18px;
            margin-bottom: 20px;
        }
        .sf-btn {
            border-radius: 8px;
        }
        .sf-pill {
            background: #e0f2fe;
            color: #1d4ed8;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    @php
        $cart = session('cart', ['items' => []]);
        $cartCount = collect($cart['items'])->sum('quantity');
    @endphp
    <header class="sf-header">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <a href="/frontend/index.html" class="fw-bold">Storefront</a>
                <a href="{{ route('shop.index') }}">Shop</a>
            </div>
            <div>
                <a href="{{ route('cart.index') }}">Cart <span class="sf-pill">{{ $cartCount }}</span></a>
                @auth
                    <form method="post" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="/frontend/js/jquery-3.2.1.min.js"></script>
    <script src="/frontend/js/popper.min.js"></script>
    <script src="/frontend/js/bootstrap.min.js"></script>
</body>
</html>
