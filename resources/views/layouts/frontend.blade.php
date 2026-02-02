<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'User Login')</title>
    <style>
        :root {
            color-scheme: light;
        }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
        }
        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
            padding: 32px;
        }
        .brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #0f766e;
            margin-bottom: 8px;
        }
        h1 {
            font-size: 24px;
            margin: 0 0 20px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #374151;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 14px;
        }
        button {
            width: 100%;
            padding: 12px 14px;
            background: #0f766e;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .hint {
            margin-top: 12px;
            font-size: 13px;
            color: #6b7280;
            text-align: center;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        a {
            color: #0f766e;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
