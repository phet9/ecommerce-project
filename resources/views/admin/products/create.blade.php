@extends('layouts.adminlte')

@section('title', 'Add Product')
@section('page_title', 'Add Product')
@section('page_subtitle', 'Create a new product listing')

@section('content')
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <form method="post" action="{{ route('admin.products.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input class="form-control" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Slug (optional)</label>
                <input class="form-control" name="slug" value="{{ old('slug') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id">
                    <option value="">No category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Image (URL or path)</label>
                <input class="form-control" name="image" value="{{ old('image') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4">{{ old('description') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Price</label>
                    <input class="form-control" name="price" type="number" step="0.01" min="0" value="{{ old('price', 0) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stock</label>
                    <input class="form-control" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required>
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
@endsection
