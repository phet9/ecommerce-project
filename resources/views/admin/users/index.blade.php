@extends('layouts.adminlte')

@section('title', 'User Registrations')
@section('page_title', 'User Registrations')
@section('page_subtitle', 'Approve new user accounts')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card text-center">
                <h3 class="mb-1">{{ $counts['pending'] }}</h3>
                <p class="text-muted mb-0">Pending</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <h3 class="mb-1">{{ $counts['user'] }}</h3>
                <p class="text-muted mb-0">Approved Users</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <h3 class="mb-1">{{ $counts['admin'] }}</h3>
                <p class="text-muted mb-0">Admins</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th class="text-end">Quick Approve</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="text-end">
                                <form method="post" action="{{ route('admin.users.update', $user) }}" class="d-inline">
                                    @csrf
                                    @method('put')
                                    <input type="hidden" name="user_type" value="user">
                                    <button class="btn btn-sm btn-outline-success" type="submit">Approve User</button>
                                </form>
                                <form method="post" action="{{ route('admin.users.update', $user) }}" class="d-inline">
                                    @csrf
                                    @method('put')
                                    <input type="hidden" name="user_type" value="admin">
                                    <button class="btn btn-sm btn-outline-warning" type="submit">Make Admin</button>
                                </form>
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No users yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
