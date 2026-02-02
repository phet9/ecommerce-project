@extends('layouts.frontend')

@section('title', 'User Register')

@section('content')
    <div class="brand">Storefront</div>
    <h1>Create Account</h1>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('register.submit') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <button type="submit">Create Account</button>
    </form>

    <div class="hint">
        Already have an account? <a href="{{ route('login') }}">Go to login</a>
    </div>
@endsection
