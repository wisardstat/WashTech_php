@extends('layouts.app')

@section('title', 'Edit User - WashTech')

@section('content')
<!-- Header -->
<div class="page-header text-center">
    <h1>
        <i class="fas fa-user-edit me-3"></i>Edit User
    </h1>
    <p>Update user information for {{ $user->user_fname }} {{ $user->user_lname }}</p>
</div>

<!-- Error Messages -->
@if ($errors->any())
    <div class="alert alert-danger">
        <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Form -->
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="user_fname" class="form-label">First Name</label>
                        <input type="text" 
                               class="form-control @error('user_fname') is-invalid @enderror" 
                               id="user_fname" 
                               name="user_fname" 
                               value="{{ old('user_fname', $user->user_fname) }}" 
                               placeholder="First Name"
                               required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="user_lname" class="form-label">Last Name</label>
                        <input type="text" 
                               class="form-control @error('user_lname') is-invalid @enderror" 
                               id="user_lname" 
                               name="user_lname" 
                               value="{{ old('user_lname', $user->user_lname) }}" 
                               placeholder="Last Name"
                               required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="user_login" class="form-label">Login Username</label>
                <input type="text" 
                       class="form-control @error('user_login') is-invalid @enderror" 
                       id="user_login" 
                       name="user_login" 
                       value="{{ old('user_login', $user->user_login) }}" 
                       placeholder="Login Username"
                       required>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Password Update:</strong> Leave the password field empty if you don't want to change it.
            </div>

            <div class="form-group">
                <label for="user_password" class="form-label">New Password (optional)</label>
                <input type="password" 
                       class="form-control @error('user_password') is-invalid @enderror" 
                       id="user_password" 
                       name="user_password" 
                       placeholder="New Password (optional)">
            </div>

            <div class="form-group">
                <label for="user_password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" 
                       class="form-control" 
                       id="user_password_confirmation" 
                       name="user_password_confirmation" 
                       placeholder="Confirm New Password">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to User
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
