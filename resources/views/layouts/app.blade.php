<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WashTech')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #F8F8FA;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        /* Logo Styles */
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            position: relative;
        }
        .logo-icon::before {
            content: 'C';
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        .logo-text {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        /* Container Styles */
        .main-container {
            background: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Navigation Styles */
        .navbar {
            background: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            padding: 1rem 2rem;
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            text-decoration: none;
        }
        .navbar-nav .nav-link {
            color: #666;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        .navbar-nav .nav-link:hover {
            color: #6A5ACD;
            background: #F0F2F5;
        }
        .navbar-nav .nav-link.active {
            color: #6A5ACD;
            background: #F0F2F5;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            color: #333;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 0.5rem;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #E1E5E9;
            border-radius: 8px;
            background: #F0F2F5;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #6A5ACD;
            background: #FFFFFF;
            box-shadow: 0 0 0 2px rgba(106, 90, 205, 0.1);
        }
        .form-control::placeholder {
            color: #999;
        }
        
        /* Button Styles */
        .btn-primary {
            background: #6A5ACD;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background: #5A4ACD;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }
        .btn-outline-primary {
            background: transparent;
            border: 1px solid #6A5ACD;
            border-radius: 8px;
            padding: 12px 24px;
            color: #6A5ACD;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-outline-primary:hover {
            background: #6A5ACD;
            color: white;
        }
        
        /* Table Styles */
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .table thead th {
            background: #6A5ACD;
            color: white;
            border: none;
            font-weight: 600;
            padding: 1rem;
        }
        .table tbody tr:hover {
            background-color: #F8F9FA;
        }
        .table tbody td {
            padding: 1rem;
            border-top: 1px solid #E1E5E9;
        }
        
        /* Card Styles */
        .card {
            background: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: none;
        }
        .card-header {
            background: #F8F9FA;
            border-bottom: 1px solid #E1E5E9;
            border-radius: 8px 8px 0 0;
            padding: 1rem 1.5rem;
        }
        .card-body {
            padding: 1.5rem;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 1.5rem;
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #E1E5E9;
        }
        .page-header h1 {
            color: #333;
            font-weight: 600;
            font-size: 28px;
            margin-bottom: 0.5rem;
        }
        .page-header p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
        
        /* Stats Cards */
        .stats-card {
            background: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            text-align: center;
            border-left: 4px solid #6A5ACD;
        }
        .stats-card h3 {
            color: #6A5ACD;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .stats-card p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
        
        /* Badge Styles */
        .badge {
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-size: 12px;
            font-weight: 500;
        }
        
        /* Search Box */
        .search-box {
            border-radius: 8px;
            border: 1px solid #E1E5E9;
            padding: 12px 16px;
            background: #F0F2F5;
            transition: all 0.2s ease;
        }
        .search-box:focus {
            outline: none;
            border-color: #6A5ACD;
            background: #FFFFFF;
            box-shadow: 0 0 0 2px rgba(106, 90, 205, 0.1);
        }
        
        /* User Avatar */
        .user-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 3rem;
        }
        
        /* Avatar Circle */
        .avatar-circle {
            width: 40px;
            height: 40px;
            background: #6A5ACD;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            .main-container {
                padding: 1.5rem;
            }
            .navbar {
                padding: 1rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @if(!isset($hideNavbar) || !$hideNavbar)
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-car-wash me-2"></i>WashTech
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="fas fa-users me-1"></i>Users
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ Auth::user()->name ?? 'User' }}
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endif

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="main-container">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
