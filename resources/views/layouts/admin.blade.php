<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Login')</title>
    <style>
        :root {
            color-scheme: dark;
        }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #1f2937, #0b1120);
            color: #e5e7eb;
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
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 12px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
            padding: 32px;
        }
        .brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #60a5fa;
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
            color: #cbd5f5;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            border-radius: 8px;
            background: #0f172a;
            color: #e2e8f0;
            font-size: 14px;
            margin-bottom: 14px;
        }
        button {
            width: 100%;
            padding: 12px 14px;
            background: #3b82f6;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .hint {
            margin-top: 12px;
            font-size: 13px;
            color: #94a3b8;
            text-align: center;
        }
        .error {
            background: rgba(248, 113, 113, 0.2);
            color: #fecaca;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        a {
            color: #60a5fa;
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
