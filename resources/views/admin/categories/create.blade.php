@extends('layouts.adminlte')

@section('title', 'Add Category')
@section('page_title', 'Add Category')
@section('page_subtitle', 'Create a new category for products')

@section('content')
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <form method="post" action="{{ route('admin.categories.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input class="form-control" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Slug (optional)</label>
                <input class="form-control" name="slug" value="{{ old('slug') }}">
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
@endsection
