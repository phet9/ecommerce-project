@extends('layouts.adminlte')

@section('title', 'Edit User')
@section('page_title', 'Edit User')
@section('page_subtitle', 'Approve or change account type')
@section('page_actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Back</a>
@endsection

@section('content')
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <form method="post" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('put')
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input class="form-control" value="{{ $user->name }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" value="{{ $user->email }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">User Type</label>
                <select class="form-select" name="user_type">
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected($user->user_type === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
@endsection
