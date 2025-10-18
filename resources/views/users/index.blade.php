@extends('layouts.app')

@section('title', 'Users Management - WashTech')

@section('content')
<!-- Header -->
<div class="page-header">
    <h1>
        <i class="fas fa-users me-3"></i>Users Management
    </h1>
    <p>Manage your WashTech users</p>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Search and Add User -->
<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" action="{{ route('users.index') }}" class="d-flex">
            <input type="text" 
                   name="search" 
                   class="form-control search-box me-2" 
                   placeholder="Search users..." 
                   value="{{ $search }}">
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New User
        </a>
    </div>
</div>

<!-- Users Table -->
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th><i class="fas fa-hashtag me-2"></i>ID</th>
                <th><i class="fas fa-user me-2"></i>Name</th>
                <th><i class="fas fa-at me-2"></i>Login</th>
                <th><i class="fas fa-calendar me-2"></i>Created</th>
                <th><i class="fas fa-cogs me-2"></i>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <span class="badge bg-primary">{{ $user->user_id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle me-3">
                                <i class="fas fa-user-circle text-primary"></i>
                            </div>
                            <div>
                                <strong>{{ $user->user_fname }} {{ $user->user_lname }}</strong>
                            </div>
                        </div>
                    </td>
                    <td>
                        <code>{{ $user->user_login }}</code>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $user->user_create_datetime->format('M d, Y') }}
                            <br>
                            {{ $user->user_create_datetime->format('h:i A') }}
                        </small>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('users.show', $user) }}" 
                               class="btn btn-sm btn-outline-info" 
                               title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('users.edit', $user) }}" 
                               class="btn btn-sm btn-outline-warning" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" 
                                  action="{{ route('users.destroy', $user) }}" 
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-outline-danger" 
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h5>No users found</h5>
                            <p>Start by adding your first user!</p>
                            <a href="{{ route('users.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add User
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($users->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $users->appends(request()->query())->links() }}
    </div>
@endif

<!-- Stats -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="stats-card">
            <h3>{{ $users->total() }}</h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <h3>{{ $users->count() }}</h3>
            <p>Showing</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <h3>{{ $users->currentPage() }}</h3>
            <p>Page</p>
        </div>
    </div>
</div>
@endsection
