<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WashTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #F8F8FA;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 20px;
        }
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
        .login-container {
            background: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            margin-bottom: 2rem;
        }
        .login-header h2 {
            color: #333;
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 0.5rem;
        }
        .login-header p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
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
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-login {
            background: #6A5ACD;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            width: 100%;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            background: #5A4ACD;
            transform: translateY(-1px);
        }
        .form-check {
            margin-bottom: 1.5rem;
        }
        .form-check-input {
            margin-right: 8px;
        }
        .form-check-label {
            color: #333;
            font-size: 14px;
        }
        .forgot-password {
            text-align: right;
            margin-top: 1rem;
        }
        .forgot-password a {
            color: #6A5ACD;
            text-decoration: none;
            font-size: 14px;
        }
        .forgot-password a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 1.5rem;
        }
        .input-group {
            position: relative;
        }
        .input-group-text {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            z-index: 2;
        }
        .form-control-with-icon {
            padding-left: 40px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-lg-6">
                <div class="logo-container">
                    <div class="logo-icon"></div>
                    <h1 class="logo-text">CUBA</h1>
                </div>
                
                <div class="login-container">
                    <div class="login-header">
                        <h2>Sign in to account</h2>
                        <p>Enter your email & password to login</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label for="user_login" class="form-label">Email Address</label>
                            <input type="text" 
                                   class="form-control @error('user_login') is-invalid @enderror" 
                                   id="user_login" 
                                   name="user_login" 
                                   value="{{ old('user_login', 'admin@example.com') }}" 
                                   placeholder="admin@example.com"
                                   required 
                                   autocomplete="username" 
                                   autofocus>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="password-container">
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       value="........."
                                       placeholder="Password"
                                       required 
                                       autocomplete="current-password">
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Remember Me
                            </label>
                        </div>

                        <button type="submit" class="btn-login">
                            Sign in
                        </button>
                    </form>

                    <div class="forgot-password">
                        <a href="#" onclick="alert('Password reset functionality coming soon!')">Forgot password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.classList.remove('fa-eye');
                toggleButton.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleButton.classList.remove('fa-eye-slash');
                toggleButton.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
