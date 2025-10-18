@extends('layouts.app')

@section('title', 'Add New User - WashTech')

@section('content')
<!-- Header -->
<div class="page-header text-center">
    <h1>
        <i class="fas fa-user-plus me-3"></i>Add New User
    </h1>
    <p>Create a new user account for WashTech</p>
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
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="user_fname" class="form-label">First Name</label>
                        <input type="text" 
                               class="form-control @error('user_fname') is-invalid @enderror" 
                               id="user_fname" 
                               name="user_fname" 
                               value="{{ old('user_fname') }}" 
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
                               value="{{ old('user_lname') }}" 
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
                       value="{{ old('user_login') }}" 
                       placeholder="Login Username"
                       required>
            </div>

            <div class="form-group">
                <label for="user_password" class="form-label">Password</label>
                <input type="password" 
                       class="form-control @error('user_password') is-invalid @enderror" 
                       id="user_password" 
                       name="user_password" 
                       placeholder="Password"
                       required>
            </div>

            <div class="form-group">
                <label for="user_password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" 
                       class="form-control" 
                       id="user_password_confirmation" 
                       name="user_password_confirmation" 
                       placeholder="Confirm Password"
                       required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Create User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
