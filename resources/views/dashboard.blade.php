@extends('layouts.app')

@section('title', 'Dashboard - WashTech')

@section('content')
<div class="page-header text-center">
    <h1>Welcome to WashTech Dashboard</h1>
    <p>You have successfully logged in!</p>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="stats-card">
            <h3>{{ \App\Models\CustomUser::count() }}</h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stats-card">
            <h3>{{ \App\Models\CustomUser::whereDate('user_create_datetime', today())->count() }}</h3>
            <p>New Today</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stats-card">
            <h3>{{ \App\Models\CustomUser::whereDate('user_create_datetime', '>=', now()->subDays(7))->count() }}</h3>
            <p>This Week</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>Welcome, {{ Auth::user()->name ?? 'User' }}!
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-4">You have successfully logged into the WashTech system. Use the navigation menu to manage your users and explore the system.</p>
                
                <div class="d-flex gap-3">
                    <a href="{{ route('users.index') }}" class="btn btn-primary">
                        <i class="fas fa-users me-2"></i>
                        Manage Users
                    </a>
                    <a href="{{ route('users.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i>
                        Add New User
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
