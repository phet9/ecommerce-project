@extends('layouts.admin')

@section('title', 'Admin Login')

@section('content')
    <div class="brand">Admin Panel</div>
    <h1>Admin Login</h1>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('admin.login.submit') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Sign in</button>
    </form>

    <div class="hint">
        User? <a href="{{ route('login') }}">Go to user login</a>
    </div>
@endsection
