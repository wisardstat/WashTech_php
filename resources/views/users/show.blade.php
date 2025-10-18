@extends('layouts.app')

@section('title', 'User Details - WashTech')

@section('content')
<!-- User Header -->
<div class="page-header text-center">
    <div class="user-avatar">
        <i class="fas fa-user"></i>
    </div>
    <h1>{{ $user->user_fname }} {{ $user->user_lname }}</h1>
    <p>{{ $user->user_login }}</p>
    <span class="badge bg-primary">User ID: {{ $user->user_id }}</span>
</div>

<!-- User Information -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-user me-2"></i>First Name
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $user->user_fname }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-user me-2"></i>Last Name
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $user->user_lname }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-at me-2"></i>Login Username
                </h6>
            </div>
            <div class="card-body">
                <code>{{ $user->user_login }}</code>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-calendar me-2"></i>Account Created
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">
                    {{ $user->user_create_datetime->format('F d, Y') }}
                    <br>
                    <small class="text-muted">{{ $user->user_create_datetime->format('h:i A') }}</small>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-clock me-2"></i>Last Updated
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">
                    {{ $user->updated_at->format('F d, Y') }}
                    <br>
                    <small class="text-muted">{{ $user->updated_at->format('h:i A') }}</small>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i>Account Status
                </h6>
            </div>
            <div class="card-body">
                <span class="badge bg-success">Active</span>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="d-flex justify-content-between mt-4">
    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Users
    </a>
    <div>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-2"></i>Edit User
        </a>
        <form method="POST" 
              action="{{ route('users.destroy', $user) }}" 
              class="d-inline"
              onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-2"></i>Delete User
            </button>
        </form>
    </div>
</div>
@endsection
