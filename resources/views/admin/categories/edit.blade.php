@extends('layouts.adminlte')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category')
@section('page_subtitle', 'Update category details')

@section('content')
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <form method="post" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('put')
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input class="form-control" name="name" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Slug (optional)</label>
                <input class="form-control" name="slug" value="{{ old('slug', $category->slug) }}">
            </div>
            <button class="btn btn-primary" type="submit">Update</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
@endsection
