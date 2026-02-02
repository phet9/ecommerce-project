@extends('layouts.frontend')

@section('title', 'User Login')

@section('content')
    <div class="brand">Storefront</div>
    <h1>User Login</h1>

    @if (session('success'))
        <div class="error">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('login.submit') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Sign in</button>
    </form>

    <div class="hint">
        New here? <a href="{{ route('register') }}">Create account</a> ·
        Admin? <a href="{{ route('admin.login') }}">Go to admin login</a>
    </div>
@endsection
